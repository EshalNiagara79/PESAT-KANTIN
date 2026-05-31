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
    <div class="card-header">
        <button class="btn btn-sm btn-primary" type="button" data-coreui-toggle="modal" data-coreui-target="#create"><i class="cil-plus" style="font-weight:bold"></i> Tambah</button>
        <button class="btn btn-sm btn-primary" type="button" data-coreui-toggle="modal" data-coreui-target="#upload"><i class="cil-cloud-upload" style="font-weight:bold"></i> Upload</button>
    </div>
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
                        <th>Kategori</th>
                        <th>Posisi</th>
                        <th>Update</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="upload" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('buyer.upload')}}" method="post" id="formUpload" enctype="multipart/form-data" novalidate>
                @csrf
                    <div class="row">
                        <div class="col-sm-12 mb-3">
                            <a href="{{route('buyer.download-template')}}" class="btn btn-success">Download Template</a>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">File Excel <div class="required">*</div></label>
                            <input class="form-control" type="file" name="file" id="fileUpload" required>
                            <div class="invalid-feedback" id="fileUploadInvalid">File Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12">
                            <button class="btn btn-sm btn-primary" type="submit" id="submitUpload">Simpan</button>
                            <div class="spinner-border text-info" role="status" id="loadUpload">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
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
                            <label class="form-label">Kategori <div class="required">*</div></label>
                            <select name="role" class="form-select" required>
                                <option value="">--pilih--</option>
                                <option value="0">Siswa</option>
                                <option value="1">Guru</option>
                                <option value="2">Pimpinan</option>
                                <option value="3">Lainnya</option>
                            </select>
                            <div class="invalid-feedback">Kategori Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Posisi <div class="required">*</div></label>
                            <select name="position" class="form-select">
                                <option value="">--pilih--</option>
                                @foreach ($types as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Posisi Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="hp" class="form-control" placeholder="0812xxx" autocomplete="off">
                            <div class="form-text">No. HP terdaftar Whatsapp</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">RFID <div class="required">*</div></label>
                            <input type="text" class="form-control" name="rfid" autocomplete="off" required>
                            <div class="invalid-feedback">RFID Wajib Diisi!</div>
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
                <form action="{{ route('buyer.update') }}" method="post" id="formEdit" novalidate>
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
                            <label class="form-label">Kategori <div class="required">*</div></label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="">--pilih--</option>
                                <option value="0">Siswa</option>
                                <option value="1">Guru</option>
                                <option value="2">Pimpinan</option>
                                <option value="3">Lainnya</option>
                            </select>
                            <div class="invalid-feedback">Kategori Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Posisi <div class="required">*</div></label>
                            <select name="position" id="position" class="form-select" required>
                                <option value="">--pilih--</option>
                                @foreach ($types as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Posisi Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="hp" id="hp" class="form-control" placeholder="0812xxx" autocomplete="off">
                            <div class="form-text">No. HP terdaftar Whatsapp</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">RFID <div class="required">*</div></label>
                            <input type="text" class="form-control" name="rfid" id="rfid" required>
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
        ajax: "{{ route('buyer.data', ['type'=>$type]) }}".replace(/&amp;/g, "&"),
        columns: [
            {data: 'name', name: 'name'},
            {data: 'roleName', name: 'roleName'},
            {data: 'positionName', name: 'positionName'},
            {data: 'created_at', name: 'created_at'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        responsive: true
    });
});

(function () {
    'use strict';
    const forms = document.querySelectorAll('#formCreate');
    const formUploads = document.querySelectorAll('#formUpload');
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
    Array.prototype.slice.call(formUploads)
    .forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        
        if (form.checkValidity() === true) {
            $('#submitUpload').hide();
            $('#loadUpload').show();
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

$('#fileUpload').change(function(){
    const [file] = this.files;
    var type = file.type;
    
    if($.inArray(type, ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet','application/vnd.ms-excel']) == -1) {
        $('#fileUploadInvalid').text('File bukan xlsx atau xls!');
        $('#fileUpload').addClass('is-invalid');
        $('#fileUpload').val('');
    } else {
        $('#fileUpload').removeClass('is-invalid');
    }
});

var edit = document.getElementById('edit');
edit.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-coreui-id');
    var username = button.getAttribute('data-coreui-username');
    var nama = button.getAttribute('data-coreui-nama');
    var rfid = button.getAttribute('data-coreui-rfid');
    var kategori = button.getAttribute('data-coreui-kategori');
    var posisi = button.getAttribute('data-coreui-posisi');
    var hp = button.getAttribute('data-coreui-hp');
    var modalTitle = edit.querySelector('.modal-title');
    var modalBodyId = edit.querySelector('.modal-body #id');
    var modalBodyUsername = edit.querySelector('.modal-body #username');
    var modalBodyName = edit.querySelector('.modal-body #name');
    var modalBodyRole = edit.querySelector('.modal-body #role');
    var modalBodyPosition = edit.querySelector('.modal-body #position');
    var modalBodyHp = edit.querySelector('.modal-body #hp');
    var modalBodyRfid = edit.querySelector('.modal-body #rfid');
    
    modalTitle.textContent = 'Edit ' + nama;
    modalBodyId.value = id;
    modalBodyUsername.value = username;
    modalBodyName.value = nama;
    modalBodyRole.value = kategori;
    modalBodyPosition.value = posisi;
    modalBodyHp.value = hp;
    modalBodyRfid.value = rfid;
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