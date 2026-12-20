<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Galeri;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminGaleriController extends Controller
{
    private function guard(Request $request): void
    {
        abort_unless($request->user() && $request->user()->isAdmin(), 403);
    }

    private function rules(bool $gambarWajib): array
    {
        return [
            'judul' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'tanggal' => 'required|date',
            'tampil' => 'required|in:Ya,Tidak',
            'gambar' => ($gambarWajib ? 'required' : 'nullable') . '|file|mimes:jpg,jpeg,png,webp|max:5120',
        ];
    }

    /** Hapus file hanya kalau memang hasil upload CMS (storage/...), bukan gambar lama di folder images. */
    private function hapusFile(?string $raw): void
    {
        if ($raw && str_starts_with($raw, 'storage/')) {
            Storage::disk('public')->delete(substr($raw, strlen('storage/')));
        }
    }

    public function index(Request $request)
    {
        $this->guard($request);

        $q = trim((string) $request->query('q', ''));

        $galeris = Galeri::with('category')
            ->when($q !== '', fn ($query) => $query->where('judul', 'like', "%{$q}%"))
            ->latest('tanggal')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('urutan')->orderBy('nama')->get();

        return view('admin.galeri.index', compact('galeris', 'categories', 'q'));
    }

    public function store(Request $request)
    {
        $this->guard($request);

        $validated = $request->validate($this->rules(true));

        $path = ImageOptimizer::storeAsWebp($request->file('gambar'), 'galeri');
        $validated['gambar'] = 'storage/' . $path;

        Galeri::create($validated);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan!');
    }

    public function update(Request $request, Galeri $galeri)
    {
        $this->guard($request);

        $validated = $request->validate($this->rules(false));

        if ($request->hasFile('gambar')) {
            $this->hapusFile($galeri->getRawOriginal('gambar'));
            $validated['gambar'] = 'storage/' . ImageOptimizer::storeAsWebp($request->file('gambar'), 'galeri');
        } else {
            unset($validated['gambar']);
        }

        $galeri->update($validated);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diperbarui!');
    }

    public function destroy(Request $request, Galeri $galeri)
    {
        $this->guard($request);

        $this->hapusFile($galeri->getRawOriginal('gambar'));
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus!');
    }
}
