<x-app-layout>
    @if (auth()->check() && auth()->user()->role === 'admin')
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
                                {{ __('Profil Admin') }}
                            </h1>
                            <p style="font-size: 0.85rem; color: rgba(255,255,255,0.9); margin: 0.25rem 0 0 0;">
                                Kelola informasi akun, email, dan keamanan kata sandi petugas.
                            </p>
                        </div>

                        <a href="{{ route('admin.dashboard') }}"
                           style="background: rgba(255,255,255,0.18); color: #ffffff; border: 1px solid rgba(255,255,255,0.35); padding: 0.55rem 0.95rem; border-radius: 0.75rem; font-size: 0.84rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem;">
                            &larr; Kembali ke Dashboard
                        </a>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                        <div style="background: #ffffff; border: 1px solid #ede9fe; border-radius: 1.15rem; padding: 1.5rem; box-shadow: 0 8px 24px -16px rgba(15,23,42,0.14);">
                            <div style="max-width: 36rem;">
                                @include('profile.partials.update-profile-information-form')
                            </div>
                        </div>

                        <div style="background: #ffffff; border: 1px solid #ede9fe; border-radius: 1.15rem; padding: 1.5rem; box-shadow: 0 8px 24px -16px rgba(15,23,42,0.14);">
                            <div style="max-width: 36rem;">
                                @include('profile.partials.update-password-form')
                            </div>
                        </div>

                        <div style="background: #ffffff; border: 1px solid #ede9fe; border-radius: 1.15rem; padding: 1.5rem; box-shadow: 0 8px 24px -16px rgba(15,23,42,0.14);">
                            <div style="max-width: 36rem;">
                                @include('profile.partials.delete-user-form')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Profile') }}
            </h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>