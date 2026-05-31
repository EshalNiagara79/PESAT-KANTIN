<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if(Auth::user()->role != '1') {
                    return redirect()->route('home');
                }
                return $next($request);
            },
        ];
    }

    public function index()
    {
        $idCanteen = Auth::user()->id;
        $menuType = DB::table('menu_types')->select('id','name')->get();
        $saldo = DB::table('balances')->select('saldo','created_at','updated_at')->where('id_user', $idCanteen)->first();
        if($saldo->updated_at) {
            $saldoUpdate = date_format(date_create($saldo->updated_at),"d/m/Y H:i:s");
        } else {
            $saldoUpdate = date_format(date_create($saldo->created_at),"d/m/Y H:i:s");
        }
        return view('order',['menuType' => $menuType,'saldo' => $saldo,'saldoUpdate' => $saldoUpdate]);
    }

    public function store(Request $r)
    {
        $idCanteen = Auth::user()->id;
        $rfid = $r->input('rfid');
        $dataBuyer = DB::table('buyers')->select('id_user','hp')->where('rfid', $rfid)->whereNull('deleted_at')->first();
        $dataSeller = DB::table('sellers')->select('canteen')->where('id_user', $idCanteen)->first();
        $idBuyer = $dataBuyer->id_user;
        $saldoBeforex = DB::table('balances')->select('saldo')->where('id_user', $idBuyer)->first();
        $saldoBefore = $saldoBeforex->saldo;
        $saldoBeforeName = number_format($saldoBefore,0,",",".");
        $saldoCanteenx = DB::table('balances')->select('saldo')->where('id_user', $idCanteen)->first();
        $saldoCanteen = $saldoCanteenx->saldo;
        $data = $r->input('data');
        $total = 0;
        foreach($data as $d) {
            $total = $total + $d['total'];
        }
        $totalName = number_format($total,0,",",".");
        $saldoAfter = $saldoBefore - $total;
        $saldoCanteen = $saldoCanteen + $total;

        if($saldoAfter < 0) {
            return redirect()->back()->with('error', 'Pembayaran '.$totalName.' Gagal! Saldo Tidak Cukup! Saldo Saat ini: '.$saldoBeforeName);
        }

        $idTransaction = DB::table('transactions')->insertGetId([
            'id_canteen'   => $idCanteen,
            'id_buyer'     => $idBuyer,
            'amount'       => $total,
            'before_saldo' => $saldoBefore,
            'after_saldo'  => $saldoAfter,
            'created_at'   => now() 
        ]);

        foreach($data as $d) {
            DB::table('transaction_items')->insert([
                'id_transaction' => $idTransaction,
                'id_menu'        => $d['id'],
                'price'          => $d['price'],
                'quantity'       => $d['qty'],
                'amount'         => $d['total'],
                'created_at'     => now()
            ]);
        }

        DB::table('balances')->where('id_user', $idBuyer)->update([
            'saldo' => $saldoAfter,
            'updated_at' => now()
        ]);

        $saldoNowx = DB::table('balances')->select('saldo')->where('id_user', $idBuyer)->first();
        $saldoNowName = number_format($saldoNowx->saldo,0,",",".");

        DB::table('balances')->where('id_user', $idCanteen)->update([
            'saldo' => $saldoCanteen,
            'updated_at' => now()
        ]);

        $wa = DB::table('tm_was')->first();
        if($dataBuyer->hp) {
            $waMsg = $wa->order;
            $waMsg = preg_replace("/%kantin%/i", $dataSeller->canteen, $waMsg);
            $waMsg = preg_replace("/%bayar%/i", $totalName, $waMsg);
            $waMsg = preg_replace("/%saldo-sebelumnya%/i", $saldoBeforeName, $waMsg);
            $waMsg = preg_replace("/%saldo%/i", $saldoNowName, $waMsg);
            $url = 'http://116.203.191.58/api/send_message';
            $key = '2434bd87a6b88e902ac086bdcb9fde85ec637f2d1db7180f';
            $dataWa = array(
            "phone_no" => $dataBuyer->hp,
            "key"      => $key,
            "message"  => $waMsg,
            );
            $data_string = json_encode($dataWa);
    
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_VERBOSE, 0);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 0);
            curl_setopt($ch, CURLOPT_TIMEOUT, 360);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data_string))
            );
            $res = curl_exec($ch);
            // $res = var_dump($resx);
            DB::table('tr_was')->insert(['id_user' => $dataBuyer->id_user,'type' => 'order','response' => $res, 'created_at' => now()]);
            curl_close($ch);
        }

        return redirect()->back()->with('success', 'Pesanan Berhasil Terbayar. Total Pembayaran: '.$totalName.', Saldo Sebelumnya: '.$saldoBeforeName.', Saldo Saat Ini: '.$saldoNowName);
    }

    public function menu(Request $r)
    {
        $idUser = Auth::user()->id;
        $type = $r->input('type') ?? null;
        $search = $r->input('search') ?? null;
        if($r->ajax())
        {
            $seller = DB::table('sellers')->select('id')->where('id_user', $idUser)->first();
            $data = DB::table('menus as a')
                    ->join('menu_types as b', 'a.id_menu_type','=','b.id')
                    ->select('a.id','a.name','a.id_menu_type as id_type','b.name as type','a.price','a.image')
                    ->where('a.id_seller', $seller->id)->whereNull('a.deleted_at');
            if($type) { $data = $data->where('a.id_menu_type', $type); }        
            if($search) { $data = $data->where('a.name', 'LIKE', '%'.$search.'%'); }        
            $data = $data->get();
            return response()->json(['data' => $data]);
        }
    }

    public function live()
    {
        $now = now()->format('Y-m-d');
        $bulan = array (
            1 =>   'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        );
        $pecahkan = explode('-', $now);
        $tgl = $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];

        return view('order-preview',['tgl' => $tgl]);
    }
}
