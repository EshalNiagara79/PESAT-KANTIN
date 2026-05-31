@extends('layouts.app')

@section('header')
@include('layouts.header-datatable')
@include('layouts.tooltips')
<style>
.required {
    color: red;
    display: inline;
}
.photo {
    cursor: pointer;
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
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm-10">
                <form action="" method="get">
                    <div class="row">
                        <div class="col-sm-2 mb-3">
                            <label class="form-label">Kategori <div class="required">*</div></label>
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
            <div class="col-sm-2 align-self-end mb-3">
                <form action="{{ route('menu.download') }}" method="get" style="text-align: right">
                    <button class="btn btn-sm btn-success tooltips" type="submit">
                        <i class="cil-cloud-download" style="font-weight: bold;font-size: 20px;"></i> Excel
                        <span class="tooltiptext">Download Excel</span>
                    </button>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="display nowrap" id="datatable" style="width:100%">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Gambar</th>
                        <th>Update</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="photo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Photo</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" alt="photo" class="img-fluid" id="photo-set">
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
                @if ($ipr->active === 'Y')
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <strong>Info!</strong>
                    <ul>
                        <li>Jika harga lebih dari {{ $ipr->price }}, maka harga akan dinaikkan {{ $ipr->percent_more_than }}%</li>
                        <li>Jika harga kurang dari {{ $ipr->price }}, maka harga akan dinaikkan {{ $ipr->percent_less_than }}%</li>
                    </ul>
                    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                <form action="" method="post" id="formCreate" enctype="multipart/form-data" novalidate>
                @csrf
                    <div class="row">
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Menu <div class="required">*</div></label>
                            <input type="text" class="form-control" name="name" required>
                            <div class="invalid-feedback">Menu Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Kategori <div class="required">*</div></label>
                            <select name="type" class="form-select" required>
                                <option value="">--pilih--</option>
                                @foreach ($types as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Kategori Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Harga <div class="required">*</div></label>
                            <input type="text" class="form-control" name="price" id="price" required>
                            <div class="invalid-feedback">Harga Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Gambar <div class="required">*</div></label>
                            <input class="form-control" type="file" name="image" id="image" required>
                            <div class="invalid-feedback" id="imgInvalid">Gambar Wajib Diisi!</div>
                            <img id="imgPreview" src="{{ asset('images/your-picture-here.png') }}" alt="Your Image" class="img-fluid mt-3">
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
                @if ($ipr->active === 'Y')
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <strong>Info!</strong>
                    <ul>
                        <li>Jika harga lebih dari {{ $ipr->price }}, maka harga akan dinaikkan {{ $ipr->percent_more_than }}%</li>
                        <li>Jika harga kurang dari {{ $ipr->price }}, maka harga akan dinaikkan {{ $ipr->percent_less_than }}%</li>
                    </ul>
                    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                <form action="{{ route('menu.update') }}" method="post" id="formEdit" enctype="multipart/form-data" novalidate>
                @csrf
                    <input type="hidden" name="id" id="id">
                    <div class="row">
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Menu <div class="required">*</div></label>
                            <input type="text" class="form-control" name="name" id="name" required>
                            <div class="invalid-feedback">Menu Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Aktif <div class="required">*</div></label>
                            <select name="active" id="active" class="form-select" required>
                                <option value="Y">Ya</option>
                                <option value="N">Tidak</option>
                            </select>
                            <div class="invalid-feedback">Aktif Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Kategori <div class="required">*</div></label>
                            <select name="type" id="type" class="form-select" required>
                                <option value="">--pilih--</option>
                                @foreach ($types as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Kategori Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Harga <div class="required">*</div></label>
                            <input type="text" class="form-control" name="price" id="priceEdit" required>
                            <div class="invalid-feedback">Harga Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Gambar</label>
                            <input class="form-control" type="file" name="image" id="imageEdit">
                            <div class="invalid-feedback" id="imgEditInvalid">Gambar Wajib Diisi!</div>
                            <img id="imgEditPreview" src="{{ asset('images/your-picture-here.png') }}" alt="Your Image" class="img-fluid mt-3">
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
        ajax: "{{ route('menu.data', ['type'=>$type]) }}".replace(/&amp;/g, "&"),
        columns: [
            {data: 'name', name: 'name'},
            {data: 'type', name: 'type'},
            {data: 'prices', name: 'prices'},
            {data: 'image', name: 'image'},
            {data: 'created_at', name: 'created_at'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        responsive: true,
        createdRow: function(row, data, dataIndex){
            if(data['active'] ==  'N'){
                $(row).addClass('bg-warning');
            }
        }
    });
});

$(function(){
    $("#price").keyup(function(e){
        var oldstr = $(this).val();
        var str = oldstr.replace('Rp','');
        if(str) {
            $(this).val('Rp' + format(str));
        } else {
            $(this).val('');
        }
    });
    $("#priceEdit").keyup(function(e){
        var oldstr = $(this).val();
        var str = oldstr.replace('Rp','');
        if(str) {
            $(this).val('Rp' + format(str));
        } else {
            $(this).val('');
        }
    });
});

$('#image').change(function(){
    var imgDum = "{{ asset('images/your-picture-here.png') }}";
    const [file] = this.files;
    if(file) {
        var type = file.type;
        if($.inArray(type, ['image/jpeg','image/png']) == -1) {
            $('#imgInvalid').text('File gambar bukan jpg atau png!');
            $('#image').addClass('is-invalid');
            $('#image').val('');
            $("#imgPreview").attr("src", imgDum);
        } else {
            var imgSize = this.files[0].size;
            if(imgSize > 1097152){
                $('#imgInvalid').text('File gambar melebihi 1MB!');
                $('#image').addClass('is-invalid');
                $('#image').val('');
                $("#imgPreview").attr("src", imgDum);
            } else {
                $('#imgInvalid').text('Gambar Wajib Diisi!');
                $('#image').removeClass('is-invalid');
                $("#imgPreview").attr("src", URL.createObjectURL(file));
            }
        }
    } else {
        $("#imgPreview").attr("src", imgDum);
    }
});
var imgDumEdit = null;
$('#imageEdit').change(function(){
    var imgDum = imgDumEdit;
    const [file] = this.files;
    if(file) {
        var type = file.type;
        if($.inArray(type, ['image/jpeg','image/png']) == -1) {
            $('#imgEditInvalid').text('File gambar bukan jpg atau png!');
            $('#imageEdit').addClass('is-invalid');
            $('#imageEdit').val('');
            $("#imgEditPreview").attr("src", imgDum);
        } else {
            var imgSize = this.files[0].size;
            if(imgSize > 1097152) {
                $('#imgEditInvalid').text('File gambar melebihi 1MB!');
                $('#imageEdit').addClass('is-invalid');
                $('#imageEdit').val('');
                $("#imgEditPreview").attr("src", imgDum);
            } else {
                $('#imgEditInvalid').text('Gambar Wajib Diisi!');
                $('#imageEdit').removeClass('is-invalid');
                $("#imgEditPreview").attr("src", URL.createObjectURL(file));
            }
        }
    } else {
        $("#imgEditPreview").attr("src", imgDum);
    }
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

var photo = document.getElementById('photo');
photo.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var nama = button.getAttribute('data-coreui-nama');
    var url = button.getAttribute('data-coreui-url');
    var modalTitle = photo.querySelector('.modal-title');
    var modalBodyPhoto = photo.querySelector('.modal-body #photo-set');
    
    modalTitle.textContent = nama;
    modalBodyPhoto.src = url;
});

var edit = document.getElementById('edit');
edit.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-coreui-id');
    var nama = button.getAttribute('data-coreui-nama');
    var aktif = button.getAttribute('data-coreui-aktif');
    var kategori = button.getAttribute('data-coreui-kategori');
    var harga = button.getAttribute('data-coreui-harga');
    var gambar = button.getAttribute('data-coreui-gambar');
    var modalTitle = edit.querySelector('.modal-title');
    var modalBodyId = edit.querySelector('.modal-body #id');
    var modalBodyName = edit.querySelector('.modal-body #name');
    var modalBodyActive = edit.querySelector('.modal-body #active');
    var modalBodyType = edit.querySelector('.modal-body #type');
    var modalBodyPrice = edit.querySelector('.modal-body #priceEdit');
    var modalBodyImgPreview = edit.querySelector('.modal-body #imgEditPreview');
    
    modalTitle.textContent = 'Edit ' + nama;
    modalBodyId.value = id;
    modalBodyName.value = nama;
    modalBodyActive.value = aktif;
    modalBodyType.value = kategori;
    modalBodyPrice.value = 'Rp' + format(harga);
    modalBodyImgPreview.src = gambar;
    imgDumEdit = gambar;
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