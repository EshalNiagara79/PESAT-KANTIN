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
    <div class="card-header d-flex justify-content-between">
        <button class="btn btn-sm btn-primary" type="button" data-coreui-toggle="modal" data-coreui-target="#create"><i class="cil-plus" style="font-weight:bold"></i> Tambah</button>
        <form action="{{ route('canteen-saldo.download') }}" method="get" style="text-align: right">
            <button class="btn btn-sm btn-success tooltips" type="submit">
                <i class="cil-cloud-download" style="font-weight: bold;font-size: 20px;"></i> Excel
                <span class="tooltiptext">Download Excel</span>
            </button>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="display nowrap" id="datatable" style="width:100%">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kantin</th>
                        <th>HP</th>
                        <th>Saldo</th>
                        <th>Aksi</th>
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
                <form action="" method="post" id="formCreate" novalidate>
                @csrf
                    <div class="row">
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Nama <div class="required">*</div></label>
                            <input type="text" name="name" class="form-control" placeholder="Nama Pemilik" required>
                            <div class="invalid-feedback">Nama Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Kantin <div class="required">*</div></label>
                            <input type="text" name="canteen" class="form-control" placeholder="Nama Kantin" required>
                            <div class="invalid-feedback">Kantin Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">No. HP <div class="required">*</div></label>
                            <input type="text" name="hp" class="form-control" required>
                            <div class="form-text">Disarankan No. HP terdaftar Whatsapp</div>
                            <div class="invalid-feedback">No. HP Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12">
                            <button class="btn btn-sm btn-primary" type="submit" id="submitCreate">Tambah</button>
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
<div class="modal fade" id="delete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="lead" id="tanya"></p>
                <form action="" method="post" id="formDelete" novalidate>
                @csrf
                @method('delete')
                    <button type="submit" class="btn btn-danger" id="submitDelete">Hapus</button>
                    <div class="spinner-border text-info" role="status" id="loadDelete">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Batal</button>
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
        ajax: "{{ route('canteen-saldo.data') }}",
        columns: [
            {data: 'name', name: 'name'},
            {data: 'canteen', name: 'canteen'},
            {data: 'hp', name: 'hp'},
            {data: 'saldo', name: 'saldo'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        responsive: true
    });
});

(function () {
    'use strict';
    const forms = document.querySelectorAll('#formCreate');
    const delForm = document.querySelectorAll('#formDelete');
    Array.prototype.slice.call(forms)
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
    Array.prototype.slice.call(delForm)
    .forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        
        if (form.checkValidity() === true) {
            $('#submitDelete').hide();
            $('#loadDelete').show();
        }
        form.classList.add('was-validated')
      }, false)
    });
})();

var del = document.getElementById('delete');
del.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var url = button.getAttribute('data-coreui-url');
    var kantin = button.getAttribute('data-coreui-kantin');
    var modalBodyUrl = del.querySelector('.modal-body #formDelete');
    var modalBodyTanya = del.querySelector('.modal-body #tanya');
    
    modalBodyUrl.action = url;
    modalBodyTanya.textContent = 'Apakah yakin akan menghapus ' + kantin + ' ???';
});
</script>
@endsection