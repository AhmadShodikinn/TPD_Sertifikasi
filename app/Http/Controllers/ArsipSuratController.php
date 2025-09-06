<?php

namespace App\Http\Controllers;

use App\Models\ArsipSurat;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipSuratController extends Controller
{
    public function index(Request $request)
    {
        $query = ArsipSurat::with('kategori');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', '%' . $search . '%')
                ->orWhere('judul', 'like', '%' . $search . '%')
                ->orWhereHas('kategori', function ($qKategori) use ($search) {
                    $qKategori->where('nama_kategori', 'like', '%' . $search . '%');
                });
            });
        }

        $arsipSurats = $query->orderBy('waktu_unggah', 'desc')->paginate(10)->appends(['search' => $request->search]);

        return view('dashboard.home', compact('arsipSurats'));
    }


    public function create()
    {
        $categories = Category::all();
        return view('letters.upload', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'kategori_id' => 'required|exists:categories,id',
            'judul' => 'required|string|max:255',
            'file_path' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'waktu_unggah' => now(),
        ]);

        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $path = $file->store('arsip_files', 'public');
            $validated['file_path'] = $path;
        }

        ArsipSurat::create($validated);

        return redirect()->route('arsip.index')->with('success', 'Arsip surat berhasil ditambahkan.');
    }

    public function show(ArsipSurat $arsip)
    {
        return view('letters.read', compact('arsip'));
    }

    public function edit(ArsipSurat $arsip)
    {
        $categories = Category::all();
        return view('letters.update', compact('arsip', 'categories'));
    }

    public function update(Request $request, ArsipSurat $arsip)
    {
        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'kategori_id' => 'required|exists:categories,id',
            'judul' => 'required|string|max:255',
            'file_path' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'waktu_unggah' => now(),
        ]);

        if ($request->hasFile('file_path')) {
            if ($arsip->file_path && Storage::disk('public')->exists($arsip->file_path)) {
                Storage::disk('public')->delete($arsip->file_path);
            }

            $file = $request->file('file_path');
            $path = $file->store('arsip_files', 'public');
            $validated['file_path'] = $path;
        } else {
            unset($validated['file_path']);
        }

        $arsip->update($validated);

        return redirect()->route('arsip.index')->with('success', 'Arsip surat berhasil diperbarui.');
    }

    public function destroy(ArsipSurat $arsip)
    {
        if ($arsip->file_path && Storage::disk('public')->exists($arsip->file_path)) {
            Storage::disk('public')->delete($arsip->file_path);
        }

        $arsip->delete();

        return redirect()->route('arsip.index')->with('success', 'Arsip surat berhasil dihapus.');
    }
}


