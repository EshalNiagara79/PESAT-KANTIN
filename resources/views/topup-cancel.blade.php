@extends('layouts.app')

@section('header')
@include('layouts.header-datatable')
@include('layouts.datetimepicker-header')
@include('layouts.tooltips')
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

@section('content')
@include('layouts.flash-message')
@if ($message = Session::get('errorx'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Gagal Top Up!!!</strong>
    <ul>
        @foreach ($message->all() as $m)
            <li>{{ $m }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<div class="card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-sm-10">
                <form action="" method="get">
                    <div class="row">
                        <div class="col-sm-2 mb-3">
                            <label class="form-label">Dari Tanggal <div class="required">*</div></label>
                            <input type="text" class="form-control" name="date_first" id="date_first" placeholder="dd-mm-yyyy" value="{{$dateFirst}}" required>
                            <div class="invalid-feedback">Dari Tanggal Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-2 mb-3">
                            <label class="form-label">Sampai Tanggal <div class="required">*</div></label>
                            <input type="text" class="form-control" name="date_last" id="date_last" placeholder="dd-mm-yyyy" value="{{$dateLast}}" required>
                            <div class="invalid-feedback">Sampai Tanggal Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-2 mb-3 align-self-end">
                            <button class="btn btn-sm btn-primary">Tampil</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-sm-2 align-self-end mb-3">
                <form action="{{ route('topup-cancel.download') }}" method="get" style="text-align: right">
                    <input type="hidden" name="date_first_d" id="dateFirstD" value="{{$dateFirst}}">
                    <input type="hidden" name="date_last_d" id="dateLastD" value="{{$dateLast}}">
                    <button class="btn btn-sm btn-success tooltips" type="submit">
                        <i class="cil-cloud-download" style="font-weight: bold;font-size: 20px;"></i> Excel
                        <span class="tooltiptext">Download Excel</span>
                    </button>
                </form>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-sm-4">
                Total Uang Keluar : <b>{{ $totalSum }}</b>
            </div>
        </div>
        <div class="table-responsive">
            <table class="display nowrap" id="datatable" style="width:100%">
                <thead>
                    <tr>
                        <th>Update</th>
                        <th>Nama</th>
                        <th>Kelompok</th>
                        <th>Posisi</th>
                        <th>Metode</th>
                        <th>Top Up</th>
                        <th>User</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="show" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Show</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <dl class="row">
                    <dt class="col-sm-6">Nama</dt><dd class="col-sm-6" id="name">:</dd>
                    <dt class="col-sm-6">Kelompok / Posisi</dt><dd class="col-sm-6" id="role">:</dd>
                    <dt class="col-sm-6">Metode</dt><dd class="col-sm-6" id="method">:</dd>
                    <dt class="col-sm-6">User</dt><dd class="col-sm-6" id="user">:</dd>
                    <dt class="col-sm-6">Update</dt><dd class="col-sm-6" id="update">:</dd>
                    <hr>
                    <dt class="col-sm-6">Top Up</dt><dd class="col-sm-6" id="topup">:</dd>
                    <dt class="col-sm-6">Saldo Pembeli (Sebelum)</dt><dd class="col-sm-6" id="beforeTopup">:</dd>
                    <dt class="col-sm-6">Saldo Pembeli (Sesudah)</dt><dd class="col-sm-6" id="afterTopup">:</dd>
                    <hr>
                    <dt class="col-sm-6">Harga</dt><dd class="col-sm-6" id="price">:</dd>
                    <dt class="col-sm-6">Saldo App (Sebelum)</dt><dd class="col-sm-6" id="beforePrice">:</dd>
                    <dt class="col-sm-6">Saldo App (Sesudah)</dt><dd class="col-sm-6" id="afterPrice">:</dd>
                    <hr>
                    <dt class="col-sm-6">Keuntungan</dt><dd class="col-sm-6" id="profit">:</dd>
                    <hr>
                    <dt class="col-sm-6">Keuntungan Koperasi</dt><dd class="col-sm-6" id="profitCoop">:</dd>
                    <dt class="col-sm-6">Sebelum</dt><dd class="col-sm-6" id="beforeCoop">:</dd>
                    <dt class="col-sm-6">Sesudah</dt><dd class="col-sm-6" id="afterCoop">:</dd>
                    <hr>
                    <dt class="col-sm-6">Keuntungan Dept. IT</dt><dd class="col-sm-6" id="profitDeptIt">:</dd>
                    <dt class="col-sm-6">Sebelum</dt><dd class="col-sm-6" id="beforeDeptIt">:</dd>
                    <dt class="col-sm-6">Sesudah</dt><dd class="col-sm-6" id="afterDeptIt">:</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footer')
<script src="{{ asset('jquery/jquery-3.6.1.min.js') }}"></script>
@include('layouts.datetimepicker-footer')
<script>
$('#date_first').datetimepicker({
    locale: 'id',
    format: 'DD-MM-YYYY'
});
$('#date_last').datetimepicker({
    locale: 'id',
    format: 'DD-MM-YYYY'
});
$('#date_first').on('dp.change',function(e){
    $('#dateFirstD').val($(this).val());
});
$('#date_last').on('dp.change',function(e){
    $('#dateLastD').val($(this).val());
});
</script>
@include('layouts.footer-datatable')
<script>
$(function () {
    var table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('topup-cancel.data', ['date_first'=>$dateFirst,'date_last'=>$dateLast]) }}".replace(/&amp;/g, "&"),
        columns: [
            {data: 'created_at', name: 'created_at'},
            {data: 'name', name: 'name'},
            {data: 'role', name: 'role'},
            {data: 'position', name: 'position'},
            {data: 'method', name: 'method'},
            {data: 'topup', name: 'topup'},
            {data: 'user', name: 'user'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        order: [[0, 'desc']],
        responsive: true
    });
});
</script>
<script>
var show = document.getElementById('show');
show.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var nama = button.getAttribute('data-coreui-nama');
    var kelompok = button.getAttribute('data-coreui-kelompok');
    var posisi = button.getAttribute('data-coreui-posisi');
    var metode = button.getAttribute('data-coreui-metode');
    var user = button.getAttribute('data-coreui-user');
    var update = button.getAttribute('data-coreui-update');
    var topup = button.getAttribute('data-coreui-topup');
    var sebelumTopup = button.getAttribute('data-coreui-sebelum-topup');
    var sesudahTopup = button.getAttribute('data-coreui-sesudah-topup');
    var harga = button.getAttribute('data-coreui-harga');
    var sebelumHarga = button.getAttribute('data-coreui-sebelum-harga');
    var sesudahHarga = button.getAttribute('data-coreui-sesudah-harga');
    var untung = button.getAttribute('data-coreui-untung');
    var untungDeptIt = button.getAttribute('data-coreui-untung-deptit');
    var untungKoperasi = button.getAttribute('data-coreui-untung-koperasi');
    var sebelumDeptIt = button.getAttribute('data-coreui-sebelum-deptit');
    var sesudahDeptIt = button.getAttribute('data-coreui-sesudah-deptit');
    var sebelumKoperasi = button.getAttribute('data-coreui-sebelum-koperasi');
    var sesudahKoperasi = button.getAttribute('data-coreui-sesudah-koperasi');
    var modalTitle = show.querySelector('.modal-title');
    var modalBodyName = show.querySelector('.modal-body #name');
    var modalBodyRole = show.querySelector('.modal-body #role');
    var modalBodyMethod = show.querySelector('.modal-body #method');
    var modalBodyUser = show.querySelector('.modal-body #user');
    var modalBodyUpdate = show.querySelector('.modal-body #update');
    var modalBodyTopup = show.querySelector('.modal-body #topup');
    var modalBodyBeforeTopup = show.querySelector('.modal-body #beforeTopup');
    var modalBodyAfterTopup = show.querySelector('.modal-body #afterTopup');
    var modalBodyPrice = show.querySelector('.modal-body #price');
    var modalBodyBeforePrice = show.querySelector('.modal-body #beforePrice');
    var modalBodyAfterPrice = show.querySelector('.modal-body #afterPrice');
    var modalBodyProfit = show.querySelector('.modal-body #profit');
    var modalBodyProfitDeptIt = show.querySelector('.modal-body #profitDeptIt');
    var modalBodyProfitCoop = show.querySelector('.modal-body #profitCoop');
    var modalBodyBeforeDeptIt = show.querySelector('.modal-body #beforeDeptIt');
    var modalBodyAfterDeptIt = show.querySelector('.modal-body #afterDeptIt');
    var modalBodyBeforeCoop = show.querySelector('.modal-body #beforeCoop');
    var modalBodyAfterCoop = show.querySelector('.modal-body #afterCoop');
    
    modalTitle.textContent = 'Detail ' + nama;
    modalBodyName.textContent = ': ' + nama;
    modalBodyRole.textContent = ': ' + kelompok + ' / ' + posisi;
    modalBodyMethod.textContent = ': ' + metode;
    modalBodyUser.textContent = ': ' + user;
    modalBodyUpdate.textContent = ': ' + update;
    modalBodyTopup.textContent = ': ' + topup;
    modalBodyBeforeTopup.textContent = ': ' + sebelumTopup;
    modalBodyAfterTopup.textContent = ': ' + sesudahTopup;
    modalBodyPrice.textContent = ': ' + harga;
    modalBodyBeforePrice.textContent = ': ' + sebelumHarga;
    modalBodyAfterPrice.textContent = ': ' + sesudahHarga;
    modalBodyProfit.textContent = ': ' + untung;
    modalBodyProfitDeptIt.textContent = ': ' + untungDeptIt;
    modalBodyProfitCoop.textContent = ': ' + untungKoperasi;
    modalBodyBeforeDeptIt.textContent = ': ' + sebelumDeptIt;
    modalBodyAfterDeptIt.textContent = ': ' + sesudahDeptIt;
    modalBodyBeforeCoop.textContent = ': ' + sebelumKoperasi;
    modalBodyAfterCoop.textContent = ': ' + sesudahKoperasi;
});
</script>
@endsection