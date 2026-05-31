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
    <strong>Gagal Membuat Master!!!</strong>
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
        <form action="{{ route('topup.download') }}" method="get" style="text-align: right">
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
                        <th>Top Up</th>
                        <th>Harga</th>
                        <th>Keuntungan</th>
                        <th>User</th>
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
                            <label class="form-label">Top Up <div class="required">*</div></label>
                            <input type="text" class="form-control" name="topup" id="topup" required>
                            <div class="invalid-feedback">Top Up Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Harga <div class="required">*</div></label>
                            <input type="text" class="form-control" name="price" id="price" required>
                            <div class="invalid-feedback">Harga Wajib Diisi!</div>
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
                <form action="{{ route('master-topup.update') }}" method="post" id="formEdit" novalidate>
                @csrf
                    <input type="hidden" name="id" id="id">
                    <div class="row">
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Top Up <div class="required">*</div></label>
                            <input type="text" class="form-control" name="topup" id="topupEdit" required>
                            <div class="invalid-feedback">Top Up Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Harga <div class="required">*</div></label>
                            <input type="text" class="form-control" name="price" id="priceEdit" required>
                            <div class="invalid-feedback">Harga Wajib Diisi!</div>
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
<div class="modal fade" id="del" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
        ajax: "{{ route('master-topup.data') }}",
        columns: [
            {data: 'topup', name: 'topup'},
            {data: 'price', name: 'price'},
            {data: 'profit', name: 'profit'},
            {data: 'user', name: 'user'},
            {data: 'created_at', name: 'created_at'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        responsive: true
    });
});

(function () {
    'use strict';
    const createForm = document.querySelectorAll('#formCreate');
    const editForm = document.querySelectorAll('#formEdit');
    const delForm = document.querySelectorAll('#formDelete');
    Array.prototype.slice.call(createForm)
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
    Array.prototype.slice.call(editForm)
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

var edit = document.getElementById('edit');
var del = document.getElementById('del');
edit.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-coreui-id');
    var topup = button.getAttribute('data-coreui-topup');
    var price = button.getAttribute('data-coreui-price');
    var modalBodyId = edit.querySelector('.modal-body #id');
    var modalBodyTopup = edit.querySelector('.modal-body #topupEdit');
    var modalBodyPrice = edit.querySelector('.modal-body #priceEdit');
    
    modalBodyId.value = id;
    modalBodyTopup.value = 'Rp' + format(topup);
    modalBodyPrice.value = 'Rp' + format(price);
});
del.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var url = button.getAttribute('data-coreui-url');
    var topup = button.getAttribute('data-coreui-topup');
    var price = button.getAttribute('data-coreui-price');
    var modalBodyUrl = del.querySelector('.modal-body #formDelete');
    var modalBodyTanya = del.querySelector('.modal-body #tanya');
    
    modalBodyUrl.action = url;
    modalBodyTanya.textContent = 'Apakah yakin akan menghapus (Topup:' + topup + ' - Harga:' + price + ') ???';
});
</script>
<script>
$("#topup, #topupEdit, #price, #priceEdit").keyup(function(e){
    var oldstr = $(this).val();
    var str = oldstr.replace('Rp','');
    if(str) {
        $(this).val('Rp' + format(str));
    } else {
        $(this).val('');
    }
});

var format = function(num){
    var str = num.toString().replace("", ""), parts = false, output = [], i = 1, formatted = null;
    if(str.indexOf(".") > 0) {
        parts = str.split(".");
        str = parts[0];
    }
    str = str.split("").reverse();
    for(var j = 0, len = str.length; j < len; j++) {
        if(str[j] != ",") {
            output.push(str[j]);
            if(i%3 == 0 && j < (len - 1)) {
                output.push(",");
            }
            i++;
        }
    }
    formatted = output.reverse().join("");
    return("" + formatted + ((parts) ? "." + parts[1].substr(0, 2) : ""));
};
</script>
@endsection