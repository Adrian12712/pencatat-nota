<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NoteController extends Controller
{
    /**
     * Dashboard
     */
    public function dashboard()
    {
        $notes = Note::where('user_id', Auth::id())
            ->latest()
            ->take(5)
            ->get();

        $totalPengeluaran = Note::where('user_id', Auth::id())
            ->sum('subtotal');

        $jumlahNota = Note::where('user_id', Auth::id())
            ->count();

        return view('dashboard', compact(
            'notes',
            'totalPengeluaran',
            'jumlahNota'
        ));
    }

    /**
     * Daftar nota
     */
    public function index(Request $request)
    {
        $notes = Note::where('user_id', Auth::id());

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $notes->where(function ($query) use ($search) {
                $query->where('nama_toko', 'like', '%' . $search . '%')
                      ->orWhere('kategori', 'like', '%' . $search . '%')
                      ->orWhere('metode_pembayaran', 'like', '%' . $search . '%');
            });
        }

        // Filter Bulan
        if ($request->filled('bulan')) {
            $notes->whereMonth('tanggal_nota', $request->bulan);
        }

        // Filter Tahun
        if ($request->filled('tahun')) {
            $notes->whereYear('tanggal_nota', $request->tahun);
        }

        $notes = $notes->latest()
                       ->paginate(10)
                       ->withQueryString();

        return view('notes.index', [
            'notes' => $notes
        ]);
    }

    /**
     * Form tambah nota
     */
    public function create()
    {
        return view('notes.create');
    }

    /**
     * Simpan nota
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori'          => 'required',
            'nama_toko'         => 'nullable|string|max:255',
            'subtotal'          => 'required|numeric|min:0',
            'metode_pembayaran' => 'nullable|string',
            'catatan'           => 'nullable|string',
            'tanggal_nota'      => 'required|date',
            'foto'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // Menambahkan webp agar konsisten
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('notes', 'public');
        }

        Note::create([
            'user_id'           => Auth::id(),
            'kategori'          => $request->kategori,
            'nama_toko'         => $request->nama_toko,
            'subtotal'          => $request->subtotal,
            'metode_pembayaran' => $request->metode_pembayaran,
            'catatan'           => $request->catatan,
            'tanggal_nota'      => $request->tanggal_nota,
            'foto'              => $foto,
        ]);

        return redirect()
            ->route('notes.index')
            ->with('success', 'Nota berhasil disimpan.');
    }

    public function show(Note $note)
    {
        //
    }

    public function edit(Note $note)
    {
        if ($note->user_id !== Auth::id()) {
            abort(403);
        }

        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note)
    {
        // Pastikan user hanya bisa mengedit notanya sendiri
        if ($note->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'kategori'          => 'required',
            'nama_toko'         => 'nullable|string|max:255',
            'subtotal'          => 'required|numeric|min:0',
            'metode_pembayaran' => 'nullable|string',
            'catatan'           => 'nullable|string',
            'tanggal_nota'      => 'required|date',
            'foto'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Upload foto baru jika ada
        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($note->foto && Storage::disk('public')->exists($note->foto)) {
                Storage::disk('public')->delete($note->foto);
            }

            // Simpan foto baru
            $note->foto = $request->file('foto')->store('notes', 'public');
        }

        // Update data
        $note->update([
            'kategori'          => $request->kategori,
            'nama_toko'         => $request->nama_toko,
            'subtotal'          => $request->subtotal,
            'metode_pembayaran' => $request->metode_pembayaran,
            'catatan'           => $request->catatan,
            'tanggal_nota'      => $request->tanggal_nota,
            'foto'              => $note->foto,
        ]);

        return redirect()
            ->route('notes.index')
            ->with('success', 'Nota berhasil diperbarui.');
    }

    public function destroy(Note $note)
    {
        // Pastikan user hanya bisa menghapus notanya sendiri
        if ($note->user_id !== Auth::id()) {
            abort(403);
        }

        // Hapus foto dari storage jika ada
        if ($note->foto && Storage::disk('public')->exists($note->foto)) {
            Storage::disk('public')->delete($note->foto);
        }

        // Hapus data dari database
        $note->delete();

        return redirect()
            ->route('notes.index')
            ->with('success', 'Nota berhasil dihapus.');
    }
}