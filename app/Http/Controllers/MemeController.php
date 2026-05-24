<?php

namespace App\Http\Controllers;

use App\Models\Meme;
use App\Models\Etiqueta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MemeController extends Controller
{
    public function index()
    {
        $memes = Meme::with('etiquetas', 'user')->latest()->get();

        return view('memes.index', compact('memes'));
    }

    public function create()
    {
        $etiquetas = Etiqueta::all();

        return view('memes.create', compact('etiquetas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'archivo' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'etiquetas' => 'required|array',
        ]);

        $ruta = $request->file('archivo')->store('memes', 'public');

        $meme = Meme::create([
            'titulo' => $request->titulo,
            'archivo' => $ruta,
            'user_id' => Auth::id(),
        ]);

        $meme->etiquetas()->attach($request->etiquetas);

        return redirect()->route('memes.index')->with('success', 'Meme subido correctamente.');
    }

    public function show(Meme $meme)
    {
        $meme->load('etiquetas', 'user');

        return view('memes.show', compact('meme'));
    }

    public function edit(Meme $meme)
    {
        if (Auth::id() !== $meme->user_id) {
            abort(403);
        }

        $etiquetas = Etiqueta::all();

        return view('memes.edit', compact('meme', 'etiquetas'));
    }

    public function update(Request $request, Meme $meme)
    {
        if (Auth::id() !== $meme->user_id) {
            abort(403);
        }

        $request->validate([
            'titulo' => 'required|string|max:255',
            'archivo' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'etiquetas' => 'required|array',
        ]);

        if ($request->hasFile('archivo')) {
            Storage::disk('public')->delete($meme->archivo);
            $ruta = $request->file('archivo')->store('memes', 'public');
            $meme->archivo = $ruta;
        }

        $meme->titulo = $request->titulo;
        $meme->save();

        $meme->etiquetas()->sync($request->etiquetas);

        return redirect()->route('memes.index')->with('success', 'Meme actualizado correctamente.');
    }

    public function destroy(Meme $meme)
    {
        if (Auth::id() !== $meme->user_id) {
            abort(403);
        }

        Storage::disk('public')->delete($meme->archivo);

        $meme->delete();

        return redirect()->route('memes.index')->with('success', 'Meme eliminado correctamente.');
    }
}