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
    <div class="card-body">
        <div class="table-responsive">
            <table class="display nowrap" id="datatable" style="width:100%">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Kategori</th>
                        <th>Posisi</th>
                        <th>No.WA</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="reset" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reset</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="lead">Password akan direset menjadi 123456 !</p>
                <p class="lead" id="tanyaReset"></p>
                <form action="{{ route('reset.reset') }}" method="post" id="formReset" novalidate>
                @csrf
                    <input type="hidden" name="id" id="id">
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
@endsection

@section('footer')
<script src="{{ asset('jquery/jquery-3.6.1.min.js') }}"></script>
@include('layouts.footer-datatable')
<script>
$(function () {
    var table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('reset.data') }}".replace(/&amp;/g, "&"),
        columns: [
            {data: 'name', name: 'name'},
            {data: 'username', name: 'username'},
            {data: 'roleName', name: 'roleName'},
            {data: 'positionName', name: 'positionName'},
            {data: 'hp', name: 'hp'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        responsive: true
    });
});

(function () {
    'use strict';
    const formResets = document.querySelectorAll('#formReset');
    Array.prototype.slice.call(formResets)
    .forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        
        if (form.checkValidity() === true) {
            $('#submitReset').hide();
            $('#loadReset').show();
        }
        form.classList.add('was-validated')
      }, false)
    });
})();

var reset = document.getElementById('reset');
reset.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var nama = button.getAttribute('data-coreui-nama');
    var id = button.getAttribute('data-coreui-id');
    var modalTitle = reset.querySelector('.modal-title');
    var modalBodyTanya = reset.querySelector('.modal-body #tanyaReset');
    var modalBodyId = reset.querySelector('.modal-body #id');
    
    modalTitle.textContent = 'Reset Password ' + nama;
    modalBodyTanya.textContent = 'Yakin mereset password ' + nama + '?';
    modalBodyId.value = id;
});
</script>
@endsection