<x-app-layout>
    <div style="background: radial-gradient(circle at 0% 0%, #ede9fe 0%, #f5f3ff 42%, #f8fafc 100%); min-height: 100vh; padding: 1.5rem 1rem;">
        <div style="max-width: 1280px; margin: 0 auto; display: flex; flex-direction: column; gap: 1.35rem;">

            {{-- Banner Gradien Ungu-Indigo + Tombol Kembali ke Katalog & Keluar --}}
            <div style="background: linear-gradient(115deg, #6366f1 0%, #7c3aed 55%, #8b5cf6 100%); border-radius: 1.25rem; padding: 1.35rem 1.6rem; color: #ffffff; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; box-shadow: 0 16px 32px -16px rgba(99,102,241,0.55);">
                <div>
                    <h1 style="font-size: 1.35rem; font-weight: 800; margin: 0;">
                        {{ __('Riwayat Peminjaman Buku') }}
                    </h1>
                    <p style="font-size: 0.85rem; color: rgba(255,255,255,0.9); margin: 0.25rem 0 0 0;">
                        Pantau status peminjaman aktif, batas jatuh tempo, dan rincian denda Anda.
                    </p>
                </div>

                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.55rem;">
                    <a href="{{ route('member.catalog') }}"
                       style="background: #ffffff; color: #4f46e5; padding: 0.55rem 1rem; border-radius: 0.75rem; font-size: 0.84rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
                        <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        &larr; Kembali ke Katalog Buku
                    </a>

                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit"
                                style="background: rgba(15, 23, 42, 0.24); color: #ffffff; border: 1px solid rgba(255,255,255,0.35); padding: 0.55rem 0.95rem; border-radius: 0.75rem; font-size: 0.84rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem;">
                            <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            {{-- Ringkasan Ringkas untuk Member --}}
            @php
                $activeCount = $loans->where('status', 'dipinjam')->count();
                $totalFine = $loans->sum('fine');
            @endphp

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                <div style="background-color: #ffffff; border-radius: 1.15rem; border: 1px solid #ede9fe; padding: 1.15rem 1.3rem; box-shadow: 0 8px 24px -16px rgba(79,70,229,0.2); display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <span style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">Total Riwayat</span>
                        <h2 style="font-size: 1.55rem; font-weight: 800; color: #0f172a; margin: 0.2rem 0 0 0; font-variant-numeric: tabular-nums;">{{ $loans->total() }}</h2>
                    </div>
                    <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.75rem; background-color: #ede9fe; display: flex; align-items: center; justify-content: center; color: #4f46e5;">
                        <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                </div>

                <div style="background-color: #ffffff; border-radius: 1.15rem; border: 1px solid #ede9fe; padding: 1.15rem 1.3rem; box-shadow: 0 8px 24px -16px rgba(79,70,229,0.2); display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <span style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">Sedang Dipinjam</span>
                        <h2 style="font-size: 1.55rem; font-weight: 800; color: #d97706; margin: 0.2rem 0 0 0; font-variant-numeric: tabular-nums;">{{ $activeCount }}</h2>
                    </div>
                    <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.75rem; background-color: #fef3c7; display: flex; align-items: center; justify-content: center; color: #b45309;">
                        <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>

                <div style="background-color: #ffffff; border-radius: 1.15rem; border: 1px solid #ede9fe; padding: 1.15rem 1.3rem; box-shadow: 0 8px 24px -16px rgba(79,70,229,0.2); display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <span style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">Total Denda</span>
                        <h2 style="font-size: 1.55rem; font-weight: 800; color: {{ $totalFine > 0 ? '#dc2626' : '#059669' }}; margin: 0.2rem 0 0 0; font-variant-numeric: tabular-nums;">
                            Rp {{ number_format($totalFine, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.75rem; background-color: {{ $totalFine > 0 ? '#fef2f2' : '#d1fae5' }}; display: flex; align-items: center; justify-content: center; color: {{ $totalFine > 0 ? '#b91c1c' : '#047857' }};">
                        <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Tabel Riwayat Transaksi Member --}}
            <div style="background-color: #ffffff; border-radius: 1.15rem; border: 1px solid #ede9fe; box-shadow: 0 8px 24px -16px rgba(15,23,42,0.16); overflow: hidden;">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem;">
                        <thead>
                            <tr style="background-color: #faf5ff; border-bottom: 1px solid #ede9fe; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6b21a8;">
                                <th style="padding: 0.85rem 1rem; width: 60px;">No</th>
                                <th style="padding: 0.85rem 1rem;">Judul Buku</th>
                                <th style="padding: 0.85rem 1rem;">Tgl Pinjam</th>
                                <th style="padding: 0.85rem 1rem;">Batas Kembali</th>
                                <th style="padding: 0.85rem 1rem;">Tgl Kembali</th>
                                <th style="padding: 0.85rem 1rem;">Status</th>
                                <th style="padding: 0.85rem 1rem; text-align: right;">Denda</th>
                            </tr>
                        </thead>
                        <tbody style="color: #334155;">
                            @forelse ($loans as $index => $loan)
                                <tr style="border-top: 1px solid #f1f5f9;">
                                    <td style="padding: 0.85rem 1rem; color: #94a3b8; font-variant-numeric: tabular-nums;">
                                        {{ $loans->firstItem() + $index }}
                                    </td>
                                    <td style="padding: 0.85rem 1rem;">
                                        <div style="font-weight: 700; color: #0f172a; line-height: 1.35;">
                                            {{ $loan->book->title ?? 'Buku Tidak Diketahui' }}
                                        </div>
                                        <div style="font-size: 0.75rem; color: #64748b; margin-top: 0.2rem;">
                                            {{ $loan->book->author ?? '-' }} &bull; ISBN: {{ $loan->book->isbn ?? '-' }}
                                        </div>
                                    </td>
                                    <td style="padding: 0.85rem 1rem; color: #64748b; font-size: 0.8rem; font-variant-numeric: tabular-nums;">
                                        {{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}
                                    </td>
                                    <td style="padding: 0.85rem 1rem; color: #64748b; font-size: 0.8rem; font-weight: 600; font-variant-numeric: tabular-nums;">
                                        {{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}
                                    </td>
                                    <td style="padding: 0.85rem 1rem; color: #64748b; font-size: 0.8rem; font-variant-numeric: tabular-nums;">
                                        {{ $loan->return_date ? \Carbon\Carbon::parse($loan->return_date)->translatedFormat('d M Y') : '-' }}
                                    </td>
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
                                    <td style="padding: 0.85rem 1rem; text-align: right; font-family: monospace; font-size: 0.875rem; font-weight: 700; font-variant-numeric: tabular-nums; color: {{ $loan->fine > 0 ? '#dc2626' : '#64748b' }};">
                                        Rp {{ number_format($loan->fine, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="padding: 3.5rem 1rem; text-align: center; color: #94a3b8;">
                                        <svg style="width: 3rem; height: 3rem; margin: 0 auto 0.5rem auto; color: #cbd5e1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                        <p style="font-weight: 600; font-size: 0.95rem; margin-bottom: 0.4rem; color: #475569;">Belum ada riwayat peminjaman</p>
                                        <p style="font-size: 0.8rem; margin: 0;">Silakan pilih buku favorit Anda melalui katalog perpustakaan.</p>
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
</x-app-layout>