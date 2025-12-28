<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Wisata;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // GET: Tampilkan daftar favorit user
    public function index()
    {
        $user = Auth::user();
        $favorites = Favorite::with('wisata')->where('user_id', $user->id)->get();

        return response()->json([
            'success' => true,
            'data' => $favorites->map(function ($fav) {
                return $fav->wisata;
            })
        ]);
    }

    // POST: Tambah wisata ke favorit
    public function store(Request $request)
    {
        $request->validate([
            'wisata_id' => 'required|exists:wisatas,id',
        ]);

        $user = Auth::user();

        // Cek apakah sudah difavoritkan
        $existing = Favorite::where('user_id', $user->id)
                            ->where('wisata_id', $request->wisata_id)
                            ->first();

        if ($existing) {
            return response()->json(['message' => 'Sudah ada di favorit'], 409);
        }

        $favorite = Favorite::create([
            'user_id' => $user->id,
            'wisata_id' => $request->wisata_id,
        ]);

        return response()->json(['message' => 'Berhasil ditambahkan ke favorit'], 201);
    }

    // DELETE: Hapus dari favorit
    public function destroy($wisataId)
    {
        $user = Auth::user();
        $favorite = Favorite::where('user_id', $user->id)
                            ->where('wisata_id', $wisataId)
                            ->first();

        if (!$favorite) {
            return response()->json(['message' => 'Favorit tidak ditemukan'], 404);
        }

        $favorite->delete();

        return response()->json(['message' => 'Dihapus dari favorit']);
    }
}
