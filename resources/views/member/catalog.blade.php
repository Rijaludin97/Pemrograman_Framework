<x-app-layout>
    <div style="background: radial-gradient(circle at 0% 0%, #ede9fe 0%, #f5f3ff 42%, #f8fafc 100%); min-height: 100vh; padding: 1.5rem 1rem;">
        <div style="max-width: 1280px; margin: 0 auto; display: flex; flex-direction: column; gap: 1.35rem;">

            {{-- Banner Gradien Ungu-Indigo + Navigasi Riwayat & Tombol Keluar --}}
            <div style="background: linear-gradient(115deg, #6366f1 0%, #7c3aed 55%, #8b5cf6 100%); border-radius: 1.25rem; padding: 1.35rem 1.6rem; color: #ffffff; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; box-shadow: 0 16px 32px -16px rgba(99,102,241,0.55);">
                <div>
                    <h1 style="font-size: 1.35rem; font-weight: 800; margin: 0;">
                        {{ __('Katalog Buku') }}
                    </h1>
                    <p style="font-size: 0.85rem; color: rgba(255,255,255,0.9); margin: 0.25rem 0 0 0;">
                        Jelajahi koleksi pustaka, cek ketersediaan stok, dan buka detail buku.
                    </p>
                </div>

                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.55rem;">
                    <a href="{{ route('member.history') }}"
                       style="background: rgba(255,255,255,0.18); color: #ffffff; border: 1px solid rgba(255,255,255,0.35); padding: 0.55rem 0.95rem; border-radius: 0.75rem; font-size: 0.84rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem;">
                        Riwayat Pinjaman &rarr;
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

            {{-- Form Pencarian & Filter --}}
            <div style="background-color: #ffffff; padding: 1.15rem 1.25rem; border-radius: 1.15rem; border: 1px solid #ede9fe; box-shadow: 0 8px 24px -16px rgba(79,70,229,0.2);">
                <form method="GET" action="{{ url()->current() }}" style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul, penulis..."
                        style="flex: 1; min-width: 220px; padding: 0.55rem 0.85rem; border-radius: 0.7rem; border: 1px solid #cbd5e1; font-size: 0.875rem;"
                    >

                    <select
                        name="category"
                        style="min-width: 185px; padding: 0.55rem 0.85rem; border-radius: 0.7rem; border: 1px solid #cbd5e1; font-size: 0.875rem; background-color: #ffffff;"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit"
                            style="background: linear-gradient(90deg, #4f46e5, #6366f1); color: #ffffff; padding: 0.55rem 1.3rem; border-radius: 0.7rem; font-weight: 700; font-size: 0.875rem; border: none; cursor: pointer; box-shadow: 0 6px 14px -6px rgba(79,70,229,0.45);">
                        Cari
                    </button>
                    <a href="{{ url()->current() }}"
                       style="background-color: #f1f5f9; color: #334155; padding: 0.55rem 1rem; border-radius: 0.7rem; font-size: 0.875rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; border: 1px solid #e2e8f0;">
                        Reset
                    </a>
                </form>
            </div>

            {{-- GRID BUKU BERJEJER KE SAMPING --}}
            @if ($books->isEmpty())
                <div style="background-color: #ffffff; padding: 3rem; text-align: center; border-radius: 1.15rem; border: 1px solid #ede9fe; color: #64748b;">
                    Tidak ada koleksi buku yang ditemukan.
                </div>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(205px, 1fr)); gap: 1.25rem; align-items: stretch;">
                    @foreach ($books as $book)
                        <div style="background-color: #ffffff; border-radius: 1.15rem; border: 1px solid #ede9fe; box-shadow: 0 8px 24px -16px rgba(15,23,42,0.16); overflow: hidden; display: flex; flex-direction: column;">

                            {{-- Bingkai Sampul Buku --}}
                            <a href="{{ route('member.catalog.show', $book) }}"
                               style="height: 195px; background-color: #f5f3ff; display: flex; align-items: center; justify-content: center; padding: 0.7rem; border-bottom: 1px solid #ede9fe; text-decoration: none;">
                                @if ($book->cover_url)
                                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}"
                                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 0.65rem; border: 1px solid #e9d5ff; box-shadow: 0 2px 6px rgba(15,23,42,0.08);">
                                @else
                                    <div style="width: 100%; height: 100%; border-radius: 0.65rem; background-color: #ede9fe; border: 1px dashed #c4b5fd; display: flex; align-items: center; justify-content: center; font-size: 0.72rem; font-weight: 700; color: #6d28d9; text-align: center; padding: 0.75rem;">
                                        TIDAK ADA SAMPUL
                                    </div>
                                @endif
                            </a>

                            {{-- Area Teks & Informasi --}}
                            <div style="padding: 1rem; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                                <div>
                                    <span style="display: inline-block; background-color: #f5f3ff; color: #5b21b6; border: 1px solid #ddd6fe; padding: 0.16rem 0.55rem; border-radius: 9999px; font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 0.45rem;">
                                        {{ $book->category->name ?? 'Umum' }}
                                    </span>

                                    <h2 style="font-size: 0.92rem; font-weight: 800; margin: 0 0 0.35rem 0; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" title="{{ $book->title }}">
                                        <a href="{{ route('member.catalog.show', $book) }}" style="color: #0f172a; text-decoration: none;">
                                            {{ $book->title }}
                                        </a>
                                    </h2>

                                    <p style="font-size: 0.76rem; color: #64748b; margin: 0; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">
                                        {{ $book->author }}
                                    </p>

                                    <p style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.2rem;">
                                        {{ $book->publisher }} ({{ $book->year }})
                                    </p>
                                </div>

                                {{-- Footer Kartu: Stok dan Tombol Detail --}}
                                <div style="margin-top: 0.9rem; padding-top: 0.7rem; border-top: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; font-size: 0.76rem;">
                                    <span style="font-weight: 700; color: {{ $book->stock > 0 ? '#059669' : '#dc2626' }};">
                                        Stok: {{ $book->stock }}
                                    </span>

                                    <a href="{{ route('member.catalog.show', $book) }}"
                                       style="background-color: #ede9fe; color: #4f46e5; padding: 0.3rem 0.65rem; border-radius: 0.5rem; font-size: 0.74rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center;">
                                        Detail &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Link Pagination --}}
                <div style="background-color: #ffffff; border: 1px solid #ede9fe; border-radius: 1rem; padding: 0.85rem 1.15rem;">
                    {{ $books->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>