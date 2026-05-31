@extends('layouts.app')

@section('header')
<link rel="stylesheet" href="{{ asset('animate.css/animate.min.css') }}">
<style>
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
#spinnerPay {
    display: none;
    margin-left: auto;
    margin-right: auto;
}
</style>
@endsection
@section('content')
@include('layouts.flash-message')
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <small>Saldo Kantin:</small>
    <h1 class="display-5"><strong>Rp{{ number_format($saldo->saldo,0,",",".") }}</strong></h1>
    <em>{{ $saldoUpdate }}</em>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
</div>
<div class="card mb-3">
    <div class="card-header">
        <div class="row justify-content-between">
            <div class="col-sm-2 col-md-4"><h4 id="title-card"></h4></div>
            <div class="col-sm-2 col-md-4 text-end">
                <button class="btn btn-primary" id="btnFullScrn">full</button>
                <a href="{{ route('order.preview') }}" target="_blank" class="btn btn-success">Live Preview</a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="slide-order">
            <div class="slide" id="choose">
                <button class="btn btn-primary mb-2" id="btn-choose">Selanjutnya</button>
                <div class="row mb-3">
                    <div class="col-sm-12"><b>Pesanan :</b></div>
                </div>
                <div class="row mb-3" id="orderList"></div>
                <div class="row">
                    <div class="col-sm-2 col-md-4 col-lg-2 mb-3">
                        <select name="type" id="type" class="form-select">
                            <option value="">--kategori--</option>
                            @foreach ($menuType as $mt)
                                <option value="{{ $mt->id }}">{{ $mt->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-3 col-md-6 col-lg-3 mb-3">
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
@endsection

@section('footer')
<script src="{{asset('jquery/jquery-3.6.1.min.js')}}"></script>
<script>
$('#btnFullScrn').on('click', function(){
    if (!document.fullscreenElement && !document.mozFullScreenElement && !document.webkitFullscreenElement && !document.msFullscreenElement) 
    {
        if (document.documentElement.requestFullscreen) {
            document.documentElement.requestFullscreen();
        } else if (document.documentElement.msRequestFullscreen) {
            document.documentElement.msRequestFullscreen();
        } else if (document.documentElement.mozRequestFullScreen) {
            document.documentElement.mozRequestFullScreen();
        } else if (document.documentElement.webkitRequestFullscreen) {
            document.documentElement.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT);
        }
    }
});
$('#spinner').hide();
$('.slide').hide();
$('#choose').show();
$('#title-card').text('Pilih Pesanan');
$('#orderForm').submit(function(e) {
    $("#rfid").attr('readonly', 'readonly');
    $('#btn-pay-cancel').hide();
    $('#spinnerPay').show();
    $('#orderForm').on('keyup keypress', function(ev) {
        var keyCode = ev.keyCode || ev.which;
        if (keyCode === 13) { 
            ev.preventDefault();
            return false;
        }
    });
});

var orderList = [];
$('#menuList').on('click','.card-menu',function(){
    setData.call(this, 'beginPreview', true);
    $(this).addClass('bg-info');
    $(this).addClass('text-light');
    var id = $(this).attr('data-id');
    var name = $(this).attr('data-name');
    var type = $(this).attr('data-type');
    var price = $(this).attr('data-price');
    var image = $(this).attr('data-image');
    var str = '<div class="col-sm-2 col-md-4 col-lg-2">' +
        '<div class="alert alert-list-menu alert-warning alert-dismissible fade show" role="alert">' +
            '<div class="text-list-menu">' + name + '</div>' +
            '<div class="row">' +
                '<div class="col-sm-7">' +
                    'Jml: <input type="number" class="qty-input" id="qty" data-id="' + id + '" min="1">' +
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

$('#orderList').on('keydown keyup change','#qty', function(e){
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
    var str = '<div class="col-sm-2 col-md-4 col-lg-2">' +
        '<div class="alert alert-list-menu alert-warning alert-dismissible fade show" role="alert">' +
            '<div class="text-list-menu">' + orderList[objIndex].name + '</div>' +
            '<div class="row">' +
                '<div class="col-sm-7">' +
                    'Jml: <input type="number" class="qty-input" id="qty" data-id="' + orderList[objIndex].id + '" min="1" value="' + qty + '">' +
                '</div>' +
            '</div>' +
            '<button type="button" class="btn-close" data-id="' + orderList[objIndex].id + '" data-coreui-dismiss="alert" aria-label="Close"></button>' +
        '</div>' +
    '</div>';
    orderList[objIndex].str = str;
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
            $('#title-card').text('Cek Pesanan');
            var total = null;

            for(var i=0; i<len; i++) {
                var image = orderList[i].image;
                var name = orderList[i].name;
                var pricex = orderList[i].price;
                var price = format(orderList[i].price);
                var qty = orderList[i].qty;
                var totalPriceItemx = pricex * qty;
                var totalPriceItem = format(totalPriceItemx);
                var tr_str = '<div class="col-sm-2 col-md-4 col-lg-2 mb-3 d-flex">' +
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

            setData.call(this, 'choose', true);
            setData.call(this, 'orderList', JSON.stringify(orderList));
        } else {
            $('#errorMsg').text('Silahkan isi dahulu Jumlah Pesanan anda!');
            errorModal.show();
        }
    } else {
        $('#errorMsg').text('Silahkan isi dahulu Pesanan anda!');
        errorModal.show();
    }
});

$('#btn-check-back').click(function(){
    localStorage.removeItem('choose');
    localStorage.removeItem('orderList');
    setData.call(this, 'beginPreview', true);
    $('#check').hide();
    $('#choose').slideDown('slow');
});

$('#btn-check').click(function(){
    var len = orderList.length;
    $('#inputData').empty();
    $('#title-card').text('Pembayaran');
    for(var i=0; i<len; i++) {
        var id = orderList[i].id;
        var price = orderList[i].price;
        var qty = orderList[i].qty;
        var total = price * qty;
        var tr_str = '<input type="hidden" name="data[' + i + '][id]" value="' + id + '">' +
        '<input type="hidden" name="data[' + i + '][price]" value="' + price + '">' +
        '<input type="hidden" name="data[' + i + '][qty]" value="' + qty + '">' +
        '<input type="hidden" name="data[' + i + '][total]" value="' + total + '">';

        $("#inputData").append(tr_str);
    }
    setTimeout(function() { $('#rfid').focus() }, 1000);
    $('body').mousemove(function(){
        $('#rfid').focus()
    });
    
    $('#check').hide();
    $('#pay').slideDown('slow');
    setData.call(this, 'pay', true);
});

$('#btn-pay-cancel').click(function(){
    localStorage.removeItem('choose');
    localStorage.removeItem('orderList');
    localStorage.removeItem('pay');
    setData.call(this, 'beginPreview', true);
    location.reload();
});

@if($message = Session::get('success'))
localStorage.setItem('successAlert', true);
localStorage.setItem('successMsgAlert', '{{ $message }}');
@endif
@if($message = Session::get('error'))
localStorage.setItem('errorAlert', true);
localStorage.setItem('errorMsgAlert', '{{ $message }}');
@endif
</script>
<script>
$(document).ready(function(){
    var type = '';
    var search = '';
    fetchRecords(type, search);
    
    $('#type').change(function(){
        type = $(this).val();
        fetchRecords(type, search);
    });

    $('#search').keyup(function(){
        search = $(this).val();
        fetchRecords(type, search);
    });
});

function fetchRecords(type, search){
    var url = "{{ url('order/menu') }}" + '?type=' + type + '&search=' + search; 
    $.ajax({
        url: url,
        type: 'get',
        dataType: 'json',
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
                var tr_str = "Menu Tidak Ditemukan!";

                $("#menuList").append(tr_str);
            }

        }
    });
    $.ajaxSetup({
        beforeSend: function() {
            $('#spinner').show();
        },
        complete: function(){
            $('#spinner').hide();
        }
    });
}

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
</script>
<script>
function setData(key, value) {
  if (key === undefined || value === undefined) {
    return false;
  } else {
    localStorage.setItem(key, value);
    return true;
  }
}
</script>
@endsection