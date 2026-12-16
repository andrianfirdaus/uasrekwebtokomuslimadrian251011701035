<?php

namespace App\Http\Controllers;

use App\Models\Fashion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FashionController extends Controller
{
    public function index()
    {
        $fashions = Fashion::latest()->get();
        return view('backend.fashion.index', compact('fashions'));
    }

    public function create()
    {
        // Generate saran ID otomatis
        $last = Fashion::orderBy('id_fashion', 'desc')->first();
        $nextNumber = 1;
        if ($last && preg_match('/(\d+)$/', $last->id_fashion, $matches)) {
            $nextNumber = (int)$matches[1] + 1;
        }
        $suggestedId = 'FSH-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return view('backend.fashion.create', compact('suggestedId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_fashion' => 'required|string|max:20|unique:fashions,id_fashion',
            'gambar'     => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'nama_item'  => 'required|string|max:150',
            'ukuran'     => 'required|string|max:50',
            'warna'      => 'required|string|max:50',
            'brand'      => 'required|string|max:100',
        ], [
            'id_fashion.required' => 'ID Fashion wajib diisi.',
            'id_fashion.unique'   => 'ID Fashion sudah terdaftar, gunakan ID lain.',
            'gambar.required'     => 'Gambar item fashion wajib diunggah.',
            'gambar.image'        => 'File harus berupa gambar.',
            'gambar.mimes'        => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'gambar.max'          => 'Ukuran gambar maksimal 2MB.',
            'nama_item.required'  => 'Nama Item wajib diisi.',
            'ukuran.required'     => 'Ukuran wajib diisi.',
            'warna.required'      => 'Warna wajib diisi.',
            'brand.required'      => 'Brand wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('fashions', 'public');
            $validated['gambar'] = $path;
        }

        Fashion::create($validated);

        return redirect()->route('fashion.index')
            ->with('success', 'Data Koleksi Fashion berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $fashion = Fashion::findOrFail($id);
        return view('backend.fashion.show', compact('fashion'));
    }

    public function edit(string $id)
    {
        $fashion = Fashion::findOrFail($id);
        return view('backend.fashion.edit', compact('fashion'));
    }

    public function update(Request $request, string $id)
    {
        $fashion = Fashion::findOrFail($id);

        $validated = $request->validate([
            'id_fashion' => 'required|string|max:20|unique:fashions,id_fashion,' . $fashion->id_fashion . ',id_fashion',
            'gambar'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'nama_item'  => 'required|string|max:150',
            'ukuran'     => 'required|string|max:50',
            'warna'      => 'required|string|max:50',
            'brand'      => 'required|string|max:100',
        ], [
            'id_fashion.required' => 'ID Fashion wajib diisi.',
            'id_fashion.unique'   => 'ID Fashion sudah digunakan item lain.',
            'gambar.image'        => 'File harus berupa gambar.',
            'gambar.mimes'        => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'gambar.max'          => 'Ukuran gambar maksimal 2MB.',
            'nama_item.required'  => 'Nama Item wajib diisi.',
            'ukuran.required'     => 'Ukuran wajib diisi.',
            'warna.required'      => 'Warna wajib diisi.',
            'brand.required'      => 'Brand wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($fashion->gambar && !str_starts_with($fashion->gambar, 'dummy/') && Storage::disk('public')->exists($fashion->gambar)) {
                Storage::disk('public')->delete($fashion->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('fashions', 'public');
        } else {
            unset($validated['gambar']);
        }

        $fashion->update($validated);

        return redirect()->route('fashion.index')
            ->with('success', 'Data Koleksi Fashion berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $fashion = Fashion::findOrFail($id);

        if ($fashion->gambar && !str_starts_with($fashion->gambar, 'dummy/') && Storage::disk('public')->exists($fashion->gambar)) {
            Storage::disk('public')->delete($fashion->gambar);
        }

        $fashion->delete();

        return redirect()->route('fashion.index')
            ->with('success', 'Data Koleksi Fashion berhasil dihapus!');
    }

    public function exportPdf()
    {
        $fashions = Fashion::orderBy('id_fashion', 'asc')->get();
        $pdf = Pdf::loadView('backend.fashion.pdf', compact('fashions'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-koleksi-fashion.pdf');
    }
}
