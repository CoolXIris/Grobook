@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        <div class="relative hidden overflow-hidden text-white lg:flex lg:flex-col"
             style="background: radial-gradient(720px 420px at 12% -6%, rgb(14 159 219 / 0.28), transparent 62%), radial-gradient(560px 380px at 96% 88%, rgb(10 110 189 / 0.35), transparent 60%), linear-gradient(165deg, #0b1d33 0%, #102a4c 58%, #0b1d33 100%);">
            <div class="relative z-10 flex items-center gap-3 px-10 pt-9">
                <div class="flex items-center gap-2.5 rounded-xl bg-white/95 p-2 shadow-lift">
                    <img src="{{ asset('img/logo_grobook.png') }}" alt="Logo Grobook" class="size-8 object-contain">
                    <div class="h-6 w-px bg-line"></div>
                    <img src="{{ asset('img/logo_bps.svg') }}" alt="Logo BPS" class="size-7 object-contain">
                </div>
                <div>
                    <p class="font-display text-xl font-bold tracking-tight">Grobook</p>
                    <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#7d92b3]">BPS Prov. Sumatera Selatan</p>
                </div>
            </div>

            <div class="absolute right-10 top-9 z-10 hidden w-60 rotate-2 xl:block">
                <div class="cropmarks rounded-xl border border-line bg-card p-4 text-ink shadow-pop">
                    <p class="kicker">Halaman katalog</p>
                    <p class="mt-1 font-display text-sm font-bold leading-snug">Provinsi Sumatera Selatan Dalam Angka 2026</p>
                    <div class="mt-2.5 space-y-1 font-mono text-[10px] text-muted">
                        <p>Katalog&nbsp;&nbsp;: 16000.2601</p>
                        <p>ISSN&nbsp;&nbsp;&nbsp;&nbsp;: 2723-4568</p>
                        <p>Ukuran&nbsp;&nbsp;: 15,5 x 23 cm</p>
                    </div>
                    <div class="barcode mt-3 h-5 text-ink/70"></div>
                </div>
            </div>

            <div class="relative z-10 flex flex-1 flex-col justify-center px-10 py-8">
                <p class="kicker mb-4 !text-cyan">Sistem pengajuan naskah publikasi</p>
                <h1 class="max-w-xl font-display text-5xl font-black leading-[1.08] tracking-tight">
                    Dari naskah,<br>menjadi <em class="italic text-cyan">terbitan</em>.
                </h1>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-[#aebdd4]">
                    Satu meja kerja untuk seluruh alur publikasi internal &mdash; pengajuan tim naskah,
                    kartu kendali kualitas ketua tim, review layout petugas DLS, hingga persetujuan akhir ketua DLS.
                </p>

                <div class="mt-10 flex max-w-lg items-center">
                    @foreach ([['01', 'upload', 'Ajukan'], ['02', 'clipboard', 'Kartu Kendali'], ['03', 'layout', 'Review DLS'], ['04', 'book', 'Terbit']] as $i => $step)
                        <div class="flex flex-col items-center gap-2">
                            <span class="flex size-11 items-center justify-center rounded-full border border-cyan/40 bg-white/8 text-cyan">
                                <x-icon :name="$step[1]" class="size-5" />
                            </span>
                            <span class="font-mono text-[10px] tracking-[0.16em] text-[#7d92b3]">{{ $step[0] }}</span>
                            <span class="text-xs font-semibold text-white/90">{{ $step[2] }}</span>
                        </div>
                        @if ($i < 3)
                            <div class="mx-2 mb-8 h-px flex-1 border-t border-dashed border-cyan/40"></div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="relative z-10 px-10 pb-8">
                <div class="barcode h-5 text-white/25"></div>
                <p class="mt-2 font-mono text-[10px] uppercase tracking-[0.2em] text-[#66799a]">Publikasi internal &middot; ARC &amp; NON ARC &middot; terdokumentasi penuh</p>
            </div>
        </div>

        <div class="flex items-center justify-center px-4 py-10 sm:px-8">
            <div class="w-full max-w-md">
                <div class="mb-6 flex items-center justify-center gap-2.5 lg:hidden">
                    <span class="flex items-center gap-1.5 rounded-lg bg-white/95 px-1.5 py-1 shadow-card">
                        <img src="{{ asset('img/logo_grobook.png') }}" alt="Logo Grobook" class="size-6 object-contain">
                        <span class="h-4 w-px bg-line"></span>
                        <img src="{{ asset('img/logo_bps.svg') }}" alt="Logo BPS" class="size-6 object-contain">
                    </span>
                    <p class="ml-1 font-display text-xl font-bold">Grobook</p>
                </div>

                <div class="cropmarks card reveal p-8 sm:p-9">
                    <p class="kicker">Portal internal</p>
                    <h2 class="mt-1.5 font-display text-3xl font-bold tracking-tight text-ink">Masuk ke Grobook</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        Gunakan akun Google BPS Provinsi Sumatera Selatan Anda. Peran ditentukan otomatis sesuai penugasan.
                    </p>

                    <div class="mt-5">
                        <x-flash />
                    </div>

                    <a href="{{ route('auth.google.redirect') }}"
                       class="btn btn-ghost w-full !py-3 text-[15px] hover:!border-brand hover:!bg-blue-soft">
                        <svg class="size-5" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Masuk dengan Google
                    </a>

                    <div class="mt-6 flex items-center gap-3">
                        <span class="h-px flex-1 bg-line"></span>
                        <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-faint">Alur peran</span>
                        <span class="h-px flex-1 bg-line"></span>
                    </div>

                    <ul class="mt-4 space-y-2.5 text-xs leading-relaxed text-muted">
                        <li class="flex gap-2.5"><x-icon name="users" class="mt-0.5 size-4 shrink-0 text-brand" /> Ketua tim mendaftarkan anggota tim pembuat naskah sebelum pengajuan.</li>
                        <li class="flex gap-2.5"><x-icon name="layout" class="mt-0.5 size-4 shrink-0 text-violet" /> Petugas DLS mengelola tim, judul ARC, dan butir kartu kendali.</li>
                        <li class="flex gap-2.5"><x-icon name="shield" class="mt-0.5 size-4 shrink-0 text-green" /> Ketua DLS menyetujui akhir dan mengelola seluruh akun.</li>
                    </ul>
                </div>

                <p class="mt-5 text-center font-mono text-[10px] uppercase tracking-[0.18em] text-faint">
                    Dokumentasi proses publikasi internal ARC &amp; NON ARC
                </p>
            </div>
        </div>
    </div>
@endsection
