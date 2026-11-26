@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap');

/* =========================================================
   SISTEM INFORMASI KEDISIPLINAN
   Dashboard UI — Elegant Institutional / Premium Navy Blue
   ========================================================= */

:root {
    --primary: #315FAD;
    --primary-dark: #244B8D;
    --primary-soft: #EAF1FF;
    --navy: #14213D;
    --navy-light: #1D3767;
    --navy-soft: #294875;
    --background: #F3F6FC;
    --surface: #FFFFFF;
    --text: #17233E;
    --muted: #71809A;
    --muted-light: #9AA6B9;
    --border: #E5EBF5;
    --success: #238765;
    --success-soft: #E8F6F0;
    --warning: #B87924;
    --warning-soft: #FFF4E3;
    --danger: #C94B55;
    --danger-soft: #FDEEEF;
    --info: #356DB8;
    --info-soft: #EAF2FC;
    --radius-sm: 9px;
    --radius: 14px;
    --radius-lg: 18px;
    --shadow: 0 5px 22px rgba(20, 33, 61, .045);
    --shadow-hover: 0 12px 30px rgba(20, 33, 61, .085);
    --sidebar-width: 258px;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    min-height: 100%;
    scroll-behavior: smooth;
}

body {
    min-height: 100vh;
    font-family: 'DM Sans', sans-serif;
    background: var(--background);
    color: var(--text);
    font-size: 14px;
    line-height: 1.55;
    -webkit-font-smoothing: antialiased;
    text-rendering: optimizeLegibility;
}

button,
input,
select,
textarea {
    font: inherit;
}

button {
    cursor: pointer;
}

a {
    color: inherit;
    text-decoration: none;
}

img,
svg {
    max-width: 100%;
}

/* =========================
   MAIN LAYOUT
   ========================= */

.dashboard-wrapper {
    display: flex;
    min-height: 100vh;
    width: 100%;
}

.main-content {
    flex: 1;
    min-width: 0;
    padding: 30px 36px 38px;
    overflow-x: clip;
}

.sidebar {
    position: sticky;
    top: 0;
    z-index: 100;
    display: flex;
    flex: 0 0 var(--sidebar-width);
    flex-direction: column;
    width: var(--sidebar-width);
    min-width: var(--sidebar-width);
    height: 100vh;
    min-height: 100vh;
    padding: 25px 17px 18px;
    overflow-y: auto;
    overflow-x: hidden;
    color: #FFFFFF;
    background:
        radial-gradient(circle at 10% 0%, rgba(75, 117, 183, .18), transparent 31%),
        linear-gradient(165deg, #14213D 0%, #172B4F 55%, #12203B 100%);
    box-shadow: 5px 0 24px rgba(20, 33, 61, .055);
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,.18) transparent;
}

.sidebar::-webkit-scrollbar {
    width: 5px;
}

.sidebar::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,.18);
    border-radius: 10px;
}

/* =========================
   BRAND / SIDEBAR HEADER
   ========================= */

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 3px 9px 23px;
    margin-bottom: 25px;
    border-bottom: 1px solid rgba(255,255,255,.10);
}

.brand-logo,
.brand-icon {
    display: flex;
    flex: 0 0 42px;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border: 1px solid rgba(255,255,255,.20);
    border-radius: 13px;
    color: #FFFFFF;
    background: linear-gradient(145deg, #4779C4, #28518F);
    box-shadow: 0 5px 14px rgba(0,0,0,.16), inset 0 1px 0 rgba(255,255,255,.18);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 18px;
    font-weight: 800;
    letter-spacing: -.7px;
}

.brand-name {
    color: #FFFFFF;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 14px;
    font-weight: 800;
    letter-spacing: -.2px;
    line-height: 1.35;
}

.brand-description,
.brand-subtitle {
    display: block;
    margin-top: 4px;
    color: #AAB9D1;
    font-size: 10px;
    font-weight: 500;
    line-height: 1.4;
}

/* =========================
   SIDEBAR NAVIGATION
   ========================= */

.sidebar-section {
    margin-bottom: 24px;
}

.sidebar-label,
.sidebar-heading {
    padding: 0 11px;
    margin-bottom: 9px;
    color: #8294B1;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.25px;
    line-height: 1.5;
    text-transform: uppercase;
}

.sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 4px;
    padding: 0;
    margin: 0;
    list-style: none;
}

.sidebar-menu li {
    min-width: 0;
}

.sidebar-link {
    position: relative;
    display: flex;
    align-items: center;
    gap: 11px;
    min-height: 42px;
    padding: 10px 12px;
    border: 1px solid transparent;
    border-radius: 10px;
    color: #C2CCDC;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.35;
    transition: color .2s ease, background .2s ease, border-color .2s ease, transform .2s ease;
}

.sidebar-link:hover {
    color: #FFFFFF;
    background: rgba(255,255,255,.075);
    transform: translateX(2px);
}

.sidebar-link.active {
    border-color: rgba(139, 177, 237, .16);
    color: #FFFFFF;
    background: linear-gradient(100deg, rgba(67, 111, 180, .43), rgba(49, 95, 173, .20));
    box-shadow: inset 3px 0 0 #8BB5F4;
}

.sidebar-icon {
    display: inline-flex;
    flex: 0 0 20px;
    align-items: center;
    justify-content: center;
    width: 20px;
    color: #9FB2D0;
    font-size: 15px;
    line-height: 1;
}

.sidebar-link.active .sidebar-icon,
.sidebar-link:hover .sidebar-icon {
    color: #FFFFFF;
}

/* =========================
   SIDEBAR USER / LOGOUT
   ========================= */

.sidebar-bottom {
    padding-top: 16px;
    margin-top: auto;
    border-top: 1px solid rgba(255,255,255,.11);
}

.sidebar-user {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    padding: 9px 7px 13px;
}

.sidebar-avatar,
.user-avatar {
    display: flex;
    flex: 0 0 38px;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 12px;
    color: #FFFFFF;
    background: linear-gradient(145deg, #416EAD, #294A7C);
    font-size: 14px;
    font-weight: 800;
}

.sidebar-user > div:last-child,
.user-info {
    min-width: 0;
}

.sidebar-user-name,
.user-name {
    overflow: hidden;
    color: #FFFFFF;
    font-size: 11px;
    font-weight: 700;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.sidebar-user-role,
.user-role {
    margin-top: 3px;
    color: #AAB9D1;
    font-size: 10px;
    line-height: 1.35;
}

.sidebar-bottom form {
    margin-top: 3px;
}

.sidebar-bottom .btn,
.sidebar-bottom .btn-outline,
.logout-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    min-height: 39px;
    padding: 9px 12px;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 9px;
    color: #DCE5F2;
    background: rgba(255,255,255,.035);
    font-size: 11px;
    font-weight: 700;
    text-align: center;
    transition: .2s ease;
}

.sidebar-bottom .btn:hover,
.sidebar-bottom .btn-outline:hover,
.logout-button:hover {
    border-color: rgba(255,255,255,.28);
    color: #FFFFFF;
    background: rgba(255,255,255,.10);
}

/* =========================
   TOPBAR / PAGE HEADING
   ========================= */

.topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    min-height: 62px;
    padding-bottom: 19px;
    margin-bottom: 27px;
    border-bottom: 1px solid var(--border);
}

.topbar-left {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}

.page-heading {
    min-width: 0;
    margin-bottom: 0;
}

.page-heading h1 {
    margin: 0 0 4px;
    color: var(--navy);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 23px;
    font-weight: 800;
    letter-spacing: -.7px;
    line-height: 1.3;
}

.page-heading p {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.55;
}

.breadcrumb {
    margin-bottom: 5px;
    color: var(--muted);
    font-size: 10px;
    font-weight: 600;
}

.topbar-right {
    display: flex;
    flex: 0 0 auto;
    align-items: center;
    gap: 10px;
}

.topbar-date,
.date-label {
    color: var(--muted);
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.notification-button {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border: 1px solid var(--border);
    border-radius: 11px;
    color: var(--navy);
    background: var(--surface);
    font-size: 16px;
    transition: .2s ease;
}

.notification-button:hover {
    border-color: #C8D6EC;
    color: var(--primary);
    background: #F9FBFF;
    box-shadow: var(--shadow);
}

.mobile-menu-button {
    display: none;
    align-items: center;
    justify-content: center;
    width: 39px;
    height: 39px;
    border: 1px solid var(--border);
    border-radius: 11px;
    color: var(--navy);
    background: #FFFFFF;
    font-size: 18px;
}

/* =========================
   WELCOME / HERO CARD
   ========================= */

.welcome-card {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    padding: 27px 30px;
    margin-bottom: 27px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: var(--radius-lg);
    color: #FFFFFF;
    background: linear-gradient(112deg, #1B3158 0%, #28518F 62%, #356DB8 100%);
    box-shadow: 0 10px 26px rgba(30, 63, 112, .13);
}

.welcome-card::before,
.welcome-card::after {
    position: absolute;
    z-index: -1;
    border: 1px solid rgba(255,255,255,.10);
    border-radius: 50%;
    content: "";
    pointer-events: none;
}

.welcome-card::before {
    top: -105px;
    right: 8%;
    width: 260px;
    height: 260px;
}

.welcome-card::after {
    top: -62px;
    right: -32px;
    width: 205px;
    height: 205px;
    background: rgba(255,255,255,.035);
}

.welcome-card h2 {
    max-width: 650px;
    margin-bottom: 8px;
    color: #FFFFFF;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -.4px;
    line-height: 1.35;
}

.welcome-card p {
    max-width: 570px;
    color: #DCE7F8;
    font-size: 12px;
    line-height: 1.75;
}

.welcome-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 10px;
    margin-bottom: 13px;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 30px;
    color: #F0F5FF;
    background: rgba(255,255,255,.11);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .35px;
}

/* =========================
   SECTION HEADINGS
   ========================= */

.section {
    margin-bottom: 27px;
}

.section-title,
.section-heading h2 {
    color: var(--navy);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 15px;
    font-weight: 800;
    letter-spacing: -.25px;
}

.section-title {
    margin-bottom: 14px;
}

.section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 14px;
}

.section-heading a:not(.btn-solid):not(.btn-secondary) {
    color: var(--primary);
    font-size: 11px;
    font-weight: 700;
}

.section-heading a:hover {
    text-decoration: underline;
}

/* =========================
   STATISTICS CARDS
   ========================= */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 27px;
}

.stat-card {
    min-width: 0;
    padding: 18px 19px;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    background: var(--surface);
    box-shadow: var(--shadow);
    transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
}

.stat-card:hover {
    border-color: #D7E2F2;
    box-shadow: var(--shadow-hover);
    transform: translateY(-2px);
}

.stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 9px;
    margin-bottom: 15px;
}

.stat-label {
    color: var(--muted);
    font-size: 10px;
    font-weight: 700;
    line-height: 1.45;
}

.stat-icon {
    display: inline-flex;
    flex: 0 0 35px;
    align-items: center;
    justify-content: center;
    width: 35px;
    height: 35px;
    border-radius: 11px;
    font-size: 15px;
}

.stat-icon.blue {
    color: #315FAD;
    background: #EAF1FF;
}

.stat-icon.green {
    color: #238765;
    background: #E8F6F0;
}

.stat-icon.orange {
    color: #B87924;
    background: #FFF4E3;
}

.stat-icon.red {
    color: #C94B55;
    background: #FDEEEF;
}

.stat-number {
    margin-bottom: 4px;
    color: var(--navy);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -.9px;
    line-height: 1.2;
    overflow-wrap: anywhere;
}

.stat-description {
    color: var(--muted-light);
    font-size: 10px;
    line-height: 1.5;
}

/* =========================
   CONTENT GRID / PANELS
   ========================= */

.content-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(280px, 1fr);
    gap: 17px;
    align-items: start;
}

.panel {
    min-width: 0;
    padding: 20px;
    overflow: hidden;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    background: var(--surface);
    box-shadow: var(--shadow);
}

.panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 0;
    margin-bottom: 17px;
}

.panel-title {
    color: var(--navy);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13px;
    font-weight: 800;
    line-height: 1.4;
}

.panel-subtitle {
    margin-top: 4px;
    color: var(--muted);
    font-size: 10px;
    line-height: 1.5;
}

.panel-body {
    padding: 18px 20px;
}

.panel .empty-state {
    padding: 38px 16px;
}

/* =========================
   TABLES
   ========================= */

.table-responsive,
.table-wrap {
    width: 100%;
    overflow-x: auto;
    overscroll-behavior-x: contain;
    scrollbar-width: thin;
    scrollbar-color: #C8D4E5 transparent;
}

.table-responsive::-webkit-scrollbar,
.table-wrap::-webkit-scrollbar {
    height: 6px;
}

.table-responsive::-webkit-scrollbar-thumb,
.table-wrap::-webkit-scrollbar-thumb {
    border-radius: 10px;
    background: #C8D4E5;
}

.dashboard-table,
.data-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 12px;
}

.dashboard-table {
    white-space: nowrap;
}

.dashboard-table th,
.data-table th {
    padding: 12px 13px;
    border-bottom: 1px solid var(--border);
    color: #78869D;
    background: #F7F9FD;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .65px;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.dashboard-table th:first-child,
.data-table th:first-child {
    border-radius: 8px 0 0 0;
}

.dashboard-table th:last-child,
.data-table th:last-child {
    border-radius: 0 8px 0 0;
}

.dashboard-table td,
.data-table td {
    padding: 12px 13px;
    border-bottom: 1px solid #EDF1F7;
    color: #43516A;
    font-size: 11px;
    line-height: 1.55;
    vertical-align: middle;
}

.dashboard-table tr:last-child td,
.data-table tbody tr:last-child td {
    border-bottom: 0;
}

.dashboard-table tbody tr,
.data-table tbody tr {
    transition: background .15s ease;
}

.dashboard-table tbody tr:hover,
.data-table tbody tr:hover {
    background: #F8FAFE;
}

.data-table {
    white-space: normal;
}

.data-table td a,
.dashboard-table td a {
    color: var(--primary);
    font-weight: 700;
}

.data-table td a:hover,
.dashboard-table td a:hover {
    text-decoration: underline;
}

/* =========================
   STATUS LABELS
   ========================= */

.status,
.badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    max-width: 100%;
    padding: 5px 9px;
    border: 1px solid transparent;
    border-radius: 30px;
    font-size: 9px;
    font-weight: 800;
    line-height: 1.3;
    white-space: nowrap;
}

.status.pending,
.badge-menunggu_pemeriksaan,
.badge-berlangsung {
    color: #9A681D;
    background: var(--warning-soft);
    border-color: #F6E6C9;
}

.status.approved,
.badge-disetujui,
.badge-selesai {
    color: #207653;
    background: var(--success-soft);
    border-color: #D5EEE2;
}

.status.rejected,
.badge-ditolak {
    color: #B83F4A;
    background: var(--danger-soft);
    border-color: #F7DADD;
}

.status.active,
.badge-direncanakan,
.badge-rekomendasi {
    color: #315FAD;
    background: var(--info-soft);
    border-color: #D9E7FA;
}

.badge-dibatalkan {
    color: #64748B;
    background: #EEF1F5;
    border-color: #E1E6ED;
}

.badge-utama {
    color: #FFFFFF;
    background: var(--navy);
}

.poin-besar {
    color: var(--navy);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -.7px;
}

/* =========================
   BUTTONS
   ========================= */

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 37px;
    padding: 9px 14px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.3;
    text-align: center;
    text-decoration: none;
    transition: background .18s ease, color .18s ease, border-color .18s ease, box-shadow .18s ease, transform .18s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

.btn-primary,
.btn-solid {
    border-color: var(--primary);
    color: #FFFFFF;
    background: var(--primary);
    box-shadow: 0 3px 8px rgba(49,95,173,.15);
}

.btn-primary:hover,
.btn-solid:hover {
    border-color: var(--primary-dark);
    color: #FFFFFF;
    background: var(--primary-dark);
    box-shadow: 0 5px 12px rgba(49,95,173,.20);
}

.btn-outline,
.btn-secondary {
    border-color: var(--border);
    color: #42516A;
    background: #FFFFFF;
}

.btn-outline:hover,
.btn-secondary:hover {
    border-color: #C9D7EB;
    color: var(--navy);
    background: #F7F9FD;
}

.btn-danger {
    border-color: #F5D7DA;
    color: var(--danger);
    background: var(--danger-soft);
}

.btn-danger:hover {
    border-color: #EABFC4;
    color: #A93640;
    background: #FBE3E5;
}

/* =========================
   EMPTY STATE / ACTIVITY
   ========================= */

.empty-state {
    padding: 34px 16px;
    text-align: center;
}

.empty-state-icon,
.empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 54px;
    height: 54px;
    margin: 0 auto 13px;
    border: 1px solid #E2EAF6;
    border-radius: 16px;
    color: var(--primary);
    background: #EFF4FC;
    font-size: 22px;
}

.empty-state h3 {
    margin-bottom: 6px;
    color: var(--navy);
    font-size: 13px;
    font-weight: 800;
}

.empty-state p {
    max-width: 360px;
    margin: 0 auto;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.65;
}

.activity-list {
    display: flex;
    flex-direction: column;
}

.activity-item {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 12px 0;
    border-bottom: 1px solid #EDF1F7;
}

.activity-item:last-child {
    border-bottom: 0;
}

.activity-dot {
    flex: 0 0 8px;
    width: 8px;
    height: 8px;
    margin-top: 5px;
    border-radius: 50%;
    background: #5A83C2;
    box-shadow: 0 0 0 4px #EDF3FC;
}

.activity-text {
    color: #46536A;
    font-size: 11px;
    line-height: 1.6;
}

.activity-time {
    margin-top: 4px;
    color: var(--muted-light);
    font-size: 9px;
}

/* =========================
   ALERT / INFO BOX
   ========================= */

.alert {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 12px 15px;
    margin-bottom: 17px;
    border: 1px solid transparent;
    border-radius: 11px;
    font-size: 12px;
    line-height: 1.55;
}

.alert-success {
    border-color: #CDEBDD;
    color: #207653;
    background: #EDF8F2;
}

.alert-error {
    border-color: #F4D4D7;
    color: #B83F4A;
    background: #FDF0F1;
}

.info-box {
    padding: 14px 16px;
    margin-bottom: 17px;
    border: 1px solid #D8E5F7;
    border-radius: 12px;
    color: #294875;
    background: #F0F5FC;
    font-size: 12px;
    line-height: 1.65;
}

.info-box.warn {
    border-color: #F3E2C3;
    color: #91621F;
    background: #FFF8EC;
}

/* =========================
   FORMS / FILTERS
   ========================= */

.form-card {
    width: 100%;
    max-width: 760px;
    padding: 23px;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    background: #FFFFFF;
    box-shadow: var(--shadow);
}

.form-group {
    margin-bottom: 17px;
}

.form-group label,
.form-label {
    display: block;
    margin-bottom: 7px;
    color: #34435D;
    font-size: 11px;
    font-weight: 800;
}

.form-control {
    display: block;
    width: 100%;
    min-height: 41px;
    padding: 10px 12px;
    border: 1px solid #DCE4EF;
    border-radius: 9px;
    outline: none;
    color: var(--text);
    background: #FFFFFF;
    font-family: inherit;
    font-size: 12px;
    line-height: 1.45;
    transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
}

.form-control::placeholder {
    color: #A2ADBD;
}

.form-control:focus {
    border-color: #83A6D9;
    outline: none;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(49,95,173,.11);
}

.form-control:disabled {
    color: #8995A8;
    background: #F4F6F9;
    cursor: not-allowed;
}

.form-hint {
    margin-top: 5px;
    color: var(--muted);
    font-size: 10px;
    line-height: 1.5;
}

.form-error {
    margin-top: 5px;
    color: var(--danger);
    font-size: 10px;
    line-height: 1.5;
}

.form-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 9px;
}

.filter-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 9px;
    padding: 12px;
    margin-bottom: 14px;
    border: 1px solid var(--border);
    border-radius: 12px;
    background: #FFFFFF;
}

.filter-bar .form-control {
    width: auto;
    min-width: 170px;
    max-width: 100%;
}

.action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr));
    gap: 15px;
}

.action-grid .form-card {
    max-width: none;
}

/* =========================
   CHECKLIST / DETAIL / TIMELINE
   ========================= */

.check-list {
    display: grid;
    gap: 8px;
}

.check-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 10px 12px;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: #FFFFFF;
    cursor: pointer;
    transition: border-color .15s ease, background .15s ease;
}

.check-item:hover {
    border-color: #C9D8EC;
    background: #FAFCFF;
}

.check-item input {
    flex: 0 0 auto;
    margin-top: 3px;
    accent-color: var(--primary);
}

.check-item small {
    display: block;
    margin-top: 3px;
    color: var(--muted);
    font-size: 10px;
}

details.inline-form summary {
    color: var(--primary);
    font-weight: 700;
    cursor: pointer;
}

details.inline-form form {
    min-width: min(260px, 100%);
    margin-top: 10px;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 200px), 1fr));
    gap: 14px;
    margin-bottom: 17px;
}

.detail-label {
    margin-bottom: 3px;
    color: var(--muted);
    font-size: 10px;
    font-weight: 600;
}

.detail-value {
    color: var(--navy);
    font-size: 12px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.detail-text {
    white-space: pre-line;
    line-height: 1.7;
}

.file-list,
.timeline {
    padding: 0;
    margin: 0;
    list-style: none;
}

.file-list li {
    padding: 7px 0;
    border-bottom: 1px solid #EDF1F7;
}

.file-list li:last-child {
    border-bottom: 0;
}

.timeline li {
    position: relative;
    padding: 9px 0 10px 17px;
    margin-left: 5px;
    border-left: 2px solid #DCE7F6;
}

.timeline li::before {
    position: absolute;
    top: 14px;
    left: -5px;
    width: 8px;
    height: 8px;
    border: 2px solid #FFFFFF;
    border-radius: 50%;
    background: #5A83C2;
    box-shadow: 0 0 0 1px #AFC4E2;
    content: "";
}

.timeline small {
    display: block;
    margin-top: 3px;
    color: var(--muted);
    font-size: 10px;
}

/* =========================
   PAGINATION
   ========================= */

.pagination {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    padding: 0;
    margin: 16px 0 0;
    list-style: none;
}

.page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 32px;
    min-height: 32px;
    padding: 5px 10px;
    border: 1px solid var(--border);
    border-radius: 8px;
    color: #52617A;
    background: #FFFFFF;
    font-size: 10px;
    transition: .15s ease;
}

.page-link:hover {
    border-color: #C7D6EB;
    color: var(--primary);
    background: #F7FAFF;
}

.page-item.active .page-link {
    border-color: var(--primary);
    color: #FFFFFF;
    background: var(--primary);
}

.page-item.disabled .page-link {
    color: #AAB4C2;
    background: #F7F8FA;
    cursor: not-allowed;
}

/* =========================
   PRINT DOCUMENT
   ========================= */

.kertas {
    width: 100%;
    max-width: 794px;
    padding: 48px 56px;
    border: 1px solid #E3E7EE;
    border-radius: 4px;
    color: #000000;
    background: #FFFFFF;
    font-family: "Times New Roman", serif;
    line-height: 1.5;
    box-sizing: border-box;
}

.kop {
    padding-bottom: 10px;
    margin-bottom: 18px;
    border-bottom: 3px double #000000;
    text-align: center;
}

.kop h2 {
    margin: 0;
    font-size: 20px;
    text-transform: uppercase;
}

.kop p {
    margin: 2px 0;
    font-size: 13px;
}

.kertas-meta td {
    padding: 1px 8px 1px 0;
    vertical-align: top;
}

.kertas-isi {
    margin: 16px 0;
    white-space: pre-line;
}

.ttd {
    margin-top: 32px;
    margin-left: 55%;
    text-align: left;
}

.ttd-ruang {
    height: 70px;
}

/* =========================
   RESPONSIVE — TABLET
   ========================= */

@media (max-width: 1100px) {
    :root {
        --sidebar-width: 235px;
    }

    .main-content {
        padding: 25px 24px 32px;
    }

    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .content-grid {
        grid-template-columns: minmax(0, 1fr) minmax(240px, .85fr);
    }
}

/* =========================
   RESPONSIVE — MOBILE
   ========================= */

@media (max-width: 768px) {
    .dashboard-wrapper {
        display: block;
        width: 100%;
    }

    .sidebar {
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        z-index: 1100;
        width: min(285px, 86vw);
        min-width: 0;
        height: 100dvh;
        min-height: 0;
        padding: 22px 16px 17px;
        overflow-y: auto;
        transform: translateX(-105%);
        transition: transform .25s ease;
        box-shadow: 12px 0 35px rgba(9, 22, 44, .22);
    }

    .sidebar.open {
        transform: translateX(0);
    }

    .main-content {
        width: 100%;
        padding: 19px 17px 28px;
        overflow-x: hidden;
    }

    .mobile-menu-button {
        display: inline-flex;
        flex: 0 0 39px;
    }

    .topbar {
        align-items: flex-start;
        gap: 10px;
        padding-bottom: 15px;
        margin-bottom: 22px;
    }

    .topbar-left {
        flex: 1;
        min-width: 0;
    }

    .page-heading h1 {
        font-size: 20px;
    }

    .page-heading p {
        font-size: 11px;
    }

    .topbar-right {
        gap: 7px;
    }

    .content-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .welcome-card {
        padding: 23px 22px;
    }

    .welcome-card h2 {
        font-size: 18px;
    }

    .panel {
        padding: 17px;
    }

    .form-card {
        padding: 19px;
    }

    .filter-bar {
        align-items: stretch;
    }

    .filter-bar .form-control {
        flex: 1 1 160px;
        min-width: 0;
    }
}

@media (max-width: 560px) {
    .main-content {
        padding: 16px 13px 24px;
    }

    .topbar {
        flex-wrap: wrap;
    }

    .topbar-right {
        margin-left: auto;
    }

    .topbar-date,
    .date-label {
        display: none;
    }

    .page-heading h1 {
        font-size: 18px;
    }

    .page-heading p {
        font-size: 10px;
    }

    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 21px;
    }

    .stat-card {
        padding: 13px;
        border-radius: 12px;
    }

    .stat-top {
        gap: 5px;
        margin-bottom: 11px;
    }

    .stat-label {
        font-size: 9px;
    }

    .stat-icon {
        flex-basis: 30px;
        width: 30px;
        height: 30px;
        border-radius: 9px;
        font-size: 13px;
    }

    .stat-number {
        font-size: 22px;
    }

    .stat-description {
        font-size: 9px;
    }

    .welcome-card {
        padding: 20px 17px;
        margin-bottom: 21px;
        border-radius: 15px;
    }

    .welcome-card h2 {
        font-size: 16px;
    }

    .welcome-card p {
        font-size: 10px;
    }

    .section {
        margin-bottom: 21px;
    }

    .section-heading h2,
    .section-title {
        font-size: 13px;
    }

    .panel {
        padding: 14px;
        border-radius: 12px;
    }

    .panel-header {
        margin-bottom: 13px;
    }

    .panel-title {
        font-size: 12px;
    }

    .panel-subtitle {
        font-size: 9px;
    }

    .form-card {
        padding: 15px;
    }

    .form-actions,
    .action-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .form-actions .btn,
    .form-actions button,
    .form-actions a {
        flex: 1 1 auto;
    }

    .filter-bar {
        padding: 10px;
        gap: 8px;
    }

    .filter-bar .form-control {
        flex: 1 1 100%;
        width: 100%;
    }

    .detail-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 11px;
    }

    .kertas {
        padding: 24px 18px;
    }
}

@media (max-width: 360px) {
    .stats-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .topbar-right .notification-button {
        width: 34px;
        height: 34px;
    }

    .welcome-card {
        padding: 17px 15px;
    }
}

/* =========================
   PRINT
   ========================= */

@media print {
    .sidebar,
    .topbar,
    .no-print,
    .alert,
    .mobile-menu-button {
        display: none !important;
    }

    .dashboard-wrapper {
        display: block !important;
        min-height: 0 !important;
    }

    .main-content {
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
        overflow: visible !important;
    }

    body {
        color: #000000 !important;
        background: #FFFFFF !important;
    }

    .kertas {
        max-width: none !important;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }
}
