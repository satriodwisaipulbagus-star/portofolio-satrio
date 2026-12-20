<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * PortfolioController
 *
 * Menyajikan data portofolio publik melalui endpoint RESTful GET.
 * Semua method mengembalikan JsonResponse dengan "amplop" yang konsisten:
 * status, message, dan data.
 *
 * Catatan: nama field di JSON (name, title, avatar_url, repo_url, icon_class)
 * sengaja dibuat berbeda dari nama kolom database. Kontrak API dipisahkan
 * dari struktur tabel, sehingga skema database bisa berubah tanpa
 * merusak frontend.
 */
class PortfolioController extends Controller
{
    /**
     * GET /api/portfolio/profile
     * Mengembalikan data profil utama pemilik portofolio.
     */
    public function profile(): JsonResponse
    {
        $profile = Profile::first();

        if (! $profile) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data profil belum dikonfigurasi.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data profil berhasil diambil.',
            'data'    => [
                'id'            => $profile->id,
                'name'          => $profile->full_name,
                'title'         => $profile->headline,
                'email'         => $profile->email,
                'phone'         => $profile->phone,
                'location'      => $profile->location,
                'bio'           => $profile->bio,
                'avatar_url'    => $profile->photo_url,
                'cv_url'        => $profile->cv_url,
                'github_url'    => $profile->github_url,
                'linkedin_url'  => $profile->linkedin_url,
                'instagram_url' => $profile->instagram_url,
            ],
        ]);
    }

    /**
     * GET /api/portfolio/skills
     * Mengembalikan semua skill, diurutkan berdasarkan kategori lalu nama.
     */
    public function skills(): JsonResponse
    {
        // Tidak ada relasi yang dimuat di sini, jadi tidak perlu eager loading.
        $skills = Skill::orderBy('category')->orderBy('name')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data skill berhasil diambil.',
            'total'   => $skills->count(),
            'data'    => $skills->map(fn ($skill) => [
                'id'         => $skill->id,
                'name'       => $skill->name,
                'category'   => $skill->category,
                'level'      => $skill->level,
                'icon_class' => $skill->icon,
            ]),
        ]);
    }

    /**
     * GET /api/portfolio/projects
     * Mengembalikan daftar proyek beserta skill yang dipakai (Eager Loading).
     *
     * Query parameter (semuanya opsional):
     *   ?featured=true     hanya proyek unggulan
     *   ?search=laravel    cari di judul, ringkasan, dan deskripsi
     *   ?sort=latest|oldest|title
     *   ?page=1&per_page=6 paginasi (maksimal 20 per halaman)
     */
    public function projects(Request $request): JsonResponse
    {
        // with('skills') mencegah N+1 Query Problem: hanya 2 query SQL,
        // berapa pun jumlah proyeknya.
        $query = Project::with('skills');

        if ($request->has('featured')) {
            $query->where(
                'is_featured',
                filter_var($request->query('featured'), FILTER_VALIDATE_BOOLEAN)
            );
        }

        if ($request->filled('search')) {
            $keyword = $request->query('search');
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'LIKE', "%{$keyword}%")
                    ->orWhere('summary', 'LIKE', "%{$keyword}%")
                    ->orWhere('description', 'LIKE', "%{$keyword}%");
            });
        }

        match ($request->query('sort', 'latest')) {
            'oldest' => $query->orderBy('created_at', 'asc'),
            'title'  => $query->orderBy('title', 'asc'),
            default  => $query->orderBy('created_at', 'desc'),
        };

        $perPage  = max(1, min((int) $request->query('per_page', 6), 20));
        $projects = $query->paginate($perPage);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data proyek berhasil diambil.',
            'total'   => $projects->total(),
            'meta'    => [
                'current_page' => $projects->currentPage(),
                'last_page'    => $projects->lastPage(),
                'per_page'     => $projects->perPage(),
                'total'        => $projects->total(),
            ],
            'data'    => $projects->getCollection()->map(
                fn ($project) => $this->formatProject($project)
            ),
        ]);
    }

    /**
     * GET /api/portfolio/projects/{slug}
     * Mengembalikan detail satu proyek berdasarkan slug uniknya.
     */
    public function projectDetail(string $slug): JsonResponse
    {
        $project = Project::with('skills')->where('slug', $slug)->first();

        // Slug tidak ditemukan: balas 404 dengan amplop JSON yang sama,
        // bukan 500 dan bukan halaman HTML.
        if (! $project) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Proyek dengan slug tersebut tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail proyek berhasil diambil.',
            'data'    => $this->formatProject($project),
        ]);
    }

    /**
     * GET /api/portfolio/experiences
     * Mengembalikan riwayat pendidikan dan pengalaman.
     * Yang masih berjalan tampil lebih dulu, lalu urut dari yang terbaru.
     */
    public function experiences(): JsonResponse
    {
        $experiences = Experience::orderByDesc('is_current')
            ->orderByDesc('start_date')
            ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data pengalaman berhasil diambil.',
            'total'   => $experiences->count(),
            'data'    => $experiences->map(fn ($exp) => [
                'id'           => $exp->id,
                'title'        => $exp->title,
                'organization' => $exp->organization,
                'type'         => $exp->type,
                'start_date'   => $exp->start_date?->format('Y-m-d'),
                'end_date'     => $exp->end_date?->format('Y-m-d'),
                'is_current'   => $exp->is_current,
                'description'  => $exp->description,
            ]),
        ]);
    }

    /**
     * GET /api/portfolio/certificates
     * Mengembalikan semua sertifikat, dari yang terbaru.
     */
    public function certificates(): JsonResponse
    {
        $certificates = Certificate::orderByDesc('issued_date')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data sertifikat berhasil diambil.',
            'total'   => $certificates->count(),
            'data'    => $certificates->map(fn ($cert) => [
                'id'                   => $cert->id,
                'title'                => $cert->title,
                'issuer'               => $cert->issuer,
                // Dua format sekaligus: mentah untuk sorting, terbaca untuk tampilan
                'issued_date'          => $cert->issued_date?->format('Y-m-d'),
                'issued_date_readable' => $cert->issued_date?->locale('id')->translatedFormat('d F Y'),
                'credential_url'       => $cert->credential_url,
                'description'          => $cert->description,
            ]),
        ]);
    }

    /**
     * POST /api/portfolio/messages
     * Menerima dan menyimpan pesan dari formulir kontak.
     *
     * Method Injection: Laravel menjalankan StoreMessageRequest lebih dulu.
     * Kalau validasi gagal, request berhenti di sana dengan HTTP 422 dan
     * kode di bawah ini tidak pernah dieksekusi.
     */
    public function storeMessage(StoreMessageRequest $request): JsonResponse
    {
        // 1. Ambil hanya field yang lolos validasi. Field lain yang disusupkan
        //    klien (misalnya is_read atau role) dibuang otomatis.
        $validated = $request->validated();

        // 2. Sanitasi tambahan: hapus tag HTML untuk mencegah Stored XSS.
        $clean = [
            'sender_name'  => strip_tags($validated['sender_name']),
            'sender_email' => filter_var($validated['sender_email'], FILTER_SANITIZE_EMAIL),
            'subject'      => strip_tags($validated['subject']),
            'body'         => strip_tags($validated['body']),
        ];

        // 3. Simpan ke database. Kolom is_read otomatis false (default migrasi).
        $message = Message::create($clean);

        // 4. Balas dengan HTTP 201 Created (bukan 200), karena ada resource baru.
        return response()->json([
            'status'  => 'success',
            'message' => 'Pesan Anda berhasil dikirim! Terima kasih telah menghubungi saya.',
            'data'    => [
                'id'           => $message->id,
                'sender_name'  => $message->sender_name,
                'sender_email' => $message->sender_email,
                'subject'      => $message->subject,
                'body'         => $message->body,
                'created_at'   => $message->created_at->locale('id')->isoFormat('D MMMM Y, HH:mm'),
            ],
        ], 201);
    }

    /**
     * Format satu proyek menjadi array JSON.
     * Dipakai bersama oleh projects() dan projectDetail() agar bentuknya sama.
     */
    private function formatProject(Project $project): array
    {
        return [
            'id'            => $project->id,
            'title'         => $project->title,
            'slug'          => $project->slug,
            'summary'       => $project->summary,
            'description'   => $project->description,
            'thumbnail_url' => $project->thumbnail_url,
            'demo_url'      => $project->demo_url,
            'repo_url'      => $project->github_url,
            'is_featured'   => $project->is_featured,
            'skills'        => $project->skills->map(fn ($skill) => [
                'id'       => $skill->id,
                'name'     => $skill->name,
                'category' => $skill->category,
            ]),
        ];
    }
}
