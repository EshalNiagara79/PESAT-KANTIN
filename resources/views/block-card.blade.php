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
    <div class="card-body">
        <div class="row">
            <div class="col-sm-10">
                <form action="" method="get">
                    <div class="row">
                        <div class="col-sm-2 mb-3">
                            <label class="form-label">Posisi</label>
                            <select name="position" class="form-select">
                                <option value="">--pilih--</option>
                                @foreach ($positions as $p)
                                <option value="{{ $p->id }}" {{ $position === $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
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
                        <th>Sekolah</th>
                        <th>Kelompok</th>
                        <th>Posisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="block" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Blok</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="lead" id="tanya"></p>
                <form action="{{ route('block-card.block') }}" method="post" id="formBlock" novalidate>
                @csrf
                    <input type="hidden" name="id" id="id">
                    <button type="submit" class="btn btn-danger" id="submitBlock">Blokir</button>
                    <div class="spinner-border text-info" role="status" id="loadBlock">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Batal</button>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="unblock" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">UnBlok</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="lead" id="tanya"></p>
                <form action="{{ route('block-card.unblock') }}" method="post" id="formUnBlock" novalidate>
                @csrf
                    <input type="hidden" name="id" id="id">
                    <button type="submit" class="btn btn-warning" id="submitUnBlock">Buka Blokir</button>
                    <div class="spinner-border text-info" role="status" id="loadUnBlock">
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
        ajax: "{{ route('block-card.data', ['position'=>$position]) }}".replace(/&amp;/g, "&"),
        columns: [
            {data: 'name', name: 'name'},
            {data: 'school', name: 'school'},
            {data: 'role', name: 'role'},
            {data: 'position', name: 'position'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        responsive: true
    });
});

(function () {
    'use strict';
    const forms = document.querySelectorAll('#formBlock');
    const formUnBlock = document.querySelectorAll('#formUnBlock');
    Array.prototype.slice.call(forms)
    .forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        
        if (form.checkValidity() === true) {
            $('#submitBlock').hide();
            $('#loadBlock').show();
        }
        form.classList.add('was-validated')
      }, false)
    });
    Array.prototype.slice.call(formUnBlock)
    .forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        
        if (form.checkValidity() === true) {
            $('#submitUnBlock').hide();
            $('#loadUnBlock').show();
        }
        form.classList.add('was-validated')
      }, false)
    });
})();
</script>
<script>
var block = document.getElementById('block');
var unblock = document.getElementById('unblock');
block.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-coreui-id');
    var name = button.getAttribute('data-coreui-name');
    var position = button.getAttribute('data-coreui-position');

    var modalTitle = block.querySelector('.modal-title');
    var modalBodyId = block.querySelector('.modal-body #id');
    var modalBodyTanya = block.querySelector('.modal-body #tanya');
    
    modalTitle.textContent = 'Blokir ' + name;
    modalBodyId.value = id;
    modalBodyTanya.innerHTML = 'Apakah yakin akan <b>mem-blokir</b> kartu ' + name + ' - ' + position + ' ???';
});
unblock.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-coreui-id');
    var name = button.getAttribute('data-coreui-name');
    var position = button.getAttribute('data-coreui-position');

    var modalTitle = unblock.querySelector('.modal-title');
    var modalBodyId = unblock.querySelector('.modal-body #id');
    var modalBodyTanya = unblock.querySelector('.modal-body #tanya');
    
    modalTitle.textContent = 'Buka Blokir ' + name;
    modalBodyId.value = id;
    modalBodyTanya.innerHTML = 'Apakah yakin akan <b>membuka blokir</b> kartu ' + name + ' - ' + position + ' ???';
});
</script>
@endsection