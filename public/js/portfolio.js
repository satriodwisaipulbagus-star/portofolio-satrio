/**
 * PORTFOLIO FETCH ENGINE - Latihan 6 (INT-1)
 *
 * Menyambungkan halaman portofolio (Tailwind, Latihan 3) ke RESTful API Laravel
 * (Latihan 5a dan 5b) lewat Fetch API:
 *   - GET  /api/portfolio/skills        -> kartu keahlian per kategori
 *   - GET  /api/portfolio/projects      -> kartu proyek + pencarian (debounce)
 *   - GET  /api/portfolio/certificates  -> kartu sertifikat
 *   - POST /api/portfolio/messages      -> formulir kontak (validasi 422 inline)
 *   - GET  https://api.github.com/users/{username} -> widget statistik GitHub
 */

// Halaman ini dilayani Laravel dari origin yang sama, jadi cukup path relatif
// (tidak ada masalah CORS).
const API_BASE_URL = '/api/portfolio';
const GITHUB_USERNAME = 'satriodwisaipulbagus-star';

/* ------------------------------------------------------------------ */
/* Helper umum                                                         */
/* ------------------------------------------------------------------ */

// Data dari database dianggap tidak tepercaya: escape sebelum masuk innerHTML.
function esc(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// Hanya izinkan tautan http(s) atau path lokal (cegah "javascript:" dll).
function safeUrl(url) {
    if (!url) return '';
    const value = String(url).trim();
    if (/^https?:\/\//i.test(value) || value.startsWith('/')) return value;
    if (/^[a-z][a-z0-9+.-]*:/i.test(value)) return '';
    return '/' + value; // path relatif seperti "assets/images/project-1.png"
}

async function apiGet(path) {
    const response = await fetch(`${API_BASE_URL}${path}`, {
        headers: { Accept: 'application/json' },
    });
    if (!response.ok) throw new Error(`HTTP Error: ${response.status}`);
    const result = await response.json();
    return result.data || [];
}

function errorBox(message) {
    return `
        <div class="col-span-full rounded-xl border border-red-200 bg-red-50 p-5 text-center text-sm text-red-700">
            <p>${esc(message)}</p>
            <button type="button" data-retry
                class="mt-3 rounded-lg bg-red-600 px-4 py-1.5 text-xs font-bold text-white transition hover:bg-red-700">
                Coba lagi
            </button>
        </div>`;
}

function emptyBox(message, dark = false) {
    const tone = dark
        ? 'border-gray-700 text-gray-400'
        : 'border-gray-300 bg-white text-gray-500';
    return `<div class="col-span-full rounded-xl border border-dashed ${tone} p-8 text-center text-sm font-medium">${esc(message)}</div>`;
}

function attachRetry(container, loader) {
    const btn = container.querySelector('[data-retry]');
    if (btn) btn.addEventListener('click', loader);
}

/* ------------------------------------------------------------------ */
/* Loading skeleton (animate-pulse)                                    */
/* ------------------------------------------------------------------ */

function skeletonSkillCard() {
    return `
        <div class="animate-pulse rounded-2xl border border-gray-800 bg-gray-900 p-6">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-gray-700"></div>
                <div class="h-5 w-24 rounded bg-gray-700"></div>
            </div>
            <div class="mt-6 flex flex-wrap gap-2">
                <div class="h-9 w-24 rounded-xl bg-gray-800"></div>
                <div class="h-9 w-28 rounded-xl bg-gray-800"></div>
                <div class="h-9 w-20 rounded-xl bg-gray-800"></div>
            </div>
        </div>`;
}

function skeletonProjectCard() {
    return `
        <div class="min-w-0">
            <div class="animate-pulse rounded-3xl bg-white p-3 shadow-lg shadow-slate-900/5">
                <div class="aspect-video w-full rounded-2xl bg-gray-200"></div>
                <div class="space-y-3 px-2 pt-5 pb-2">
                    <div class="h-5 w-2/3 rounded bg-gray-200"></div>
                    <div class="h-3 w-full rounded bg-gray-100"></div>
                    <div class="h-3 w-4/5 rounded bg-gray-100"></div>
                    <div class="flex gap-2 pt-2">
                        <div class="h-6 w-16 rounded-full bg-gray-200"></div>
                        <div class="h-6 w-14 rounded-full bg-gray-200"></div>
                    </div>
                </div>
            </div>
        </div>`;
}

function skeletonCertificateCard() {
    return `
        <div class="animate-pulse rounded-2xl border border-gray-200 bg-white p-5">
            <div class="aspect-[3/2] w-full rounded-xl bg-gray-200"></div>
            <div class="mt-4 space-y-3">
                <div class="h-5 w-2/3 rounded bg-gray-200"></div>
                <div class="h-3 w-1/2 rounded bg-gray-100"></div>
                <div class="h-10 w-full rounded-lg bg-gray-200"></div>
            </div>
        </div>`;
}

function renderSkeleton(containerId, count, builder) {
    const container = document.getElementById(containerId);
    if (container) container.innerHTML = Array.from({ length: count }, builder).join('');
}

/* ------------------------------------------------------------------ */
/* 1. SKILLS                                                           */
/* ------------------------------------------------------------------ */

const CATEGORY_ORDER = ['Frontend', 'Backend', 'Database', 'Tools'];

// Ikon kategori (path SVG yang sama dengan versi statis di Latihan 3)
const CATEGORY_ICONS = {
  "Frontend": "<path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z\" />",
  "Backend": "<path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M4 7v10c0 2 3.6 3 8 3s8-1 8-3V7M4 7c0 2 3.6 3 8 3s8-1 8-3M4 7c0-2 3.6-3 8-3s8 1 8 3M4 12c0 2 3.6 3 8 3s8-1 8-3\" />",
  "Database": "<path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M4 7v10c0 2 3.6 3 8 3s8-1 8-3V7M4 7c0 2 3.6 3 8 3s8-1 8-3M4 7c0-2 3.6-3 8-3s8 1 8 3M4 12c0 2 3.6 3 8 3s8-1 8-3\" />",
  "Tools": "<path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z\" /> <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\" />"
};

const SKILL_SYMBOLS = {
    'HTML5': '</>', 'CSS3': '#', 'Tailwind CSS': 'TW', 'JavaScript': 'JS',
    'PHP': 'PHP', 'Laravel': 'LV', 'Python': 'PY', 'MySQL': 'SQL',
    'Git & GitHub': 'Git', 'VS Code': 'VS', 'XAMPP': 'XP', 'Excel': 'XL',
};

const LEVEL_STYLES = {
    Advanced: 'bg-brand-600 text-white',
    Intermediate: 'bg-brand-100 text-brand-700 dark:bg-brand-900/40 dark:text-brand-300',
    Beginner: 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300',
};

function skillSymbol(name) {
    return SKILL_SYMBOLS[name] || String(name).replace(/[^A-Za-z0-9]/g, '').slice(0, 2).toUpperCase();
}

function skillChip(skill) {
    const levelClass = LEVEL_STYLES[skill.level] || LEVEL_STYLES.Intermediate;
    return `
        <li class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-3 py-2 text-sm font-semibold dark:border-gray-700">
            <span class="flex h-7 min-w-7 items-center justify-center rounded-lg bg-brand-100 px-1 text-xs font-black text-brand-700 dark:bg-brand-900/40 dark:text-brand-300" aria-hidden="true">${esc(skillSymbol(skill.name))}</span>${esc(skill.name)}
            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold ${levelClass}">${esc(skill.level || 'Intermediate')}</span>
        </li>`;
}

function skillCategoryCard(category, skills) {
    return `
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-100 text-brand-700 dark:bg-brand-900/40 dark:text-brand-300">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">${CATEGORY_ICONS[category] || ''}</svg>
                </span>
                <h3 class="text-lg font-bold">${esc(category)}</h3>
            </div>
            <ul class="mt-6 flex flex-wrap gap-2">${skills.map(skillChip).join('')}</ul>
        </div>`;
}

async function loadSkills() {
    const container = document.getElementById('skills-container');
    if (!container) return;

    renderSkeleton('skills-container', 4, skeletonSkillCard);

    try {
        const skills = await apiGet('/skills');

        if (skills.length === 0) {
            container.innerHTML = emptyBox('Belum ada keahlian yang ditambahkan ke database.', true);
            return;
        }

        // Kelompokkan per kategori, urutan mengikuti CATEGORY_ORDER
        const grouped = {};
        skills.forEach((skill) => {
            (grouped[skill.category] = grouped[skill.category] || []).push(skill);
        });
        const categories = [
            ...CATEGORY_ORDER.filter((c) => grouped[c]),
            ...Object.keys(grouped).filter((c) => !CATEGORY_ORDER.includes(c)),
        ];

        container.innerHTML = categories
            .map((category) => skillCategoryCard(category, grouped[category]))
            .join('');
    } catch (error) {
        console.error('Gagal memuat skills:', error);
        container.innerHTML = errorBox('Gagal memuat data keahlian dari server. Pastikan server Laravel aktif.');
        attachRetry(container, loadSkills);
    }
}

/* ------------------------------------------------------------------ */
/* 2. PROJECTS + pencarian debounce                                    */
/* ------------------------------------------------------------------ */

let allProjectsData = [];

function projectCard(project, index) {
    const number = String(index + 1).padStart(2, '0');
    const image = safeUrl(project.thumbnail_url);
    const demo = safeUrl(project.demo_url);
    const repo = safeUrl(project.repo_url);
    const skills = Array.isArray(project.skills) ? project.skills : [];

    return `
        <div class="min-w-0">
            <article class="group flex h-full flex-col rounded-3xl bg-white p-3 text-gray-900 shadow-[0_12px_40px_-14px_rgba(15,23,42,0.25)] transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div class="relative flex aspect-video items-center justify-center overflow-hidden rounded-2xl bg-linear-to-br from-brand-500 to-brand-900 text-5xl font-extrabold text-white/90">
                    <span aria-hidden="true">${number}</span>
                    ${image ? `<img src="${esc(image)}" alt="Tampilan ${esc(project.title)}"
                        class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-105"
                        loading="lazy" onerror="this.remove()" />` : ''}
                </div>
                <div class="flex flex-1 flex-col px-2 pt-5 pb-2">
                    <h3 class="text-xl font-extrabold">${esc(project.title)}</h3>
                    <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-gray-600">${esc(project.summary || project.description || 'Deskripsi proyek belum diisi.')}</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        ${skills.map((s) => `<span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">${esc(s.name)}</span>`).join('')}
                    </div>
                    <div class="mt-5 flex gap-3">
                        ${demo ? `<a href="${esc(demo)}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-bold text-white transition hover:bg-brand-700">Live Demo</a>` : ''}
                        ${repo ? `<a href="${esc(repo)}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-bold text-gray-700 transition hover:border-brand-500 hover:text-brand-600">GitHub</a>` : ''}
                    </div>
                </div>
            </article>
        </div>`;
}

function renderProjectCards(projects) {
    const container = document.getElementById('projects-container');
    if (!container) return;

    if (projects.length === 0) {
        container.innerHTML = emptyBox('Tidak ada proyek yang sesuai dengan kriteria pencarian.');
        return;
    }
    container.innerHTML = projects.map(projectCard).join('');
}

async function loadProjects() {
    const container = document.getElementById('projects-container');
    if (!container) return;

    renderSkeleton('projects-container', 3, skeletonProjectCard);

    try {
        // per_page=20 (batas maksimum API) agar semua proyek ikut terambil untuk filter klien
        allProjectsData = await apiGet('/projects?per_page=20');

        if (allProjectsData.length === 0) {
            container.innerHTML = emptyBox('Belum ada proyek yang ditambahkan ke database.');
            return;
        }
        renderProjectCards(filterProjects(searchInput ? searchInput.value : ''));
    } catch (error) {
        console.error('Gagal memuat projects:', error);
        container.innerHTML = errorBox('Gagal memuat daftar proyek dari API.');
        attachRetry(container, loadProjects);
    }
}

function filterProjects(keyword) {
    const q = String(keyword || '').toLowerCase().trim();
    if (!q) return allProjectsData;
    return allProjectsData.filter((project) => {
        const skillNames = (project.skills || []).map((s) => s.name).join(' ');
        const haystack = [project.title, project.summary, project.description, skillNames]
            .join(' ')
            .toLowerCase();
        return haystack.includes(q);
    });
}

// Debounce: tunda eksekusi sampai pengguna berhenti mengetik selama `wait` ms.
function debounce(func, wait = 400) {
    let timeout;
    return function (...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

const searchInput = document.getElementById('search-project');
if (searchInput) {
    searchInput.addEventListener(
        'input',
        debounce((e) => renderProjectCards(filterProjects(e.target.value)), 350)
    );
}

/* ------------------------------------------------------------------ */
/* 3. CERTIFICATES                                                     */
/* ------------------------------------------------------------------ */

function certificateCard(cert) {
    const pdf = safeUrl(cert.credential_url);
    const preview = pdf ? pdf.replace(/\.pdf$/i, '.png') : '';
    const date = cert.issued_date_readable || cert.issued_date || '';

    return `
        <article class="flex h-full flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-4 text-gray-900 shadow-lg shadow-slate-900/5 sm:p-5">
            ${pdf ? `<a href="${esc(pdf)}" target="_blank" rel="noopener noreferrer" aria-label="Buka sertifikat ${esc(cert.title)}"
                class="block overflow-hidden rounded-xl border border-gray-200 bg-gray-50">
                <img src="${esc(preview)}" alt="Pratinjau sertifikat ${esc(cert.title)}" loading="lazy" decoding="async"
                    class="block aspect-[3/2] w-full object-contain" onerror="this.closest('a').remove()" />
            </a>` : ''}
            <div class="flex min-w-0 flex-1 flex-col items-start">
                <h3 class="text-lg font-extrabold">${esc(cert.title)}</h3>
                <p class="mt-1 text-sm text-gray-600">${esc(cert.issuer)}</p>
                ${date ? `<p class="mt-1 text-xs font-medium text-brand-700">Terbit ${esc(date)}</p>` : ''}
                ${pdf ? `<a href="${esc(pdf)}" target="_blank" rel="noopener noreferrer"
                    class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-brand-700">Lihat Sertifikat PDF</a>` : ''}
            </div>
        </article>`;
}

async function loadCertificates() {
    const container = document.getElementById('certificates-container');
    if (!container) return;

    renderSkeleton('certificates-container', 2, skeletonCertificateCard);

    try {
        const certificates = await apiGet('/certificates');

        if (certificates.length === 0) {
            container.innerHTML = emptyBox('Belum ada sertifikat yang ditambahkan ke database.');
            return;
        }
        container.innerHTML = certificates.map(certificateCard).join('');
    } catch (error) {
        console.error('Gagal memuat sertifikat:', error);
        container.innerHTML = errorBox('Gagal memuat data sertifikat.');
        attachRetry(container, loadCertificates);
    }
}

/* ------------------------------------------------------------------ */
/* 4. FORMULIR KONTAK (POST fetch + validasi 422 inline)               */
/* ------------------------------------------------------------------ */

const FORM_FIELDS = ['sender_name', 'sender_email', 'subject', 'body'];

function showToast(type, message) {
    const toast = document.getElementById('toast-notification');
    if (!toast) return;

    const base = 'rounded-xl border p-4 text-sm font-medium';
    toast.className = type === 'success'
        ? `${base} border-emerald-200 bg-emerald-50 text-emerald-700`
        : `${base} border-rose-200 bg-rose-50 text-rose-700`;
    toast.textContent = (type === 'success' ? '✅ Berhasil! ' : '⚠️ Pemberitahuan: ') + message;
}

function setFieldError(field, message) {
    const errorElement = document.getElementById(`error-${field}`);
    const inputElement = document.getElementById(field);
    if (errorElement) {
        errorElement.textContent = message || '';
        errorElement.classList.toggle('hidden', !message);
    }
    if (inputElement) {
        inputElement.classList.toggle('border-red-500', Boolean(message));
        inputElement.setAttribute('aria-invalid', message ? 'true' : 'false');
    }
}

function resetFormErrors() {
    FORM_FIELDS.forEach((field) => setFieldError(field, ''));
    const toast = document.getElementById('toast-notification');
    if (toast) {
        toast.className = 'hidden';
        toast.textContent = '';
    }
}

function displayValidationErrors(errors) {
    Object.entries(errors || {}).forEach(([field, messages]) => {
        setFieldError(field, Array.isArray(messages) ? messages[0] : String(messages));
    });
}

function setSubmitLoading(isLoading) {
    const btn = document.getElementById('btn-submit-message');
    const text = document.getElementById('btn-text');
    const spinner = document.getElementById('btn-spinner');
    if (!btn) return;

    btn.disabled = isLoading;
    if (text) text.textContent = isLoading ? 'Mengirim Pesan...' : 'Kirim Pesan';
    if (spinner) spinner.classList.toggle('hidden', !isLoading);
}

const contactForm = document.getElementById('contact-form');
if (contactForm) {
    // Hapus tanda error pada field yang sedang diperbaiki pengguna
    FORM_FIELDS.forEach((field) => {
        const input = document.getElementById(field);
        if (input) input.addEventListener('input', () => setFieldError(field, ''));
    });

    contactForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        resetFormErrors();
        setSubmitLoading(true);

        const payload = {};
        FORM_FIELDS.forEach((field) => {
            payload[field] = document.getElementById(field).value.trim();
        });

        try {
            const response = await fetch(`${API_BASE_URL}/messages`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify(payload),
            });
            const result = await response.json().catch(() => ({}));

            if (response.status === 201) {
                showToast('success', result.message || 'Pesan Anda berhasil terkirim!');
                contactForm.reset();
            } else if (response.status === 422) {
                displayValidationErrors(result.errors);
                showToast('error', 'Mohon periksa kembali kolom formulir yang bertanda merah.');
            } else if (response.status === 429) {
                showToast('error', 'Terlalu banyak pesan dikirim dalam waktu singkat. Mohon tunggu 1 menit.');
            } else {
                showToast('error', result.message || 'Terjadi kesalahan pada server saat mengirim pesan.');
            }
        } catch (error) {
            console.error('Fetch error:', error);
            showToast('error', 'Gagal terhubung ke server. Periksa koneksi internet atau server backend.');
        } finally {
            setSubmitLoading(false);
        }
    });
}

/* ------------------------------------------------------------------ */
/* 5. API EKSTERNAL: GitHub REST API                                   */
/* ------------------------------------------------------------------ */

async function loadGitHubStats() {
    const container = document.getElementById('github-stats-container');
    if (!container) return;

    try {
        const response = await fetch(`https://api.github.com/users/${GITHUB_USERNAME}`, {
            headers: { Accept: 'application/vnd.github+json' },
        });
        if (!response.ok) return; // gagal diam-diam: offline atau kena rate limit GitHub

        const data = await response.json();
        container.innerHTML = `
            <a href="${esc(safeUrl(data.html_url))}" target="_blank" rel="noopener noreferrer"
                class="inline-flex flex-wrap items-center gap-3 rounded-xl bg-slate-900 px-4 py-2 text-xs text-white shadow-sm transition-colors hover:bg-slate-800 sm:text-sm">
                <img src="${esc(safeUrl(data.avatar_url))}" alt="Avatar GitHub ${esc(data.login)}" class="h-6 w-6 rounded-full border border-slate-700" />
                <span class="font-semibold">@${esc(data.login)}</span>
                <span class="text-slate-400">•</span>
                <span class="text-slate-300">${esc(data.public_repos)} Repositori</span>
                <span class="text-slate-400">•</span>
                <span class="text-slate-300">${esc(data.followers)} Followers</span>
            </a>`;
    } catch (error) {
        console.warn('Gagal memuat GitHub Stats:', error);
    }
}

/* ------------------------------------------------------------------ */
/* Inisialisasi                                                        */
/* ------------------------------------------------------------------ */

function initPortfolio() {
    loadSkills();
    loadProjects();
    loadCertificates();
    loadGitHubStats();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPortfolio);
} else {
    initPortfolio();
}
