<li class="nav-item"><a class="nav-link @if (request()->route()->getName() === 'dashboard') active @endif" href="{{ route('dashboard') }}">
        Dashboard </a></li>
<li class="nav-item"><a class="nav-link @if (request()->route()->getName() === 'periode.list') active @endif"
        href="{{ route('periode.list') }}"><span class="item-name">Periode Akuntansi</span></a></li>
<li class="nav-item"><a class="nav-link @if (request()->route()->getName() === 'akun.list') active @endif" href="{{ route('akun.list') }}">
        Daftar Akun </a></li>
{{-- <li class="nav-item"><a class="nav-link @if (request()->route()->getName() === 'pairing.list') active @endif"
        href="{{ route('pairing.list') }}"><span class="item-name">Mapping Akun</span></a></li> --}}
<li class="nav-item"><a class="nav-link @if (request()->route()->getName() === 'transaksi.list') active @endif"
        href="{{ route('transaksi.list') }}"> Transaksi </a></li>
@php
    $laporanRoutes = ['jurnal.umum', 'buku-besar', 'neraca-saldo', 'laba-rugi', 'neraca-balance', 'arus-kas'];
@endphp

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle
        @if (in_array(request()->route()->getName(), $laporanRoutes)) active @endif" href="#"
        role="button" data-bs-toggle="dropdown" aria-expanded="false">
        Laporan
    </a>
    <ul class="dropdown-menu">
        <li>
            <a class="dropdown-item @if (request()->route()->getName() === 'jurnal.umum') active @endif" href="{{ route('jurnal.umum') }}">
                Jurnal Umum
            </a>
        </li>
        <li>
            <a class="dropdown-item @if (request()->route()->getName() === 'buku-besar') active @endif" href="{{ route('buku-besar') }}">
                Buku Besar
            </a>
        </li>
        <li>
            <a class="dropdown-item @if (request()->route()->getName() === 'neraca-saldo') active @endif" href="{{ route('neraca-saldo') }}">
                Neraca Saldo
            </a>
        </li>
        <li>
            <a class="dropdown-item @if (request()->route()->getName() === 'laba-rugi') active @endif" href="{{ route('laba-rugi') }}">
                Laba Rugi
            </a>
        </li>
        <li>
            <a class="dropdown-item @if (request()->route()->getName() === 'neraca-balance') active @endif"
                href="{{ route('neraca-balance') }}">
                Balance Sheet
            </a>
        </li>
        <li>
            <a class="dropdown-item @if (request()->route()->getName() === 'arus-kas') active @endif" href="{{ route('arus-kas') }}">
                Arus Kas
            </a>
        </li>
    </ul>
</li>
