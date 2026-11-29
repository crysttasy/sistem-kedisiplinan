<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Sistem Kedisiplinan</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/komponen.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tema.css') }}">
    <link rel="stylesheet" href="{{ asset('css/percantik.css') }}?v=1">

    {{-- LOGOUT MODAL STYLE --}}
    <style>
        [hidden] {
            display: none !important;
        }

        /* Dropdown ganti role (mode) di sidebar - dibuat sendiri agar daftar pilihan ikut gelap */
        .role-switch {
            margin: 14px 0 12px;
        }

        .role-switch-label {
            display: block;
            margin-bottom: 7px;
            padding-left: 2px;
            color: rgba(255, 255, 255, 0.55);
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .role-dropdown {
            position: relative;
        }

        .role-dropdown-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
            padding: 10px 13px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.07);
            color: #ffffff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .role-dropdown-btn:hover,
        .role-dropdown.open .role-dropdown-btn {
            border-color: rgba(255, 255, 255, 0.32);
            background: rgba(255, 255, 255, 0.12);
        }

        .role-dropdown-btn:focus-visible {
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.16);
        }

        .role-dropdown-btn svg {
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }

        .role-dropdown.open .role-dropdown-btn svg {
            transform: rotate(180deg);
        }

        .role-dropdown-menu {
            position: absolute;
            right: 0;
            bottom: calc(100% + 6px);
            left: 0;
            z-index: 50;
            max-height: 260px;
            margin: 0;
            padding: 6px;
            overflow-y: auto;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 12px;
            background: #122646;
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.38);
            list-style: none;
        }

        .role-dropdown-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
            padding: 9px 11px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: rgba(255, 255, 255, 0.82);
            font-family: inherit;
            font-size: 13px;
            text-align: left;
            cursor: pointer;
        }

        .role-dropdown-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .role-dropdown-item.active {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            font-weight: 700;
        }

        /* Foto profil di avatar sidebar */
        .sidebar-avatar {
            overflow: hidden;
        }

        .sidebar-avatar-img {
            display: block;
            width: 100%;
            height: 100%;
            border-radius: inherit;
            object-fit: cover;
        }

        /* Profil Administrator: area nama di sidebar jadi tautan */
        .sidebar-user-link {
            color: inherit;
            text-decoration: none;
            border-radius: 12px;
            transition: background-color 0.2s ease;
        }

        .sidebar-user-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
        }

        .logout-modal {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .logout-modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(12, 27, 48, 0.58);
            backdrop-filter: blur(4px);
        }

        .logout-modal-dialog {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 410px;
            padding: 30px;
            border: 1px solid #e5ebf3;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 20px 60px rgba(15, 35, 65, 0.2);
            text-align: center;
            animation: logoutModalIn 0.2s ease;
        }

        @keyframes logoutModalIn {
            from {
                opacity: 0;
                transform: translateY(10px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .logout-modal-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin: 0 auto 18px;
            border-radius: 16px;
            background: #fff1ed;
            color: #d65b45;
        }

        .logout-modal-icon svg {
            width: 27px;
            height: 27px;
        }

        .logout-modal-dialog h2 {
            margin: 0 0 10px;
            color: #19365e;
            font-size: 21px;
            font-weight: 750;
        }

        .logout-modal-dialog p {
            margin: 0;
            color: #718096;
            font-size: 13px;
            line-height: 1.8;
        }

        .logout-modal-actions {
            display: flex;
            justify-content: center;
            gap: 11px;
            margin-top: 25px;
        }

        .logout-modal-actions button {
            min-width: 115px;
            min-height: 42px;
            padding: 10px 17px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .logout-cancel {
            border: 1px solid #dce4ee;
            background: #ffffff;
            color: #53657d;
        }

        .logout-cancel:hover {
            background: #f3f6fa;
        }

        .logout-confirm {
            border: 1px solid #c84b42;
            background: #c84b42;
            color: #ffffff;
        }

        .logout-confirm:hover {
            border-color: #ad3932;
            background: #ad3932;
        }

        .logout-confirm:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        @media (max-width: 480px) {
            .logout-modal-dialog {
                padding: 25px 20px;
            }

            .logout-modal-actions {
                flex-direction: column-reverse;
            }

            .logout-modal-actions button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

@php
    $roleName = trim($__env->yieldContent('role'));
    $menu = config('menu')[$roleName] ?? [];
    $authUser = auth()->user();
    $userName = $authUser?->name ?? 'Preview Pengguna';

    // Mode role: daftar role yang dimiliki dan role yang sedang aktif
    $roleList  = $authUser ? \App\Support\RoleAktif::daftar($authUser) : [];
    $roleAktif = $authUser ? \App\Support\RoleAktif::aktif($authUser) : '';
    $adalahSuper = \App\Support\RoleAktif::adalahSuperAdmin($authUser);
    $fotoUrl = ($adalahSuper && $authUser && $authUser->foto)
        ? route('profil.foto') . '?v=' . ($authUser->updated_at?->timestamp ?? 0)
        : null;
@endphp

<div class="dashboard-wrapper">

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">

        {{-- BRAND --}}
        <div class="brand">
            <div class="brand-logo">67</div>

            <div>
                <div class="brand-name">SI Kedisiplinan</div>
                <div class="brand-description">SMP Negeri 67 Bandung</div>
            </div>
        </div>

        {{-- MENU BERDASARKAN ROLE --}}
        @foreach ($menu as $group)
            <div class="sidebar-section">

                <div class="sidebar-label">
                    {{ $group['label'] }}
                </div>

                <ul class="sidebar-menu">
                    @foreach ($group['items'] as $item)
                        @php
                            $hasRoute = !empty($item['route'])
                                && Route::has($item['route']);

                            $href = $hasRoute
                                ? route($item['route'])
                                : '#';

                            $active = $hasRoute
                                && request()->routeIs($item['route']);
                        @endphp

                        <li>
                            <a
                                href="{{ $href }}"
                                class="sidebar-link {{ $active ? 'active' : '' }}"
                                @if ($active) aria-current="page" @endif
                            >
                                <span class="sidebar-icon">
                                    {!! $item['icon'] !!}
                                </span>

                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

            </div>
        @endforeach

        {{-- PROFIL PENGGUNA --}}
        <div class="sidebar-bottom">

            @if ($adalahSuper)
                {{-- Khusus akun Administrator: klik untuk membuka halaman Profil --}}
                <a href="{{ route('profil') }}" class="sidebar-user sidebar-user-link" title="Profil Administrator">

                    <div class="sidebar-avatar">
                        @if ($fotoUrl)
                            <img src="{{ $fotoUrl }}" alt="" class="sidebar-avatar-img">
                        @else
                            {{ strtoupper(mb_substr($userName, 0, 1)) }}
                        @endif
                    </div>

                    <div class="sidebar-user-info">
                        <div class="sidebar-user-name">
                            {{ $userName }}
                        </div>

                        <div class="sidebar-user-role">
                            {{ $roleAktif ?: $roleName }} &middot; Profil
                        </div>
                    </div>

                </a>
            @else
                <div class="sidebar-user">

                    <div class="sidebar-avatar">
                        @if ($fotoUrl)
                            <img src="{{ $fotoUrl }}" alt="" class="sidebar-avatar-img">
                        @else
                            {{ strtoupper(mb_substr($userName, 0, 1)) }}
                        @endif
                    </div>

                    <div class="sidebar-user-info">
                        <div class="sidebar-user-name">
                            {{ $userName }}
                        </div>

                        <div class="sidebar-user-role">
                            {{ $roleAktif ?: $roleName }}
                        </div>
                    </div>

                </div>
            @endif

            {{-- GANTI ROLE (hanya tampil jika punya lebih dari satu role) --}}
            @if (count($roleList) > 1)
                <form method="POST" action="{{ route('ganti-role') }}" class="role-switch" id="roleSwitchForm">
                    @csrf
                    <input type="hidden" name="role" id="roleSwitchInput" value="{{ $roleAktif }}">

                    <span class="role-switch-label">Masuk sebagai</span>

                    <div class="role-dropdown" id="roleDropdown">
                        <button type="button" class="role-dropdown-btn" id="roleDropdownBtn"
                                aria-haspopup="true" aria-expanded="false">
                            <span>{{ $roleAktif }}</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>

                        <ul class="role-dropdown-menu" id="roleDropdownMenu" hidden>
                            @foreach ($roleList as $r)
                                <li>
                                    <button type="button"
                                            class="role-dropdown-item {{ $r === $roleAktif ? 'active' : '' }}"
                                            data-role="{{ $r }}">
                                        <span>{{ $r }}</span>
                                        @if ($r === $roleAktif)
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        @endif
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </form>
            @endif

            {{-- TOMBOL LOGOUT --}}
            <form
                action="{{ route('logout') }}"
                method="POST"
                id="logoutForm"
            >
                @csrf

                <button
                    type="button"
                    class="btn btn-outline"
                    id="logoutButton"
                >
                    <svg
                        width="17"
                        height="17"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M10 17l5-5-5-5"></path>
                        <path d="M15 12H3"></path>
                        <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path>
                    </svg>

                    <span>Keluar</span>
                </button>
            </form>

        </div>

    </aside>

    {{-- OVERLAY MOBILE --}}
    <button
        type="button"
        class="sidebar-overlay"
        id="sidebarOverlay"
        aria-label="Tutup menu navigasi"
        hidden
    ></button>

    {{-- MAIN CONTENT --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div class="topbar-left">

                {{-- TOMBOL MENU MOBILE --}}
                <button
                    type="button"
                    class="mobile-menu-button"
                    id="mobileMenuButton"
                    aria-label="Buka menu navigasi"
                    aria-controls="sidebar"
                    aria-expanded="false"
                >
                    <svg
                        width="22"
                        height="22"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        aria-hidden="true"
                    >
                        <line x1="4" y1="6" x2="20" y2="6"></line>
                        <line x1="4" y1="12" x2="20" y2="12"></line>
                        <line x1="4" y1="18" x2="20" y2="18"></line>
                    </svg>
                </button>

                {{-- JUDUL HALAMAN --}}
                <div class="page-heading">
                    <h1>@yield('heading')</h1>
                    <p>@yield('subheading')</p>
                </div>

            </div>

        </header>

        {{-- SESSION ALERT --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- PAGE CONTENT --}}
        @yield('content')

    </main>

    {{-- MODAL KONFIRMASI LOGOUT --}}
    <div
        class="logout-modal"
        id="logoutModal"
        hidden
    >

        <div
            class="logout-modal-backdrop"
            id="logoutBackdrop"
        ></div>

        <div
            class="logout-modal-dialog"
            role="dialog"
            aria-modal="true"
            aria-labelledby="logoutTitle"
            aria-describedby="logoutDescription"
            tabindex="-1"
        >

            <div class="logout-modal-icon">
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M10 17l5-5-5-5"></path>
                    <path d="M15 12H3"></path>
                    <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path>
                </svg>
            </div>

            <h2 id="logoutTitle">
                Keluar dari akun?
            </h2>

            <p id="logoutDescription">
                Apakah Anda yakin ingin keluar dari Sistem Informasi
                Kedisiplinan? Sesi login Anda akan diakhiri dan
                Anda perlu masuk kembali untuk menggunakan sistem.
            </p>

            <div class="logout-modal-actions">

                <button
                    type="button"
                    class="logout-cancel"
                    id="cancelLogout"
                >
                    Batal
                </button>

                <button
                    type="button"
                    class="logout-confirm"
                    id="confirmLogout"
                >
                    Ya, Keluar
                </button>

            </div>

        </div>

    </div>

</div>

{{-- LIVE SEARCH --}}
@include('partials.live-search')

{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // =================================================
    // SIDEBAR MOBILE
    // =================================================

    const sidebar = document.getElementById('sidebar');
    const menuButton = document.getElementById('mobileMenuButton');
    const overlay = document.getElementById('sidebarOverlay');

    if (sidebar && menuButton && overlay) {

        function openSidebar() {
            sidebar.classList.add('open');
            overlay.hidden = false;

            menuButton.setAttribute('aria-expanded', 'true');
            menuButton.setAttribute(
                'aria-label',
                'Tutup menu navigasi'
            );

            document.body.classList.add('sidebar-open');
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.hidden = true;

            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute(
                'aria-label',
                'Buka menu navigasi'
            );

            document.body.classList.remove('sidebar-open');
        }

        menuButton.addEventListener('click', function () {
            if (sidebar.classList.contains('open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });

        overlay.addEventListener('click', closeSidebar);

        sidebar.querySelectorAll('.sidebar-link').forEach(function (link) {
            link.addEventListener('click', closeSidebar);
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });
    }



    // =================================================
    // DROPDOWN GANTI ROLE
    // =================================================

    const roleDropdown = document.getElementById('roleDropdown');
    const roleDropdownBtn = document.getElementById('roleDropdownBtn');
    const roleDropdownMenu = document.getElementById('roleDropdownMenu');
    const roleSwitchForm = document.getElementById('roleSwitchForm');
    const roleSwitchInput = document.getElementById('roleSwitchInput');

    if (roleDropdown && roleDropdownBtn && roleDropdownMenu && roleSwitchForm && roleSwitchInput) {

        function setRoleMenu(open) {
            roleDropdownMenu.hidden = !open;
            roleDropdown.classList.toggle('open', open);
            roleDropdownBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        roleDropdownBtn.addEventListener('click', function () {
            setRoleMenu(roleDropdownMenu.hidden);
        });

        roleDropdownMenu.querySelectorAll('.role-dropdown-item').forEach(function (item) {
            item.addEventListener('click', function () {
                const role = item.getAttribute('data-role');

                if (role === roleSwitchInput.value) {
                    setRoleMenu(false);
                    return;
                }

                roleSwitchInput.value = role;
                HTMLFormElement.prototype.submit.call(roleSwitchForm);
            });
        });

        document.addEventListener('click', function (event) {
            if (!roleDropdown.contains(event.target)) {
                setRoleMenu(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setRoleMenu(false);
            }
        });
    }



    // =================================================
    // LOGOUT CONFIRMATION
    // =================================================

    const logoutButton = document.getElementById('logoutButton');
    const logoutModal = document.getElementById('logoutModal');
    const logoutForm = document.getElementById('logoutForm');

    const cancelLogout = document.getElementById('cancelLogout');
    const confirmLogout = document.getElementById('confirmLogout');
    const logoutBackdrop = document.getElementById('logoutBackdrop');

    const modalDialog = logoutModal
        ? logoutModal.querySelector('.logout-modal-dialog')
        : null;

    if (
        logoutButton &&
        logoutModal &&
        logoutForm &&
        cancelLogout &&
        confirmLogout &&
        logoutBackdrop &&
        modalDialog
    ) {
        let previousFocus = null;
        let isSubmitting = false;

        function openLogoutModal() {
            if (isSubmitting) return;

            previousFocus = document.activeElement;

            logoutModal.hidden = false;
            document.body.style.overflow = 'hidden';

            cancelLogout.focus();
        }

        function closeLogoutModal() {
            if (isSubmitting) return;

            logoutModal.hidden = true;
            document.body.style.overflow = '';

            if (previousFocus) {
                previousFocus.focus();
            }
        }

        // Buka modal
        logoutButton.addEventListener('click', function () {
            openLogoutModal();
        });

        // Batalkan logout
        cancelLogout.addEventListener('click', function () {
            closeLogoutModal();
        });

        // Klik backdrop
        logoutBackdrop.addEventListener('click', function () {
            closeLogoutModal();
        });

        // Konfirmasi logout
        confirmLogout.addEventListener('click', function () {
            if (isSubmitting) return;

            isSubmitting = true;

            confirmLogout.disabled = true;
            cancelLogout.disabled = true;
            logoutButton.disabled = true;

            confirmLogout.textContent = 'Memproses...';

            // Submit form secara native
            HTMLFormElement.prototype.submit.call(logoutForm);
        });

        // Keyboard
        document.addEventListener('keydown', function (event) {
            if (logoutModal.hidden) return;

            if (event.key === 'Escape') {
                closeLogoutModal();
            }

            if (event.key === 'Tab') {
                const focusable = [
                    cancelLogout,
                    confirmLogout
                ];

                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (
                    event.shiftKey &&
                    document.activeElement === first
                ) {
                    event.preventDefault();
                    last.focus();
                } else if (
                    !event.shiftKey &&
                    document.activeElement === last
                ) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });
    }

});
</script>

    @php($kunciHalaman = \App\Support\DataBerantai::kunciHalaman(request()))
    @if ($kunciHalaman)
        <script>window.KUNCI = @json($kunciHalaman);</script>
    @endif
    <script src="{{ asset('js/ui.js') }}?v=2" defer></script>
</body>
</html>