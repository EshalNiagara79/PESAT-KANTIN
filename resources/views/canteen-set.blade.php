@extends('layouts.app')

@section('header')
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
<div class="row justify-content-center">
    <div class="col-sm-5">
        <div class="card mb-3">
            <div class="card-body">
                <form action="" method="post" id="formEdit" novalidate>
                @csrf
                <input type="hidden" name="id" value="{{$c->id}}">
                <div class="row">
                    <div class="col-sm-12 mb-3">
                        <label class="form-label">Nama Kantin <div class="required">*</div></label>
                        <input type="text" class="form-control" name="name" value="{{$c->canteen}}" required>
                        <div class="invalid-feedback">Nama Kantin Wajib Diisi!</div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 mb-3">
                        <label class="form-label">Tutup <div class="required">*</div></label>
                        <select name="close" class="form-select" required>
                            <option value="N" {{ $c->close === 'N' ? 'selected' : '' }}>Tidak</option>
                            <option value="Y" {{ $c->close === 'Y' ? 'selected' : '' }}>Ya</option>
                        </select>
                        <div class="invalid-feedback">Tutup Wajib Diisi!</div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <button class="btn btn-sm btn-primary" type="submit" id="submitEdit">Simpan</button>
                    <div class="spinner-border text-info" role="status" id="loadEdit">
                        <span class="visually-hidden">Loading...</span>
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
<script>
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
</script>
@endsection