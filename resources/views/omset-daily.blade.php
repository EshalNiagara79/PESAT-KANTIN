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
            <div class="col-sm-9">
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
            <div class="col-sm-3 align-self-end mb-3" style="text-align: right">
                <form action="{{ route('omset-daily.download') }}" method="get" style="display: inline">
                    <input type="hidden" name="date_first_d" value="{{$dateFirst}}">
                    <input type="hidden" name="date_last_d" value="{{$dateLast}}">
                    <button class="btn btn-sm btn-success tooltips" type="submit">
                        <i class="cil-cloud-download" style="font-weight: bold;font-size: 20px;"></i> Excel
                        <span class="tooltiptext">Download Excel</span>
                    </button>
                </form>
                <form action="{{ route('omset-daily.generate') }}" method="get" style="display: inline">
                    <input type="hidden" name="date_first_g" value="{{$dateFirst}}">
                    <input type="hidden" name="date_last_g" value="{{$dateLast}}">
                    <button class="btn btn-sm btn-success tooltips" type="submit">
                        <i class="cil-cloud-download" style="font-weight: bold;font-size: 20px;"></i> Generate
                        <span class="tooltiptext">Generate Data</span>
                    </button>
                </form>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-sm-4">
                Total : <b>{{ $omset }}</b>
            </div>
        </div>
        <div class="table-responsive">
            <table class="display nowrap" id="datatable" style="width:100%">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Kantin</th>
                        <th>Omset</th>
                        <th>User</th>
                        <th>Update</th>
                    </tr>
                </thead>
            </table>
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
</script>
@include('layouts.footer-datatable')
<script>
$(function () {
    var table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('omset-daily.data', ['date_first'=>$dateFirst,'date_last'=>$dateLast]) }}".replace(/&amp;/g, "&"),
        columns: [
            {data: 'date', name: 'date'},
            {data: 'name', name: 'name'},
            {data: 'canteen', name: 'canteen'},
            {data: 'omset', name: 'omset'},
            {data: 'user', name: 'user'},
            {data: 'created_at', name: 'created_at'},
        ],
        order: [[0, 'desc']],
        responsive: true
    });
});
</script>
@endsection