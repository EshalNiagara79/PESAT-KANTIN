@extends('layouts.app')

@if(in_array(Auth::user()->role, ['0','2','3','4','5','6']))
@section('header')
<style>
.required {
    color: red;
    display: inline;
}
.spinner-border {
    display: none;
}
</style>
@endsection
@endif
@if(Auth::user()->role === '1')
@section('header')
<style>
.required {
    color: red;
    display: inline;
}
.spinner-border {
    display: none;
}
.omset {
    font-weight: bold;
    font-size: 30px;
}
@media only screen and (max-width: 600px) {
    .omset {
        font-size: 23px;
    }
}
</style>
@endsection
@endif

@section('content')
@if ($message = Session::get('errorx'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Gagal Menyimpan!!!</strong>
    <ul>
        @foreach ($message->all() as $m)
            <li>{{ $m }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>{{ $message }}</strong>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if ($message = Session::get('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>{{ $message }}</strong>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if($pass)
<div class="card mb-3">
    <div class="card-header">Password anda masih 123456! Update Password Anda!</div>
    <div class="card-body">
        <form action="{{route('home.customer-update-pass')}}" method="post" id="formUpdatePass" novalidate>
        @csrf
            <div class="row">
                <div class="col-sm-12 mb-3">
                    <label class="form-label">Password Baru <div class="required">*</div></label>
                    <div class="input-group has-validation">
                        <input class="form-control" type="password" name="password" id="password" placeholder="Password" required>
                        <span class="input-group-text" id="span-lock">
                            <i class="icon cil-lock-locked" id="span-lock-i"></i>
                        </span>
                    </div>
                </div>
                <div class="col-sm-12 mb-3">
                    <label class="form-label">Ulangi Password Baru <div class="required">*</div></label>
                    <div class="input-group has-validation">
                        <input class="form-control" type="password" name="password_confirmation" id="passwordConfirm" placeholder="Konfirmasi Password" required>
                        <span class="input-group-text" id="span-lock-confirm">
                            <i class="icon cil-lock-locked" id="span-lock-i-confirm"></i>
                        </span>
                    </div>
                </div>
                <div class="col-sm-12">
                    <button class="btn btn-sm btn-primary" type="submit" id="submitUpdatePass">Simpan</button>
                    <div class="spinner-border text-info" role="status" id="loadUpdatePass">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@if(Auth::user()->role === '0')
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <small>Saldo Kamu:</small>
    <h1 class="display-5"><strong>Rp{{ number_format($saldo->saldo,0,",",".") }}</strong></h1>
    <em>{{ $saldoUpdate }}</em>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
@if($hp)
<div class="card mb-3">
    <div class="card-header">Nomor Whatsapp anda kosong! Update Nomor Whatsapp Anda!</div>
    <div class="card-body">
        <form action="{{route('home.customer-update-hp')}}" method="post" id="formUpdateHp" novalidate>
        @csrf
            <div class="row">
                <div class="col-sm-12 mb-3">
                    <label class="form-label">Nomor Whatsapp <div class="required">*</div></label>
                    <input class="form-control" type="text" name="hp" placeholder="0812xxx" required>
                </div>
                <div class="col-sm-12">
                    <button class="btn btn-sm btn-primary" type="submit" id="submitUpdateHp">Simpan</button>
                    <div class="spinner-border text-info" role="status" id="loadUpdateHp">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
<div class="card mb-3">
    <div class="card-body">
        Selamat datang {{ Auth::user()->name }}, {{ $saldoDesc }}
    </div>
</div>
@endif
@if(Auth::user()->role === '1')
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <small>Saldo Kantin:</small>
    <h1 class="display-5"><strong>Rp{{ number_format($saldo->saldo,0,",",".") }}</strong></h1>
    <em>{{ $saldoUpdate }}</em>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="row">
    <div class="col-sm-3 col-md-6 col-lg-3 mb-3">
        <div class="card border-top-primary border-top-3">
            <div class="card-body">
                <div class="text-primary">OMSET HARI INI</div>
                <div class="omset">Rp{{ $ton }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-3 col-md-6 col-lg-3 mb-3">
        <div class="card border-top-success border-top-3">
            <div class="card-body">
                <div class="text-success">OMSET BULAN INI</div>
                <div class="omset">Rp{{ $tom }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-3 col-md-6 col-lg-3 mb-3">
        <div class="card border-top-info border-top-3">
            <div class="card-body">
                <div class="text-info">OMSET TAHUN INI</div>
                <div class="omset">Rp{{ $toy }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-3 col-md-6 col-lg-3 mb-3">
        <div class="card border-top-warning border-top-3">
            <div class="card-body">
                <div class="text-warning">OMSET SELAMA INI</div>
                <div class="omset">Rp{{ $to }}</div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-8 mb-3">
        <div class="card">
            <div class="card-header">Omset Bulan Ini</div>
            <div class="card-body">
                <canvas id="monthChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-3">
        <div class="card">
            <div class="card-header">Menu Bulan Ini</div>
            <div class="card-body">
                <canvas id="monthMenuChart"></canvas>
                <div class="text-center mt-1">Grafik Menu Terjual Bulan Ini</div>
            </div>
        </div>
    </div>
</div>
@endif
@if(Auth::user()->role === '2')
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <div class="row">
        <div class="col-sm-4">
            <small>Saldo Topup:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balance->saldo,0,",",".") }}</strong></h1>
        </div>
        <div class="col-sm-4">
            <small>Dept. IT:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balance->dept_it,0,",",".") }}</strong></h1>
        </div>
        <div class="col-sm-4">
            <small>Koperasi:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balance->cooperative,0,",",".") }}</strong></h1>
        </div>
    </div>
    <em>{{ $saldoUpdate }}</em>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <div class="row">
        <div class="col-sm-4">
            <small>Total Saldo:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($total,0,",",".") }}</strong></h1>
        </div>
    </div>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <small>Kenaikan Harga {!! $statusInc !!} :</small>
    <div class="row">
        <div class="col-sm-4">
            <small>Dept. IT:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balanceDist->dept_it,0,",",".") }}</strong></h1>
        </div>
        <div class="col-sm-4">
            <small>Koperasi:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balanceDist->cooperative,0,",",".") }}</strong></h1>
        </div>
    </div>
    <em>{{ $saldoBalanceDistUpdate }}</em>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <small>Total Hari ini :</small>
    <div class="row">
        <div class="col-sm-4">
            <small>Uang Masuk:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($moneyIn,0,",",".") }}</strong></h1>
        </div>
        <div class="col-sm-4">
            <small>Uang Keluar:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($moneyOut,0,",",".") }}</strong></h1>
        </div>
    </div>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="card mb-3">
    <div class="card-body">
        Selamat datang operator {{ Auth::user()->name }}
    </div>
</div>
@endif
@if(Auth::user()->role === '3')
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <small>Biaya Aplikasi {!! $status !!} :</small>
    <h1 class="display-5"><strong>Rp{{ number_format($appCost->cost,0,",",".") }}</strong></h1>
    <em>{{ $saldoUpdate }}</em>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <small>Kenaikan Harga {!! $statusInc !!} :</small>
    <div class="row">
        <div class="col-sm-4">
            <small>Dept. IT:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balanceDist->dept_it,0,",",".") }}</strong></h1>
        </div>
        <div class="col-sm-4">
            <small>Koperasi:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balanceDist->cooperative,0,",",".") }}</strong></h1>
        </div>
    </div>
    <em>{{ $saldoBalanceDistUpdate }}</em>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <div class="row">
        <div class="col-sm-4">
            <small>Saldo Topup:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balance->saldo,0,",",".") }}</strong></h1>
        </div>
        <div class="col-sm-4">
            <small>Dept. IT:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balance->dept_it,0,",",".") }}</strong></h1>
        </div>
        <div class="col-sm-4">
            <small>Koperasi:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balance->cooperative,0,",",".") }}</strong></h1>
        </div>
    </div>
    <em>{{ $saldoBalanceUpdate }}</em>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="card mb-3">
    <div class="card-body">
        Selamat datang Admin {{ Auth::user()->name }}
    </div>
</div>
@endif
@if(Auth::user()->role === '4')
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <div class="row">
        <div class="col-sm-4">
            <small>Saldo Topup:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balance->saldo,0,",",".") }}</strong></h1>
        </div>
        <div class="col-sm-4">
            <small>Dept. IT:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balance->dept_it,0,",",".") }}</strong></h1>
        </div>
        <div class="col-sm-4">
            <small>Koperasi:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balance->cooperative,0,",",".") }}</strong></h1>
        </div>
    </div>
    <em>{{ $saldoUpdate }}</em>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <div class="row">
        <div class="col-sm-4">
            <small>Total Saldo:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($total,0,",",".") }}</strong></h1>
        </div>
    </div>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="card mb-3">
    <div class="card-body">
        Selamat datang Operator Topup {{ Auth::user()->name }}
    </div>
</div>
@endif
@if(Auth::user()->role === '5')
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <small>Biaya Aplikasi {!! $status !!} :</small>
    <h1 class="display-5"><strong>Rp{{ number_format($appCost->cost,0,",",".") }}</strong></h1>
    <em>{{ $saldoUpdate }}</em>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <small>Kenaikan Harga {!! $statusInc !!} :</small>
    <div class="row">
        <div class="col-sm-4">
            <small>Dept. IT:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balanceDist->dept_it,0,",",".") }}</strong></h1>
        </div>
        <div class="col-sm-4">
            <small>Koperasi:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balanceDist->cooperative,0,",",".") }}</strong></h1>
        </div>
    </div>
    <em>{{ $saldoBalanceDistUpdate }}</em>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <div class="row">
        <div class="col-sm-4">
            <small>Saldo Topup:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balance->saldo,0,",",".") }}</strong></h1>
        </div>
        <div class="col-sm-4">
            <small>Dept. IT:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balance->dept_it,0,",",".") }}</strong></h1>
        </div>
        <div class="col-sm-4">
            <small>Koperasi:</small>
            <h1 class="display-5"><strong>Rp{{ number_format($balance->cooperative,0,",",".") }}</strong></h1>
        </div>
    </div>
    <em>{{ $saldoBalanceUpdate }}</em>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="card mb-3">
    <div class="card-body">
        Selamat datang Bendahara IT {{ Auth::user()->name }}
    </div>
</div>
@endif
@if(Auth::user()->role === '6')
<div class="card mb-3">
    <div class="card-body">
        Selamat datang Kopasus IT {{ Auth::user()->name }}
    </div>
</div>
@endif
@endsection

@if(Auth::user()->role === '0')
@section('footer')
<script src="{{ asset('jquery/jquery-3.6.1.min.js') }}"></script>
<script>
(function () {
    'use strict';
    const formUpdatePass = document.querySelectorAll('#formUpdatePass');
    const formUpdateHp = document.querySelectorAll('#formUpdateHp');
    Array.prototype.slice.call(formUpdatePass)
    .forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        
        if (form.checkValidity() === true) {
            $('#submitUpdatePass').hide();
            $('#loadUpdatePass').show();
        }
        form.classList.add('was-validated')
      }, false)
    });
    Array.prototype.slice.call(formUpdateHp)
    .forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        
        if (form.checkValidity() === true) {
            $('#submitUpdateHp').hide();
            $('#loadUpdateHp').show();
        }
        form.classList.add('was-validated')
      }, false)
    });
})();

$('#span-lock').click(function() {
    var input = $('#password').attr('type');
    if(input == 'text') {
        $('#password').attr('type', 'password');
        $('#span-lock-i').addClass('cil-lock-locked');
        $('#span-lock-i').removeClass('cil-lock-unlocked');
    } else {
        $('#password').attr('type', 'text');
        $('#span-lock-i').addClass('cil-lock-unlocked');
        $('#span-lock-i').removeClass('cil-lock-locked');
    }
});
$('#span-lock-confirm').click(function() {
    var input = $('#passwordConfirm').attr('type');
    if(input == 'text') {
        $('#passwordConfirm').attr('type', 'password');
        $('#span-lock-i-confirm').addClass('cil-lock-locked');
        $('#span-lock-i-confirm').removeClass('cil-lock-unlocked');
    } else {
        $('#passwordConfirm').attr('type', 'text');
        $('#span-lock-i-confirm').addClass('cil-lock-unlocked');
        $('#span-lock-i-confirm').removeClass('cil-lock-locked');
    }
});
</script>
@endsection
@endif
@if(Auth::user()->role === '1')
@section('footer')
<script src="{{ asset('chartjs/chart.js') }}"></script>
<script>
const monthChart = document.getElementById('monthChart');
const monthMenuChart = document.getElementById('monthMenuChart');
new Chart(monthChart, {
    type: 'bar',
    data: {
        labels: [
            @foreach ($tomc as $t)
                '{{ $t->day }}',
            @endforeach
        ],
        datasets: [{
            label: 'Omset',
            data: [
                @foreach ($tomc as $t)
                    '{{ $t->amount }}',
                @endforeach
            ],
            borderWidth: 1
        }]
    },
    options: {
        plugins: {
            legend: {
                display: false
            },
            tooltips: {
                enabled: false
            }
        },
        scales: {
            x: {
                grid: {
                    display: false
                }
            },
            y: {
                grid: {
                    display: false
                }
            }
        }
    }
});
new Chart(monthMenuChart, {
    type: 'doughnut',
    data: {
        labels: [
            @foreach ($mmc as $m)
                '{{ $m->name }}',
            @endforeach
        ],
        datasets: [{
            label: '# of Votes',
            data: [
                @foreach ($mmc as $m)
                    '{{ $m->qty }}',
                @endforeach
            ],
            hoverOffset: 4
        }]
    },
    options: {
        plugins: {
            legend: {
                display: false
            },
            tooltips: {
                enabled: false
            }
        }
    }
});
</script>
@endsection
@endif