<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    public function index()
    {
        if(!in_array(Auth::user()->role, ['0','1','2','3','4','5','6'])) {
            Auth::logout();
            return redirect()->route('login');
        }

        $idUser = Auth::user()->id; 
        $pass = null;
        $dbPass = DB::table('users')->select('password')->where('id',$idUser)->first();
        if(Hash::check('123456', $dbPass->password)) {
            $pass = 'Y';
        }
        if(Auth::user()->role === '0') {
            $saldo = DB::table('balances')->select('saldo','created_at','updated_at')->where('id_user', $idUser)->first();
            $dbBuyer = DB::table('buyers')->select('hp')->where('id_user',$idUser)->first();
            $hp = null;
            if($saldo->updated_at) {
                $saldoUpdate = date_format(date_create($saldo->updated_at),"d/m/Y H:i:s");
            } else {
                $saldoUpdate = date_format(date_create($saldo->created_at),"d/m/Y H:i:s");
            }
            if($saldo->saldo < 5000) {
                $saldoDesc = 'Ayo Top Up Saldomu, supaya bisa banyak JAJAN !!!';
            } else {
                $saldoDesc = 'Ayo JAJAN !!!';
            }
            if(!$dbBuyer->hp) {
                $hp = 'Y';
            }

            return view('home',['saldo' => $saldo,'saldoUpdate' => $saldoUpdate,'saldoDesc' => $saldoDesc,'pass' => $pass,'hp' => $hp]);
        }

        if(Auth::user()->role === '1') {
            $nowDate = now()->format('Y-m-d');
            $nowMonth = now()->format('m');
            $nowYear = now()->format('Y');

            $saldo = DB::table('balances')->select('saldo','created_at','updated_at')->where('id_user', $idUser)->first();
            if($saldo->updated_at) {
                $saldoUpdate = date_format(date_create($saldo->updated_at),"d/m/Y H:i:s");
            } else {
                $saldoUpdate = date_format(date_create($saldo->created_at),"d/m/Y H:i:s");
            }

            $turnoverNowx = DB::table('transactions')->where('id_canteen', $idUser)->whereDate('created_at', $nowDate)->sum('amount');
            $turnoverMonthx = DB::table('transactions')->where('id_canteen', $idUser)->whereMonth('created_at', $nowMonth)->whereYear('created_at', $nowYear)->sum('amount');
            $turnoverYearx = DB::table('transactions')->where('id_canteen', $idUser)->whereYear('created_at', $nowYear)->sum('amount');
            $turnoverx = DB::table('transactions')->where('id_canteen', $idUser)->sum('amount');

            $turnoverNow = number_format($turnoverNowx,0,",",".");
            $turnoverMonth = number_format($turnoverMonthx,0,",",".");
            $turnoverYear = number_format($turnoverYearx,0,",",".");
            $turnover = number_format($turnoverx,0,",",".");

            $turnoverMonthChart = DB::table('transactions')
                ->select(DB::raw('DATE_FORMAT(created_at,"%d") as day'), DB::raw('SUM(amount) as amount'))
                ->where('id_canteen', $idUser)->whereMonth('created_at', $nowMonth)->whereYear('created_at', $nowYear)
                ->groupBy('day')->orderBy('day')->get();
            $menuMonthChart = DB::table('transactions as a')
                ->join('transaction_items as b', 'a.id','=','b.id_transaction')
                ->join('menus as c', 'b.id_menu','=','c.id')
                ->select('b.id_menu','c.name', DB::raw('SUM(b.quantity) as qty'))
                ->where('a.id_canteen', $idUser)->whereMonth('a.created_at', $nowMonth)->whereYear('a.created_at', $nowYear)
                ->groupByRaw('b.id_menu, c.name')->orderBy('b.id_menu')->get();

            return view('home',['saldo' => $saldo,'saldoUpdate' => $saldoUpdate,'ton' => $turnoverNow,'tom' => $turnoverMonth,
                'toy' => $turnoverYear,'to' => $turnover,'tomc' => $turnoverMonthChart,'mmc' => $menuMonthChart,'pass' => $pass]);
        }

        if(Auth::user()->role === '2') {
            $priceInc = DB::table('tm_percent_increase_prices')->select('active')->first();
            if($priceInc->active === 'Y') {
                $statusInc = '<span class="badge bg-success">Aktif</span>';
            } else {
                $statusInc = '<span class="badge bg-danger">Tidak Aktif</span>';
            }
            $balanceDist = DB::table('balance_distributions')->select('dept_it','cooperative','created_at','updated_at')->first();
            if($balanceDist->updated_at) {
                $saldoBalanceDistUpdate = date_format(date_create($balanceDist->updated_at),"d/m/Y H:i:s");
            } else {
                $saldoBalanceDistUpdate = date_format(date_create($balanceDist->created_at),"d/m/Y H:i:s");
            }
            $balance = DB::table('balance_apps')->select('saldo','dept_it','cooperative','created_at','updated_at')->first();
            if($balance->updated_at) {
                $saldoUpdate = date_format(date_create($balance->updated_at),"d/m/Y H:i:s");
            } else {
                $saldoUpdate = date_format(date_create($balance->created_at),"d/m/Y H:i:s");
            }
            $total = $balance->saldo + $balance->dept_it + $balance->cooperative;

            $now = now()->format('Y-m-d');
            $moneyIn = DB::table('tr_topup')->whereDate('created_at',$now)->sum('price');
            $trTopupCancel = DB::table('tr_topup_cancels')->whereDate('created_at',$now)->sum('price');
            $trWithdraw = DB::table('tr_withdraw')->whereDate('created_at',$now)->sum('withdraw');
            $moneyOut = $trTopupCancel + $trWithdraw;
            return view('home',['balanceDist' => $balanceDist,
                'saldoBalanceDistUpdate' => $saldoBalanceDistUpdate,'statusInc' => $statusInc,'pass' => $pass,
                'balance' => $balance,'saldoUpdate' => $saldoUpdate,'total' => $total,'moneyIn' => $moneyIn,
                'moneyOut' => $moneyOut]);
        }

        if(Auth::user()->role === '3') {
            $appCost = DB::table('app_costs')->first();
            if($appCost->updated_at) {
                $saldoUpdate = date_format(date_create($appCost->updated_at),"d/m/Y H:i:s");
            } else {
                $saldoUpdate = date_format(date_create($appCost->created_at),"d/m/Y H:i:s");
            }
            if($appCost->active === 'Y') {
                $status = '<span class="badge bg-success">Aktif</span>';
            } else {
                $status = '<span class="badge bg-danger">Tidak Aktif</span>';
            }

            $balance = DB::table('balance_apps')->select('saldo','dept_it','cooperative','created_at','updated_at')->first();
            if($balance->updated_at) {
                $saldoBalanceUpdate = date_format(date_create($balance->updated_at),"d/m/Y H:i:s");
            } else {
                $saldoBalanceUpdate = date_format(date_create($balance->created_at),"d/m/Y H:i:s");
            }

            $priceInc = DB::table('tm_percent_increase_prices')->select('active')->first();
            if($priceInc->active === 'Y') {
                $statusInc = '<span class="badge bg-success">Aktif</span>';
            } else {
                $statusInc = '<span class="badge bg-danger">Tidak Aktif</span>';
            }
            $balanceDist = DB::table('balance_distributions')->select('dept_it','cooperative','created_at','updated_at')->first();
            if($balanceDist->updated_at) {
                $saldoBalanceDistUpdate = date_format(date_create($balanceDist->updated_at),"d/m/Y H:i:s");
            } else {
                $saldoBalanceDistUpdate = date_format(date_create($balanceDist->created_at),"d/m/Y H:i:s");
            }
            return view('home',['appCost' => $appCost,'saldoUpdate' => $saldoUpdate,'status' => $status,
                'balance' => $balance,'saldoBalanceUpdate' => $saldoBalanceUpdate,
                'balanceDist' => $balanceDist,'saldoBalanceDistUpdate' => $saldoBalanceDistUpdate,'statusInc' => $statusInc,'pass' => $pass]);
        }

        if(Auth::user()->role === '4') {
            $balance = DB::table('balance_apps')->select('saldo','dept_it','cooperative','created_at','updated_at')->first();
            if($balance->updated_at) {
                $saldoUpdate = date_format(date_create($balance->updated_at),"d/m/Y H:i:s");
            } else {
                $saldoUpdate = date_format(date_create($balance->created_at),"d/m/Y H:i:s");
            }
            $total = $balance->saldo + $balance->dept_it + $balance->cooperative;
            return view('home',['balance' => $balance,'saldoUpdate' => $saldoUpdate,'pass' => $pass,'total' => $total]);
        }

        if(Auth::user()->role === '5') {
            $appCost = DB::table('app_costs')->first();
            if($appCost->updated_at) {
                $saldoUpdate = date_format(date_create($appCost->updated_at),"d/m/Y H:i:s");
            } else {
                $saldoUpdate = date_format(date_create($appCost->created_at),"d/m/Y H:i:s");
            }
            if($appCost->active === 'Y') {
                $status = '<span class="badge bg-success">Aktif</span>';
            } else {
                $status = '<span class="badge bg-danger">Tidak Aktif</span>';
            }

            $balance = DB::table('balance_apps')->select('saldo','dept_it','cooperative','created_at','updated_at')->first();
            if($balance->updated_at) {
                $saldoBalanceUpdate = date_format(date_create($balance->updated_at),"d/m/Y H:i:s");
            } else {
                $saldoBalanceUpdate = date_format(date_create($balance->created_at),"d/m/Y H:i:s");
            }

            $priceInc = DB::table('tm_percent_increase_prices')->select('active')->first();
            if($priceInc->active === 'Y') {
                $statusInc = '<span class="badge bg-success">Aktif</span>';
            } else {
                $statusInc = '<span class="badge bg-danger">Tidak Aktif</span>';
            }
            $balanceDist = DB::table('balance_distributions')->select('dept_it','cooperative','created_at','updated_at')->first();
            if($balanceDist->updated_at) {
                $saldoBalanceDistUpdate = date_format(date_create($balanceDist->updated_at),"d/m/Y H:i:s");
            } else {
                $saldoBalanceDistUpdate = date_format(date_create($balanceDist->created_at),"d/m/Y H:i:s");
            }
            return view('home',['appCost' => $appCost,'saldoUpdate' => $saldoUpdate,'status' => $status,
                'balance' => $balance,'saldoBalanceUpdate' => $saldoBalanceUpdate,
                'balanceDist' => $balanceDist,'saldoBalanceDistUpdate' => $saldoBalanceDistUpdate,'statusInc' => $statusInc,'pass' => $pass]);
        }

        if(Auth::user()->role === '6') {
            return view('home',['pass' => $pass]);
        }
    }

    public function customer_update_pass(Request $r)
    {
        $rules = [
            'password' => 'required|confirmed|string',
        ];
    
        $messages = [
            'password.required'  => 'Password wajib diisi',
            'password.confirmed' => 'Password harus sama dengan konfirmasi',
            'password.string'    => 'Password harus string',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }

        $id = Auth::user()->id;
        $pass = $r->input('password');
        DB::table('users')->where('id', $id)->update([
            'password'   => Hash::make($pass),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil ganti password');
    }

    public function customer_update_hp(Request $r)
    {
        $rules = [
            'hp' => 'required|string',
        ];
    
        $messages = [
            'hp.required' => 'Nomor Whatsapp wajib diisi',
            'hp.string'   => 'Nomor Whatsapp harus berupa string',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }

        $id = Auth::user()->id;
        $hp = $r->input('hp');
        $hpStr = substr($hp, 0, 2);
        if($hpStr != '08') {
            return redirect()->back()->with('error', 'Gagal! Nomor WhatsApp harus diawali "08"');
        }
        $hp = str_replace(' ','', $hp);
        $hp = str_replace('-','', $hp);
        
        DB::table('buyers')->where('id_user', $id)->update([
            'hp'         => $hp,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil update nomor whatsapp');
    }
}
