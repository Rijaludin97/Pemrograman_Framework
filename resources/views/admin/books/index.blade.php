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
                            {{ __('Kelola Koleksi Buku') }}
                        </h1>
                        <p style="font-size: 0.85rem; color: rgba(255,255,255,0.9); margin: 0.25rem 0 0 0;">
                            Inventarisasi master data buku, ketersediaan stok fisik, dan cover.
                        </p>
                    </div>

                    <div style="display: flex; flex-wrap: wrap; gap: 0.6rem;">
                        <a href="{{ route('admin.dashboard') }}"
                           style="background: rgba(255,255,255,0.18); color: #ffffff; border: 1px solid rgba(255,255,255,0.35); padding: 0.55rem 0.95rem; border-radius: 0.75rem; font-size: 0.84rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem;">
                            &larr; Kembali ke Dashboard
                        </a>
                        <a href="{{ route('admin.books.create') }}"
                           style="background: #ffffff; color: #4f46e5; padding: 0.55rem 1rem; border-radius: 0.75rem; font-size: 0.84rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
                            <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Buku
                        </a>
                    </div>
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

                {{-- Form Pencarian dan Filter Kategori --}}
                <div style="background-color: #ffffff; padding: 1rem 1.15rem; border-radius: 1rem; border: 1px solid #ede9fe; box-shadow: 0 6px 18px -14px rgba(79,70,229,0.2);">
                    <form method="GET" action="{{ route('admin.books.index') }}" style="display: flex; gap: 0.65rem; flex-wrap: wrap; align-items: center;">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari judul, penulis, ISBN..."
                            style="flex: 2; min-width: 220px; padding: 0.55rem 0.9rem; border-radius: 0.7rem; border: 1px solid #cbd5e1; font-size: 0.875rem;"
                        >

                        <select
                            name="category_id"
                            style="flex: 1; min-width: 180px; padding: 0.55rem 0.9rem; border-radius: 0.7rem; border: 1px solid #cbd5e1; font-size: 0.875rem; background-color: #ffffff;"
                        >
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit"
                                style="background-color: #4f46e5; color: #ffffff; padding: 0.55rem 1.25rem; border-radius: 0.7rem; font-weight: 700; font-size: 0.85rem; border: none; cursor: pointer;">
                            Filter
                        </button>
                        <a href="{{ route('admin.books.index') }}"
                           style="background-color: #334155; color: #ffffff; padding: 0.55rem 1rem; border-radius: 0.7rem; font-size: 0.85rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center;">
                            Reset
                        </a>
                    </form>
                </div>

                {{-- Tabel Koleksi Buku --}}
                <div style="background-color: #ffffff; border-radius: 1.15rem; border: 1px solid #ede9fe; box-shadow: 0 8px 24px -16px rgba(15,23,42,0.16); overflow: hidden;">
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem;">
                            <thead>
                                <tr style="background-color: #faf5ff; border-bottom: 1px solid #ede9fe; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6b21a8;">
                                    <th style="padding: 0.85rem 1rem; width: 72px;">Cover</th>
                                    <th style="padding: 0.85rem 1rem;">Judul &amp; Identitas</th>
                                    <th style="padding: 0.85rem 1rem;">Kategori</th>
                                    <th style="padding: 0.85rem 1rem;">ISBN</th>
                                    <th style="padding: 0.85rem 1rem;">Tahun</th>
                                    <th style="padding: 0.85rem 1rem;">Stok</th>
                                    <th style="padding: 0.85rem 1rem; text-align: center; width: 195px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody style="color: #334155;">
                                @forelse ($books as $book)
                                    <tr style="border-top: 1px solid #f1f5f9;">
                                        <td style="padding: 0.75rem 1rem;">
                                            @if ($book->cover_url)
                                                <img src="{{ $book->cover_url }}" alt="{{ $book->title }}"
                                                     style="width: 44px; height: 60px; object-fit: cover; border-radius: 0.45rem; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
                                            @else
                                                <div style="width: 44px; height: 60px; border-radius: 0.45rem; background-color: #f5f3ff; border: 1px solid #ddd6fe; display: flex; align-items: center; justify-content: center; font-size: 0.6rem; font-weight: 700; color: #6d28d9; text-align: center; padding: 0.2rem; line-height: 1.15;">
                                                    NO COVER
                                                </div>
                                            @endif
                                        </td>
                                        <td style="padding: 0.85rem 1rem;">
                                            <div style="font-weight: 700; color: #0f172a; line-height: 1.35;">{{ $book->title }}</div>
                                            <div style="font-size: 0.75rem; color: #64748b; margin-top: 0.2rem;">{{ $book->author }} &bull; {{ $book->publisher }}</div>
                                        </td>
                                        <td style="padding: 0.85rem 1rem;">
                                            <span style="background-color: #f5f3ff; color: #5b21b6; border: 1px solid #ddd6fe; padding: 0.22rem 0.65rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 700; white-space: nowrap;">
                                                {{ $book->category->name ?? 'Umum' }}
                                            </span>
                                        </td>
                                        <td style="padding: 0.85rem 1rem; font-family: monospace; font-size: 0.78rem; color: #64748b;">{{ $book->isbn }}</td>
                                        <td style="padding: 0.85rem 1rem; color: #64748b; font-variant-numeric: tabular-nums;">{{ $book->year }}</td>
                                        <td style="padding: 0.85rem 1rem;">
                                            <span style="font-weight: 800; font-variant-numeric: tabular-nums; color: {{ $book->stock > 0 ? '#059669' : '#dc2626' }};">
                                                {{ $book->stock }}
                                            </span>
                                        </td>
                                        <td style="padding: 0.85rem 1rem; text-align: center;">
                                            <div style="display: inline-flex; gap: 0.35rem; white-space: nowrap;">
                                                <a href="{{ route('admin.books.show', $book) }}"
                                                   style="background-color: #0284c7; color: #ffffff; padding: 0.35rem 0.65rem; border-radius: 0.5rem; font-size: 0.75rem; font-weight: 700; text-decoration: none;">
                                                    Detail
                                                </a>
                                                <a href="{{ route('admin.books.edit', $book) }}"
                                                   style="background-color: #d97706; color: #ffffff; padding: 0.35rem 0.65rem; border-radius: 0.5rem; font-size: 0.75rem; font-weight: 700; text-decoration: none;">
                                                    Edit
                                                </a>
                                                <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Hapus buku ini secara permanen?')" style="margin: 0;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            style="background-color: #dc2626; color: #ffffff; padding: 0.35rem 0.65rem; border-radius: 0.5rem; font-size: 0.75rem; font-weight: 700; border: none; cursor: pointer;">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" style="padding: 3rem; text-align: center; color: #94a3b8;">
                                            Belum ada koleksi buku yang terdaftar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div style="padding: 1rem; border-top: 1px solid #f1f5f9;">
                        {{ $books->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>