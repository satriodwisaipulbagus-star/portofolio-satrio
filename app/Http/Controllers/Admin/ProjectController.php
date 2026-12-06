<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    /**
     * Daftar semua proyek.
     */
    public function index()
    {
        return view('admin.projects.index', [
            'projects' => Project::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    /**
     * Form tambah proyek.
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Simpan proyek baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $data['tech'] = $this->parseTech($data['tech']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = $data['sort_order'] ?? ((int) Project::max('sort_order') + 1);

        unset($data['image'], $data['remove_image']);

        // Nama file dibuat acak oleh Laravel, bukan dari nama file pengguna
        $path = $request->hasFile('image')
            ? $request->file('image')->store('projects', 'public')
            : null;

        $data['image'] = $path;

        try {
            Project::create($data);
        } catch (\Throwable $e) {
            // Jangan tinggalkan file yatim jika penyimpanan database gagal
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Proyek "' . $data['title'] . '" berhasil ditambahkan.');
    }

    /**
     * Form edit proyek.
     */
    public function edit(Project $project)
    {
        return view('admin.projects.edit', [
            'project' => $project,
        ]);
    }

    /**
     * Simpan perubahan proyek.
     */
    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate($this->rules($project));

        $data['tech'] = $this->parseTech($data['tech']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = $data['sort_order'] ?? $project->sort_order;

        unset($data['image'], $data['remove_image']);

        $oldImage = $project->image;
        $newPath = null;

        if ($request->hasFile('image')) {
            // Gambar baru: simpan dulu, hapus yang lama setelah database berhasil diperbarui
            $newPath = $request->file('image')->store('projects', 'public');
            $data['image'] = $newPath;
        } elseif ($request->boolean('remove_image')) {
            $data['image'] = null;
        }

        try {
            $project->update($data);
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }

            throw $e;
        }

        // Kolom image berubah (diganti atau dihapus): bersihkan file lama
        if (array_key_exists('image', $data)) {
            $this->deleteStoredImage($oldImage);
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Proyek "' . $project->title . '" berhasil diperbarui.');
    }

    /**
     * Hapus proyek beserta file gambar unggahannya.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $title = $project->title;
        $image = $project->image;

        $project->delete();
        $this->deleteStoredImage($image);

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Proyek "' . $title . '" berhasil dihapus.');
    }

    /**
     * Aturan validasi, dipakai saat tambah dan edit.
     */
    private function rules(?Project $project = null): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:100',
                Rule::unique('projects', 'title')->ignore($project?->id),
            ],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            'tech' => [
                'bail',
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $items = $this->parseTech($value);

                    if (count($items) < 1 || count($items) > 8) {
                        $fail('Isi 1 sampai 8 teknologi, dipisahkan koma.');
                        return;
                    }

                    foreach ($items as $item) {
                        if (mb_strlen($item) > 30) {
                            $fail('Tiap teknologi maksimal 30 karakter.');
                            return;
                        }
                    }
                },
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=4000,max_height=4000',
            ],
            'remove_image' => ['nullable', 'boolean'],
            'demo_url' => ['nullable', 'url:http,https', 'max:255'],
            'github_url' => ['nullable', 'url:http,https', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * Ubah "PHP, MySQL, php" menjadi ["PHP", "MySQL", "php"] tanpa kosong dan kembar.
     */
    private function parseTech(string $value): array
    {
        $items = array_map('trim', explode(',', $value));
        $items = array_filter($items, fn ($item) => $item !== '');

        // Buang kembaran tanpa membedakan huruf besar dan kecil, pertahankan yang pertama
        $seen = [];
        $unique = [];

        foreach ($items as $item) {
            $key = mb_strtolower($item);

            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;
            $unique[] = $item;
        }

        return $unique;
    }
    /**
     * Hapus file gambar unggahan dari storage.
     * Gambar bawaan di public/images dan nilai kosong sengaja dilewati.
     */
    private function deleteStoredImage(?string $path): void
    {
        if (blank($path) || ! str_starts_with($path, 'projects/')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}