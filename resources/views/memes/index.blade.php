<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Archivo de Memes
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div style="background: #d1fae5; padding: 15px; margin-bottom: 20px; border-radius: 8px;">
                    {{ session('success') }}
                </div>
            @endif

            @auth
                <a href="{{ route('memes.create') }}"
                   style="background: #2563eb; color: white; padding: 10px 15px; border-radius: 8px; text-decoration: none;">
                    Subir nuevo meme
                </a>
            @else
                <p>
                    <a href="{{ route('login') }}">Inicia sesión</a> para subir memes.
                </p>
            @endauth

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; margin-top: 25px;">

                @forelse($memes as $meme)
                    <div style="background: white; padding: 15px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

                        <h3 style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">
                            {{ $meme->titulo }}
                        </h3>

                        <img src="{{ asset('storage/' . $meme->archivo) }}"
                             alt="{{ $meme->titulo }}"
                             style="width: 100%; height: 220px; object-fit: cover; border-radius: 8px;">

                        <p style="margin-top: 10px; font-size: 14px;">
                            Subido por: {{ $meme->user->name ?? 'Usuario' }}
                        </p>

                        <div style="margin-top: 10px;">
                            @foreach($meme->etiquetas as $etiqueta)
                                <span style="background: #e5e7eb; padding: 5px 8px; border-radius: 6px; font-size: 12px; display: inline-block; margin: 2px;">
                                    {{ $etiqueta->descripcion }}
                                </span>
                            @endforeach
                        </div>

                        <div style="margin-top: 15px;">
                            <a href="{{ route('memes.show', $meme) }}"
                               style="color: #2563eb;">
                                Ver detalle
                            </a>
                        </div>

                        @auth
                            @if(auth()->id() === $meme->user_id)
                                <div style="margin-top: 15px; display: flex; gap: 10px;">
                                    <a href="{{ route('memes.edit', $meme) }}"
                                       style="background: #f59e0b; color: white; padding: 8px 10px; border-radius: 6px; text-decoration: none;">
                                        Editar
                                    </a>

                                    <form action="{{ route('memes.destroy', $meme) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que quieres eliminar este meme?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                style="background: #dc2626; color: white; padding: 8px 10px; border-radius: 6px; border: none;">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endauth

                    </div>
                @empty
                    <p>No hay memes cargados todavía.</p>
                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>