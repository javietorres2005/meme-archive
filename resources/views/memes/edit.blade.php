<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Meme
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

                @if ($errors->any())
                    <div style="background: #fee2e2; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('memes.update', $meme) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom: 15px;">
                        <label>Título del meme:</label>
                        <input type="text" name="titulo" value="{{ old('titulo', $meme->titulo) }}"
                               style="width: 100%; border: 1px solid #ccc; border-radius: 8px; padding: 10px;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label>Imagen actual:</label>
                        <br>
                        <img src="{{ asset('storage/' . $meme->archivo) }}"
                             style="width: 250px; border-radius: 8px; margin-top: 10px;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label>Cambiar imagen:</label>
                        <input type="file" name="archivo"
                               style="width: 100%; border: 1px solid #ccc; border-radius: 8px; padding: 10px;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label>Etiquetas:</label>

                        <div style="margin-top: 10px;">
                            @foreach($etiquetas as $etiqueta)
                                <label style="display: inline-block; margin-right: 15px; margin-bottom: 10px;">
                                    <input type="checkbox"
                                           name="etiquetas[]"
                                           value="{{ $etiqueta->id }}"
                                           @if($meme->etiquetas->contains($etiqueta->id)) checked @endif>
                                    {{ $etiqueta->descripcion }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit"
                            style="background: #f59e0b; color: white; padding: 10px 15px; border-radius: 8px; border: none;">
                        Actualizar meme
                    </button>

                    <a href="{{ route('memes.index') }}"
                       style="margin-left: 10px; color: #374151;">
                        Cancelar
                    </a>
                </form>

            </div>

        </div>
    </div>
</x-app-layout>