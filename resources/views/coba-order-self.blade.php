<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COBA Kantin Pesat - SMA Plus PGRI Cibinong</title>
    <link rel="shortcut icon" href="{{ asset('logos/favicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('coreui/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('coreui/icons/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('coreui/simplebar/dist/simplebar.css') }}">
    <link rel="stylesheet" href="{{ asset('animate.css/animate.min.css') }}">
    <style>
        .sidebar-nav .nav-icon {
            flex: 0 0 3rem;
        }
        @media (min-width: 768px){
            .sidebar-fixed.sidebar-narrow-unfoldable:not(:hover), .sidebar-fixed.sidebar-narrow {
                z-index: 1031;
                width: 3rem;
            }
        }
        .sidebar-narrow-unfoldable:not(.sidebar-end) ~ * {
            --cui-sidebar-occupy-start: 3rem;
        }
        .logoatt {
            display: inline;
            font-family: fantasy;
        }
        @media (max-width: 600px){
            .footer {
                display: block;
            }
            .footer-item {
                text-align: center;
            }
        }
        .slide-order {
            width: 100%;
            position: relative;
            margin: auto;
        }
        .text-list-menu {
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 1;
                    line-clamp: 1; 
            -webkit-box-orient: vertical;
        }
        .card-menu {
            cursor: pointer;
        }
        .title {
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
                    line-clamp: 2; 
            -webkit-box-orient: vertical;
        }
        .price {
            font-weight: bold;
        }
        .category {
            font-size: 12px;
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
        .qty-input {
            width: 30px;
        }
        .total-order {
            font-weight: bold;
            font-size: 25px;
        }
        .tap-card-text {
            font-size: 40px;
            text-align: center;
        }
        #rfid {
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            opacity: 0;
        }
        #rfidVoucher {
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            opacity: 0;
        }
        .spinner-border {
            display: none;
        }
        #spinnerPay {
            margin-left: auto;
            margin-right: auto;
        }
        #spinnerPayVoucher {
            margin-left: auto;
            margin-right: auto;
        }
        .slide {
            display: none;
        }
        .slide-none {
            display: none;
        }
        .slide-error {
            display: none;
        }
        .alert-self-order {
            display: none;
        }
        #payVoucher {
            display: none;
        }
    </style>
</head>
<body>
<div class="sidebar sidebar-dark sidebar-fixed" id="sidebar">
    <div class="sidebar-brand d-none d-md-flex">
        <img class="sidebar-brand-full" width="50" height="46" src="{{ asset('logos/favicon.png') }}" alt="Pesat Logo"/>
        <img class="sidebar-brand-narrow" width="46" height="46" src="{{ asset('logos/favicon.png') }}" alt="Pesat Logo"/>
    </div>
    <select name="canteen" id="canteen" class="form-select">
        <option id="optFirst" value="">--pilih kantin--</option>
        @if ($sellerCount)
        @foreach ($seller as $s)
            <option value="{{ $s->id }}">{{ $s->canteen }}</option>
        @endforeach
        @endif
    </select>
    <ul class="sidebar-nav" data-coreui="navigation" data-simplebar="">
        @if ($menuTypeCount)
            @foreach ($menuType as $mt)
            <li class="nav-item">
                <a class="nav-link" href="#" data-key="{{ $mt->id }}">
                    <i class="nav-icon cil-fastfood"></i> {{ $mt->name }}
                </a>
            </li>
            @endforeach
        @endif
        <li class="nav-title">===</li>
        <li class="nav-item">
            <a class="nav-link" id="refreshBtn" href="#">
                <i class="nav-icon cil-reload"></i> Refresh
            </a>
        </li>
    </ul>
</div>
<div class="wrapper d-flex flex-column min-vh-100 bg-light">
    <header class="header header-sticky mb-4">
        <div class="container-fluid">
            <div class="title-self-order">Silahkan Pilih Kantin Terlebih Dahulu</div>
        </div>
    </header>
    <div class="body flex-grow-1 px-3">
        <div class="alert alert-success alert-dismissible fade show alert-self-order" role="alert">
            <strong class="msg-text"></strong>
            <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
        </div>
        <div class="alert alert-danger alert-dismissible fade show alert-self-order" role="alert">
            <strong class="msg-text"></strong>
            <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <div class="slide-order">
                    <div class="slide-first">=== Kantin Belum Dipilih ===</div>
                    <div class="slide-none">=== Menu Tidak Ditemukan! Silahkan Pilih Kantin Lain! ===</div>
                    <div class="slide-error">=== Terjadi Masalah! Silahkan pilih dahulu kantin lain, lalu pilih kembali kantin ini! Jika masalah berlanjut, silahkan hubungi administrator! ===</div>
                    <div class="spinner-border text-info" id="spinnerFirst" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="slide" id="choose">
                        <button class="btn btn-primary mb-2" id="btn-choose">Selanjutnya</button>
                        <div class="row mb-3">
                            <div class="col-sm-12"><b>Pesanan :</b></div>
                        </div>
                        <div class="row mb-3" id="orderList"></div>
                        <div class="row">
                            <div class="col-sm-4 mb-2">
                                <input type="text" id="search" class="form-control" placeholder="cari menu ...">
                            </div>
                        </div>
                        <div class="spinner-border text-info" id="spinner" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div class="row" id="menuList"></div>
                    </div>
                    <div class="slide" id="check">
                        <div class="mb-3">
                            <button class="btn btn-secondary" id="btn-check-back">Sebelumnya</button>
                            <button class="btn btn-primary" id="btn-check">Bayar</button>
                        </div>
                        <div class="mb-3">
                            <div class="total-order" id="totalOrder"></div>
                        </div>
                        <div class="row" id="menuListCheck"></div>
                    </div>
                    <div class="slide" id="pay">
                        <div class="tap-card-text animate__animated animate__pulse animate__infinite">Tap Buyer Card</div>
                        <div class="row mt-3">
                            <div class="col-sm-12 text-center">
                                <button class="btn btn-secondary" id="btn-pay-cancel">Cancel</button>
                                <div class="spinner-border text-info" id="spinnerPay" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                        <form action="" method="post" id="orderForm">
                            @csrf
                            <input type="text" name="rfid" id="rfid" autocomplete="off">
                            <div id="inputData"></div>
                        </form>
                    </div>
                    <div class="slide-voucher mt-4" id="infoVoucher">
                        <b>Jika anda memiliki voucher, silahkan masukkan di bawah ini</b>
                    </div>
                    <div class="slide-voucher mt-2" id="typeVoucher">
                        <button class="btn btn-primary mb-2" id="btnTypeVoucher">Selanjutnya</button>
                        <div class="row">
                            <div class="col-sm-4 mb-2">
                                <input type="text" id="inputVoucher" class="form-control" placeholder="ketik voucher ...">
                            </div>
                        </div>
                    </div>
                    <div class="slide-voucher mt-2" id="payVoucher">
                        <div class="tap-card-text animate__animated animate__pulse animate__infinite">Tap Buyer Card</div>
                        <div class="row mt-3">
                            <div class="col-sm-12 text-center">
                                <button class="btn btn-secondary" id="btnPayVoucherCancel">Cancel</button>
                                <div class="spinner-border text-info" id="spinnerPayVoucher" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                        <form action="" method="post" id="orderFormVoucher">
                            @csrf
                            <input type="text" name="rfid" id="rfidVoucher" autocomplete="off">
                            <div id="inputDataVoucher"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Peringatan!</h5>
                        <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p id="errorMsg"></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-coreui-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="footer">
        <div class="footer-item">Kantin Pesat © 2022 Departemen TIK.</div>
        <div class="ms-auto footer-item">Powered by PESAT</div>
    </footer>
</div>
<script src="{{ asset('coreui/js/coreui.bundle.min.js') }}"></script>
<script src="{{asset('jquery/jquery-3.6.1.min.js')}}"></script>
<script>
$('#refreshBtn').click(function(){
    window.location.reload();
});
var format = function(num){
    var str = num.toString().replace("", ""), parts = false, output = [], i = 1, formatted = null;
    if(str.indexOf(",") > 0) {
        parts = str.split(",");
        str = parts[0];
    }
    str = str.split("").reverse();
    for(var j = 0, len = str.length; j < len; j++) {
        if(str[j] != ".") {
            output.push(str[j]);
            if(i%3 == 0 && j < (len - 1)) {
                output.push(".");
            }
            i++;
        }
    }
    formatted = output.reverse().join("");
    return("" + formatted + ((parts) ? "," + parts[1].substr(0, 2) : ""));
};
var orderList = [];
$('#canteen').change(function(){
    $('.slide-voucher').hide();
    var canteenVal = this.value;
    orderList = [];
    $('#orderList').empty();
    $('#search').val('');
    $('.slide-error').hide();
    $('.alert-self-order').hide();
    if(!canteenVal) {
        $('.slide').hide();
        $('.nav-link').removeClass('active');
        $('#menuList').empty();
        $('.title-self-order').text('Silahkan Pilih Kantin Terlebih Dahulu');
        $('.slide-first').show();
    } else {
        var url = "{{ url('order-self/menu') }}" + '?key=' + canteenVal; 
        $.ajax({
            url: url,
            type: 'get',
            dataType: 'json',
            beforeSend: function() {
                $('#spinnerFirst').show();
                $('.slide-first').hide();
                $('.slide-none').hide();
                $('.slide').hide();
                $('#menuList').empty();
            },
            error: function(){
                $('#spinnerFirst').hide();
                $('.slide-error').show();
            },
            complete: function(){
                $('#spinnerFirst').hide();
            },
            success: function(response){
                var len = 0;
                if(response['data'] != null){
                    len = response['data'].length;
                }
                if(len > 0){
                    $('.title-self-order').text('Pilih Pesanan');
                    $('#choose').show();
                    for(var i=0; i<len; i++){
                        var id = response['data'][i].id;
                        var name = response['data'][i].name;
                        var idType = response['data'][i].id_type;
                        var type = response['data'][i].type;
                        var price = response['data'][i].price;
                        var priceStr = format(response['data'][i].price);
                        var image = "{{ url('images/menus') }}" + '/' + response['data'][i].image;
                        var tr_str = '<div class="col-sm-2 col-md-4 col-lg-3 mb-3 d-flex">' +
                            '<div class="card card-menu" id="list-menu-' + id + '" data-id="' + id + '" data-name="' + name + '" data-type="' + idType + '" data-price="' + price + '" data-image="' + image + '">' +
                                '<img src="' + image + '" class="card-img-top" alt="' + name + '">' +
                                '<div class="card-body">' +
                                    '<div class="title">' + name + '</div>' +
                                    '<div class="price">Rp' + priceStr + '</div>' +
                                    '<div class="category">' + type + '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>';
                        $("#menuList").append(tr_str);
                    }
                }else{
                    $('.title-self-order').text('Silahkan Pilih Kantin Terlebih Dahulu');
                    $('.slide-none').show();
                }
            }
        });
    }
});
$('.nav-link').on('click', function(){
    var canteenVal = $('#canteen').val();
    var categoryVal = $(this).attr('data-key');
    $('#search').val('');
    if(canteenVal) {
        var url = "{{ url('order-self/menu') }}" + '?key=' + canteenVal + '&category=' + categoryVal;
        $.ajax({
            url: url,
            type: 'get',
            dataType: 'json',
            beforeSend: function() {
                $('#spinnerFirst').show();
                $('.slide-first').hide();
                $('.slide-none').hide();
                $('.slide').hide();
            },
            complete: function(){
                $('#spinnerFirst').hide();
            },
            success: function(response){
                var len = 0;
                $('#menuList').empty();
                if(response['data'] != null){
                    len = response['data'].length;
                }
                if(len > 0){
                    $('.title-self-order').text('Pilih Pesanan');
                    $('#choose').show();
                    for(var i=0; i<len; i++){
                        var id = response['data'][i].id;
                        var name = response['data'][i].name;
                        var idType = response['data'][i].id_type;
                        var type = response['data'][i].type;
                        var price = response['data'][i].price;
                        var priceStr = format(response['data'][i].price);
                        var image = "{{ url('images/menus') }}" + '/' + response['data'][i].image;
                        var tr_str = '<div class="col-sm-2 col-md-4 col-lg-2 mb-3 d-flex">' +
                            '<div class="card card-menu" id="list-menu-' + id + '" data-id="' + id + '" data-name="' + name + '" data-type="' + idType + '" data-price="' + price + '" data-image="' + image + '">' +
                                '<img src="' + image + '" class="card-img-top" alt="' + name + '">' +
                                '<div class="card-body">' +
                                    '<div class="title">' + name + '</div>' +
                                    '<div class="price">Rp' + priceStr + '</div>' +
                                    '<div class="category">' + type + '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>';
                        $("#menuList").append(tr_str);
                    }
                }else{
                    $('.title-self-order').text('Silahkan Pilih Kantin Terlebih Dahulu');
                    $('.slide-none').show();
                }
            }
        });
        $('.nav-link').removeClass('active');
        $(this).addClass('active');
    }
});
$('#search').keyup(function(){
    var canteenVal = $('#canteen').val();
    var categoryVal = $('.active').attr('data-key');
    var search = $(this).val();
    if(canteenVal) {
        var url = "{{ url('order-self/menu') }}" + '?key=' + canteenVal + '&category=' + categoryVal + '&search=' + search;
        $.ajax({
            url: url,
            type: 'get',
            dataType: 'json',
            beforeSend: function() {
                $('#menuList').hide();
                $('#spinner').show();
            },
            complete: function(){
                $('#spinner').hide();
                $('#menuList').show();
            },
            success: function(response){
                var len = 0;
                $('#menuList').empty();
                if(response['data'] != null){
                    len = response['data'].length;
                }
                if(len > 0){
                    for(var i=0; i<len; i++){
                        var id = response['data'][i].id;
                        var name = response['data'][i].name;
                        var idType = response['data'][i].id_type;
                        var type = response['data'][i].type;
                        var price = response['data'][i].price;
                        var priceStr = format(response['data'][i].price);
                        var image = "{{ url('images/menus') }}" + '/' + response['data'][i].image;
                        var tr_str = '<div class="col-sm-2 col-md-4 col-lg-2 mb-3 d-flex">' +
                            '<div class="card card-menu" id="list-menu-' + id + '" data-id="' + id + '" data-name="' + name + '" data-type="' + idType + '" data-price="' + price + '" data-image="' + image + '">' +
                                '<img src="' + image + '" class="card-img-top" alt="' + name + '">' +
                                '<div class="card-body">' +
                                    '<div class="title">' + name + '</div>' +
                                    '<div class="price">Rp' + priceStr + '</div>' +
                                    '<div class="category">' + type + '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>';
                        $("#menuList").append(tr_str);
                    }
                }else{
                    var tr_str = "=== Menu Tidak Ditemukan! ===";
                    $("#menuList").append(tr_str);
                }
            }
        });
    }
});
$('#menuList').on('click','.card-menu',function(){
    $(this).addClass('bg-info');
    $(this).addClass('text-light');
    var id = $(this).attr('data-id');
    var name = $(this).attr('data-name');
    var type = $(this).attr('data-type');
    var price = $(this).attr('data-price');
    var image = $(this).attr('data-image');
    var str = '<div class="col-sm-2 col-md-4 col-lg-4">' +
        '<div class="alert alert-list-menu alert-warning alert-dismissible fade show" role="alert">' +
            '<div class="text-list-menu">' + name + '</div>' +
            '<div class="row">' +
                '<div class="col-sm-7">' +
                    'Jml: <input type="number" class="qty-input" data-id="' + id + '" min="1">' +
                '</div>' +
            '</div>' +
            '<button type="button" class="btn-close" data-id="' + id + '" data-coreui-dismiss="alert" aria-label="Close"></button>' +
        '</div>' +
    '</div>';

    objIndex = orderList.findIndex((obj => obj.id == id));
    if(objIndex == -1) {
        orderListx = {id: id,name: name,type: type,price: price,qty: null,image: image,str: str};
        orderList.push(orderListx);
        var len = orderList.length;
        $('#orderList').empty();
        for(var i=0; i<len; i++) {
            $("#orderList").append(orderList[i].str);
        }
    }
});
$('#orderList').on('keydown keyup change','.qty-input', function(e){
    this.value = !!this.value && Math.abs(this.value) >= 1 ? Math.abs(this.value) : null;
    if ($(this).val() > 99 
        && e.keyCode !== 46
        && e.keyCode !== 8
       ) {
       e.preventDefault();
       $(this).val(99);
    }
    var qty = $(this).val();
    var id = $(this).attr('data-id');
    objIndex = orderList.findIndex((obj => obj.id == id));
    orderList[objIndex].qty = qty;
    var str = '<div class="col-sm-2 col-md-4 col-lg-4">' +
        '<div class="alert alert-list-menu alert-warning alert-dismissible fade show" role="alert">' +
            '<div class="text-list-menu">' + orderList[objIndex].name + '</div>' +
            '<div class="row">' +
                '<div class="col-sm-7">' +
                    'Jml: <input type="number" class="qty-input" data-id="' + orderList[objIndex].id + '" min="1" value="' + qty + '">' +
                '</div>' +
            '</div>' +
            '<button type="button" class="btn-close" data-id="' + orderList[objIndex].id + '" data-coreui-dismiss="alert" aria-label="Close"></button>' +
        '</div>' +
    '</div>';
    orderList[objIndex].str = str;
});
$('#orderList').on('click','.btn-close', function(){
    var id = $(this).attr('data-id');
    var page = $('#menuList').find('#list-menu-' + id);
    $(page).removeClass('bg-info');
    $(page).removeClass('text-light');
    orderList = $.grep(orderList, function(n) { return n.id != id; });
    $('#orderList').empty();
    var len = orderList.length;
    for(var i=0; i<len; i++) {
        $("#orderList").append(orderList[i].str);
    }
});
$('#btn-choose').click(function(e){
    const errorModal = new coreui.Modal('#errorModal');
    var len = orderList.length;
    if(len != 0) {
        objIndex = orderList.findIndex((obj => obj.qty == null));
        if(objIndex == -1) {
            $('#choose').hide();
            $('#check').slideDown('slow');
            $('#menuListCheck').empty();
            $('.title-self-order').text('Cek Pesanan');
            var total = null;

            for(var i=0; i<len; i++) {
                var image = orderList[i].image;
                var name = orderList[i].name;
                var pricex = orderList[i].price;
                var price = format(orderList[i].price);
                var qty = orderList[i].qty;
                var totalPriceItemx = pricex * qty;
                var totalPriceItem = format(totalPriceItemx);
                var tr_str = '<div class="col-sm-2 col-md-4 col-lg-3 mb-3 d-flex">' +
                    '<div class="card">' +
                        '<img src="' + image + '" class="card-img-top" alt="' + name + '">' +
                        '<div class="card-body">' +
                            '<div class="title">' + name + '</div>' +
                            '<div class="price">Rp' + price + '</div>' +
                            '<div class="category">Jumlah: ' + qty + '</div>' +
                            '<div class="category">Total: ' + totalPriceItem + '</div>' +
                        '</div>' +
                    '</div>' +
                '</div>';
                total = total + totalPriceItemx;

                $("#menuListCheck").append(tr_str);
            }

            var totalx = format(total);
            $('#totalOrder').text('TOTAL: Rp' + totalx);
        } else {
            $('#errorMsg').text('Silahkan isi dahulu Jumlah Pesanan anda!');
            errorModal.show();
        }
    } else {
        $('#errorMsg').text('Silahkan isi dahulu Pesanan anda!');
        errorModal.show();
    }
});
var rfidFocus = null;
$('#btn-check').click(function(){
    var len = orderList.length;
    $('#inputData').empty();
    $('.title-self-order').text('Pembayaran');
    for(var i=0; i<len; i++) {
        var id = orderList[i].id;
        var price = orderList[i].price;
        var qty = orderList[i].qty;
        var total = price * qty;
        var tr_str = '<input type="hidden" class="data-pay" name="data[' + i + '][id]" value="' + id + '">' +
        '<input type="hidden" class="data-pay" name="data[' + i + '][price]" value="' + price + '">' +
        '<input type="hidden" class="data-pay" name="data[' + i + '][qty]" value="' + qty + '">' +
        '<input type="hidden" class="data-pay" name="data[' + i + '][total]" value="' + total + '">';

        $("#inputData").append(tr_str);
    }
    rfidFocus = setInterval(function() {
        $('#rfid').focus();
    }, 1000);
    
    $('#check').hide();
    $('#pay').slideDown('slow');
});
$('#btn-check-back').click(function(){
    $('#check').hide();
    $('#choose').slideDown('slow');
});
$('#btn-pay-cancel').click(function(){
    $('.slide').hide();
    $('.nav-link').removeClass('active');
    $('#optFirst').prop('selected', true);
    $('#menuList').empty();
    $('.title-self-order').text('Silahkan Pilih Kantin Terlebih Dahulu');
    $('.slide-first').show();
    $('.alert-danger').show();
    $('.alert-danger .msg-text').text('Transaksi Dibatalkan!');
});
$('#orderForm').submit(function(e) {
    e.preventDefault();
    var rfid = $('#rfid').val();
    var dataPay = $('input:hidden.data-pay').serialize();
    var canteenVal = $('#canteen').val();
    $('#rfid').prop('readonly', true);
    $('#btn-pay-cancel').hide();
    $('#spinnerPay').show();
    var url = "{{route('order-self.pay-coba')}}";
    $.ajax({
        url: url,
        type: 'post',
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            rfid: rfid,
            canteen: canteenVal,
            dpay: dataPay
        },
        error: function(res){
            $('.slide').hide();
            $('.slide-error').show();
        },
        complete: function(){
            $('#spinnerPay').hide();
            $('#btn-pay-cancel').show();
            $('#rfid').prop('readonly', false);
            $('#rfid').val('');
            clearInterval(rfidFocus);
        },
        success: function(res){
            $('.slide').hide();
            $('.nav-link').removeClass('active');
            $('#optFirst').prop('selected', true);
            $('#menuList').empty()
            $('.title-self-order').text('Silahkan Pilih Kantin Terlebih Dahulu');
            $('.slide-first').show();
            if(res['status'] === 'success') {
                $('.alert-success .msg-text').text(res['msg']);
                $('.alert-success').show();
            } else {
                if(res['msg']) {
                    $('.alert-danger .msg-text').text(res['msg']);
                } else {
                    $('.alert-danger .msg-text').text('Terjadi Masalah! Silahkan cek transaksi dan saldo anda, lalu hubungi administrator!');
                }
                $('.alert-danger').show();
            }
        }
    });
});

// Voucher
var rfidFocusVoucher = null;
$('#btnTypeVoucher').click(function(){
    $('.alert-danger').hide();
    const errorModal = new coreui.Modal('#errorModal');
    var inputVoucher = $('#inputVoucher').val();
    if(inputVoucher) {
        $('#orderFormVoucher').attr('action',"{{route('order-self.pay-voucher')}}");
        $('#inputDataVoucher').empty();
        var trStr = '<input type="hidden" name="voucher" value="' + inputVoucher + '">';
        $("#inputDataVoucher").append(trStr);
        rfidFocusVoucher = setInterval(function() {
            $('#rfidVoucher').focus();
        }, 1000);
        
        $('#infoVoucher b').text('Pembayaran Voucher');
        $('#typeVoucher').hide();
        $('#payVoucher').slideDown('slow');
    } else {
        $('#errorMsg').text('Silahkan isi dahulu Voucher anda!');
        errorModal.show();
    }
});
$('#btnPayVoucherCancel').click(function(){
    $('#orderFormVoucher').attr('action',"");
    $('.alert-danger .msg-text').text('Transaksi Dibatalkan!');
    $('.alert-danger').show();
    $('#inputVoucher').val('');
    $('#infoVoucher b').text('Jika anda memiliki voucher, silahkan masukkan di bawah ini');
    $('#payVoucher').hide();
    $('#typeVoucher').show();
});

setInterval(getCsrf, 3600000);
function getCsrf() {
    $.post("{{route('order-self.refresh-csrf')}}")
    .done(function(d) {
        $('meta[name="csrf-token"]').attr('content', d);
    });
}
</script>
<script src="{{ asset('coreui/js/coreui.bundle.min.js') }}"></script>
<script src="{{ asset('coreui/simplebar/dist/simplebar.min.js') }}"></script>
</body>
</html>