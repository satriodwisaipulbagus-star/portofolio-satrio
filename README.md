# Portfolio Satrio — Latihan 3 (Vite + Tailwind CSS)

| Identitas | Keterangan |
|:---|:---|
| Nama | Satrio Dwi Saipul Bagus |
| NPM | 24312117 |
| Branch | `Lat-3_LandingPage` |

Website portofolio satu halaman dengan HTML, Tailwind CSS v4, dan JavaScript,
dibangun dengan Vite.

## Menjalankan proyek

```bash
npm install
npm run dev       # development
npm run build     # build produksi ke dist/
npm run preview   # pratinjau hasil build
```

## Teknologi

- Vite sebagai dev server dan bundler.
- Tailwind CSS v4 lewat plugin `@tailwindcss/vite` (tema dan `@source` ada di `src/input.css`).
- Prettier + `prettier-plugin-tailwindcss` untuk merapikan urutan class.
- `assets/js/app.js`: hamburger menu, tema, animasi, tab, dan formulir.

## Isi halaman

Navbar (fixed + hamburger di mobile), Hero (Download CV, Lihat Proyek, sosial media),
About, Education & Experience (timeline), Skills per kategori, 3 Projects
(grid 1/2/3 kolom), Certificates (Cisco Networking Academy & Google Skillshop), Memories, formulir kontak, dan footer.
Formulir kontak membuka aplikasi email lewat `mailto:` (belum mengirim ke server).

## Screenshot

**Desktop (Hero)**

![Tampilan desktop](screenshots/desktop-hero.png)

**Mobile 375px (Hero)**

![Tampilan mobile](screenshots/mobile-hero.png)
