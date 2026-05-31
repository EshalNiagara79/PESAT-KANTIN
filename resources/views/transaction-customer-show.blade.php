@extends('layouts.app')

@section('header')
@include('layouts.tooltips')
<style>
@media only screen and (max-width: 600px) {
    .update {
        width: 160px;
    }
}
</style>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <div class="row justify-content-between">
            <div class="col-sm-6">
                <a href="{{ route('transaction-customer') }}">Transaksi</a> / {{ $titleTr->name }} - Rp{{ number_format($titleTr->amount,0,",","."); }}
            </div>
            <div class="col-sm-6">
                <form action="{{ route('transaction-customer.show.download',['id' => $titleTr->id]) }}" method="get" style="text-align: right">
                    <button class="btn btn-sm btn-success tooltips" type="submit">
                        <i class="cil-cloud-download" style="font-weight: bold;font-size: 20px;"></i> Excel
                        <span class="tooltiptext">Download Excel</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-2">Nama</dt><dd class="col-sm-9">: {{ $titleTr->name }}</dd>
            <dt class="col-sm-2">Bayar</dt><dd class="col-sm-9">: {{ number_format($titleTr->amount,0,",",".") }}</dd>
            <dt class="col-sm-2">Saldo Sebelumnya</dt><dd class="col-sm-9">: {{ number_format($titleTr->before_saldo,0,",",".") }}</dd>
            <dt class="col-sm-2">Saldo</dt><dd class="col-sm-9">: {{ number_format($titleTr->after_saldo,0,",",".") }}</dd>
            <dt class="col-sm-2">Update</dt><dd class="col-sm-9">: {{ date('d-m-Y H:i:s', strtotime($titleTr->created_at)) }}</dd>
        </dl>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Menu</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th><div class="update">Update</div></th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach ($data as $d)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $d->name }}</td>
                            <td>Rp{{ number_format($d->price,0,",",".") }}</td>
                            <td>{{ $d->quantity }}</td>
                            <td>Rp{{ number_format($d->amount,0,",",".") }}</td>
                            <td>{{ date('d-m-Y H:i:s', strtotime($d->created_at)) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection