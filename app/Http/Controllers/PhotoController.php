<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validamos que el archivo sea una imagen real
        $request->validate([
            'album_id' => 'required|exists:albums,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // Máx 5MB
            'title' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            // 2. Guarda el archivo físico en storage/app/public/photos
            $path = $request->file('image')->store('photos', 'public');

            // 3. Guarda la referencia en la base de datos MySQL
            $photo = new Photo();
            $photo->album_id = $request->album_id;
            $photo->title = $request->title;
            $photo->path = $path; // 🚨 CORREGIDO: "path" en vez de "url"
            $photo->save();

            return redirect('/albums/' . $request->album_id)->with('success', '¡Foto subida correctamente!');
        }

        return redirect()->back()->withErrors(['error' => 'No se pudo subir la imagen.']);
    }

    public function destroy($id)
    {
        $photo = Photo::findOrFail($id);
        // Borra el archivo físico real del disco duro usando la columna path
        Storage::disk('public')->delete($photo->path);
        // Borra la fila de MySQL
        $photo->delete();

        return redirect()->back()->with('success', 'Foto eliminada.');
    }
}