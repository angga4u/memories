<?php

namespace App\Http\Controllers;

use App\Models\Confession;
use Illuminate\Http\Request;

class ConfessionController extends Controller
{
    // Halaman form confession
    public function index()
    {
        return view('pages.confes');
    }

    // Simpan confession baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'nullable|string|max:255',
            'pesan' => 'required|string|max:1000',
        ]);

        Confession::create($validated);

        return redirect()->route('confes.index')
            ->with('success', '💌 Pesanmu berhasil terkirim! 감사합니다~');
    }

    // Lihat semua confession
    public function list()
    {
        $confessions = Confession::latest()->get();
        return view('pages.confes-list', compact('confessions'));
    }

    // Hapus confession
    public function destroy($id)
    {
        $confession = Confession::findOrFail($id);
        $confession->delete();

        return redirect()->route('confes.list')
            ->with('success', '🗑️ Pesan berhasil dihapus');
    }
}
