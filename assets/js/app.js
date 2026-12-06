// ===== Dark / Light Mode =====
const themeToggle = document.getElementById("theme-toggle");

function toggleTheme() {
  const isDark = document.documentElement.classList.toggle("dark");
  try {
    localStorage.setItem("theme", isDark ? "dark" : "light");
  } catch (e) {}
}

if (themeToggle) {
  themeToggle.addEventListener("click", toggleTheme);
}

// ===== Menu Mobile =====
const menuToggle = document.getElementById("menu-toggle");
const mobileMenu = document.getElementById("mobile-menu");
const iconOpen = document.getElementById("icon-open");
const iconClose = document.getElementById("icon-close");

function setMenu(open) {
  mobileMenu.classList.toggle("hidden", !open);
  iconOpen.classList.toggle("hidden", open);
  iconClose.classList.toggle("hidden", !open);
  menuToggle.setAttribute("aria-expanded", String(open));
  menuToggle.setAttribute("aria-label", open ? "Tutup menu" : "Buka menu");
}

if (menuToggle && mobileMenu) {
  menuToggle.addEventListener("click", () => {
    setMenu(mobileMenu.classList.contains("hidden"));
  });

  // Tutup menu setelah salah satu tautan diklik
  document.querySelectorAll(".mobile-link").forEach((link) => {
    link.addEventListener("click", () => setMenu(false));
  });

  // Tutup menu jika layar diperlebar ke ukuran desktop
  window.addEventListener("resize", () => {
    if (window.innerWidth >= 768) setMenu(false);
  });
}

// ===== Tahun otomatis di footer =====
const yearEl = document.getElementById("year");
if (yearEl) yearEl.textContent = new Date().getFullYear();

// ===== Teks peran yang bergantian di Hero =====
const roleEl = document.getElementById("role-text");
const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

if (roleEl && !reduceMotion) {
  const roles = ["Web Developer", "Data Analyst", "Informatics Student"];
  let roleIndex = 0;

  setInterval(() => {
    roleEl.classList.add("opacity-0");            // memudar
    setTimeout(() => {
      roleIndex = (roleIndex + 1) % roles.length; // pindah ke peran berikutnya
      roleEl.textContent = roles[roleIndex];
      roleEl.classList.remove("opacity-0");       // muncul kembali
    }, 300);
  }, 2500);
}

// ===== Bar skill terisi saat kartu terlihat =====
const skillBars = document.querySelectorAll(".skill-bar");

function fillBars(container) {
  container.querySelectorAll(".skill-bar").forEach((bar) => {
    bar.style.width = bar.dataset.level + "%";
  });
}

if ("IntersectionObserver" in window) {
  const barObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          fillBars(entry.target);
          barObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.3 }
  );

  // Pantau kartu yang memuat bar skill
  document.querySelectorAll("#skills .grid > div").forEach((card) => barObserver.observe(card));
} else {
  skillBars.forEach((bar) => {
    bar.style.width = bar.dataset.level + "%";
  });
}

// ===== Animasi muncul saat scroll =====
const revealEls = document.querySelectorAll(".reveal");

if ("IntersectionObserver" in window) {
  const revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          revealObserver.unobserve(entry.target); // animasi hanya sekali
        }
      });
    },
    { threshold: 0, rootMargin: "0px 0px -60px 0px" }
  );

  revealEls.forEach((el) => revealObserver.observe(el));
} else {
  // Browser lama: langsung tampilkan semuanya
  revealEls.forEach((el) => el.classList.add("is-visible"));
}

// =====================================================================
// Template baru: animasi scroll, navbar + maskot, tab, carousel, efek foto
// =====================================================================
const clamp = (v, min = 0, max = 1) => Math.min(max, Math.max(min, v));

// Seberapa jauh (0..1) sebuah section "tinggi" sudah di-scroll
function sectionProgress(el) {
  const r = el.getBoundingClientRect();
  const total = r.height - window.innerHeight;
  return total > 0 ? clamp(-r.top / total) : 0;
}

const heroEl = document.querySelector("[data-hero]");
const stageEl = document.querySelector("[data-stage]");
const siteNav = document.getElementById("site-nav");
const navLinks = [...document.querySelectorAll("[data-nav-link]")];
const mascot = document.getElementById("nav-mascot");
let currentNav = null;

function placeMascot() {
  const link = navLinks.find((l) => l.dataset.navLink === currentNav);
  if (!link || !mascot || !siteNav) return;
  const n = siteNav.getBoundingClientRect();
  const l = link.getBoundingClientRect();
  mascot.style.transform = `translateX(${l.left - n.left + l.width / 2}px)`;
}

function updateHero() {
  if (!heroEl) return;
  const p = reduceMotion ? 1 : sectionProgress(heroEl);
  const q = (sel) => heroEl.querySelector(sel);

  q("[data-hero-trees]").style.opacity = 1 - clamp(p / 0.45);          // pohon memudar
heroEl.querySelectorAll("[data-hero-photo]").forEach((el) => {
  el.style.transform = `scale(${1 + 0.1 * p})`;                       // zoom pelan (background + orang)
});
  q("[data-hero-intro]").style.opacity = 1 - clamp(p / 0.2);            // sapaan awal hilang
  const t = clamp((p - 0.25) / 0.3);                                    // judul muncul
  const title = q("[data-hero-title]");
  title.style.opacity = t;
  title.style.transform = `translateY(${(1 - t) * 40}px)`;
  q("[data-hero-fade]").style.opacity = clamp((p - 0.6) / 0.4);         // peralihan ke About
}

function updateStage() {
  if (!stageEl) return;
  const p = reduceMotion ? 1 : sectionProgress(stageEl);
  const scale = 0.85 + p * 0.5 + Math.pow(p, 3) * 5;                    // makin lama makin besar
  const title = stageEl.querySelector("[data-stage-title]");
  title.style.transform = `rotate(-3deg) scale(${scale})`;
  title.style.opacity = 1 - clamp((p - 0.7) / 0.25);
  stageEl.querySelector("[data-stage-light]").style.opacity = clamp((p - 0.55) / 0.35);
  stageEl.dataset.theme = p > 0.75 ? "light" : "dark";                  // navbar ikut berubah
}

// ===== Memories: terbang menembus kumpulan foto =====
// Seperti kamera maju: foto muncul KECIL di dekat titik hilang (tengah-bawah), lalu melebar keluar
// sambil membesar. Foto yang sudah dekat jadi besar, buram, memudar, lalu lewat. Foto baru muncul
// kecil dari titik tengah. Di akhir layar kosong, lalu lanjut ke section berikutnya.
// Posisi dihitung dari scroll lalu "dikejar" dengan easing supaya halus; scroll naik = kebalikannya.
const smooth = (t) => t * t * (3 - 2 * t);
const MEM_VP = [50, 58];                     // titik hilang (x %, y % layar): tempat foto muncul kecil
const MEM_SPREAD = 0.95;                     // jarak antar foto (1 = lebar seperti sebelumnya, makin kecil = makin rapat)
const MEM_B = 0.22;                          // seberapa besar foto membesar saat mendekat (makin besar = makin dramatis)
const MEM_POS = 0.55;                        // seberapa jauh foto melebar ke pinggir saat mendekat (0 = tidak melebar, 1 = ikut ukuran)
const MEM_P0 = -3.2;                         // posisi awal: negatif = awalnya hanya 3 foto kecil yang terlihat
const MEM_TAIL = 1.8;                        // jeda di akhir sampai foto terakhir lewat
const MEM_SLOTS = [                          // desktop: [x %, y %, kemiringan, skala] saat ukuran normal; urutan selang-seling
  [24, 68,  -8, 1.10],
  [40, 52,  -5, 0.95],
  [79, 57,  -3, 1.15],
  [58, 74,   5, 0.90],
  [27, 50,   9, 0.82],
  [74, 47,   6, 0.78],
  [55, 68,  -6, 0.80],
  [86, 76,   4, 0.78],
  [20, 78,   4, 0.78],
  [50, 45,   4, 0.78],

];
const MEM_SLOTS_M = [                        // HP
  [32, 68,  -8, 1.00],
  [68, 46,  -5, 0.90],
  [66, 72,   5, 0.88],
  [30, 46,   8, 0.82],
  [50, 58,  -3, 0.72],
  [50, 86,   4, 0.72],
];
const memoriesEl = document.querySelector("[data-memories]");
const memoryCards = memoriesEl ? [...memoriesEl.querySelectorAll("[data-memory]")] : [];
const memoryTitle = memoriesEl ? memoriesEl.querySelector("[data-memories-title]") : null;
const memStage = { w: 0, h: 0, mobile: false, span: 100 };

function measureMemories() {
  if (!memoryCards.length) return;
  memStage.w = memoriesEl.clientWidth || window.innerWidth;
  memStage.h = window.innerHeight;
  memStage.mobile = window.matchMedia("(max-width: 767px)").matches;
  memoryCards.forEach((card, i) => {
    const idx = Number(card.dataset.index);
    card._i = Number.isNaN(idx) ? i : idx;
    card._dir = card._i % 2 ? 1 : -1;                              // arah miring saat lewat
  });
  // Tinggi section = panjang scroll dari foto pertama muncul sampai foto terakhir lewat
  const step = Number(memoriesEl.dataset.step) || 24;
  memStage.span = Math.max(60, (memoryCards.length - 1 + MEM_TAIL - MEM_P0) * step);
  if (!reduceMotion) memoriesEl.style.height = `calc(100vh + ${memStage.span.toFixed(0)}vh)`;
}

// Gambar kumpulan foto untuk posisi kamera p (satuan: jumlah foto)
function renderMemories(p) {
  const { w, h, mobile } = memStage;
  const slots = mobile ? MEM_SLOTS_M : MEM_SLOTS;

  memoryCards.forEach((card) => {
    const u = card._i - p;                                         // jarak di depan kamera: besar = jauh/kecil, <0 = sudah lewat
    const slot = slots[card._i % slots.length];
    const k = Math.exp(-MEM_B * (u - 1));                          // perbesaran perspektif (1 = ukuran normal)

    const kp = Math.pow(k, MEM_POS);                               // jarak melebar lebih lambat dari ukuran
    const x = MEM_VP[0] + (slot[0] - MEM_VP[0]) * kp * MEM_SPREAD;               // melebar keluar dari titik hilang
    const y = MEM_VP[1] + (slot[1] - MEM_VP[1]) * kp * MEM_SPREAD;
    const scale = slot[3] * k;
    const rot = slot[2] + (u < 1 ? (1 - u) * card._dir * 3 : 0);   // sedikit memutar saat lewat

    const fadeIn = smooth(Math.min(1, Math.max(0, (5.9 - u) / 1.2)));      // muncul pelan dari jauh
    const fadeOut = smooth(Math.min(1, Math.max(0, (u + 1.8) / 2.0)));     // memudar saat sudah sangat dekat
    const op = Math.min(fadeIn, fadeOut);
    const blur = Math.min(8, Math.max(0, (0.2 - u) * 3.5) + Math.max(0, (u - 4.7) * 2));

    card.style.visibility = op < 0.01 ? "hidden" : "visible";
    card.style.opacity = op.toFixed(3);
    card.style.zIndex = Math.max(1, 80 - Math.round(u * 8));       // yang lebih dekat di atas
    card.style.translate = `calc(-50% + ${(((x - 50) / 100) * w).toFixed(1)}px) calc(-50% + ${(((y - 50) / 100) * h).toFixed(1)}px)`;
    card.style.scale = scale.toFixed(3);
    card.style.rotate = `${rot.toFixed(2)}deg`;
    card.style.filter = blur > 0.3 ? `blur(${blur.toFixed(1)}px)` : "none";
  });

  // Judul memudar begitu foto mulai melebar, supaya tidak menempel di foto
  if (memoryTitle) memoryTitle.style.opacity = reduceMotion ? 1 : (1 - smooth(Math.min(1, Math.max(0, (p - MEM_P0) / 1.8)))).toFixed(3);
}

// Hitung target dari scroll, lalu kejar dengan easing supaya gerakan tidak patah-patah
let memTarget = MEM_P0, memCur = null, memEaseRaf = null;

function memEase() {
  const d = memTarget - memCur;
  if (Math.abs(d) < 0.0008) {
    memCur = memTarget;
    memEaseRaf = null;
    renderMemories(memCur);
    return;
  }
  memCur += d * 0.14;                                              // makin kecil = makin lembut/lambat
  renderMemories(memCur);
  memEaseRaf = requestAnimationFrame(memEase);
}

function updateMemories(snap = false) {
  if (!memoryCards.length) return;
  if (!memStage.h) measureMemories();
  const { h } = memStage;
  const step = Number(memoriesEl.dataset.step) || 24;

  const rect = memoriesEl.getBoundingClientRect();
  const s = reduceMotion ? 0 : Math.min(memStage.span, Math.max(0, (-rect.top / h) * 100));
  memTarget = reduceMotion ? 0.5 : MEM_P0 + s / step;

  if (snap === true || reduceMotion || memCur === null) {
    memCur = memTarget;
    renderMemories(memCur);
    return;
  }
  if (!memEaseRaf) memEaseRaf = requestAnimationFrame(memEase);
}

if (memoriesEl) {
  // Gerakan dikurangi: foto diam, tanpa ruang scroll tambahan
  if (reduceMotion) memoriesEl.style.height = "100vh";
  window.addEventListener("resize", () => { measureMemories(); updateMemories(true); });
  window.addEventListener("load", () => { measureMemories(); updateMemories(true); });
  measureMemories();
}

// ===== Memories: foto bergoyang mengikuti kursor + sedikit melayang sendiri =====
const memMouse = { x: 0, y: 0, cx: 0, cy: 0 };   // x,y = target (-1..1), cx,cy = nilai yang dihaluskan
let memRaf = null;

function memLoop(t) {
  memMouse.cx += (memMouse.x - memMouse.cx) * 0.08;
  memMouse.cy += (memMouse.y - memMouse.cy) * 0.08;

  memoryCards.forEach((card, i) => {
    if (card.style.visibility === "hidden") return;
    card._d = card._d || Number(card.dataset.depth) || 1;              // foto depan lebih banyak bergerak
    const d = card._d;
    const hover = card.matches(":hover") ? 1 : 0;
    card._h = (card._h || 0) + (hover - (card._h || 0)) * 0.12;        // membesar halus saat di-hover

    const x = -memMouse.cx * d * 14;                                   // geser berlawanan arah kursor
    const y = -memMouse.cy * d * 10 + Math.sin(t / 1100 + i) * 4;      // + melayang naik-turun pelan
    const rot = memMouse.cx * d * 1.5 + Math.sin(t / 1400 + i * 1.7) * 1.2;
    card.style.transform = `translate(${x}px, ${y}px) rotate(${rot}deg) scale(${1 + 0.07 * card._h})`;
  });

  memRaf = requestAnimationFrame(memLoop);
}

if (memoriesEl && !reduceMotion) {
  memoriesEl.addEventListener("pointermove", (e) => {
    memMouse.x = (e.clientX / window.innerWidth) * 2 - 1;
    memMouse.y = (e.clientY / window.innerHeight) * 2 - 1;
  });
  memoriesEl.addEventListener("pointerleave", () => { memMouse.x = 0; memMouse.y = 0; });

  // Animasi hanya jalan saat section Memories terlihat
  new IntersectionObserver(([entry]) => {
    if (entry.isIntersecting && !memRaf) memRaf = requestAnimationFrame(memLoop);
    if (!entry.isIntersecting && memRaf) { cancelAnimationFrame(memRaf); memRaf = null; }
  }).observe(memoriesEl);
}

function updateNav() {
  if (!siteNav) return;
  let active = document.body.dataset.navActive || "";
  let theme = document.body.dataset.navTheme || "dark";

  document.querySelectorAll("[data-nav]").forEach((s) => {
    const r = s.getBoundingClientRect();
    if (r.top <= 60 && r.bottom > 60) {
      active = s.dataset.nav;
      theme = s.dataset.theme || "dark";
    }
  });

  siteNav.classList.toggle("nav-light", theme === "light");
  navLinks.forEach((l) => l.classList.toggle("is-active", l.dataset.navLink === active));
  if (active !== currentNav) {
    currentNav = active;
    placeMascot();
  }
}

let ticking = false;
function onScroll() {
  if (ticking) return;
  ticking = true;
  requestAnimationFrame(() => {
    try {
      updateHero();
      updateStage();
      updateMemories();
      updateNav();
    } finally {
      ticking = false;
    }
  });
}

window.addEventListener("scroll", onScroll, { passive: true });
window.addEventListener("resize", () => { onScroll(); placeMascot(); });
window.addEventListener("load", () => { onScroll(); placeMascot(); });
onScroll();

// ===== Tab Projects / Certificates / Awards =====
const tabButtons = document.querySelectorAll("[data-tab]");
tabButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    tabButtons.forEach((b) => b.classList.toggle("is-active", b === btn));
    document.querySelectorAll("[data-panel]").forEach((panel) => {
      panel.classList.toggle("hidden", panel.dataset.panel !== btn.dataset.tab);
    });
  });
});

// ===== Carousel proyek =====
const track = document.querySelector("[data-carousel]");
if (track) {
  const scrollByCard = (dir) => track.scrollBy({ left: dir * track.clientWidth * 0.8, behavior: "smooth" });
  document.querySelector("[data-carousel-prev]")?.addEventListener("click", () => scrollByCard(-1));
  document.querySelector("[data-carousel-next]")?.addEventListener("click", () => scrollByCard(1));
}

// ===== Foto About: kursor menyingkap foto kedua =====
const photoBox = document.querySelector("[data-photo-reveal]");
if (photoBox) {
  photoBox.addEventListener("pointermove", (e) => {
    const r = photoBox.getBoundingClientRect();
    photoBox.style.setProperty("--mx", `${e.clientX - r.left}px`);
    photoBox.style.setProperty("--my", `${e.clientY - r.top}px`);
    photoBox.classList.add("is-hover");
  });
  photoBox.addEventListener("pointerleave", () => {
    photoBox.classList.remove("is-hover");
    photoBox.style.setProperty("--mx", "-300px");
    photoBox.style.setProperty("--my", "-300px");
  });
}

// ===== Timeline: item yang sedang di tengah layar menyala =====
const tlItems = document.querySelectorAll(".tl-item");
if ("IntersectionObserver" in window && tlItems.length) {
  const tlObserver = new IntersectionObserver(
    (entries) => entries.forEach((e) => e.target.classList.toggle("is-active", e.isIntersecting)),
    { rootMargin: "-35% 0px -35% 0px" }
  );
  tlItems.forEach((el) => tlObserver.observe(el));
} else {
  tlItems.forEach((el) => el.classList.add("is-active"));
}

// ===== Formulir kontak (versi statis): membuka aplikasi email =====
const contactForm = document.getElementById("contact-form");
if (contactForm) {
  contactForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const d = new FormData(contactForm);
    const body = `Nama: ${d.get("name")}\nEmail: ${d.get("email")}\n\n${d.get("message")}`;
    window.location.href = `mailto:${contactForm.dataset.email}?subject=${encodeURIComponent(d.get("subject"))}&body=${encodeURIComponent(body)}`;
  });
}
