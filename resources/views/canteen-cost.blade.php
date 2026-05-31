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
                            <label class="form-label">Bulan <div class="required">*</div></label>
                            <input type="text" class="form-control" name="month" id="month" placeholder="mm-yyyy" value="{{$month}}" required>
                            <div class="invalid-feedback">Bulan Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-3 mb-3">
                            <label class="form-label">Kantin</label>
                            <select name="name" id="name" class="form-select">
                                @if ($name)
                                    <option value="{{ $nd->id }}" selected>{{ $nd->canteen }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-sm-2 mb-3">
                            <label class="form-label">Dibayar</label>
                            <select name="paid" class="form-select">
                                <option value="">--pilih--</option>
                                <option value="N" {{ $paid === 'N' ? 'selected' : '' }}>Belum</option>
                                <option value="Y" {{ $paid === 'Y' ? 'selected' : '' }}>Sudah</option>
                            </select>
                        </div>
                        <div class="col-sm-2 mb-3 align-self-end">
                            <button class="btn btn-sm btn-primary">Tampil</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-sm-2 align-self-end mb-3">
                <form action="{{ route('canteen-cost.download') }}" method="get" style="text-align: right">
                    <input type="hidden" name="name_d" value="{{$name}}">
                    <input type="hidden" name="month_d" value="{{$month}}">
                    <input type="hidden" name="paid_d" value="{{$paid}}">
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
                        <th>Bulan</th>
                        <th>Kantin</th>
                        <th>Tagihan</th>
                        <th>Dibayar</th>
                        <th>Metode</th>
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
                <div class="alert alert-danger alert-dismissible" role="alert" id="alertCreate">
                    <div id="alertCreateMsg"></div>
                    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
                </div>
                <form action="" method="post" id="formCreate" novalidate>
                @csrf
                    <div class="row">
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Kantin <div class="required">*</div></label>
                            <select name="name" id="nameC" class="form-select" required></select>
                            <div class="invalid-feedback">Kantin Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Bulan <div class="required">*</div></label>
                            <input type="text" class="form-control" name="month" id="monthC" placeholder="mm-yyyy" value="{{$month}}" required>
                            <div class="invalid-feedback">Bulan Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Metode <div class="required">*</div></label>
                            <select name="method" class="form-select" required>
                                <option value="0">Saldo</option>
                                <option value="2">Tahe</option>
                            </select>
                            <div class="invalid-feedback">Metode Wajib Diisi!</div>
                        </div>
                        <div class="col-sm-12">
                            <button class="btn btn-sm btn-primary" type="submit" id="submitCreate">Bayar</button>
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
<div class="modal fade" id="show" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Show</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <dl class="row">
                    <dt class="col-sm-6">Bulan</dt><dd class="col-sm-6" id="month">:</dd>
                    <dt class="col-sm-6">Kantin</dt><dd class="col-sm-6" id="canteen">:</dd>
                    <dt class="col-sm-6">Tagihan</dt><dd class="col-sm-6" id="cost">:</dd>
                    <dt class="col-sm-6">User</dt><dd class="col-sm-6" id="user">:</dd>
                    <dt class="col-sm-6">Update</dt><dd class="col-sm-6" id="update">:</dd>
                    <hr>
                    <dt class="col-sm-12 mb-2" id="paid">Dibayar</dt>
                    <dt class="col-sm-6">Metode</dt><dd class="col-sm-6" id="method">:</dd>
                    <dt class="col-sm-6">Saldo Kantin (Sebelum)</dt><dd class="col-sm-6" id="beforeSaldo">:</dd>
                    <dt class="col-sm-6">Saldo Kantin (Sesudah)</dt><dd class="col-sm-6" id="afterSaldo">:</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footer')
<script src="{{ asset('jquery/jquery-3.6.1.min.js') }}"></script>
@include('layouts.datetimepicker-footer')
<script>
$('#month').datetimepicker({
    locale: 'id',
    format: 'MM-YYYY'
});
$('#monthC').datetimepicker({
    locale: 'id',
    format: 'MM-YYYY'
});
</script>
@include('layouts.footer-datatable')
<script>
$(function () {
    var table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('canteen-cost.data', ['name'=>$name,'month'=>$month,'paid'=>$paid]) }}".replace(/&amp;/g, "&"),
        columns: [
            {data: 'month', name: 'month'},
            {data: 'canteen', name: 'canteen'},
            {data: 'cost', name: 'cost'},
            {data: 'paid', name: 'paid'},
            {data: 'method', name: 'method'},
            {data: 'user', name: 'user'},
            {data: 'created_at', name: 'created_at'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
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

var show = document.getElementById('show');
show.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var bulan = button.getAttribute('data-coreui-bulan');
    var kantin = button.getAttribute('data-coreui-kantin');
    var tagihan = button.getAttribute('data-coreui-tagihan');
    var dibayar = button.getAttribute('data-coreui-dibayar');
    var metode = button.getAttribute('data-coreui-metode');
    var sebelum = button.getAttribute('data-coreui-sebelum');
    var sesudah = button.getAttribute('data-coreui-sesudah');
    var user = button.getAttribute('data-coreui-user');
    var update = button.getAttribute('data-coreui-update');
    var modalTitle = show.querySelector('.modal-title');
    var modalBodyMonth = show.querySelector('.modal-body #month');
    var modalBodyCanteen = show.querySelector('.modal-body #canteen');
    var modalBodyCost = show.querySelector('.modal-body #cost');
    var modalBodyPaid = show.querySelector('.modal-body #paid');
    var modalBodyMethod = show.querySelector('.modal-body #method');
    var modalBodyBeforeSaldo = show.querySelector('.modal-body #beforeSaldo');
    var modalBodyAfterSaldo = show.querySelector('.modal-body #afterSaldo');
    var modalBodyUser = show.querySelector('.modal-body #user');
    var modalBodyUpdate = show.querySelector('.modal-body #update');
    if(dibayar === 'Y') {
        var dibayarTag = '<i class="cil cil-check-circle" style="color: #04ff00; font-size: 15px;"></i>';
    } else {
        var dibayarTag = '<i class="cil cil-x-circle" style="color: #ff00000; font-size: 25px;"></i>';
    }
    
    modalTitle.textContent = 'Detail ' + kantin;
    modalBodyMonth.textContent = ': ' + bulan;
    modalBodyCanteen.textContent = ': ' + kantin;
    modalBodyCost.textContent = ': ' + tagihan;
    modalBodyPaid.innerHTML = 'Dibayar ' + dibayarTag;
    modalBodyMethod.textContent = ': ' + metode;
    modalBodyBeforeSaldo.textContent = ': ' + sebelum;
    modalBodyAfterSaldo.textContent = ': ' + sesudah;
    modalBodyUser.textContent = ': ' + user;
    modalBodyUpdate.textContent = ': ' + update;
});
</script>
<script src="{{asset('select2-4.1.0-rc.0/js/select2.min.js')}}"></script>
<script>
$("#name").select2({
    ajax: {
        url: "{{route('canteen-cost.name-search')}}",
        type: 'POST',
        dataType: 'json',
        delay: 250,
        data: function(params) {
            return {
                _token: "{{ csrf_token() }}",
                term: params.term,
                page: params.current_page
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
    templateSelection: formatNameSelection,
    allowClear: true,
    placeholder: 'Cari Pemilik atau Kantin'
});

$("#nameC").select2({
    dropdownParent: $("#create"),
    ajax: {
        url: "{{route('canteen-cost.name-search')}}",
        type: 'POST',
        dataType: 'json',
        delay: 250,
        data: function(params) {
            return {
                _token: "{{ csrf_token() }}",
                term: params.term,
                page: params.current_page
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
    templateSelection: formatNameSelection,
    allowClear: true,
    placeholder: 'Cari Pemilik atau Kantin'
});

function formatName(name) {
    if (name.loading) {
        return name.text;
    }

    var $container = $(
        "<div class='select2-result-name clearfix'>" +
        "<div class='select2-result-name__canteen'></div>" +
        "<div class='select2-result-name__name'></div>" +
        "</div>" +
        "</div>" +
        "</div>"
    );

    $container.find(".select2-result-name__canteen").text(name.canteen);
    $container.find(".select2-result-name__name").text(name.name);

    return $container;
}

function formatNameSelection(name) {
    return name.canteen || name.text;
}

$(document).on('select2:open', () => {
    document.querySelector('.select2-search__field').focus();
});
</script>
@endsection