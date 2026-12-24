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
            background: rgba(255, 255, 255, 0.92);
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
        @media (max-width: 1024px) {
            .simpus-frame {
                grid-template-columns: 1fr;
            }
            .simpus-sidebar {
                border-right: none;
                border-bottom: 1px solid #f1f5f9;
            }
        }
    </style>

    <div class="simpus-shell">
        <div class="simpus-frame">
            @include('admin.partials.sidebar')

            <div class="simpus-main">
                {{-- Header Banner + Tombol Kembali ke Dashboard --}}
                <div style="background: linear-gradient(115deg, #6366f1 0%, #7c3aed 55%, #8b5cf6 100%); border-radius: 1.25rem; padding: 1.35rem 1.6rem; color: #ffffff; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; box-shadow: 0 16px 32px -16px rgba(99,102,241,0.55);">
                    <div>
                        <h1 style="font-size: 1.35rem; font-weight: 800; margin: 0;">
                            {{ __('Transaksi Sirkulasi Peminjaman & Pengembalian') }}
                        </h1>
                        <p style="font-size: 0.85rem; color: rgba(255,255,255,0.9); margin: 0.25rem 0 0 0;">
                            Pencatatan sirkulasi peminjaman, batas jatuh tempo, dan kalkulasi denda otomatis.
                        </p>
                    </div>

                    <a href="{{ route('admin.dashboard') }}"
                       style="background: rgba(255,255,255,0.18); color: #ffffff; border: 1px solid rgba(255,255,255,0.35); padding: 0.55rem 0.95rem; border-radius: 0.75rem; font-size: 0.84rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem;">
                        &larr; Kembali ke Dashboard
                    </a>
                </div>

                {{-- Flash Message --}}
                @if (session('success'))
                    <div style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 0.75rem 1rem; border-radius: 0.85rem; font-size: 0.875rem; font-weight: 500;">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div style="background-color: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 0.75rem 1rem; border-radius: 0.85rem; font-size: 0.875rem; font-weight: 500;">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Form Catat Peminjaman Baru --}}
                <div style="background-color: #ffffff; padding: 1.35rem; border-radius: 1.15rem; border: 1px solid #ede9fe; box-shadow: 0 6px 18px -14px rgba(79,70,229,0.2);">
                    <h2 style="font-size: 0.98rem; font-weight: 800; color: #0f172a; margin: 0 0 1rem 0;">
                        Catat Transaksi Peminjaman Baru
                    </h2>

                    <form action="{{ route('admin.loans.store') }}" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 0.9rem; align-items: flex-end;">
                        @csrf
                        <div>
                            <label for="user_id" style="display: block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; margin-bottom: 0.35rem;">
                                Pilih Anggota
                            </label>
                            <select name="user_id" id="user_id" required style="width: 100%; padding: 0.58rem 0.8rem; border-radius: 0.7rem; border: 1px solid #cbd5e1; font-size: 0.875rem; background-color: #ffffff;">
                                <option value="">-- Pilih Anggota --</option>
                                @foreach ($members as $member)
                                    <option value="{{ $member->id }}">
                                        {{ $member->member_code ? '['.$member->member_code.'] ' : '' }}{{ $member->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="book_id" style="display: block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; margin-bottom: 0.35rem;">
                                Pilih Buku (Stok Tersedia)
                            </label>
                            <select name="book_id" id="book_id" required style="width: 100%; padding: 0.58rem 0.8rem; border-radius: 0.7rem; border: 1px solid #cbd5e1; font-size: 0.875rem; background-color: #ffffff;">
                                <option value="">-- Pilih Buku --</option>
                                @foreach ($books as $book)
                                    <option value="{{ $book->id }}">
                                        {{ $book->title }} (Sisa Stok: {{ $book->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <button type="submit"
                                    style="background: linear-gradient(90deg, #4f46e5, #6366f1); color: #ffffff; width: 100%; padding: 0.62rem 1rem; border-radius: 0.7rem; font-weight: 700; font-size: 0.875rem; border: none; cursor: pointer; box-shadow: 0 6px 14px -6px rgba(79,70,229,0.5);">
                                + Simpan Peminjaman
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Tabel Riwayat Sirkulasi --}}
                <div style="background-color: #ffffff; border-radius: 1.15rem; border: 1px solid #ede9fe; box-shadow: 0 8px 24px -16px rgba(15,23,42,0.16); overflow: hidden;">
                    <div style="padding: 1.1rem 1.25rem; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                        <h2 style="font-size: 0.98rem; font-weight: 800; color: #0f172a; margin: 0;">
                            Riwayat Seluruh Peminjaman
                        </h2>

                        {{-- Filter Status Cepat --}}
                        <div style="display: inline-flex; gap: 0.35rem; background: #f8fafc; padding: 0.25rem; border-radius: 0.65rem; border: 1px solid #e2e8f0;">
                            <a href="{{ route('admin.loans.index') }}"
                               style="background-color: {{ !request('status') ? '#4f46e5' : 'transparent' }}; color: {{ !request('status') ? '#ffffff' : '#475569' }}; padding: 0.35rem 0.8rem; border-radius: 0.5rem; font-size: 0.78rem; font-weight: 700; text-decoration: none;">
                                Semua
                            </a>
                            <a href="{{ route('admin.loans.index', ['status' => 'dipinjam']) }}"
                               style="background-color: {{ request('status') === 'dipinjam' ? '#d97706' : 'transparent' }}; color: {{ request('status') === 'dipinjam' ? '#ffffff' : '#475569' }}; padding: 0.35rem 0.8rem; border-radius: 0.5rem; font-size: 0.78rem; font-weight: 700; text-decoration: none;">
                                Dipinjam
                            </a>
                            <a href="{{ route('admin.loans.index', ['status' => 'dikembalikan']) }}"
                               style="background-color: {{ request('status') === 'dikembalikan' ? '#059669' : 'transparent' }}; color: {{ request('status') === 'dikembalikan' ? '#ffffff' : '#475569' }}; padding: 0.35rem 0.8rem; border-radius: 0.5rem; font-size: 0.78rem; font-weight: 700; text-decoration: none;">
                                Dikembalikan
                            </a>
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem;">
                            <thead>
                                <tr style="background-color: #faf5ff; border-bottom: 1px solid #ede9fe; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6b21a8;">
                                    <th style="padding: 0.85rem 1rem;">Anggota</th>
                                    <th style="padding: 0.85rem 1rem;">Judul Buku</th>
                                    <th style="padding: 0.85rem 1rem;">Tgl Pinjam</th>
                                    <th style="padding: 0.85rem 1rem;">Batas Kembali</th>
                                    <th style="padding: 0.85rem 1rem;">Tgl Kembali</th>
                                    <th style="padding: 0.85rem 1rem;">Status</th>
                                    <th style="padding: 0.85rem 1rem;">Denda</th>
                                    <th style="padding: 0.85rem 1rem; text-align: center; width: 140px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody style="color: #334155;">
                                @forelse ($loans as $loan)
                                    <tr style="border-top: 1px solid #f1f5f9;">
                                        <td style="padding: 0.85rem 1rem; font-weight: 700; color: #0f172a;">
                                            {{ $loan->user->name ?? '-' }}
                                            @if (isset($loan->user->member_code))
                                                <span style="display: block; font-size: 0.72rem; color: #94a3b8; font-weight: normal; font-family: monospace;">{{ $loan->user->member_code }}</span>
                                            @endif
                                        </td>
                                        <td style="padding: 0.85rem 1rem;">{{ $loan->book->title ?? '-' }}</td>
                                        <td style="padding: 0.85rem 1rem; color: #64748b; font-size: 0.8rem; font-variant-numeric: tabular-nums;">{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d/m/Y') }}</td>
                                        <td style="padding: 0.85rem 1rem; color: #64748b; font-size: 0.8rem; font-variant-numeric: tabular-nums;">{{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d/m/Y') }}</td>
                                        <td style="padding: 0.85rem 1rem; color: #64748b; font-size: 0.8rem; font-variant-numeric: tabular-nums;">{{ $loan->return_date ? \Carbon\Carbon::parse($loan->return_date)->translatedFormat('d/m/Y') : '-' }}</td>
                                        <td style="padding: 0.85rem 1rem;">
                                            @if ($loan->status === 'dikembalikan')
                                                <span style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 0.22rem 0.65rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 700;">
                                                    Dikembalikan
                                                </span>
                                            @elseif ($loan->status === 'terlambat' || (\Carbon\Carbon::parse($loan->due_date)->isPast() && $loan->status === 'dipinjam'))
                                                <span style="background-color: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 0.22rem 0.65rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 700;">
                                                    Terlambat
                                                </span>
                                            @else
                                                <span style="background-color: #fffbeb; color: #92400e; border: 1px solid #fde68a; padding: 0.22rem 0.65rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 700;">
                                                    Dipinjam
                                                </span>
                                            @endif
                                        </td>
                                        <td style="padding: 0.85rem 1rem; font-family: monospace; font-weight: 700; font-variant-numeric: tabular-nums; color: {{ $loan->fine > 0 ? '#dc2626' : '#64748b' }};">
                                            Rp {{ number_format($loan->fine, 0, ',', '.') }}
                                        </td>
                                        <td style="padding: 0.85rem 1rem; text-align: center;">
                                            @if ($loan->status === 'dipinjam')
                                                <form action="{{ route('admin.loans.return', $loan) }}" method="POST" onsubmit="return confirm('Kembalikan buku ini? Stok fisik buku akan otomatis bertambah.')" style="margin: 0;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            style="background-color: #059669; color: #ffffff; padding: 0.38rem 0.8rem; border-radius: 0.5rem; font-size: 0.76rem; font-weight: 700; border: none; cursor: pointer;">
                                                        Kembalikan
                                                    </button>
                                                </form>
                                            @else
                                                <span style="font-size: 0.76rem; color: #94a3b8;">Selesai</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" style="padding: 3rem; text-align: center; color: #94a3b8;">
                                            Belum ada transaksi peminjaman.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div style="padding: 1rem; border-top: 1px solid #f1f5f9;">
                        {{ $loans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>