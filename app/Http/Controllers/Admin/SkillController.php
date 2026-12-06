<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SkillController extends Controller
{
    /**
     * Daftar semua skill.
     */
    public function index()
    {
        return view('admin.skills.index', [
            'skills' => Skill::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    /**
     * Form tambah skill.
     */
    public function create()
    {
        return view('admin.skills.create', [
            'categories' => Skill::CATEGORIES,
        ]);
    }

    /**
     * Simpan skill baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules($request));

        // Urutan kosong: taruh di paling akhir
        $data['sort_order'] = $data['sort_order'] ?? ((int) Skill::max('sort_order') + 1);

        Skill::create($data);

        return redirect()
            ->route('admin.skills.index')
            ->with('status', 'Skill "' . $data['name'] . '" berhasil ditambahkan.');
    }

    /**
     * Form edit skill.
     */
    public function edit(Skill $skill)
    {
        return view('admin.skills.edit', [
            'skill' => $skill,
            'categories' => Skill::CATEGORIES,
        ]);
    }

    /**
     * Simpan perubahan skill.
     */
    public function update(Request $request, Skill $skill): RedirectResponse
    {
        $data = $request->validate($this->rules($request, $skill));

        // Urutan kosong: pertahankan urutan saat ini
        $data['sort_order'] = $data['sort_order'] ?? $skill->sort_order;

        $skill->update($data);

        return redirect()
            ->route('admin.skills.index')
            ->with('status', 'Skill "' . $skill->name . '" berhasil diperbarui.');
    }

    /**
     * Hapus skill.
     */
    public function destroy(Skill $skill): RedirectResponse
    {
        $name = $skill->name;

        $skill->delete();

        return redirect()
            ->route('admin.skills.index')
            ->with('status', 'Skill "' . $name . '" berhasil dihapus.');
    }

    /**
     * Aturan validasi, dipakai saat tambah dan edit.
     */
    private function rules(Request $request, ?Skill $skill = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('skills', 'name')
                    ->where(fn ($query) => $query->where('category', $request->input('category')))
                    ->ignore($skill?->id),
            ],
            'category' => ['required', Rule::in(Skill::CATEGORIES)],
            'level' => ['required', 'integer', 'between:0,100'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }
}