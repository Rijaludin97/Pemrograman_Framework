<x-app-layout>
    @php
        $navItem = function (string $label, string $route, bool $active) {
            $bg = $active
                ? 'background: rgba(255,255,255,0.16); color: #ffffff; font-weight: 700;'
                : 'color: rgba(226,232,240,0.88); font-weight: 500;';

            return '<a href="'.e(route($route)).'" style="display:flex;align-items:center;gap:0.65rem;padding:0.65rem 0.85rem;border-radius:0.75rem;text-decoration:none;font-size:0.875rem;'.$bg.'">'.e($label).'</a>';
        };
    @endphp

    <style>
        .simpus-field {
            width: 100%;
            box-sizing: border-box;
            padding: 0.62rem 0.85rem;
            border-radius: 0.7rem;
            border: 1px solid #ddd6fe;
            background: #ffffff;
            color: #0f172a;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .simpus-field:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.16);
        }
        .simpus-label {
            display: block;
            font-size: 0.74rem;
            font-weight: 700;
            color: #4c1d95;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 0.35rem;
        }
    </style>

    <div style="min-height: 100vh; display: flex; background: radial-gradient(circle at 0% 0%, #ede9fe 0%, #f5f3ff 42%, #f8fafc 100%);">
        {{-- Sidebar Admin --}}
        <aside style="width: 245px; flex-shrink: 0; background: linear-gradient(180deg, #312e81 0%, #4c1d95 100%); color: #ffffff; padding: 1.5rem 1rem; display: flex; flex-direction: column; justify-content: space-between; gap: 1.5rem;">
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div style="padding: 0 0.5rem;">
                    <div style="font-size: 1.2rem; font-weight: 800; letter-spacing: 0.02em;">SIMPUS</div>
                    <div style="font-size: 0.75rem; color: rgba(255,255,255,0.75);">Panel Administrasi</div>
                </div>

                <nav style="display: flex; flex-direction: column; gap: 0.3rem;">
                    {!! $navItem('Dashboard', 'admin.dashboard', request()->routeIs('admin.dashboard')) !!}
                    {!! $navItem('Kategori Buku', 'admin.categories.index', request()->routeIs('admin.categories.*')) !!}
                    {!! $navItem('Koleksi Buku', 'admin.books.index', request()->routeIs('admin.books.*')) !!}
                    {!! $navItem('Transaksi Sirkulasi', 'admin.loans.index', request()->routeIs('admin.loans.*')) !!}
                </nav>
            </div>

            <div style="border-top: 1px solid rgba(255,255,255,0.16); padding-top: 1rem; display: flex; flex-direction: column; gap: 0.75rem;">
                <a href="{{ route('profile.edit') }}" style="font-size: 0.82rem; color: rgba(255,255,255,0.9); text-decoration: none; padding: 0 0.5rem;">
                    {{ auth()->user()->name ?? 'Petugas Admin' }}
                </a>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" style="width: 100%; background: rgba(255,255,255,0.14); color: #ffffff; border: 1px solid rgba(255,255,255,0.28); padding: 0.55rem 0.8rem; border-radius: 0.7rem; font-size: 0.82rem; font-weight: 700; cursor: pointer;">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Konten Utama --}}
        <div style="flex: 1; padding: 1.5rem 1.25rem; min-width: 0;">
            <div style="max-width: 980px; margin: 0 auto; display: flex; flex-direction: column; gap: 1.25rem;">

                {{-- Banner Gradien Ungu-Indigo --}}
                <div style="background: linear-gradient(115deg, #6366f1 0%, #7c3aed 55%, #8b5cf6 100%); border-radius: 1.25rem; padding: 1.3rem 1.55rem; color: #ffffff; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; box-shadow: 0 16px 32px -16px rgba(99,102,241,0.55);">
                    <div>
                        <h1 style="margin: 0; font-size: 1.3rem; font-weight: 800;">
                            {{ __('Tambah Buku Baru') }}
                        </h1>
                        <p style="margin: 0.25rem 0 0 0; font-size: 0.84rem; color: rgba(255,255,255,0.9);">
                            Lengkapi metadata koleksi, stok awal, dan sampul buku.
                        </p>
                    </div>

                    <a href="{{ route('admin.books.index') }}"
                       style="background: rgba(255,255,255,0.18); color: #ffffff; border: 1px solid rgba(255,255,255,0.35); padding: 0.55rem 0.95rem; border-radius: 0.75rem; font-size: 0.84rem; font-weight: 700; text-decoration: none;">
                        &larr; Kembali ke Koleksi Buku
                    </a>
                </div>

                @if ($errors->any())
                    <div style="background-color: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 0.85rem 1.1rem; border-radius: 1rem; font-size: 0.85rem;">
                        <ul style="margin: 0; padding-left: 1.25rem;">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Kartu Form --}}
                <form action="{{ route('admin.books.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      style="background: #ffffff; border: 1px solid #ede9fe; border-radius: 1.25rem; padding: 1.5rem; box-shadow: 0 12px 28px -18px rgba(79,70,229,0.22); display: flex; flex-direction: column; gap: 1.1rem;">
                    @csrf

                    <div>
                        <label for="title" class="simpus-label">Judul Buku</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required class="simpus-field">
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
                        <div>
                            <label for="category_id" class="simpus-label">Kategori</label>
                            <select name="category_id" id="category_id" required class="simpus-field">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="isbn" class="simpus-label">ISBN</label>
                            <input type="text" name="isbn" id="isbn" value="{{ old('isbn') }}" required class="simpus-field">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
                        <div>
                            <label for="author" class="simpus-label">Penulis</label>
                            <input type="text" name="author" id="author" value="{{ old('author') }}" required class="simpus-field">
                        </div>

                        <div>
                            <label for="publisher" class="simpus-label">Penerbit</label>
                            <input type="text" name="publisher" id="publisher" value="{{ old('publisher') }}" required class="simpus-field">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                        <div>
                            <label for="year" class="simpus-label">Tahun Terbit</label>
                            <input type="number" name="year" id="year" value="{{ old('year', date('Y')) }}" required min="1900" max="{{ date('Y') + 1 }}" class="simpus-field">
                        </div>

                        <div>
                            <label for="stock" class="simpus-label">Jumlah Stok</label>
                            <input type="number" name="stock" id="stock" value="{{ old('stock', 1) }}" required min="0" class="simpus-field">
                        </div>

                        <div>
                            <label for="cover" class="simpus-label">Cover (Opsional)</label>
                            <input type="file" name="cover" id="cover" accept="image/*" class="simpus-field" style="padding: 0.45rem 0.75rem; font-size: 0.8rem;">
                        </div>
                    </div>

                    <div>
                        <label for="description" class="simpus-label">Deskripsi Singkat / Sinopsis</label>
                        <textarea name="description" id="description" rows="4" class="simpus-field">{{ old('description') }}</textarea>
                    </div>

                    <div style="display: flex; justify-content: flex-end; align-items: center; gap: 0.75rem; padding-top: 0.75rem; border-top: 1px solid #f1f5f9;">
                        <a href="{{ route('admin.books.index') }}"
                           style="background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; padding: 0.62rem 1.2rem; border-radius: 0.75rem; font-size: 0.85rem; font-weight: 700; text-decoration: none;">
                            Batal
                        </a>

                        <button type="submit"
                                style="background: linear-gradient(90deg, #4f46e5, #7c3aed); color: #ffffff; border: none; padding: 0.62rem 1.4rem; border-radius: 0.75rem; font-size: 0.85rem; font-weight: 700; cursor: pointer; box-shadow: 0 8px 18px -8px rgba(79,70,229,0.55);">
                            Simpan Buku
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>