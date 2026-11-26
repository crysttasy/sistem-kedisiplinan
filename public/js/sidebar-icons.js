
/*
 * sidebar-icons.js
 * Premium Navy — Elegant Institutional
 * Mengganti ikon sidebar dengan SVG bergaya Lucide.
 */

(() => {
  "use strict";

  const icons = {
    dashboard: '<rect x="3" y="3" width="8" height="8" rx="1.8"/><rect x="13" y="3" width="8" height="5" rx="1.8"/><rect x="13" y="10" width="8" height="11" rx="1.8"/><rect x="3" y="13" width="8" height="8" rx="1.8"/>',

    students: '<path d="M22 10v6"/><path d="M2 10l10-5 10 5-10 5-10-5Z"/><path d="M6 12v5c3.5 3 8.5 3 12 0v-5"/>',

    teacher: '<path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 8v6m3-3h-6"/>',

    class: '<path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M8 9h1m-1 4h1m-1 4h1m8-3h1m-1 4h1"/>',

    layers: '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 16 9 5 9-5"/>',

    assignment: '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4.5h6M9 10h6m-6 4h6m-6 4h3"/>',

    calendarClock: '<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 9h18"/><circle cx="15.5" cy="15.5" r="3.5"/><path d="M15.5 13.5v2l1.3.8"/>',

    shield: '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/>',

    users: '<path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',

    calendar: '<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 9h18"/>',

    award: '<circle cx="12" cy="8" r="6"/><path d="m8.2 13-1.2 9 5-3 5 3-1.2-9"/>',

    briefcase: '<rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18m-11 0v2h4v-2"/>',

    book: '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/><path d="M8 7h8m-8 4h8"/>',

    clipboard: '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4.5V3h6v1.5M8.5 10h7m-7 4h7m-7 4h4"/>',

    chart: '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-5 5"/>',

    file: '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8m-8 4h8"/>',

    settings: '<circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.6a8 8 0 0 1-1.5.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.5-.9l-1.7.6-1.4-2.4 1.4-1.1a7 7 0 0 1 0-1.8l-1.4-1.1 1.4-2.4 1.7.6a8 8 0 0 1 1.5-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.5.9l1.7-.6 1.4 2.4-1.4 1.1a7 7 0 0 1 0 1.7Z"/>',

    clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',

    shieldUser: '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><circle cx="12" cy="10" r="2.5"/><path d="M8.5 16a4.5 4.5 0 0 1 7 0"/>',

    organization: '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="8.5" y="14" width="7" height="7" rx="1.5"/><path d="M6.5 10v2h11v-2m-5.5 2v2"/>',

    userCog: '<circle cx="10" cy="7" r="4"/><path d="M3 21v-2a7 7 0 0 1 11-5.7"/><circle cx="18" cy="18" r="2.5"/>',

    bell: '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/>',

    logout: '<path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>'
  };

  function chooseIcon(label) {
    const s = label.toLowerCase()
      .replace(/\s+/g, " ")
      .trim();

    if (/dashboard|beranda|ringkasan/.test(s)) return "dashboard";
    if (/siswa|murid|peserta didik/.test(s)) return "students";
    if (/guru|pengajar/.test(s)) return "teacher";
    if (/kelas/.test(s)) return "class";
    if (/angkatan/.test(s)) return "layers";
    if (/wali kelas|penugasan/.test(s)) return "assignment";
    if (/piket|jadwal/.test(s)) return "calendarClock";
    if (/akun|role|pengguna|user/.test(s)) return "shieldUser";
    if (/struktur osis/.test(s)) return "organization";
    if (/periode/.test(s)) return "calendar";
    if (/jabatan|seksi|bidang|organisasi/.test(s)) return "award";
    if (/aturan|tata tertib|peraturan/.test(s)) return "book";
    if (/pelanggaran|poin|sanksi/.test(s)) return "clipboard";
    if (/laporan|statistik|rekap|grafik/.test(s)) return "chart";
    if (/surat|dokumen|arsip/.test(s)) return "file";
    if (/pengaturan|konfigurasi/.test(s)) return "settings";
    if (/absen|kehadiran/.test(s)) return "users";
    if (/kegiatan|agenda/.test(s)) return "calendar";
    if (/wali|orang tua/.test(s)) return "users";
    if (/logout|keluar/.test(s)) return "logout";

    return "file";
  }

  function makeSvg(name) {
    const svg = document.createElementNS(
      "http://www.w3.org/2000/svg",
      "svg"
    );

    svg.setAttribute("viewBox", "0 0 24 24");
    svg.setAttribute("width", "19");
    svg.setAttribute("height", "19");
    svg.setAttribute("fill", "none");
    svg.setAttribute("stroke", "currentColor");
    svg.setAttribute("stroke-width", "1.8");
    svg.setAttribute("stroke-linecap", "round");
    svg.setAttribute("stroke-linejoin", "round");
    svg.setAttribute("aria-hidden", "true");

    svg.innerHTML = icons[name] || icons.file;

    return svg;
  }

  function paintSidebarIcons() {
    document.querySelectorAll(".sidebar-link").forEach((link) => {
      const holder = link.querySelector(".sidebar-icon");

      if (!holder) return;

      const label = Array.from(link.childNodes)
        .filter((node) => node !== holder)
        .map((node) => node.textContent || "")
        .join(" ")
        .replace(/\s+/g, " ")
        .trim();

      holder.replaceChildren(
        makeSvg(chooseIcon(label))
      );

      holder.setAttribute("aria-hidden", "true");
      holder.classList.add("sidebar-icon-svg");
    });

    document.querySelectorAll(
      ".sidebar-bottom .logout-button, .sidebar-bottom .btn"
    ).forEach((button) => {
      if (button.querySelector(".sidebar-icon")) return;

      const label = (button.textContent || "").toLowerCase();

      if (!/keluar|logout/.test(label)) return;

      const icon = document.createElement("span");
      icon.className = "sidebar-icon sidebar-icon-svg";
      icon.setAttribute("aria-hidden", "true");
      icon.appendChild(makeSvg("logout"));

      button.prepend(icon);
    });
  }

  function addStyles() {
    if (document.getElementById("sidebar-lucide-style")) return;

    const style = document.createElement("style");
    style.id = "sidebar-lucide-style";

    style.textContent = `
      .sidebar .sidebar-icon.sidebar-icon-svg {
        display: inline-flex;
        flex: 0 0 22px;
        width: 22px;
        height: 22px;
        align-items: center;
        justify-content: center;
        color: #AFC5E7;
        line-height: 1;
      }

      .sidebar .sidebar-icon.sidebar-icon-svg::before {
        content: none !important;
        display: none !important;
      }

      .sidebar .sidebar-icon.sidebar-icon-svg svg {
        display: block;
        width: 19px;
        height: 19px;
        max-width: none;
        overflow: visible;
        transition: transform .18s ease, color .18s ease;
      }

      .sidebar .sidebar-link:hover .sidebar-icon svg {
        transform: translateY(-1px);
      }

      .sidebar .sidebar-link.active .sidebar-icon,
      .sidebar .sidebar-link:hover .sidebar-icon {
        color: #FFFFFF;
      }

      .sidebar .sidebar-link.active .sidebar-icon svg {
        stroke-width: 2;
      }

      .sidebar .sidebar-link {
        gap: 12px;
      }

      @media (prefers-reduced-motion: reduce) {
        .sidebar .sidebar-icon svg {
          transition: none;
        }
      }
    `;

    document.head.appendChild(style);
  }

  function init() {
    addStyles();
    paintSidebarIcons();
  }

  if (document.readyState === "loading") {
    document.addEventListener(
      "DOMContentLoaded",
      init,
      { once: true }
    );
  } else {
    init();
  }
})();
