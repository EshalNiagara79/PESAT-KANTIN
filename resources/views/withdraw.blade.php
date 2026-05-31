@extends('layouts.app')

@section('header')
@include('layouts.header-datatable')
@include('layouts.datetimepicker-header')
@include('layouts.tooltips')
<link rel="stylesheet" href="{{asset('select2-4.1.0-rc.0/css/select2.min.css')}}">
<style>
.required {
    color: red;
    display: inline;
}
.spinner-border {
    display: none;
}
#alertCreate {
    display: none;
}
#rowUser {
    display: none;
}
#rowPurpose {
    display: none;
}
/* begin select2 */
span.select2 {
    width: 100% !important;
}
span.select2-selection {
    height: 38px !important;
}
span.select2-selection__rendered {
    padding: 0.275rem 2.25rem 0.375rem 0.75rem !important;
}
/* end select2 */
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
    <div class="card-header">
        <button class="btn btn-sm btn-primary" type="button" data-coreui-toggle="modal" data-coreui-target="#create"><i class="cil-plus" style="font-weight:bold"></i> Tambah</button>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm-10">
                <form action="" method="get">
                    <div class="row">
                        <div class="col-sm-2 mb-3">
                            <label class="form-label">Dari Tanggal <div class="required">*</div></label>
                            <input type="text" class="form-control" name="date_first" id="date_first" placeholder="dd-mm-yyyy" value="{{$dateFirst}}" required>
                            <div class="invalid-feedback">Dari Tanggal Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-2 mb-3">
                            <label class="form-label">Sampai Tanggal <div class="required">*</div></label>
                            <input type="text" class="form-control" name="date_last" id="date_last" placeholder="dd-mm-yyyy" value="{{$dateLast}}" required>
                            <div class="invalid-feedback">Sampai Tanggal Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-2 mb-3 align-self-end">
                            <button class="btn btn-sm btn-primary">Tampil</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-sm-2 align-self-end mb-3">
                <form action="{{ route('withdraw.download') }}" method="get" style="text-align: right">
                    <input type="hidden" name="date_first_d" value="{{$dateFirst}}">
                    <input type="hidden" name="date_last_d" value="{{$dateLast}}">
                    <button class="btn btn-sm btn-success tooltips" type="submit">
                        <i class="cil-cloud-download" style="font-weight: bold;font-size: 20px;"></i> Excel
                        <span class="tooltiptext">Download Excel</span>
                    </button>
                </form>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-sm-4">
                Total : <b>{{ $wdDay }}</b>
            </div>
        </div>
        <div class="table-responsive">
            <table class="display nowrap" id="datatable" style="width:100%">
                <thead>
                    <tr>
                        <th>Update</th>
                        <th>Jenis</th>
                        <th>Nama</th>
                        <th>Posisi</th>
                        <th>Tujuan</th>
                        <th>Metode</th>
                        <th>Penarikan</th>
                        <th>Saldo Sebelum</th>
                        <th>Saldo Sesudah</th>
                        <th>User</th>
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
                <div class="alert alert-danger alert-dismissible" role="alert" id="alertCreate">
                    <div id="alertCreateMsg"></div>
                    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
                </div>
                <form action="" method="post" id="formCreate" novalidate>
                @csrf
                    <div class="row">
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Jenis <div class="required">*</div></label>
                            <select name="transaction" id="transaction" class="form-select" required>
                                <option value="">--pilih--</option>
                                <option value="buyer">Pembeli</option>
                                <option value="canteen">Kantin</option>
                                <option value="coop">Koperasi</option>
                                <option value="it">Dept. IT</option>
                            </select>
                            <div class="invalid-feedback">Jenis Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3" id="rowUser">
                            <label class="form-label">Nama <div class="required">*</div></label>
                            <select name="name" id="name" class="form-select">
                                <option value="">Cari Nama...</option>
                            </select>
                            <div class="invalid-feedback">Kantin Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3" id="rowPurpose">
                            <label class="form-label">Tujuan <div class="required">*</div></label>
                            <select name="purpose" id="purpose" class="form-select">
                                <option value="">--pilih--</option>
                                <option value="tahe">TAHE</option>
                                <option value="fee">Fee Kantin</option>
                            </select>
                            <div class="invalid-feedback">Tujuan Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Metode <div class="required">*</div></label>
                            <select name="method" id="method" class="form-select" required>
                                <option value="">--pilih--</option>
                                <option value="cash">Tunai</option>
                                <option value="transfer">Transfer</option>
                            </select>
                            <div class="invalid-feedback">Metode Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Nominal <div class="required">*</div></label>
                            <input type="text" class="form-control" name="nominal" id="nominal" required>
                            <div class="invalid-feedback">Nominal Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12">
                            <button class="btn btn-sm btn-primary" type="submit" id="submitCreate">Tarik</button>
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
@endsection

@section('footer')
<script src="{{ asset('jquery/jquery-3.6.1.min.js') }}"></script>
@include('layouts.datetimepicker-footer')
<script>
$('#date_first').datetimepicker({
    locale: 'id',
    format: 'DD-MM-YYYY'
});
$('#date_last').datetimepicker({
    locale: 'id',
    format: 'DD-MM-YYYY'
});

$(function(){
    $('#transaction').change(function(){
        var trans = $(this).val();
        $('#name').val(null).trigger('change');            
        if(['buyer','canteen'].includes(trans)) {
            $('#rowUser').show();
            $('#name').attr('required','');
            if(['canteen'].includes(trans)) {
                $('#rowPurpose').show();
                $('#purpose').attr('required','');
            }
            if(['buyer'].includes(trans)) {
                $('#rowPurpose').hide();
                $('#purpose').removeAttr('required');
            }
        }
        if(['coop','it'].includes(trans)) {
            $('#rowUser').hide();
            $('#name').removeAttr('required');
            $('#rowPurpose').hide();
            $('#purpose').removeAttr('required');
        }
    });
    $("#nominal").keyup(function(e){
        var oldstr = $(this).val();
        var str = oldstr.replace('Rp','');
        if(str) {
            $(this).val('Rp' + format(str));
        } else {
            $(this).val('');
        }
    });
});
</script>
@include('layouts.footer-datatable')
<script>
$(function () {
    var table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('withdraw.data', ['date_first'=>$dateFirst,'date_last'=>$dateLast]) }}".replace(/&amp;/g, "&"),
        columns: [
            {data: 'created_at', name: 'created_at'},
            {data: 'transaction', name: 'transaction'},
            {data: 'name', name: 'name'},
            {data: 'position', name: 'position'},
            {data: 'purpose', name: 'purpose'},
            {data: 'method', name: 'method'},
            {data: 'withdraw', name: 'withdraw'},
            {data: 'beforeSaldo', name: 'beforeSaldo'},
            {data: 'afterSaldo', name: 'afterSaldo'},
            {data: 'user', name: 'user'},
        ],
        order: [[0, 'desc']],
        responsive: true
    });
});

(function () {
    'use strict';
    const forms = document.querySelectorAll('#formCreate');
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
})();
</script>
<script>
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
<script src="{{asset('select2-4.1.0-rc.0/js/select2.min.js')}}"></script>
<script>
$("#name").select2({
    dropdownParent: $("#create"),
    ajax: {
        url: "{{route('withdraw.name-search')}}",
        type: 'POST',
        dataType: 'json',
        delay: 250,
        data: function(params) {
            var type = $('#transaction').val();
            return {
                _token: "{{ csrf_token() }}",
                term: params.term,
                page: params.current_page,
                type: type
            };
        },
        processResults: function(data, params) {
            params.current_page = params.current_page || 1;
            return {
                results: data[0].data,
                pagination: {
                    more: (params.current_page * 30) < data[0].total
                }
            };
        },
        error: function(xhr, status, error) {
            $('#alertCreateMsg').text(xhr.responseJSON);
            $('#alertCreate').show();
        },
        autoWidth: true,
        cache: true
    },
    minimumInputLength: 1,
    templateResult: formatName,
    templateSelection: formatNameSelection
});

function formatName(name) {
    if (name.loading) {
        return name.text;
    }

    var $container = $(
        "<div class='select2-result-name clearfix'>" +
        "<div class='select2-result-name__name'></div>" +
        "<div class='select2-result-name__position'></div>" +
        "</div>" +
        "</div>" +
        "</div>"
    );

    if(name.role === '0') {
        $container.find(".select2-result-name__name").text(name.name);
        $container.find(".select2-result-name__position").text(name.position);
    }
    if(name.role === '1') {
        $container.find(".select2-result-name__name").text(name.name);
        $container.find(".select2-result-name__position").text(name.canteen);
    }

    return $container;
}

function formatNameSelection(name) {
    return name.name || name.text;
}

// $(document).on('select2:open', () => {
//     document.querySelector('.select2-search__field').focus();
// });
</script>
@endsection