<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\LibroRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class LibroController extends Controller
{
    public function index(Request $request): View
    {
        $libros = Libro::paginate();

        return view('libro.index', compact('libros'))
            ->with('i', ($request->input('page', 1) - 1) * $libros->perPage());
    }

    public function create(): View
    {
        $libro = new Libro();

        return view('libro.create', compact('libro'));
    }

    public function store(LibroRequest $request): RedirectResponse
    {
        Libro::create($request->validated());

        return Redirect::route('libros.index')
            ->with('success', 'Libro created successfully.');
    }

    public function show($id): View
    {
        $libro = Libro::find($id);

        return view('libro.show', compact('libro'));
    }

    public function edit($id): View
    {
        $libro = Libro::find($id);

        return view('libro.edit', compact('libro'));
    }

    public function update(LibroRequest $request, Libro $libro): RedirectResponse
    {
        $libro->update($request->validated());

        return Redirect::route('libros.index')
            ->with('success', 'Libro updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Libro::find($id)->delete();
        return Redirect::route('libros.index')
            ->with('success', 'Libro deleted successfully');
    }
}
