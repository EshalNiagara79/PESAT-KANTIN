@extends('layouts.app')

@section('header')
@include('layouts.header-datatable')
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
    <strong>Gagal Menyimpan!!!</strong>
    <ul>
        @foreach ($message->all() as $m)
            <li>{{ $m }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<div class="card mb-3">
    <div class="card-header">
        <button class="btn btn-sm btn-primary" type="button" data-coreui-toggle="modal" data-coreui-target="#create"><i class="cil-plus" style="font-weight:bold"></i> Tambah</button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="display nowrap" id="datatable" style="width:100%">
                <thead>
                    <tr>
                        <th>Sekolah</th>
                        <th>Tingkat</th>
                        <th>Posisi</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Proses</th>
                        <th>Ket</th>
                        <th>Terbuat</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="create" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" method="post" novalidate>
                @csrf
                    <div class="row">
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Sekolah <div class="required">*</div></label>
                            <select name="school" class="form-select">
                                @foreach ($schools as $s)
                                    <option value="{{ $s->code }}">{{ $s->code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Tingkat <div class="required">*</div></label>
                            <select name="level" class="form-select">
                                <option value="all">All</option>
                                @foreach ($levels as $l)
                                    <option value="{{ $l->code }}">{{ $l->code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Posisi <div class="required">*</div></label>
                            <select name="position" class="form-select">
                                <option value="all">All</option>
                                @foreach ($positions as $p)
                                    <option value="{{ $p->code }}">{{ $p->code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Metode <div class="required">*</div></label>
                            <select name="method" class="form-select" required>
                                <option value="">--pilih--</option>
                                <option value="cash">Tunai</option>
                                <option value="transfer">Transfer</option>
                                <option value="qris">Qris</option>
                                <option value="savings">Tabungan</option>
                            </select>
                            <div class="invalid-feedback">Metode Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Top Up <div class="required">*</div></label>
                            <select name="topup" class="form-select">
                                @foreach ($topups as $t)
                                    <option value="{{ $t->id }}">{{ $t->topup }} -> {{ $t->price }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-12">
                            <button class="btn btn-sm btn-primary" type="submit" id="submitCreate">Simpan</button>
                            <div class="spinner-border text-info" role="status" id="loadCreate">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footer')
<script src="{{ asset('jquery/jquery-3.6.1.min.js') }}"></script>
@include('layouts.footer-datatable')
<script>
$(function () {
    var table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('generate-saldo.data') }}",
        columns: [
            {data: 'school', name: 'school'},
            {data: 'level', name: 'level'},
            {data: 'position', name: 'position'},
            {data: 'method', name: 'method'},
            {data: 'status', name: 'status'},
            {data: 'processDone', name: 'processDone'},
            {data: 'remark', name: 'remark'},
            {data: 'created_at', name: 'created_at'},
        ],
        responsive: true
    });
});

(function () {
    'use strict';
    const formCreates = document.querySelectorAll('#formCreate');
    Array.prototype.slice.call(formCreates)
    .forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        
        if (form.checkValidity() === true) {
            $('#submitCreate').hide();
            $('#loadCreate').show();
        }
        form.classList.add('was-validated')
      }, false)
    });
})();
</script>
@endsection