@extends('layouts.app')

@section('header')
@include('layouts.header-datatable')
@include('layouts.tooltips')
<style>
.title {
    font-size: 20px;
}
.photo {
    cursor: pointer;
}
</style>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        <div class="title"><a href="{{ route('canteen-saldo') }}">Kantin</a> / {{ $dt->canteen }}</div>
        <form action="{{ route('canteen-saldo.show.download',['id' => $id]) }}" method="get" style="text-align: right">
            <button class="btn btn-sm btn-success tooltips" type="submit">
                <i class="cil-cloud-download" style="font-weight: bold;font-size: 20px;"></i> Excel
                <span class="tooltiptext">Download Excel</span>
            </button>
        </form>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-1">Nama</dt><dd class="col-sm-11">: {{ $dt->name }}</dd>
            <dt class="col-sm-1">Kantin</dt><dd class="col-sm-11">: {{ $dt->canteen }}</dd>
            <dt class="col-sm-1">HP</dt><dd class="col-sm-11">: {{ $dt->hp }}</dd>
            <dt class="col-sm-1">Saldo</dt><dd class="col-sm-11">: Rp{{ number_format($dt->saldo,0,",",".") }}</dd>
        </dl>
        <a href="{{route('canteen-saldo.transaction',['id' => $id])}}" class="btn btn-sm btn-primary mb-3">Transaksi</a>
        <div class="table-responsive">
            <table class="display nowrap" id="datatable" style="width:100%">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Gambar</th>
                        <th>Update</th>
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
@endsection

@section('footer')
<script src="{{ asset('jquery/jquery-3.6.1.min.js') }}"></script>
@include('layouts.footer-datatable')
<script>
$(function () {
    var table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('canteen-saldo.show.data', ['id'=>$id]) }}".replace(/&amp;/g, "&"),
        columns: [
            {data: 'name', name: 'name'},
            {data: 'type', name: 'type'},
            {data: 'prices', name: 'prices'},
            {data: 'image', name: 'image'},
            {data: 'created_at', name: 'created_at'},
        ],
        responsive: true
    });
});
</script>
<script>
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
</script>
@endsection