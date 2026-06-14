<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlbumApiController extends Controller
{
    public function index()
    {
        $albums = Album::where('user_id', Auth::id())->with('photos')->get();
        return response()->json(['success' => true, 'data' => $albums], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $album = Album::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => Auth::id(),
        ]);

        return response()->json(['success' => true, 'message' => 'Álbum creado con éxito', 'data' => $album], 201);
    }

    public function show($id)
    {
        $album = Album::where('user_id', Auth::id())->with('photos')->find($id);
        if (!$album) {
            return response()->json(['success' => false, 'message' => 'Álbum no encontrado'], 404);
        }
        return response()->json(['success' => true, 'data' => $album], 200);
    }

    public function destroy($id)
    {
        $album = Album::where('user_id', Auth::id())->find($id);
        if (!$album) {
            return response()->json(['success' => false, 'message' => 'Álbum no encontrado'], 404);
        }
        $album->delete();
        return response()->json(['success' => true, 'message' => 'Álbum eliminado correctamente'], 200);
    }
}