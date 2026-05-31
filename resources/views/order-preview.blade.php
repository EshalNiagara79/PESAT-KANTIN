<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Pesat - SMA Plus PGRI Cibinong</title>
    <link rel="shortcut icon" href="{{ asset('logos/favicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('coreui/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('coreui/icons/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('animate.css/animate.min.css') }}">
    <style>
        .header-pesat {
            text-decoration: none;
        }
        .header-img-pesat {    
            margin-top: -10px;
        }
        .header-txt-pesat {
            display: contents;
            font-weight: bold;
            font-size: 30px;
            color: #777a7a;
        }
        .header-time-pesat {
            font-weight: bold;
        }
        .smartreg-header {
            display: contents;
            color: #05d1ff;
        }
        #myVideo {
            position: fixed;
        }
        .begin-text {
            font-size: 100px;
        }
        .total-order {
            font-weight: bold;
            font-size: 25px;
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
        .tap-card-text {
            font-size: 40px;
            text-align: center;
        }
        .tap-card-text-error {
            font-size: 40px;
            text-align: center;
            color: red;
        }
        .info-success {
            font-weight: bold;
            font-size: 30px;
            text-align: center;
        }
        .info-error {
            font-weight: bold;
            font-size: 30px;
            text-align: center;
            color: red;
        }
        .footer {
            z-index: 1;
        }
        @media (max-width: 600px){
            .footer {
                display: block;
            }
            .footer-item {
                text-align: center;
            }
        }
    </style>
</head>
<body>
<object data="{{ asset('images/bg-star-animate.svg') }}" id="myVideo"></object>
<div class="wrapper d-flex flex-column min-vh-100 bg-light">
    <header class="header header-sticky mb-4">
        <div class="container-fluid">
            <a href="https://smapluspgri.sch.id/" class="me-md-3 header-pesat">
                <img class="header-img-pesat" src="{{ asset('logos/favicon.png') }}" alt="SMA Plus PGRI Cibinong" height="46">
                <div class="header-txt-pesat">
                    <div class="smartreg-header">Kantin Pesat</div> - SMA Plus PGRI Cibinong
                </div>
            </a>
            <div class="header-nav ms-auto header-time-pesat">
                {{$tgl}}&nbsp;&nbsp;<span id="span"></span>
                <button class="btn btn-sm btn-info" style="margin-left: 20px" onclick="toggleFs()"><i class="cil-window-maximize" id="toggle-logo" style="color: white"></i></button>
            </div>
        </div>
    </header>
    <div class="body flex-grow-1 d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-8">
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="slide-order">
                                <div class="slide text-center" id="begin">
                                    <div class="begin-text">Ayo Jajan !!!</div>
                                </div>
                                <div class="slide" id="choose">
                                    <div class="mb-3">
                                        <div class="total-order" id="totalOrder"></div>
                                    </div>
                                    <div class="row justify-content-center" id="menuListCheck"></div>
                                </div>
                                <div class="slide" id="pay">
                                    <div class="tap-card-text animate__animated animate__pulse animate__infinite">Tap Your Card</div>
                                </div>
                                <div class="slide" id="success">
                                    <div class="tap-card-text animate__animated animate__bounce animate__infinite">Terimakasih Sudah Membeli</div>
                                    <div class="info-success" id="infoSuccess"></div>
                                </div>
                                <div class="slide" id="errorAlert">
                                    <div class="tap-card-text-error animate__animated animate__heartBeat animate__infinite">Pembayaran Gagal!!!</div>
                                    <div class="info-error" id="infoError"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="footer">
        <div class="footer-item"><a href="https://smapluspgri.sch.id">Kantin Pesat</a> © 2022 Departemen TIK.</div>
        <div class="ms-auto footer-item">Powered by&nbsp;<a href="https://smapluspgri.sch.id">PESAT</a></div>
    </footer>
</div>
<script src="{{asset('jquery/jquery-3.6.1.min.js')}}"></script>
<script>
var toggleLogo = document.getElementById("toggle-logo");

function toggleFs() {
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
        toggleLogo.classList.add('cil-window-minimize');
        toggleLogo.classList.remove('cil-window-maximize');
    }
    else 
    {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        } else if (document.msExitFullscreen) {
            document.msExitFullscreen();
        } else if (document.mozCancelFullScreen) {
            document.mozCancelFullScreen();
        } else if (document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        }
        toggleLogo.classList.add('cil-window-maximize');
        toggleLogo.classList.remove('cil-window-minimize');
    }
}
var span = document.getElementById('span');
function time() {
  var d = new Date();
  var s = d.getSeconds();
  var m = d.getMinutes();
  var h = d.getHours();
  span.textContent = 
    ("0" + h).substr(-2) + ":" + ("0" + m).substr(-2) + ":" + ("0" + s).substr(-2);
}
</script>
<script>
$('.slide').hide();
$('#begin').show();
var chooseIntervalID = null;
chooseInterval(true, chooseData, 1000);
function chooseData() {
    var choose = getData('choose');
    var orderListx = getData('orderList');
    var orderList = JSON.parse(orderListx);
    var len = orderList.length;
    $('#menuListCheck').empty();
    if(choose === 'true') {
        $('#begin').hide();
        $('#choose').slideDown('slow');
        chooseInterval(false);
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
    }
}
function payData() {
    var pay = getData('pay');
    if(pay === 'true') {
        $('#choose').hide();
        $('#pay').slideDown('slow');
        clearInterval(chooseInterval);
    }
}
function alertData() {
    var success = getData('successAlert');
    var errorAlert = getData('errorAlert');
    var successMsg = getData('successMsgAlert');
    var errorMsg = getData('errorMsgAlert');
    if(success === 'true') {
        localStorage.removeItem('choose');
        localStorage.removeItem('orderList');
        localStorage.removeItem('pay');
        localStorage.removeItem('successAlert');
        $('#pay').hide();
        $('#success').slideDown('slow');
        $('#infoSuccess').text(successMsg);
        localStorage.removeItem('successMsgAlert');
    }
    if(errorAlert === 'true') {
        localStorage.removeItem('choose');
        localStorage.removeItem('orderList');
        localStorage.removeItem('pay');
        localStorage.removeItem('errorAlert');
        $('#pay').hide();
        $('#errorAlert').slideDown('slow');
        $('#infoError').text(errorMsg);
        localStorage.removeItem('errorMsgAlert');
    }
}
function beginPreview() {
    var begin = getData('beginPreview');
    if(begin === 'true') {
        if(chooseIntervalID) {
            chooseInterval(false);
            chooseInterval(true, chooseData, 1000);
        }
        $('.slide').hide();
        $('#begin').slideDown('slow');
        localStorage.removeItem('beginPreview');
    }
}

setInterval(time, 1000);
function chooseInterval(flag, func, time) {
    if(flag) {
        chooseIntervalID = setInterval(func, time);
    } else {
        clearInterval(chooseIntervalID);
    }
}

var payInterval = setInterval(payData, 1000);
setInterval(alertData, 1000);
setInterval(beginPreview, 1000);

function getData(key) {
    var data = localStorage.getItem(key);
    if (data === null) {
        return false;
    } else {
        return data;
    }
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
<script src="{{ asset('coreui/js/coreui.bundle.min.js') }}"></script>
<script src="{{ asset('coreui/simplebar/dist/simplebar.min.js') }}"></script>
</body>
</html>