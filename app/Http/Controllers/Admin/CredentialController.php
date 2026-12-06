<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Credential;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * CRUD bersama untuk Certificates dan Awards.
 * Turunannya hanya menentukan model dan teks tampilan.
 */
abstract class CredentialController extends Controller
{
    /** @return class-string<Credential> */
    abstract protected function modelClass(): string;

    /** route: awalan nama route; title: judul menu; noun: kata benda (huruf kecil) */
    abstract protected function meta(): array;

    public function index()
    {
        $model = $this->modelClass();

        return view('admin.credentials.index', [
            'items' => $model::orderBy('sort_order')->orderBy('id')->get(),
            'meta' => $this->meta(),
        ]);
    }

    public function create()
    {
        return view('admin.credentials.create', ['meta' => $this->meta()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $model = $this->modelClass();
        $data = $request->validate($this->rules());

        $data['sort_order'] = $data['sort_order'] ?? ((int) $model::max('sort_order') + 1);

        $path = null;
        if ($request->hasFile('image')) {
            // Nama file dibuat acak oleh Laravel, bukan dari nama file pengguna
            $path = $request->file('image')->store('credentials', 'public');
            $data['image'] = $path;
        } else {
            unset($data['image']);
        }

        try {
            $model::create($data);
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route($this->meta()['route'] . '.index')
            ->with('status', ucfirst($this->meta()['noun']) . ' berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $model = $this->modelClass();

        return view('admin.credentials.edit', [
            'item' => $model::findOrFail($id),
            'meta' => $this->meta(),
        ]);
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $model = $this->modelClass();
        $item = $model::findOrFail($id);
        $data = $request->validate($this->rules());

        $data['sort_order'] = $data['sort_order'] ?? $item->sort_order;

        $oldImage = $item->image;
        $newPath = null;

        if ($request->hasFile('image')) {
            $newPath = $request->file('image')->store('credentials', 'public');
            $data['image'] = $newPath;
        } else {
            unset($data['image']);
        }

        try {
            $item->update($data);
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
            ->route($this->meta()['route'] . '.index')
            ->with('status', ucfirst($this->meta()['noun']) . ' berhasil diperbarui.');
    }

    public function destroy($id): RedirectResponse
    {
        $model = $this->modelClass();
        $item = $model::findOrFail($id);
        $image = $item->image;

        $item->delete();
        $this->deleteStoredImage($image);

        return redirect()
            ->route($this->meta()['route'] . '.index')
            ->with('status', ucfirst($this->meta()['noun']) . ' berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'issuer' => ['nullable', 'string', 'max:120'],
            'year' => ['nullable', 'string', 'max:20'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
                'dimensions:max_width=6000,max_height=6000',
            ],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /** Hanya file unggahan (credentials/...) yang dihapus dari storage. */
    private function deleteStoredImage(?string $path): void
    {
        if (blank($path) || ! str_starts_with($path, 'credentials/')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
