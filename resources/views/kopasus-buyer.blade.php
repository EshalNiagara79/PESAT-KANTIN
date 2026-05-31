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
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
/* Firefox */
input[type=number] {
    -moz-appearance: textfield;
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
    <div class="card-body">
        <div class="row">
            <div class="col-sm-10">
                <form action="" method="get">
                    <div class="row">
                        <div class="col-sm-2 mb-3">
                            <label class="form-label">Posisi <div class="required">*</div></label>
                            <select name="type" class="form-select">
                                <option value="">--pilih--</option>
                                @foreach ($types as $t)
                                    <option value="{{ $t->id }}" {{ $t->id == $type ? 'selected' : '' }}>{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-2 mb-3 align-self-end">
                            <button class="btn btn-sm btn-primary">Tampil</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="display nowrap" id="datatable" style="width:100%">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>RFID</th>
                        <th>Posisi</th>
                        <th>User</th>
                        <th>Update</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('kopasus-buyer.update') }}" method="post" id="formEdit" novalidate>
                @csrf
                    <input type="hidden" name="id" id="id">
                    <div class="row">
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" id="name" disabled>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Posisi</label>
                            <input type="text" class="form-control" id="position" disabled>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">RFID <div class="required">*</div></label>
                            <input type="text" class="form-control" name="rfid" id="rfid" autocomplete="off" autofocus required>
                            <div class="invalid-feedback">RFID Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12">
                            <button class="btn btn-sm btn-primary" type="submit" id="submitEdit">Simpan</button>
                            <div class="spinner-border text-info" role="status" id="loadEdit">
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
        ajax: "{{ route('kopasus-buyer.data', ['type'=>$type]) }}".replace(/&amp;/g, "&"),
        columns: [
            {data: 'name', name: 'name'},
            {data: 'rfid', name: 'rfid'},
            {data: 'position', name: 'position'},
            {data: 'user', name: 'user'},
            {data: 'created_at', name: 'created_at'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        responsive: true
    });
});

(function () {
    'use strict';
    const formEdits = document.querySelectorAll('#formEdit');
    Array.prototype.slice.call(formEdits)
    .forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        
        if (form.checkValidity() === true) {
            $('#submitEdit').hide();
            $('#loadEdit').show();
        }
        form.classList.add('was-validated')
      }, false)
    });
})();

const edit = document.getElementById('edit')
const rfidInput = document.getElementById('rfid')
edit.addEventListener('shown.coreui.modal', () => {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-coreui-id');
    var nama = button.getAttribute('data-coreui-nama');
    var posisi = button.getAttribute('data-coreui-posisi');
    var modalTitle = edit.querySelector('.modal-title');
    var modalBodyId = edit.querySelector('.modal-body #id');
    var modalBodyName = edit.querySelector('.modal-body #name');
    var modalBodyPosition = edit.querySelector('.modal-body #position');
    
    modalTitle.textContent = 'Edit ' + nama;
    modalBodyId.value = id;
    modalBodyName.value = nama;
    modalBodyPosition.value = posisi;
    rfidInput.focus();
});
</script>
@endsection