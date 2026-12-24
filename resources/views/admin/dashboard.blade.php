<x-app-layout>
    <style>
        .simpus-shell {
            background: radial-gradient(circle at 0% 0%, #ede9fe 0%, #f5f3ff 42%, #f8fafc 100%);
            min-height: 100vh;
            padding: 1.25rem;
        }
        .simpus-frame {
            max-width: 1380px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border: 1px solid #e9d5ff;
            border-radius: 1.5rem;
            box-shadow: 0 24px 60px -24px rgba(79, 70, 229, 0.28);
            overflow: hidden;
            display: grid;
            grid-template-columns: 245px 1fr;
        }
        .simpus-sidebar {
            background: #ffffff;
            border-right: 1px solid #f1f5f9;
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1.5rem;
        }
        .simpus-main {
            padding: 1.35rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            min-width: 0;
        }
        .simpus-content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 300px;
            gap: 1.25rem;
            align-items: start;
        }
        .simpus-stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 0.85rem;
        }
        @media (max-width: 1200px) {
            .simpus-stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        @media (max-width: 1024px) {
            .simpus-frame {
                grid-template-columns: 1fr;
            }
            .simpus-sidebar {
                border-right: none;
                border-bottom: 1px solid #f1f5f9;
            }
            .simpus-content-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 640px) {
            .simpus-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>

    <div class="simpus-shell">
        <div class="simpus-frame">

            {{-- SIDEBAR KIRI --}}
            <aside class="simpus-sidebar">
                <div>
                    {{-- Brand --}}
                    <div style="display: flex; align-items: center; gap: 0.65rem; padding: 0 0.5rem 1.25rem 0.5rem; border-bottom: 1px solid #f1f5f9;">
                        <div style="width: 2.25rem; height: 2.25rem; border-radius: 0.7rem; background: linear-gradient(135deg, #6366f1, #8b5cf6); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: 1rem;">
                            S
                        </div>
                        <div>
                            <div style="font-weight: 800; color: #1e1b4b; font-size: 1rem; line-height: 1.1;">SIMPUS</div>
                            <div style="font-size: 0.7rem; color: #7c3aed; font-weight: 600;">Admin Workspace</div>
                        </div>
                    </div>

                    {{-- Menu Navigasi --}}
                    <nav style="margin-top: 1.15rem; display: flex; flex-direction: column; gap: 0.3rem; font-size: 0.875rem;">
                        <a href="{{ route('admin.dashboard') }}"
                           style="position: relative; display: flex; align-items: center; gap: 0.7rem; padding: 0.65rem 0.85rem; border-radius: 0.75rem; background: #f5f3ff; color: #5b21b6; font-weight: 700; text-decoration: none;">
                            <span style="position: absolute; left: 0; top: 20%; bottom: 20%; width: 4px; border-radius: 9999px; background: #6366f1;"></span>
                            Dashboard
                        </a>

                        <a href="{{ route('admin.categories.index') }}"
                           style="display: flex; align-items: center; gap: 0.7rem; padding: 0.65rem 0.85rem; border-radius: 0.75rem; color: #475569; font-weight: 500; text-decoration: none;">
                            Kategori Buku
                        </a>

                        <a href="{{ route('admin.books.index') }}"
                           style="display: flex; align-items: center; gap: 0.7rem; padding: 0.65rem 0.85rem; border-radius: 0.75rem; color: #475569; font-weight: 500; text-decoration: none;">
                            Katalog Buku
                        </a>

                        <a href="{{ route('admin.loans.index') }}"
                           style="display: flex; align-items: center; gap: 0.7rem; padding: 0.65rem 0.85rem; border-radius: 0.75rem; color: #475569; font-weight: 500; text-decoration: none;">
                            Transaksi Sirkulasi
                        </a>

                        <a href="{{ route('profile.edit') }}"
                           style="display: flex; align-items: center; gap: 0.7rem; padding: 0.65rem 0.85rem; border-radius: 0.75rem; color: #475569; font-weight: 500; text-decoration: none;">
                            Profil Admin
                        </a>
                    </nav>
                </div>

                {{-- Kartu Bawah Sidebar + Logout --}}
                <div style="display: flex; flex-direction: column; gap: 0.6rem;">
                    <div style="background: linear-gradient(160deg, #f5f3ff 0%, #eef2ff 100%); border: 1px solid #ddd6fe; border-radius: 1rem; padding: 1rem; text-align: center;">
                        <div style="font-size: 0.78rem; font-weight: 700; color: #4c1d95;">Aksi Cepat Sirkulasi</div>
                        <p style="font-size: 0.72rem; color: #6d28d9; margin: 0.3rem 0 0.75rem 0;">
                            Catat peminjaman atau cek buku terlambat.
                        </p>
                        <a href="{{ route('admin.loans.index') }}"
                           style="display: block; background: linear-gradient(90deg, #6366f1, #7c3aed); color: #fff; padding: 0.5rem 0.75rem; border-radius: 0.65rem; font-size: 0.78rem; font-weight: 700; text-decoration: none;">
                            Buka Sirkulasi &rarr;
                        </a>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                style="width: 100%; background: #ffffff; color: #dc2626; border: 1px solid #fecaca; padding: 0.58rem 0.75rem; border-radius: 0.7rem; font-size: 0.8rem; font-weight: 700; cursor: pointer;">
                            Keluar
                        </button>
                    </form>
                </div>
            </aside>

            {{-- AREA KONTEN KANAN --}}
            <div class="simpus-main">

                {{-- Topbar Search & User --}}
                <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
                    <form action="{{ route('admin.books.index') }}" method="GET" style="flex: 1; min-width: 220px; max-width: 420px;">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul buku, ISBN, atau anggota..."
                               style="width: 100%; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.85rem; padding: 0.58rem 1rem; font-size: 0.85rem; color: #0f172a; outline: none;">
                    </form>

                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.6rem;">
                        <a href="{{ route('admin.books.create') }}"
                           style="background: #ffffff; color: #4f46e5; border: 1px solid #c7d2fe; padding: 0.52rem 0.9rem; border-radius: 0.75rem; font-size: 0.82rem; font-weight: 700; text-decoration: none;">
                            + Tambah Buku
                        </a>
                        <a href="{{ route('admin.loans.index') }}"
                           style="background: #10b981; color: #ffffff; padding: 0.52rem 0.95rem; border-radius: 0.75rem; font-size: 0.82rem; font-weight: 700; text-decoration: none; box-shadow: 0 6px 14px -6px rgba(16,185,129,0.6);">
                            Catat Pinjaman
                        </a>
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 9999px; padding: 0.35rem 0.8rem; font-size: 0.8rem; font-weight: 600; color: #334155;">
                            {{ auth()->user()->name ?? 'Petugas Admin' }}
                        </div>
                    </div>
                </div>

                {{-- Banner Hero --}}
                <div style="position: relative; overflow: hidden; background: linear-gradient(115deg, #6366f1 0%, #7c3aed 55%, #8b5cf6 100%); border-radius: 1.25rem; padding: 1.5rem 1.75rem; color: #ffffff; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; box-shadow: 0 16px 32px -16px rgba(99,102,241,0.65);">
                    <div style="max-width: 660px;">
                        <div style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #e0e7ff;">
                            Hai, {{ auth()->user()->name ?? 'Petugas Admin' }}
                        </div>
                        <h1 style="font-size: 1.45rem; font-weight: 800; margin: 0.3rem 0; line-height: 1.25;">
                            Dashboard Operasional Perpustakaan (SIMPUS)
                        </h1>
                        <p style="font-size: 0.86rem; color: rgba(255,255,255,0.92); margin: 0;">
                            Ringkasan koleksi buku, anggota, dan sirkulasi peminjaman aktif.
                        </p>
                    </div>
                    <a href="{{ route('admin.loans.index') }}"
                       style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.35); color: #ffffff; padding: 0.55rem 1rem; border-radius: 0.75rem; font-size: 0.82rem; font-weight: 700; text-decoration: none;">
                        Kelola Sirkulasi
                    </a>
                </div>

                {{-- Grid 2 Kolom --}}
                <div class="simpus-content-grid">

                    <div style="display: flex; flex-direction: column; gap: 1.25rem; min-width: 0;">
                        {{-- 5 Kartu Statistik Sejajar --}}
                        <div class="simpus-stats-grid">
                            <div style="background: #ffffff; border-radius: 1rem; padding: 0.95rem 1rem; border: 1px solid #ede9fe;">
                                <div style="font-size: 0.66rem; font-weight: 700; text-transform: uppercase; color: #64748b;">Total Judul Buku</div>
                                <div style="font-size: 1.65rem; font-weight: 800; color: #1e1b4b; margin: 0.2rem 0; font-variant-numeric: tabular-nums;">{{ $totalBooks ?? 0 }}</div>
                                <div style="font-size: 0.72rem; color: #6366f1;">Kategori: {{ $totalCategories ?? 0 }} bidang</div>
                            </div>

                            <div style="background: #ffffff; border-radius: 1rem; padding: 0.95rem 1rem; border: 1px solid #ede9fe;">
                                <div style="font-size: 0.66rem; font-weight: 700; text-transform: uppercase; color: #64748b;">Stok Tersedia</div>
                                <div style="font-size: 1.65rem; font-weight: 800; color: #0f172a; margin: 0.2rem 0; font-variant-numeric: tabular-nums;">{{ $totalStock ?? 0 }}</div>
                                <div style="font-size: 0.72rem; color: #64748b;">Siap dipinjam di rak</div>
                            </div>

                            <div style="background: #ffffff; border-radius: 1rem; padding: 0.95rem 1rem; border: 1px solid #ede9fe;">
                                <div style="font-size: 0.66rem; font-weight: 700; text-transform: uppercase; color: #64748b;">Total Anggota</div>
                                <div style="font-size: 1.65rem; font-weight: 800; color: #0f172a; margin: 0.2rem 0; font-variant-numeric: tabular-nums;">{{ $totalMembers ?? 0 }}</div>
                                <div style="font-size: 0.72rem; color: #64748b;">Akun terdaftar</div>
                            </div>

                            <div style="background: #fffbeb; border-radius: 1rem; padding: 0.95rem 1rem; border: 1px solid #fde68a;">
                                <div style="font-size: 0.66rem; font-weight: 700; text-transform: uppercase; color: #b45309;">Sedang Dipinjam</div>
                                <div style="font-size: 1.65rem; font-weight: 800; color: #d97706; margin: 0.2rem 0; font-variant-numeric: tabular-nums;">{{ $activeLoans ?? 0 }}</div>
                                <div style="font-size: 0.72rem; color: #92400e;">Sirkulasi berjalan</div>
                            </div>

                            <div style="background: #fef2f2; border-radius: 1rem; padding: 0.95rem 1rem; border: 1px solid #fecaca;">
                                <div style="font-size: 0.66rem; font-weight: 700; text-transform: uppercase; color: #b91c1c;">Jatuh Tempo</div>
                                <div style="font-size: 1.65rem; font-weight: 800; color: #dc2626; margin: 0.2rem 0; font-variant-numeric: tabular-nums;">{{ $overdueLoans ?? 0 }}</div>
                                <div style="font-size: 0.72rem; color: #991b1b;">Perlu ditagih</div>
                            </div>
                        </div>

                        {{-- Tabel 5 Transaksi Terbaru --}}
                        <div style="background: #ffffff; border-radius: 1.15rem; border: 1px solid #ede9fe; overflow: hidden;">
                            <div style="padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9;">
                                <h2 style="font-size: 0.95rem; font-weight: 800; color: #1e1b4b; margin: 0;">5 Transaksi Sirkulasi Terbaru</h2>
                                <a href="{{ route('admin.loans.index') }}" style="font-size: 0.8rem; font-weight: 700; color: #6366f1; text-decoration: none;">
                                    Lihat Semua Transaksi &rarr;
                                </a>
                            </div>

                            <div style="overflow-x: auto;">
                                <table style="width: 100%; border-collapse: collapse; font-size: 0.84rem; text-align: left;">
                                    <thead>
                                        <tr style="background: #faf5ff; color: #6b21a8; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.04em;">
                                            <th style="padding: 0.75rem 1rem;">Peminjam</th>
                                            <th style="padding: 0.75rem 1rem;">Judul Buku</th>
                                            <th style="padding: 0.75rem 1rem;">Tgl Pinjam</th>
                                            <th style="padding: 0.75rem 1rem;">Jatuh Tempo</th>
                                            <th style="padding: 0.75rem 1rem;">Status</th>
                                            <th style="padding: 0.75rem 1rem; text-align: right;">Denda</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($recentLoans ?? [] as $loan)
                                            <tr style="border-top: 1px solid #f1f5f9;">
                                                <td style="padding: 0.8rem 1rem; font-weight: 600; color: #0f172a;">{{ $loan->user->name ?? '-' }}</td>
                                                <td style="padding: 0.8rem 1rem; color: #334155;">{{ $loan->book->title ?? '-' }}</td>
                                                <td style="padding: 0.8rem 1rem; color: #64748b; font-variant-numeric: tabular-nums;">{{ optional($loan->loan_date)->format('d/m/Y') }}</td>
                                                <td style="padding: 0.8rem 1rem; color: #64748b; font-variant-numeric: tabular-nums;">{{ optional($loan->due_date)->format('d/m/Y') }}</td>
                                                <td style="padding: 0.8rem 1rem;">
                                                    @if ($loan->status === 'dipinjam' && $loan->due_date < now()->startOfDay())
                                                        <span style="background:#fee2e2; color:#991b1b; padding:3px 9px; border-radius:9999px; font-weight:700; font-size:11px; display:inline-block;">Belum Kembali (Terlambat)</span>
                                                    @elseif ($loan->status === 'dipinjam')
                                                        <span style="background:#fef3c7; color:#92400e; padding:3px 9px; border-radius:9999px; font-weight:700; font-size:11px; display:inline-block;">Dipinjam</span>
                                                    @elseif ($loan->status === 'terlambat')
                                                        <span style="background:#fce7f3; color:#9d174d; padding:3px 9px; border-radius:9999px; font-weight:700; font-size:11px; display:inline-block;">Kembali Terlambat</span>
                                                    @else
                                                        <span style="background:#d1fae5; color:#065f46; padding:3px 9px; border-radius:9999px; font-weight:700; font-size:11px; display:inline-block;">Dikembalikan</span>
                                                    @endif
                                                </td>
                                                <td style="padding: 0.8rem 1rem; text-align: right; font-weight: 700; color: #0f172a; font-variant-numeric: tabular-nums;">
                                                    Rp {{ number_format($loan->fine, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" style="padding: 2rem; text-align: center; color: #64748b;">
                                                    Belum ada data transaksi peminjaman.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Panel Kanan --}}
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <div style="background: #ffffff; border-radius: 1.15rem; padding: 1.15rem; border: 1px solid #ede9fe;">
                            <div style="font-size: 0.9rem; font-weight: 800; color: #1e1b4b;">Status Sirkulasi</div>
                            <div style="font-size: 0.76rem; color: #64748b; margin-top: 0.15rem;">Ringkasan rasio peminjaman</div>

                            @php
                                $totalTrx = max(1, ($activeLoans ?? 0) + ($overdueLoans ?? 0));
                                $activePct = min(100, round((($activeLoans ?? 0) / $totalTrx) * 100));
                                $overduePct = min(100, round((($overdueLoans ?? 0) / max(1, ($totalBooks ?? 1))) * 100));
                            @endphp

                            <div style="margin-top: 0.9rem;">
                                <div style="display: flex; justify-content: space-between; font-size: 0.76rem; font-weight: 600; color: #334155;">
                                    <span>Dipinjam Aktif</span>
                                    <span>{{ $activeLoans ?? 0 }}</span>
                                </div>
                                <div style="height: 7px; background: #fef3c7; border-radius: 9999px; margin-top: 0.35rem; overflow: hidden;">
                                    <div style="width: {{ $activePct }}%; height: 100%; background: #f59e0b; border-radius: 9999px;"></div>
                                </div>
                            </div>

                            <div style="margin-top: 0.85rem;">
                                <div style="display: flex; justify-content: space-between; font-size: 0.76rem; font-weight: 600; color: #334155;">
                                    <span>Jatuh Tempo</span>
                                    <span>{{ $overdueLoans ?? 0 }}</span>
                                </div>
                                <div style="height: 7px; background: #fee2e2; border-radius: 9999px; margin-top: 0.35rem; overflow: hidden;">
                                    <div style="width: {{ $overduePct }}%; height: 100%; background: #ef4444; border-radius: 9999px;"></div>
                                </div>
                            </div>
                        </div>

                        <div style="background: #ffffff; border-radius: 1.15rem; padding: 1.15rem; border: 1px solid #ede9fe;">
                            <div style="font-size: 0.9rem; font-weight: 800; color: #1e1b4b; margin-bottom: 0.75rem;">Akses Cepat Modul</div>
                            <div style="display: flex; flex-direction: column; gap: 0.6rem;">
                                <a href="{{ route('admin.categories.index') }}" style="padding: 0.75rem 0.85rem; border-radius: 0.85rem; background: #f5f3ff; color: #4c1d95; text-decoration: none; display: block;">
                                    <div style="font-size: 0.82rem; font-weight: 700;">Kelola Kategori Buku &rarr;</div>
                                    <div style="font-size: 0.72rem; color: #6d28d9;">Tambah, ubah, dan hapus klasifikasi.</div>
                                </a>
                                <a href="{{ route('admin.books.index') }}" style="padding: 0.75rem 0.85rem; border-radius: 0.85rem; background: #eef2ff; color: #312e81; text-decoration: none; display: block;">
                                    <div style="font-size: 0.82rem; font-weight: 700;">Kelola Katalog Buku &rarr;</div>
                                    <div style="font-size: 0.72rem; color: #4338ca;">Manajemen stok, ISBN, dan sampul.</div>
                                </a>
                                <a href="{{ route('admin.loans.index') }}" style="padding: 0.75rem 0.85rem; border-radius: 0.85rem; background: #ecfdf5; color: #064e3b; text-decoration: none; display: block;">
                                    <div style="font-size: 0.82rem; font-weight: 700;">Sirkulasi Pinjam &amp; Kembali &rarr;</div>
                                    <div style="font-size: 0.72rem; color: #047857;">Pencatatan, pengembalian, &amp; denda.</div>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>