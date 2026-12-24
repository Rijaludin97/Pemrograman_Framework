<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk - SIMPUS DIGITAL</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 1.5rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #1E1B4B;
            background:
                radial-gradient(circle at 12% 14%, rgba(139, 92, 246, 0.16) 0%, transparent 42%),
                radial-gradient(circle at 88% 86%, rgba(109, 40, 217, 0.14) 0%, transparent 46%),
                #F3F0FF;
        }
        .split-shell {
            width: 100%;
            max-width: 980px;
            background: #FFFFFF;
            border-radius: 1.65rem;
            padding: 1.15rem;
            border: 1px solid #E9D5FF;
            box-shadow: 0 28px 65px -28px rgba(91, 33, 182, 0.25);
            display: grid;
            grid-template-columns: minmax(320px, 1.04fr) 1fr;
            gap: 1.5rem;
            align-items: stretch;
        }
        @media (max-width: 820px) {
            .split-shell {
                grid-template-columns: 1fr;
                padding: 0.95rem;
            }
        }
        .visual-panel {
            border-radius: 1.3rem;
            padding: 1.85rem 1.65rem;
            color: #FFFFFF;
            background:
                radial-gradient(circle at 88% 12%, rgba(196, 181, 253, 0.34) 0%, transparent 46%),
                linear-gradient(145deg, #5B21B6 0%, #7C3AED 55%, #6D28D9 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1.35rem;
            box-shadow: 0 18px 34px -18px rgba(91, 33, 182, 0.55);
        }
        .role-picker {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.65rem;
        }
        .role-card {
            text-align: left;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.26);
            border-radius: 0.95rem;
            padding: 0.8rem 0.9rem;
            color: #FFFFFF;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.16s ease;
        }
        .role-card:hover { background: rgba(255, 255, 255, 0.22); }
        .role-card.active {
            background: #FFFFFF;
            color: #5B21B6;
            border-color: #FFFFFF;
            box-shadow: 0 12px 24px -10px rgba(30, 27, 75, 0.35);
        }
        .role-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.88rem;
            font-weight: 800;
        }
        .role-sub {
            display: block;
            font-size: 0.72rem;
            margin-top: 0.22rem;
            opacity: 0.88;
        }
        .illustration-box {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            border-radius: 1.15rem;
            padding: 1.1rem;
            display: flex;
            align-items: flex-start;
            gap: 0.95rem;
        }
        .feature-list {
            margin: 0.45rem 0 0 0;
            padding-left: 1rem;
            font-size: 0.75rem;
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.94);
        }
        .form-panel {
            padding: 1.5rem 1.5rem 1.5rem 0.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
        }
        @media (max-width: 820px) {
            .form-panel { padding: 1rem 0.65rem 1.15rem 0.65rem; }
        }
        .brand-row {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            margin: 0 auto 0.65rem auto;
            font-weight: 800;
            font-size: 1.15rem;
            color: #5B21B6;
        }
        .field-input {
            width: 100%;
            padding: 0.82rem 1rem;
            border-radius: 0.75rem;
            border: 1px solid #DDD6FE;
            background: #FAF8FF;
            font-family: inherit;
            font-size: 0.9rem;
            color: #1E1B4B;
            outline: none;
        }
        .field-input:focus {
            background: #FFFFFF;
            border-color: #7C3AED;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.16);
        }
        .pass-wrap { position: relative; }
        .pass-wrap .field-input { padding-right: 2.8rem; }
        .eye-btn {
            position: absolute;
            right: 0.65rem;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #6D28D9;
            cursor: pointer;
            padding: 0.25rem 0.45rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .btn-login {
            width: 100%;
            border: none;
            border-radius: 0.75rem;
            padding: 0.88rem 1.2rem;
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 700;
            color: #FFFFFF;
            cursor: pointer;
            background: linear-gradient(135deg, #6D28D9 0%, #7C3AED 55%, #5B21B6 100%);
            box-shadow: 0 12px 24px -10px rgba(109, 40, 217, 0.65);
        }
        .secondary-links {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.65rem;
            margin-top: 0.65rem;
        }
        .ghost-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.68rem 0.85rem;
            border-radius: 0.75rem;
            border: 1px solid #DDD6FE;
            background: #FAF8FF;
            color: #5B21B6;
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .is-hidden { display: none; }
    </style>
</head>
<body>
    <div class="split-shell">
        <div class="visual-panel">
            <div>
                <div style="display: inline-flex; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; background: rgba(255,255,255,0.18); padding: 0.32rem 0.72rem; border-radius: 9999px; margin-bottom: 1rem;">
                    Pilih Peran Masuk
                </div>

                <h2 id="panelHeading" style="margin: 0; font-size: 1.85rem; line-height: 1.15; font-weight: 800;">
                    Masuk sebagai Member
                </h2>
                <p id="panelDesc" style="margin: 0.65rem 0 1.25rem 0; font-size: 0.86rem; line-height: 1.55; color: rgba(255,255,255,0.9);">
                    Jelajahi katalog buku, cek ketersediaan stok, dan pantau riwayat peminjaman serta denda Anda.
                </p>

                <div class="role-picker" role="tablist">
                    <button type="button" class="role-card active" data-role="member" onclick="selectRole('member')">
                        <span class="role-title"><span>Member</span><span>&rarr;</span></span>
                        <span class="role-sub">Katalog &amp; Riwayat</span>
                    </button>
                    <button type="button" class="role-card" data-role="admin" onclick="selectRole('admin')">
                        <span class="role-title"><span>Admin</span><span>&rarr;</span></span>
                        <span class="role-sub">Kelola Buku &amp; Sirkulasi</span>
                    </button>
                </div>
            </div>

            <div class="illustration-box">
                <div style="width: 3.1rem; height: 3.1rem; border-radius: 0.9rem; background: rgba(255,255,255,0.22); display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: 800; font-size: 1rem;">
                    <span id="roleBadge">MB</span>
                </div>
                <div style="font-size: 0.78rem; line-height: 1.45; color: rgba(255,255,255,0.95);">
                    <strong id="roleHintTitle" style="display: block; font-size: 0.85rem;">Layanan Anggota</strong>

                    <ul id="featuresMember" class="feature-list">
                        <li>Cari judul, penulis, dan kategori buku</li>
                        <li>Cek batas kembali &amp; riwayat denda</li>
                    </ul>

                    <ul id="featuresAdmin" class="feature-list is-hidden">
                        <li>Tambah &amp; kelola kategori serta koleksi buku</li>
                        <li>Proses peminjaman, pengembalian &amp; denda</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="form-panel">
            <div style="text-align: center; margin-bottom: 1.35rem;">
                <div class="brand-row">
                    <span style="width: 1.85rem; height: 1.85rem; border-radius: 0.55rem; background: linear-gradient(135deg, #6D28D9, #7C3AED); color: #FFFFFF; display: inline-flex; align-items: center; justify-content: center; font-size: 0.9rem;">S</span>
                    SIMPUS DIGITAL
                </div>

                <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800; color: #1E1B4B;">
                    Selamat Datang Kembali
                </h1>
                <p style="margin: 0.3rem 0 0 0; font-size: 0.84rem; color: #64748B;">
                    Silakan masuk ke akun perpustakaan Anda
                </p>
            </div>

            @if (session('status'))
                <div style="background: #F3E8FF; color: #5B21B6; border: 1px solid #DDD6FE; padding: 0.7rem 0.9rem; border-radius: 0.75rem; font-size: 0.8rem; margin-bottom: 1rem;">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; padding: 0.7rem 0.9rem; border-radius: 0.75rem; font-size: 0.8rem; margin-bottom: 1rem;">
                    <ul style="margin: 0; padding-left: 1.15rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" style="display: flex; flex-direction: column; gap: 0.9rem;">
                @csrf
                <input type="hidden" id="login_role" name="login_role" value="{{ old('login_role', 'member') }}">

                <input
                    id="email"
                    type="email"
                    name="email"
                    class="field-input"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Email anggota (mis. member@perpus.local)"
                    oninput="syncRoleFromEmail(this.value)"
                >

                <div>
                    <div class="pass-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="field-input"
                            required
                            autocomplete="current-password"
                            placeholder="Kata sandi"
                        >
                        <button type="button" class="eye-btn" onclick="togglePassword()">Lihat</button>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 0.45rem; font-size: 0.78rem;">
                        <label for="remember_me" style="display: inline-flex; align-items: center; gap: 0.4rem; color: #64748B; cursor: pointer;">
                            <input id="remember_me" type="checkbox" name="remember" style="accent-color: #7C3AED;">
                            <span>Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" style="color: #6D28D9; font-weight: 600; text-decoration: none;">
                                Lupa Kata Sandi?
                            </a>
                        @endif
                    </div>
                </div>

                <button id="submitBtn" type="submit" class="btn-login">Masuk Member</button>
            </form>

            <div style="display: flex; align-items: center; gap: 0.75rem; margin: 1.1rem 0 0.35rem 0; color: #8B5CF6; font-size: 0.75rem;">
                <span style="flex: 1; height: 1px; background: #EDE9FE;"></span>
                <span>atau</span>
                <span style="flex: 1; height: 1px; background: #EDE9FE;"></span>
            </div>

            <div class="secondary-links">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="ghost-pill">Daftar Anggota</a>
                @endif
                <button type="button" id="toggleRoleBtn" class="ghost-pill" onclick="toggleRole()">Mode Admin</button>
            </div>
        </div>
    </div>

    <p style="margin: 1rem 0 0 0; font-size: 0.75rem; color: #6D28D9;">
        &copy; {{ date('Y') }} Sistem Informasi Manajemen Perpustakaan.
    </p>

    <script>
        function selectRole(role) {
            const isAdmin = role === 'admin';
            document.getElementById('login_role').value = role;

            document.querySelectorAll('.role-card').forEach(card => {
                card.classList.toggle('active', card.dataset.role === role);
            });

            document.getElementById('panelHeading').textContent = isAdmin ? 'Masuk sebagai Admin' : 'Masuk sebagai Member';
            document.getElementById('panelDesc').textContent = isAdmin
                ? 'Kelola dashboard, kategori buku, koleksi pustaka, dan transaksi sirkulasi anggota.'
                : 'Jelajahi katalog buku, cek ketersediaan stok, dan pantau riwayat peminjaman serta denda Anda.';
            document.getElementById('roleBadge').textContent = isAdmin ? 'AD' : 'MB';
            document.getElementById('roleHintTitle').textContent = isAdmin ? 'Panel Petugas Admin' : 'Layanan Anggota';

            document.getElementById('featuresMember').classList.toggle('is-hidden', isAdmin);
            document.getElementById('featuresAdmin').classList.toggle('is-hidden', !isAdmin);

            document.getElementById('email').placeholder = isAdmin
                ? 'Email petugas (mis. admin@perpus.local)'
                : 'Email anggota (mis. member@perpus.local)';
            document.getElementById('submitBtn').textContent = isAdmin ? 'Masuk Admin' : 'Masuk Member';
            document.getElementById('toggleRoleBtn').textContent = isAdmin ? 'Mode Member' : 'Mode Admin';
        }

        function toggleRole() {
            selectRole(document.getElementById('login_role').value === 'admin' ? 'member' : 'admin');
        }

        function syncRoleFromEmail(value) {
            const email = (value || '').trim().toLowerCase();
            if (email.startsWith('admin@') || email.includes('admin')) {
                selectRole('admin');
            }
        }

        function togglePassword() {
            const input = document.getElementById('password');
            const btn = document.querySelector('.eye-btn');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Sembunyi' : 'Lihat';
        }

        const emailEl = document.getElementById('email');
        selectRole(document.getElementById('login_role').value || 'member');
        if (emailEl && emailEl.value) syncRoleFromEmail(emailEl.value);
    </script>
</body>
</html>