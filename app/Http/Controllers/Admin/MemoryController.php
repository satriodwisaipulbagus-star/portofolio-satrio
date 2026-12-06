<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Memory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemoryController extends Controller
{
    /**
     * Daftar semua foto kenangan.
     */
    public function index()
    {
        return view('admin.memories.index', [
            'memories' => Memory::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.memories.create');
    }

    /**
     * Simpan foto baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(true));

        $data['sort_order'] = $data['sort_order'] ?? ((int) Memory::max('sort_order') + 1);

        // Nama file dibuat acak oleh Laravel, bukan dari nama file pengguna
        $path = $request->file('image')->store('memories', 'public');
        $data['image'] = $path;

        try {
            Memory::create($data);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);

            throw $e;
        }

        return redirect()
            ->route('admin.memories.index')
            ->with('status', 'Foto kenangan berhasil ditambahkan.');
    }

    public function edit(Memory $memory)
    {
        return view('admin.memories.edit', ['memory' => $memory]);
    }

    /**
     * Simpan perubahan (foto boleh tidak diganti).
     */
    public function update(Request $request, Memory $memory): RedirectResponse
    {
        $data = $request->validate($this->rules(false));

        $data['sort_order'] = $data['sort_order'] ?? $memory->sort_order;

        $oldImage = $memory->image;
        $newPath = null;

        if ($request->hasFile('image')) {
            $newPath = $request->file('image')->store('memories', 'public');
            $data['image'] = $newPath;
        } else {
            unset($data['image']);
        }

        try {
            $memory->update($data);
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }

            throw $e;
        }

        if ($newPath) {
            $this->deleteStoredImage($oldImage);
        }

        return redirect()
            ->route('admin.memories.index')
            ->with('status', 'Foto kenangan berhasil diperbarui.');
    }

    /**
     * Hapus foto beserta file unggahannya.
     */
    public function destroy(Memory $memory): RedirectResponse
    {
        $image = $memory->image;

        $memory->delete();
        $this->deleteStoredImage($image);

        return redirect()
            ->route('admin.memories.index')
            ->with('status', 'Foto kenangan berhasil dihapus.');
    }

    private function rules(bool $imageRequired): array
    {
        return [
            'caption' => ['nullable', 'string', 'max:60'],
            'image' => [
                $imageRequired ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
                'dimensions:max_width=6000,max_height=6000',
            ],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * Hapus file unggahan dari storage. Foto bawaan di public/images sengaja dilewati.
     */
    private function deleteStoredImage(?string $path): void
    {
        if (blank($path) || ! str_starts_with($path, 'memories/')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
