<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Detail Buku Pustaka') }}
                </h2>
                <p style="font-size: 0.8rem; color: #64748b; margin-top: 0.25rem;">
                    Informasi lengkap buku pustaka untuk anggota.
                </p>
            </div>
            
            <a href="{{ route('member.catalog') }}" 
               style="background-color: #64748b !important; color: #ffffff !important; padding: 0.5rem 1rem; border-radius: 0.375rem; font-size: 0.875rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem;">
                &larr; Kembali ke Katalog
            </a>
        </div>
    </x-slot>

    <div style="padding: 2rem 1rem; max-width: 1000px; margin: 0 auto;">

        {{-- Kartu Detail Buku --}}
        <div style="background-color: #ffffff; border-radius: 0.75rem; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 2rem; display: flex; flex-direction: row; flex-wrap: wrap; gap: 2rem;">
            
            {{-- Bagian Cover Buku --}}
            <div style="flex: 0 0 240px; display: flex; flex-direction: column; align-items: center;">
                <div style="width: 100%; height: 320px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; padding: 0.75rem; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.06);">
                   @if ($book->cover_url)
    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}"
         class="w-full h-full object-cover rounded-lg border shadow-sm">
@else
    <div class="w-full h-60 rounded-lg bg-gray-100 border flex items-center justify-center text-xs font-bold text-gray-400 text-center p-4">
        TIDAK ADA SAMPUL
    </div>
@endif
                </div>

                {{-- Indikator Ketersediaan Stok --}}
                <div style="width: 100%; margin-top: 1rem; padding: 0.85rem; border-radius: 0.5rem; text-align: center; background-color: {{ $book->stock > 0 ? '#ecfdf5' : '#fef2f2' }}; border: 1px solid {{ $book->stock > 0 ? '#a7f3d0' : '#fecaca' }};">
                    <span style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: {{ $book->stock > 0 ? '#065f46' : '#991b1b' }};">
                        {{ $book->stock > 0 ? 'Status Buku: Tersedia' : 'Status Buku: Habis' }}
                    </span>
                    <h4 style="font-size: 1.25rem; font-weight: 800; margin: 0.25rem 0 0 0; color: {{ $book->stock > 0 ? '#047857' : '#b91c1c' }};">
                        {{ $book->stock }} <span style="font-size: 0.8rem; font-weight: normal;">Eksemplar di Rak</span>
                    </h4>
                </div>
            </div>

            {{-- Bagian Metadata & Sinopsis --}}
            <div style="flex: 1; min-width: 300px; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span style="background-color: #f1f5f9; color: #059669; border: 1px solid #d1fae5; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; display: inline-block; margin-bottom: 0.5rem;">
                        {{ $book->category->name ?? 'Umum' }}
                    </span>

                    <h1 style="font-size: 1.6rem; font-weight: 800; color: #0f172a; margin: 0 0 0.85rem 0; line-height: 1.35;">
                        {{ $book->title }}
                    </h1>

                    {{-- Grid Metadata Buku --}}
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; padding: 1rem 0; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; margin-bottom: 1.25rem;">
                        <div>
                            <span style="font-size: 0.75rem; color: #64748b; display: block;">Penulis</span>
                            <span style="font-size: 0.9rem; font-weight: 600; color: #1e293b;">{{ $book->author }}</span>
                        </div>
                        <div>
                            <span style="font-size: 0.75rem; color: #64748b; display: block;">Penerbit</span>
                            <span style="font-size: 0.9rem; font-weight: 600; color: #1e293b;">{{ $book->publisher }}</span>
                        </div>
                        <div>
                            <span style="font-size: 0.75rem; color: #64748b; display: block;">Tahun Terbit</span>
                            <span style="font-size: 0.9rem; font-weight: 600; color: #1e293b;">{{ $book->year }}</span>
                        </div>
                        <div>
                            <span style="font-size: 0.75rem; color: #64748b; display: block;">Nomor ISBN</span>
                            <span style="font-size: 0.9rem; font-weight: 600; font-family: monospace; color: #1e293b;">{{ $book->isbn }}</span>
                        </div>
                    </div>

                    {{-- Sinopsis Buku --}}
                    <div>
                        <h4 style="font-size: 0.85rem; font-weight: 700; color: #0f172a; margin: 0 0 0.35rem 0;">
                            Sinopsis Buku
                        </h4>
                        <p style="font-size: 0.875rem; color: #475569; line-height: 1.6; margin: 0;">
                            {{ $book->description ?: 'Belum ada ringkasan atau sinopsis untuk buku ini.' }}
                        </p>
                    </div>
                </div>

                {{-- Catatan Peminjaman --}}
                <div style="margin-top: 1.75rem; padding: 1rem; background-color: #f8fafc; border-radius: 0.5rem; border: 1px dashed #cbd5e1; font-size: 0.8rem; color: #64748b;">
                    <strong style="color: #334155;">Informasi Peminjaman:</strong>
                    Untuk meminjam fisik buku ini, silakan kunjungi meja layanan perpustakaan dan tunjukkan kode buku atau judul di atas kepada petugas.
                </div>
            </div>

        </div>

    </div>
</x-app-layout>