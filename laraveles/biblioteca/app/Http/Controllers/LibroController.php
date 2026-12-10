<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $libros = Libro::with('autor')->orderBy('titulo')->get();

        return view('libro.index', compact('libros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $autores = Autor::orderBy('apellidos')->orderBy('nombre')->get();

        return view('libro.create', compact('autores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $currentYear = (int) date('Y');

        $validated = $request->validate([
            'autor_id' => ['required', 'integer', 'exists:autor,id'],
            'titulo' => ['required', 'string', 'max:200'],
            'isbn' => ['required', 'string', 'regex:/^(\d{10}|\d{13})$/', 'unique:libro,isbn'],
            'anio_publicacion' => ['required', 'integer', 'min:1000', 'max:' . $currentYear],
            'paginas' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'sinopsis' => ['nullable', 'string', 'max:2000'],
        ], [
            'autor_id.required' => 'Debes seleccionar un autor.',
            'autor_id.integer' => 'El autor seleccionado no es válido.',
            'autor_id.exists' => 'El autor seleccionado no existe.',
            'titulo.required' => 'El título es obligatorio.',
            'titulo.string' => 'El título debe ser una cadena de texto.',
            'titulo.max' => 'El título no puede superar los 200 caracteres.',
            'isbn.required' => 'El ISBN es obligatorio.',
            'isbn.string' => 'El ISBN debe ser una cadena de texto.',
            'isbn.regex' => 'El ISBN debe tener exactamente 10 o 13 dígitos sin guiones.',
            'isbn.unique' => 'Ya existe un libro registrado con ese ISBN.',
            'anio_publicacion.required' => 'El año de publicación es obligatorio.',
            'anio_publicacion.integer' => 'El año de publicación debe ser un número entero.',
            'anio_publicacion.min' => 'El año de publicación debe ser como mínimo 1000.',
            'anio_publicacion.max' => 'El año de publicación no puede ser posterior al año actual (' . $currentYear . ').',
            'paginas.integer' => 'El número de páginas debe ser un número entero.',
            'paginas.min' => 'El número de páginas debe ser al menos 1.',
            'paginas.max' => 'El número de páginas no puede superar 65535.',
            'sinopsis.string' => 'La sinopsis debe ser una cadena de texto.',
            'sinopsis.max' => 'La sinopsis no puede superar los 2000 caracteres.',
        ]);

        try {
            Libro::create($validated);

            return redirect()
                ->route('libro.index')
                ->with('success', 'Libro registrado correctamente.');
        } catch (QueryException $e) {
            return back()
                ->withInput()
                ->with('error', 'No se pudo guardar el libro en la base de datos. Comprueba que el ISBN no esté repetido.');
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Ocurrió un error inesperado al registrar el libro.');
        }
    }
}
