<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalle del meme
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div style="background: white; padding: 20px; border-radius: 10px;">

                <h1 style="font-size: 25px; font-weight: bold;">
                    {{ $meme->titulo }}
                </h1>

                <p style="margin-top: 10px;">
                    Subido por: {{ $meme->user->name ?? 'Usuario' }}
                </p>

                <img src="{{ asset('storage/' . $meme->archivo) }}"
                     style="width: 400px; max-width: 100%; margin-top: 20px; border-radius: 8px;">

                <h3 style="margin-top: 20px; font-weight: bold;">
                    Etiquetas:
                </h3>

                @foreach($meme->etiquetas as $etiqueta)
                    <span style="background: #e5e7eb; padding: 5px 8px; border-radius: 5px; display: inline-block; margin: 3px;">
                        {{ $etiqueta->descripcion }}
                    </span>
                @endforeach

                <br><br>

                <a href="{{ route('memes.index') }}">
                    Volver
                </a>

            </div>

        </div>
    </div>
</x-app-layout>