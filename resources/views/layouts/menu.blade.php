<li class="nav-item">
    <a class="nav-link logout" href="{!! route('logout') !!}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="nav-icon cil-account-logout logout"></i> Logout
    </a>
</li>
<li class="nav-item {{ Request::is('home') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('home') !!}">
        <i class="nav-icon cil-home"></i> Beranda
    </a>
</li>
@if(Auth::user()->role === '0')
<li class="nav-title">===</li>
<li class="nav-item {{ Request::is('transaction-customer') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('transaction-customer') !!}">
        <i class="nav-icon cil-people"></i> Transaksi
    </a>
</li>
@endif
@if(Auth::user()->role === '1')
<li class="nav-title">===</li>
<li class="nav-item {{ Request::is('customer-order') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('customer-order') !!}">
        <i class="nav-icon cil-people"></i> Pesanan
    </a>
</li>
{{-- <li class="nav-item {{ Request::is('order') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('order') !!}">
        <i class="nav-icon cil-people"></i> Memesan
    </a>
</li> --}}
<li class="nav-title">Master</li>
<li class="nav-item {{ Request::is('canteen-set') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('canteen-set') !!}">
        <i class="nav-icon cil-people"></i> Nama Kantin
    </a>
</li>
<li class="nav-item {{ Request::is('menu') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('menu') !!}">
        <i class="nav-icon cil-people"></i> Menu
    </a>
</li>
<li class="nav-title">Report</li>
<li class="nav-item {{ Request::is('transaction') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('transaction') !!}">
        <i class="nav-icon cil-people"></i> Transaksi
    </a>
</li>
<li class="nav-item {{ Request::is('withdraw-canteen') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('withdraw-canteen') !!}">
        <i class="nav-icon cil-people"></i> Penarikan
    </a>
</li>
@endif
@if(Auth::user()->role === '2')
<li class="nav-title">===</li>
<li class="nav-item {{ Request::is('withdraw') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('withdraw') !!}">
        <i class="nav-icon cil-people"></i> Penarikan
    </a>
</li>
<li class="nav-item {{ Request::is('canteen-saldo') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('canteen-saldo') !!}">
        <i class="nav-icon cil-people"></i> Kantin
    </a>
</li>
<li class="nav-item {{ Request::is('canteen-cost') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('canteen-cost') !!}">
        <i class="nav-icon cil-people"></i> Tagihan
    </a>
</li>
<li class="nav-item {{ Request::is('canteen-cost-non') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('canteen-cost-non') !!}">
        <i class="nav-icon cil-people"></i> Off Tagihan
    </a>
</li>
<li class="nav-title">Report</li>
<li class="nav-item {{ Request::is('omset-daily') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('omset-daily') !!}">
        <i class="nav-icon cil-people"></i> Omset Harian
    </a>
</li>
<li class="nav-title">Master</li>
<li class="nav-item {{ Request::is('master-canteen-cost') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('master-canteen-cost') !!}">
        <i class="nav-icon cil-people"></i> Tagihan
    </a>
</li>
@endif
@if(Auth::user()->role === '3')
<li class="nav-title">===</li>
<li class="nav-item {{ Request::is('buyer') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('buyer') !!}">
        <i class="nav-icon cil-people"></i> Pembeli
    </a>
</li>
<li class="nav-item {{ Request::is('admin') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('admin') !!}">
        <i class="nav-icon cil-people"></i> Admin
    </a>
</li>
<li class="nav-item {{ Request::is('generate-saldo') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('generate-saldo') !!}">
        <i class="nav-icon cil-people"></i> Generate Saldo
    </a>
</li>
<li class="nav-title">Master</li>
<li class="nav-item {{ Request::is('master-app-cost') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('master-app-cost') !!}">
        <i class="nav-icon cil-people"></i> Biaya
    </a>
</li>
<li class="nav-item {{ Request::is('increase-price') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('increase-price') !!}">
        <i class="nav-icon cil-people"></i> Kenaikan Harga
    </a>
</li>
<li class="nav-item {{ Request::is('percent-distribution') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('percent-distribution') !!}">
        <i class="nav-icon cil-people"></i> Pembagian Untung
    </a>
</li>
<li class="nav-item {{ Request::is('master-topup') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('master-topup') !!}">
        <i class="nav-icon cil-people"></i> Top Up
    </a>
</li>
<li class="nav-item {{ Request::is('percent-distribution-topup') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('percent-distribution-topup') !!}">
        <i class="nav-icon cil-people"></i> Pembagian Untung Top Up
    </a>
</li>
@endif
@if(Auth::user()->role === '4')
<li class="nav-title">===</li>
<li class="nav-item {{ Request::is('topup') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('topup') !!}">
        <i class="nav-icon cil-people"></i> Top Up
    </a>
</li>
<li class="nav-item {{ Request::is('block-card') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('block-card') !!}">
        <i class="nav-icon cil-people"></i> Blokir Kartu
    </a>
</li>
<li class="nav-item {{ Request::is('reset') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('reset') !!}">
        <i class="nav-icon cil-people"></i> Reset
    </a>
</li>
<li class="nav-title">Report</li>
<li class="nav-item {{ Request::is('topup-saldo') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('topup-saldo') !!}">
        <i class="nav-icon cil-people"></i> Saldo Top Up
    </a>
</li>
<li class="nav-item {{ Request::is('it-saldo') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('it-saldo') !!}">
        <i class="nav-icon cil-people"></i> Saldo Dept.IT
    </a>
</li>
<li class="nav-item {{ Request::is('coop-saldo') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('coop-saldo') !!}">
        <i class="nav-icon cil-people"></i> Saldo Koperasi
    </a>
</li>
<li class="nav-item {{ Request::is('topup-cancel') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('topup-cancel') !!}">
        <i class="nav-icon cil-people"></i> Pembatalan
    </a>
</li>
@endif
@if(Auth::user()->role === '5')
<li class="nav-title">===</li>
<li class="nav-item {{ Request::is('app-cost') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('app-cost') !!}">
        <i class="nav-icon cil-people"></i> Biaya
    </a>
</li>
@endif
@if(Auth::user()->role === '6')
<li class="nav-title">===</li>
<li class="nav-item {{ Request::is('kopasus-buyer') ? 'active' : '' }}">
    <a class="nav-link" href="{!! route('kopasus-buyer') !!}">
        <i class="nav-icon cil-people"></i> Pembeli
    </a>
</li>
@endif