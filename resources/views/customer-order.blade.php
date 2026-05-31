@extends('layouts.app')

@section('header')
@include('layouts.header-datatable')
@include('layouts.datetimepicker-header')
@include('layouts.tooltips')
<style>
.required {
    color: red;
    display: inline;
}
.spinner-border {
    display: none;
}
.alert-seller-order {
    display: none;
}
</style>
@endsection

@section('content')
@include('layouts.flash-message')
<div class="alert alert-success alert-dismissible fade show alert-seller-order" role="alert">
    <strong class="msg-text"></strong>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="card mb-3">
    <div class="card-header">Pesanan</div>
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
                <form action="{{ route('customer-order.download') }}" method="get" style="text-align: right">
                    <input type="hidden" name="date_first_d" value="{{$dateFirst}}">
                    <input type="hidden" name="date_last_d" value="{{$dateLast}}">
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
                        <th>Tgl Pesan</th>
                        <th>Nama</th>
                        <th>Kelompok</th>
                        <th>Pesanan</th>
                        <th>Status</th>
                        <th>Update</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="finishOrder" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Selesaikan Pesanan</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="lead" id="askFinish"></p>
                <p id="orderFinish"></p>
                <form action="" method="post" id="formFinish" novalidate>
                @csrf
                    <input type="hidden" name="id" id="id">
                    <button type="submit" class="btn btn-success" id="submitFinish">Selesai</button>
                    <div class="spinner-border text-info" role="status" id="loadFinish">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="cancelOrder" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pembatalan Pesanan</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="lead">Saldo pembeli akan dikembalikan!</p>
                <p class="lead" id="askCancel"></p>
                <p id="orderCancel"></p>
                <form action="{{ route('customer-order.cancel-order') }}" method="post" id="formCancel" novalidate>
                @csrf
                    <input type="hidden" name="id" id="id">
                    <button type="submit" class="btn btn-danger" id="submitCancel">Batalkan</button>
                    <div class="spinner-border text-info" role="status" id="loadCancel">
                        <span class="visually-hidden">Loading...</span>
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
</script>
@include('layouts.footer-datatable')
<script>
$(function () {
    var table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('customer-order.data', ['date_first'=>$dateFirst,'date_last'=>$dateLast]) }}".replace(/&amp;/g, "&"),
        columns: [
            {data: 'created_at', name: 'created_at'},
            {data: 'name', name: 'name'},
            {data: 'role', name: 'role'},
            {data: 'orderItem', name: 'orderItem'},
            {data: 'statusOrderName', name: 'statusOrderName'},
            {data: 'updated_at', name: 'updated_at'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        order: [[0, 'desc']],
        responsive: true
    });
    var dCountExist = {{ $dataCount }};
    setInterval(function () {
        var url = "{{ url('customer-order') }}" + '/' + dCountExist + '/data-check-plus';
        $.ajax({
            url: url,
            type: 'get',
            dataType: 'json',
            success: function(r){
                if(r['msg'] === 'new') {
                    $('.msg-text').text('Terdapat ' + r['diff'] + ' Pesanan Baru!');
                    $('.alert-seller-order').show();
                    table.ajax.reload();
                    dCountExist = r['dCount'];
                    setTimeout(function () {
                        $('.alert-seller-order').hide();
                    }, 2000);
                }
            }
        });
    }, 3000);
});
(function () {
    'use strict';
    const formFinish = document.querySelectorAll('#formFinish');
    const formCancel = document.querySelectorAll('#formCancel');
    Array.prototype.slice.call(formFinish)
    .forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        
        if (form.checkValidity() === true) {
            $('#submitFinish').hide();
            $('#loadFinish').show();
        }
        form.classList.add('was-validated')
      }, false)
    });
    Array.prototype.slice.call(formCancel)
    .forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        
        if (form.checkValidity() === true) {
            $('#submitCancel').hide();
            $('#loadCancel').show();
        }
        form.classList.add('was-validated')
      }, false)
    });
})();

var finishOrder = document.getElementById('finishOrder');
var cancelOrder = document.getElementById('cancelOrder');
finishOrder.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-coreui-id');
    var nama = button.getAttribute('data-coreui-nama');
    var pesanan = button.getAttribute('data-coreui-pesanan');
    var modalBodyAskFinish = finishOrder.querySelector('.modal-body #askFinish');
    var modalBodyOrderFinish = finishOrder.querySelector('.modal-body #orderFinish');
    var modalBodyId = finishOrder.querySelector('.modal-body #id');
    
    modalBodyAskFinish.textContent = 'Yakin akan menyelesaikan pesanan ' + nama + '?';
    modalBodyOrderFinish.innerHTML = pesanan;
    modalBodyId.value = id;
});
cancelOrder.addEventListener('show.coreui.modal', function (event) {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-coreui-id');
    var nama = button.getAttribute('data-coreui-nama');
    var pesanan = button.getAttribute('data-coreui-pesanan');
    var modalBodyAskCancel = cancelOrder.querySelector('.modal-body #askCancel');
    var modalBodyOrderCancel = cancelOrder.querySelector('.modal-body #orderCancel');
    var modalBodyId = cancelOrder.querySelector('.modal-body #id');
    
    modalBodyAskCancel.textContent = 'Yakin akan membatalkan pesanan ' + nama + '?';
    modalBodyOrderCancel.innerHTML = pesanan;
    modalBodyId.value = id;
});
</script>
@endsection