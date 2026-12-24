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
            @php
                $navItems = [
                    ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard'],
                    ['label' => 'Kategori Buku', 'route' => 'admin.categories.index', 'match' => 'admin.categories.*'],
                    ['label' => 'Katalog Buku', 'route' => 'admin.books.index', 'match' => 'admin.books.*'],
                    ['label' => 'Transaksi Sirkulasi', 'route' => 'admin.loans.index', 'match' => 'admin.loans.*'],
                    ['label' => 'Profil Admin', 'route' => 'profile.edit', 'match' => 'profile.*'],
                ];
            @endphp

            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   style="position: relative; display: flex; align-items: center; gap: 0.7rem; padding: 0.65rem 0.85rem; border-radius: 0.75rem; text-decoration: none;
                          background: {{ $active ? '#f5f3ff' : 'transparent' }};
                          color: {{ $active ? '#5b21b6' : '#475569' }};
                          font-weight: {{ $active ? '700' : '500' }};">
                    @if ($active)
                        <span style="position: absolute; left: 0; top: 20%; bottom: 20%; width: 4px; border-radius: 9999px; background: #6366f1;"></span>
                    @endif
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>

    {{-- Kartu Bawah Sidebar + Tombol Keluar --}}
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