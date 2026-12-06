# Portfolio Satrio — Latihan 2 (Tailwind CSS)

Website portfolio statis (HTML + Tailwind CSS + sedikit JavaScript) milik
**Satrio Dwi Saipul Bagus**. Versi ini hanya berisi bagian tampilan (front-end).
Versi lengkap dengan Laravel, database, dan dashboard admin ada di cabang `main`.

## Cara membuka
Cukup buka file `index.html` di browser (klik dua kali), atau pakai ekstensi
**Live Server** di VS Code. Tidak perlu internet atau instalasi apa pun,
karena CSS hasil kompilasi sudah ada di `assets/css/style.css`.

## Penerapan Tailwind CSS
- **Framework:** Tailwind CSS v4.
- **Sumber gaya:** `src/input.css` berisi `@import "tailwindcss"`, tema warna sendiri
  (`brand` biru dan `ink` navy lewat `@theme`), dan beberapa gaya tambahan (navbar, tab, animasi).
- **Class utility** dipakai langsung di `index.html`, contohnya `grid`, `rounded-3xl`,
  `bg-brand-600`, `lg:grid-cols-2`, `hover:-translate-y-0.5`, dan `sm:text-6xl`
  (prefix `sm:`/`md:`/`lg:` dipakai agar tampilan responsif).
- **Hasil kompilasi:** `assets/css/style.css` (dipanggil di `<head>` pada `index.html`).

### Mengompilasi ulang CSS (jika mengubah class di index.html)
```bash
npm install
npm run build      # sekali jalan
npm run dev        # otomatis saat file berubah
```

## Struktur
```
index.html            halaman utama (satu halaman)
src/input.css         sumber Tailwind + tema
assets/css/style.css  CSS hasil kompilasi
assets/js/app.js      animasi scroll, navbar, tab, carousel
assets/images/        gambar
```

## Yang bisa diubah
- Teks Education, Experience, dan Projects: langsung di `index.html`.
- Email tujuan formulir kontak: atribut `data-email` pada `<form id="contact-form">`
  (formulir membuka aplikasi email, tidak mengirim ke server).
- Tab Certificates dan Awards masih kosong; isi di bagian `data-panel` pada `index.html`.
