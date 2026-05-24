<?php

namespace App\Http\Controllers;

use App\Models\Meme;
use App\Models\Etiqueta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MemeController extends Controller
{
    use AuthorizesRequests;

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

        return redirect()->route('memes.index')->with('success', 'Ya se subió el meme.');
    }

    public function show(Meme $meme)
    {
        $meme->load('etiquetas', 'user');

        return view('memes.show', compact('meme'));
    }

    public function edit(Meme $meme)
    {
        $this->authorize('update', $meme);

        $etiquetas = Etiqueta::all();

        return view('memes.edit', compact('meme', 'etiquetas'));
    }

    public function update(Request $request, Meme $meme)
    {
        $this->authorize('update', $meme);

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

        return redirect()->route('memes.index')->with('success', 'Ya se actualizó el meme.');
    }

    public function destroy(Meme $meme)
    {
        $this->authorize('delete', $meme);

        Storage::disk('public')->delete($meme->archivo);

        $meme->delete();

        return redirect()->route('memes.index')->with('success', 'Ya se eliminó el meme.');
    }
}