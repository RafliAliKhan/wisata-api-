<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wisata;
use Illuminate\Support\Facades\Storage;

class WisataController extends Controller
{
    // ✅ 1. Ambil semua data wisata
    public function index()
    {
        $wisata = Wisata::all();

        foreach ($wisata as $w) {
            if (!str_starts_with($w->image_url, 'http')) {
                $w->image_url = url('storage/' . $w->image_url);
            }
        }

        return response()->json([
            'message' => 'Data wisata berhasil diambil',
            'data' => $wisata
        ]);
    }

    // ✅ 2. Tambah data wisata baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'location' => 'required|string',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('image')->store('images', 'public');

        $wisata = Wisata::create([
            'name' => $validated['name'],
            'location' => $validated['location'],
            'description' => $validated['description'],
            'image_url' => $path,
        ]);

        $wisata->image_url = url('storage/' . $wisata->image_url);

        return response()->json([
            'message' => 'Wisata berhasil ditambahkan',
            'data' => $wisata
        ], 201);
    }

    // ✅ 3. Tampilkan wisata berdasarkan ID
    public function show($id)
    {
        $wisata = Wisata::find($id);

        if (!$wisata) {
            return response()->json([
                'message' => 'Data wisata tidak ditemukan'
            ], 404);
        }

        $wisata->image_url = url('storage/' . $wisata->image_url);

        return response()->json([
            'message' => 'Data wisata berhasil ditemukan',
            'data' => $wisata
        ]);
    }

    // ✅ 4. Update wisata (PERBAIKAN PENUH)
public function update(Request $request, $id)
{
    \Log::info('== Update Wisata ==');
    \Log::info('Request all:', $request->all());
    \Log::info('Has image file: ' . ($request->hasFile('image') ? 'YES' : 'NO'));

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'location' => 'required|string',
        'description' => 'required|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $wisata = Wisata::find($id);

    if (!$wisata) {
        return response()->json(['message' => 'Data wisata tidak ditemukan'], 404);
    }

    $wisata->update([
        'name' => $validated['name'],
        'location' => $validated['location'],
        'description' => $validated['description'],
    ]);

    if ($request->hasFile('image')) {
        if ($wisata->image_url && Storage::disk('public')->exists($wisata->image_url)) {
            Storage::disk('public')->delete($wisata->image_url);
        }

        $path = $request->file('image')->store('images', 'public');
        $wisata->image_url = $path;
        $wisata->save();
        \Log::info('✅ Gambar berhasil diubah: ' . $path);
    }

    $wisata->image_url = url('storage/' . $wisata->image_url);

    return response()->json([
        'message' => 'Wisata berhasil diupdate',
        'data' => $wisata
    ]);
}

    // ✅ 5. Hapus wisata dan gambar
    public function destroy($id)
    {
        $wisata = Wisata::find($id);

        if (!$wisata) {
            return response()->json(['message' => 'Wisata tidak ditemukan'], 404);
        }

        if ($wisata->image_url && Storage::disk('public')->exists($wisata->image_url)) {
            Storage::disk('public')->delete($wisata->image_url);
        }

        $wisata->delete();

        return response()->json(['message' => 'Wisata berhasil dihapus']);
    }
}
