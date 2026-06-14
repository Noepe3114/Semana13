<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mis Álbumes') }}
        </h2>
    </x-slot>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if(session('success'))
                    <div class="alert alert-success mb-4 fw-bold">
                        🎉 {{ session('success') }}
                    </div>
                @endif

                <div class="card mb-4 bg-light p-4 border shadow-sm">
                    <h4 class="mb-3 fw-bold text-dark text-uppercase" style="letter-spacing: 1px;">
                        ➕ Crear Nuevo Álbum
                    </h4>
                    
                    <form action="/albums" method="POST">
                        @csrf 
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Título del Álbum *</label>
                            <input type="text" name="title" class="form-control" placeholder="Escribe el nombre del álbum aquí..." required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Escribe una descripción (opcional)..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg fw-bold w-100 shadow-sm">
                            🚀 ENVIAR Y GUARDAR
                        </button>
                    </form>
                </div>

                <hr class="my-5">

                <h4 class="mb-4 fw-bold text-dark">Tus Álbumes en la Base de Datos</h4>
                
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    @forelse($albums as $album)
                        <div class="col">
                            <div class="card h-100 shadow-sm border">
                                <div class="card-body d-flex flex-column justify-content-between">
                                    <div>
                                        <h5 class="card-title text-dark fw-bold mb-1">{{ $album->title }}</h5>
                                        <p class="text-muted small mb-2">
                                            🖼️ {{ $album->photos_count ?? 0 }} foto(s)
                                        </p>
                                        <p class="card-text text-muted small">
                                            {{ $album->description ?? 'Sin descripción' }}
                                        </p>
                                    </div>
                                    
                                    <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                                        <a href="/albums/{{ $album->id }}" class="btn btn-primary btn-sm fw-bold">
                                            👀 Ver Álbum
                                        </a>
                                        
                                        <form action="/albums/{{ $album->id }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que quieres eliminar este álbum?')">
                                            @csrf 
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-muted fst-italic text-center py-4">No se encontraron registros en la tabla.</p>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>