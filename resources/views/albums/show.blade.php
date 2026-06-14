<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle del Álbum') }}: {{ $album->title }}
        </h2>
    </x-slot>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-4">
                    <a href="{{ url('/albums') }}" class="btn btn-outline-secondary btn-sm fw-bold">
                        ← Volver a Mis Álbumes
                    </a>
                </div>

                <div class="bg-light p-4 rounded mb-4 border">
                    <h2 class="h3 font-weight-bold text-dark">{{ $album->title }}</h2>
                    <p class="lead text-muted mb-0 small">
                        {{ $album->description ?? 'Sin descripción disponible para este álbum.' }}
                    </p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success fw-bold mb-4">🎉 {{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger fw-bold mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>⚠️ {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card mb-5 bg-light border p-4 shadow-sm">
                    <h5 class="fw-bold text-dark text-uppercase mb-3 h6" style="letter-spacing: 0.5px;">📷 Añadir Nueva Foto</h5>
                    
                    <form action="/photos" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="album_id" value="{{ $album->id }}">

                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label small fw-bold">Selecciona Archivo *</label>
                                <input type="file" name="image" class="form-control form-control-sm" accept="image/*" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-bold">Título de la Foto (Opcional)</label>
                                <input type="text" name="title" class="form-control form-control-sm" placeholder="Ej. Vacaciones en la playa">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-sm fw-bold w-100 py-2">
                                    ⬆️ SUBIR FOTO
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <h4 class="mb-3 text-secondary h5">Fotos en este Álbum</h4>

                @if($album->photos->isEmpty())
                    <div class="alert alert-info py-4 text-center fst-italic">
                        Este álbum no contiene fotos guardadas en este momento. ¡Sube la primera usando el formulario de arriba!
                    </div>
                @endif

                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                    @foreach($album->photos as $photo)
                        <div class="col">
                            <div class="card h-100 shadow-sm border">
                                <img src="{{ asset('storage/' . $photo->path) }}" class="card-img-top" alt="Foto" style="height: 180px; object-fit: cover;">
                                
                                <div class="card-body p-2 d-flex flex-column justify-content-between">
                                    <p class="card-text text-truncate small mb-2 font-weight-bold text-dark">
                                        {{ $photo->title ?? 'Sin título' }}
                                    </p>
                                    
                                    <form action="/photos/{{ $photo->id }}" method="POST" onsubmit="return confirm('¿Seguro que quieres borrar esta foto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 text-danger small text-decoration-none fw-bold" style="font-size: 11px;">
                                            [ Eliminar Foto ]
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</x-app-layout>