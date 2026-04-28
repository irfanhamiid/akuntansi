<li class="nav-item"><a class="nav-link @if (request()->route()->getName() === 'dashboard') active @endif" href="{{ route('dashboard') }}">
        Dashboard </a></li>
<li class="nav-item"><a class="nav-link @if (request()->route()->getName() === 'user.list' ||
        request()->route()->getName() === 'user.create' ||
        request()->route()->getName() === 'user.edit') active @endif" href="{{ route('user.list') }}">
        Pengguna </a>
</li>
@php
    $laporanRoutes = [
        'jurnal.umum',
        'buku-besar',
        'neraca-saldo',
        'laporan-laba-rugi',
        'laporan-neraca-balance',
        'arus-kas',
    ];
@endphp

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle
        @if (in_array(request()->route()->getName(), $laporanRoutes)) active @endif" href="#"
        role="button" data-bs-toggle="dropdown" aria-expanded="false">
        Laporan Keuangan
    </a>
    <ul class="dropdown-menu">
        <li>
            <a class="dropdown-item @if (request()->route()->getName() === 'laporan-laba-rugi') active @endif"
                href="{{ route('laporan-laba-rugi') }}">
                Laporan Laba Rugi
            </a>
        </li>
        <li>
            <a class="dropdown-item @if (request()->route()->getName() === 'laporan-neraca-balance') active @endif"
                href="{{ route('laporan-neraca-balance') }}">
                Laporan Neraca
            </a>
        </li>
        <li>
            <a class="dropdown-item @if (request()->route()->getName() === 'laporan-arus-kas') active @endif"
                href="{{ route('laporan-arus-kas') }}">
                Laporan Arus Kas
            </a>
        </li>
    </ul>
</li>
