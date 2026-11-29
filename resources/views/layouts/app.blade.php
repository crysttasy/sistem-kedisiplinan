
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
    $userName = auth()->user()?->name ?? 'Preview Pengguna';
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

            <div class="sidebar-user">

                <div class="sidebar-avatar">
                    {{ strtoupper(mb_substr($userName, 0, 1)) }}
                </div>

                <div class="sidebar-user-info">
                    <div class="sidebar-user-name">
                        {{ $userName }}
                    </div>

                    <div class="sidebar-user-role">
                        {{ $roleName }}
                    </div>
                </div>

            </div>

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
