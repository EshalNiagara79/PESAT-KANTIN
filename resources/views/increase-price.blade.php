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
    <strong>Gagal Update Master!!!</strong>
    <ul>
        @foreach ($message->all() as $m)
            <li>{{ $m }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<div class="row justify-content-center">
    <div class="col-sm-3">
        <div class="card mb-3">
            <div class="card-body">
                <form action="" method="post" id="formEdit" novalidate>
                @csrf
                    <div class="row">
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Aktif <div class="required">*</div></label>
                            <select name="active" class="form-select" required>
                                <option value="N" {{ $tip->active === 'N' ? 'selected' : '' }}>Tidak</option>
                                <option value="Y" {{ $tip->active === 'Y' ? 'selected' : '' }}>Ya</option>
                            </select>
                            <div class="invalid-feedback">Aktif Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Harga <div class="required">*</div></label>
                            <input type="text" class="form-control" name="price" id="price" required>
                            <div class="invalid-feedback">Harga Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Persen Lebih dari (%) <div class="required">*</div></label>
                            <input type="number" class="form-control" name="percent_more_than" value="{{$tip->percent_more_than}}" required>
                            <div class="invalid-feedback">Persen Lebih dari Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Persen Kurang dari (%) <div class="required">*</div></label>
                            <input type="number" class="form-control" name="percent_less_than" value="{{$tip->percent_less_than}}" required>
                            <div class="invalid-feedback">Persen Kurang dari Wajib Diisi!</div>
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
<script>
(function () {
    'use strict';
    const editForm = document.querySelectorAll('#formEdit');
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
})();
</script>
<script>
$("#price").keyup(function(e){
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
$('#price').val('Rp' + format('{{ $tip->price }}'));
</script>
@endsection