<?php

namespace Tests\Feature;

use App\Models\Autor;
use App\Models\Libro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class BibliotecaTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_index_and_login_are_accessible_and_disabled_auth_routes_are_absent(): void
    {
        $this->get('/')->assertOk()->assertSee('Minibiblioteca');
        $this->get('/login')->assertOk();

        $this->assertFalse(Route::has('register'));
        $this->assertFalse(Route::has('password.request'));
        $this->assertFalse(Route::has('verification.notice'));
    }

    public function test_guest_is_redirected_from_protected_routes_and_non_admin_receives_403(): void
    {
        $this->get('/home')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/autor')->assertRedirect('/login');
        $this->get('/libro')->assertRedirect('/login');

        $lector = User::factory()->create(['role' => 'lector']);

        $this->actingAs($lector)->get('/home')->assertOk();
        $this->actingAs($lector)->get('/admin')->assertForbidden();
        $this->actingAs($lector)->get('/autor')->assertForbidden();
        $this->actingAs($lector)->get('/libro')->assertForbidden();
    }

    public function test_admin_redirects_to_admin_panel_on_login_and_sees_counts(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@biblioteca.local',
            'password' => 'secreto123',
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@biblioteca.local',
            'password' => 'secreto123',
        ]);

        $response->assertRedirect(route('admin.index'));

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Panel de administración');
    }

    public function test_admin_can_create_autor_and_duplicate_or_invalid_dates_are_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/autor', [
                'nombre' => 'Miguel',
                'apellidos' => 'de Cervantes',
                'nacionalidad' => 'Española',
                'fecha_nacimiento' => '1547-09-29',
            ])
            ->assertRedirect(route('autor.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('autor', [
            'nombre' => 'Miguel',
            'apellidos' => 'de Cervantes',
        ]);

        // Par nombre + apellidos duplicado
        $this->actingAs($admin)
            ->post('/autor', [
                'nombre' => 'Miguel',
                'apellidos' => 'de Cervantes',
            ])
            ->assertSessionHasErrors('apellidos');

        // Fecha de nacimiento futura
        $this->actingAs($admin)
            ->post('/autor', [
                'nombre' => 'Autor',
                'apellidos' => 'Futuro',
                'fecha_nacimiento' => now()->addDay()->toDateString(),
            ])
            ->assertSessionHasErrors('fecha_nacimiento');
    }

    public function test_libro_create_warns_when_no_autores_exist_and_validates_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/libro/create')
            ->assertOk()
            ->assertSee('No hay autores registrados todavía')
            ->assertSee(route('autor.create'));

        $autor = Autor::create([
            'nombre' => 'Gabriel',
            'apellidos' => 'García Márquez',
        ]);

        // ISBN inválido (con guiones) y año futuro
        $this->actingAs($admin)
            ->post('/libro', [
                'autor_id' => $autor->id,
                'titulo' => 'Cien años de soledad',
                'isbn' => '978-84-376-0494-7',
                'anio_publicacion' => (int) date('Y') + 1,
                'paginas' => 0,
            ])
            ->assertSessionHasErrors(['isbn', 'anio_publicacion', 'paginas']);

        // Alta válida
        $this->actingAs($admin)
            ->post('/libro', [
                'autor_id' => $autor->id,
                'titulo' => 'Cien años de soledad',
                'isbn' => '9788437604947',
                'anio_publicacion' => 1967,
                'paginas' => 471,
                'sinopsis' => 'Novela emblemática.',
            ])
            ->assertRedirect(route('libro.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('libro', [
            'isbn' => '9788437604947',
            'autor_id' => $autor->id,
        ]);

        $this->actingAs($admin)
            ->get('/libro')
            ->assertOk()
            ->assertSee('Cien años de soledad')
            ->assertSee('García Márquez, Gabriel');

        $this->assertSame(1, Libro::count());
    }
}
