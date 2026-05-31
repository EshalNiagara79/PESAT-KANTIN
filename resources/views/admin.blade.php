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
        <div class="row">
            <div class="col-sm-10">
                <form action="" method="get">
                    <div class="row">
                        <div class="col-sm-2 mb-3">
                            <label class="form-label">Role <div class="required">*</div></label>
                            <select name="role" class="form-select">
                                <option value="">--pilih--</option>
                                <option value="1" {{ $role === '1' ? 'selected' : '' }}>Kantin</option>
                                <option value="2" {{ $role === '2' ? 'selected' : '' }}>Operator</option>
                                <option value="3" {{ $role === '3' ? 'selected' : '' }}>Admin</option>
                                <option value="4" {{ $role === '4' ? 'selected' : '' }}>Top Up</option>
                                <option value="5" {{ $role === '5' ? 'selected' : '' }}>Bendahara IT</option>
                                <option value="6" {{ $role === '6' ? 'selected' : '' }}>Kopasus IT</option>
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
                        <th>Role</th>
                        <th>Update</th>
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
                            <input type="text" class="form-control" name="name" required>
                            <div class="invalid-feedback">Nama Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Role <div class="required">*</div></label>
                            <select name="role" class="form-select" required>
                                <option value="2">Operator</option>
                                <option value="3">Admin</option>
                                <option value="4">Top Up</option>
                                <option value="5">Bendahara IT</option>
                                <option value="6">Kopasus IT</option>
                            </select>
                            <div class="invalid-feedback">Role Wajib Diisi!</div>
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
<div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.update') }}" method="post" id="formEdit" novalidate>
                @csrf
                    <input type="hidden" name="id" id="id">
                    <div class="row">
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Username <div class="required">*</div></label>
                            <input type="text" class="form-control" name="username" id="username" required>
                            <div class="invalid-feedback">Username Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Nama <div class="required">*</div></label>
                            <input type="text" class="form-control" name="name" id="name" required>
                            <div class="invalid-feedback">Nama Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Role <div class="required">*</div></label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="1">Kantin</option>
                                <option value="2">Operator</option>
                                <option value="3">Admin</option>
                                <option value="4">Top Up</option>
                                <option value="5">Bendahara IT</option>
                                <option value="6">Kopasus IT</option>
                            </select>
                            <div class="invalid-feedback">Role Wajib Diisi!</div>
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
<div class="modal fade" id="reset" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="lead">Password akan direset menjadi 123456 !</p>
                <p class="lead" id="tanyaReset"></p>
                <form action="" method="post" id="formReset" novalidate>
                @csrf
                    <button type="submit" class="btn btn-danger" id="submitReset">Reset</button>
                    <div class="spinner-border text-info" role="status" id="loadReset">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Batal</button>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="del" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="lead">Data yang akan dihapus tidak dapat dikembalikan!</p>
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
        ajax: "{{ route('admin.data', ['role'=>$role]) }}".replace(/&amp;/g, "&"),
        columns: [
            {data: 'name', name: 'name'},
            {data: 'roleName', name: 'roleName'},
            {data: 'created_at', name: 'created_at'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        responsive: true
    });
});

(function () {
    'use strict';
    const forms = document.querySelectorAll('#formCreate');
    const formEdits = document.querySelectorAll('#formEdit');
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

var edit = document.getElementById('edit');
edit.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-coreui-id');
    var username = button.getAttribute('data-coreui-username');
    var nama = button.getAttribute('data-coreui-nama');
    var role = button.getAttribute('data-coreui-role');
    var modalTitle = edit.querySelector('.modal-title');
    var modalBodyId = edit.querySelector('.modal-body #id');
    var modalBodyUsername = edit.querySelector('.modal-body #username');
    var modalBodyName = edit.querySelector('.modal-body #name');
    var modalBodyRole = edit.querySelector('.modal-body #role');
    
    modalTitle.textContent = 'Edit ' + nama;
    modalBodyId.value = id;
    modalBodyUsername.value = username;
    modalBodyName.value = nama;
    modalBodyRole.value = role;
});

var del = document.getElementById('del');
del.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var nama = button.getAttribute('data-coreui-nama');
    var url = button.getAttribute('data-coreui-url');
    var modalTitle = del.querySelector('.modal-title');
    var modalBodyTanya = del.querySelector('.modal-body #tanya');
    var modalBodyDelete = del.querySelector('.modal-body #formDelete');
    
    modalTitle.textContent = 'Hapus ' + nama;
    modalBodyTanya.textContent = 'Yakin menghapus ' + nama + '?';
    modalBodyDelete.action = url;
});

var reset = document.getElementById('reset');
reset.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var nama = button.getAttribute('data-coreui-nama');
    var url = button.getAttribute('data-coreui-url');
    var modalTitle = reset.querySelector('.modal-title');
    var modalBodyTanya = reset.querySelector('.modal-body #tanyaReset');
    var modalBodyReset = reset.querySelector('.modal-body #formReset');
    
    modalTitle.textContent = 'Reset Password ' + nama;
    modalBodyTanya.textContent = 'Yakin mereset password ' + nama + '?';
    modalBodyReset.action = url;
});
</script>
@endsection