<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Detail Koleksi Buku') }}
                </h2>
                <p style="font-size: 0.8rem; color: #64748b; margin-top: 0.25rem;">
                    Informasi lengkap spesifikasi pustaka dan status inventaris.
                </p>
            </div>
            
            <div style="display: flex; gap: 0.5rem;">
                <a href="{{ route('admin.books.index') }}" 
                   style="background-color: #64748b !important; color: #ffffff !important; padding: 0.5rem 1rem; border-radius: 0.375rem; font-size: 0.875rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem;">
                    &larr; Kembali
                </a>
                <a href="{{ route('admin.books.edit', $book) }}" 
                   style="background-color: #d97706 !important; color: #ffffff !important; padding: 0.5rem 1rem; border-radius: 0.375rem; font-size: 0.875rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                    <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Data Buku
                </a>
            </div>
        </div>
    </x-slot>

    <div style="padding: 2rem 1rem; max-width: 1280px; margin: 0 auto; display: flex; flex-direction: column; gap: 1.5rem;">

        {{-- Kartu Utama Informasi Buku --}}
        <div style="background-color: #ffffff; border-radius: 0.75rem; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1.75rem; display: flex; flex-direction: row; flex-wrap: wrap; gap: 2rem;">
            
            {{-- Bagian Sampul Buku --}}
            <div style="flex: 0 0 220px; display: flex; flex-direction: column; align-items: center;">
                <div style="width: 100%; height: 300px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; padding: 0.5rem; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.06);">
                   @if ($book->cover_url)
    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}"
         class="w-full h-full object-cover rounded-lg border shadow-sm">
@else
    <div class="w-full h-60 rounded-lg bg-gray-100 border flex items-center justify-center text-xs font-bold text-gray-400 text-center p-4">
        TIDAK ADA SAMPUL
    </div>
@endif
                </div>

                {{-- Status Ketersediaan Stok Fisik --}}
                <div style="width: 100%; margin-top: 1rem; padding: 0.75rem; border-radius: 0.5rem; text-align: center; background-color: {{ $book->stock > 0 ? '#ecfdf5' : '#fef2f2' }}; border: 1px solid {{ $book->stock > 0 ? '#a7f3d0' : '#fecaca' }};">
                    <span style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: {{ $book->stock > 0 ? '#065f46' : '#991b1b' }};">
                        {{ $book->stock > 0 ? 'Tersedia' : 'Stok Kosong' }}
                    </span>
                    <h4 style="font-size: 1.25rem; font-weight: 800; margin: 0.2rem 0 0 0; color: {{ $book->stock > 0 ? '#047857' : '#b91c1c' }};">
                        {{ $book->stock }} <span style="font-size: 0.8rem; font-weight: normal;">Eksemplar</span>
                    </h4>
                </div>
            </div>

            {{-- Bagian Detail & Spesifikasi Buku --}}
            <div style="flex: 1; min-width: 300px; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span style="background-color: #f1f5f9; color: #334155; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; display: inline-block; margin-bottom: 0.5rem;">
                        {{ $book->category->name ?? 'Tanpa Kategori' }}
                    </span>

                    <h1 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 0 0 0.75rem 0; line-height: 1.35;">
                        {{ $book->title }}
                    </h1>

                    {{-- Grid Informasi Metadata --}}
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; padding: 1rem 0; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; margin-bottom: 1.25rem;">
                        <div>
                            <span style="font-size: 0.75rem; color: #64748b; display: block;">Penulis</span>
                            <span style="font-size: 0.9rem; font-weight: 600; color: #1e293b;">{{ $book->author }}</span>
                        </div>
                        <div>
                            <span style="font-size: 0.75rem; color: #64748b; display: block;">Penerbit</span>
                            <span style="font-size: 0.9rem; font-weight: 600; color: #1e293b;">{{ $book->publisher }}</span>
                        </div>
                        <div>
                            <span style="font-size: 0.75rem; color: #64748b; display: block;">Tahun Rilis</span>
                            <span style="font-size: 0.9rem; font-weight: 600; color: #1e293b;">{{ $book->year }}</span>
                        </div>
                        <div>
                            <span style="font-size: 0.75rem; color: #64748b; display: block;">Nomor ISBN</span>
                            <span style="font-size: 0.9rem; font-weight: 600; font-family: monospace; color: #1e293b;">{{ $book->isbn }}</span>
                        </div>
                    </div>

                    {{-- Deskripsi / Sinopsis --}}
                    <div>
                        <h4 style="font-size: 0.85rem; font-weight: 700; color: #0f172a; margin: 0 0 0.35rem 0;">
                            Deskripsi / Sinopsis
                        </h4>
                        <p style="font-size: 0.875rem; color: #475569; line-height: 1.6; margin: 0;">
                            {{ $book->description ?: 'Belum ada catatan deskripsi atau sinopsis untuk buku ini.' }}
                        </p>
                    </div>
                </div>

                {{-- Timestamp Audit --}}
                <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 1.5rem; padding-top: 0.75rem; border-top: 1px solid #f8fafc;">
                    Ditambahkan pada {{ \Carbon\Carbon::parse($book->created_at)->translatedFormat('d F Y, H:i') }} WITA
                </div>
            </div>

        </div>

        {{-- Tabel Riwayat Sirkulasi Buku Ini --}}
        <div style="background-color: #ffffff; border-radius: 0.75rem; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;">
            <div style="padding: 1.25rem; border-bottom: 1px solid #f1f5f9;">
                <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0;">
                    Riwayat Peminjaman Buku Ini
                </h3>
                <span style="font-size: 0.75rem; color: #64748b;">Daftar anggota yang pernah atau sedang meminjam buku ini</span>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem;">
                    <thead>
                        <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">
                            <th style="padding: 0.85rem 1rem;">Nama Anggota</th>
                            <th style="padding: 0.85rem 1rem;">Tgl Pinjam</th>
                            <th style="padding: 0.85rem 1rem;">Batas Kembali</th>
                            <th style="padding: 0.85rem 1rem;">Tgl Kembali</th>
                            <th style="padding: 0.85rem 1rem;">Status</th>
                            <th style="padding: 0.85rem 1rem; text-align: right;">Denda</th>
                        </tr>
                    </thead>
                    <tbody style="color: #334155;">
                        @forelse ($book->loans ?? [] as $loan)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 0.85rem 1rem; font-weight: 700; color: #0f172a;">
                                    {{ $loan->user->name ?? '-' }}
                                    @if(isset($loan->user->member_code))
                                        <span style="display: block; font-size: 0.7rem; color: #94a3b8; font-weight: normal;">{{ $loan->user->member_code }}</span>
                                    @endif
                                </td>
                                <td style="padding: 0.85rem 1rem; color: #64748b; font-size: 0.8rem;">
                                    {{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d/m/Y') }}
                                </td>
                                <td style="padding: 0.85rem 1rem; color: #64748b; font-size: 0.8rem;">
                                    {{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d/m/Y') }}
                                </td>
                                <td style="padding: 0.85rem 1rem; color: #64748b; font-size: 0.8rem;">
                                    {{ $loan->return_date ? \Carbon\Carbon::parse($loan->return_date)->translatedFormat('d/m/Y') : '-' }}
                                </td>
                                <td style="padding: 0.85rem 1rem;">
                                    @if ($loan->status === 'dikembalikan')
                                        <span style="background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600;">
                                            Dikembalikan
                                        </span>
                                    @elseif ($loan->status === 'terlambat' || (\Carbon\Carbon::parse($loan->due_date)->isPast() && $loan->status === 'dipinjam'))
                                        <span style="background-color: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600;">
                                            Terlambat
                                        </span>
                                    @else
                                        <span style="background-color: #fffbeb; color: #92400e; border: 1px solid #fde68a; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600;">
                                            Dipinjam
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 0.85rem 1rem; text-align: right; font-family: monospace; font-weight: 700; color: {{ $loan->fine > 0 ? '#dc2626' : '#64748b' }};">
                                    Rp {{ number_format($loan->fine, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 2.5rem 1rem; text-align: center; color: #94a3b8;">
                                    Buku ini belum pernah dipinjam oleh anggota.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>