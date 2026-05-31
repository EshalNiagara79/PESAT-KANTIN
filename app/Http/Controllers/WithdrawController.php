<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CanteenWithdrawExport;

class WithdrawController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if(Auth::user()->role != '2') {
                    return redirect()->route('home');
                }
                return $next($request);
            },
        ];
    }

    public function index(Request $r)
    {
        $dateFirst = $r->input('date_first') ?? now()->format('d-m-Y');
        $dateLast = $r->input('date_last') ?? now()->format('d-m-Y');
        $dateFirstx = date_format(date_create($dateFirst), 'Y-m-d');
        $dateLastxx = Carbon::create($dateLast)->addDay();
        $dateLastx  = date_format($dateLastxx, 'Y-m-d');

        $data = DB::table('tr_withdraw')
            ->whereBetween('created_at', [$dateFirstx, $dateLastx]);
        $wdDayx = $data->sum('withdraw');
        $wdDay = 'Rp'.number_format($wdDayx,0,",",".");
        return view('withdraw',['dateFirst' => $dateFirst,'dateLast' => $dateLast,'wdDay' => $wdDay]);
    }

    public function data(Request $r)
    {
        $dateFirstx = $r->input('date_first');
        $dateLastxx = $r->input('date_last');
        $dateFirst  = date_format(date_create($dateFirstx), 'Y-m-d');
        $dateLastx  = Carbon::create($dateLastxx)->addDay();
        $dateLast   = date_format($dateLastx, 'Y-m-d');
        if($r->ajax())
        {
            $data = DB::table('tr_withdraw as a')
                ->leftJoin('users as b', 'a.id_user','=','b.id')
                ->leftJoin('sellers as c', 'a.id_seller_id_position','=','c.id')
                ->leftJoin('tm_role_positions as d', 'a.id_seller_id_position','=','d.id')
                ->select('a.transaction','b.name','c.canteen','d.name as position','a.purpose','a.method','a.withdraw','a.before_saldo','a.after_saldo','a.user','a.created_at')
                ->whereBetween('a.created_at', [$dateFirst, $dateLast]);
            $dataCount = $data->count();
            $data      = $data->get();

            if(empty($dataCount))
            {
                $dataFix = [];
                return DataTables::of($dataFix)->make(true);
            }

            foreach ( $data as $d ) {
                switch ($d->transaction) {
                    case 'coop':
                        $trans = 'Koperasi';
                        break;
                    case 'it':
                        $trans = 'Dept. IT';
                        break;
                    case 'canteen':
                        $trans = 'Kantin';
                        break;
                    case 'buyer':
                        $trans = 'Pembeli';
                        break;
                }
                switch ($d->transaction) {
                    case 'canteen':
                        $position = $d->canteen;
                        break;
                    case 'buyer':
                        $position = $d->position;
                        break;
                    default:
                        $position = null;
                        break;
                }
                switch ($d->purpose) {
                    case 'tahe':
                        $purpose = 'TAHE';
                        break;
                    case 'buyer':
                        $purpose = 'Fee Kantin';
                        break;
                    default:
                        $purpose = null;
                        break;
                }
                switch ($d->method) {
                    case 'cash':
                        $method = 'Tunai';
                        break;
                    case 'transfer':
                        $method = 'Transfer';
                        break;
                    default:
                        $method = null;
                        break;
                }
                $ca = date('d-m-Y H:i:s', strtotime($d->created_at));
                $withdraw = 'Rp'.number_format($d->withdraw,0,",",".");
                $beforeSaldo = 'Rp'.number_format($d->before_saldo,0,",",".");
                $afterSaldo = 'Rp'.number_format($d->after_saldo,0,",",".");
                $data_fix[] = [
                    'transaction' => $trans,
                    'name'        => $d->name,
                    'position'    => $position,
                    'purpose'     => $purpose,
                    'method'      => $method,
                    'withdraw'    => $withdraw,
                    'beforeSaldo' => $beforeSaldo,
                    'afterSaldo'  => $afterSaldo,
                    'user'        => $d->user,
                    'created_at'  => $ca
                ];
            }

            return DataTables::of($data_fix)->make(true);
        }
    }

    public function name_search(Request $r)
    {
        if($r->ajax())
        {
            $data = null;
            if($r->type === 'canteen') {
                $data = DB::table('users as a')
                    ->leftJoin('sellers as b', 'a.id','=','b.id_user')
                    ->select('a.id','a.name','a.role','b.canteen')
                    ->where([['a.role','1'],['a.name','LIKE','%'.$r->term.'%']])
                    ->paginate(10, ['*'], 'page', $r->page);
            }
            if($r->type === 'buyer') {
                $data = DB::table('users as a')
                    ->leftJoin('buyers as b', 'a.id','=','b.id_user')
                    ->leftJoin('tm_role_positions as c', 'b.id_role_position','=','c.id')
                    ->select('a.id','a.name','a.role','c.name as position')
                    ->where([['a.role','0'],['a.name','LIKE','%'.$r->term.'%']])
                    ->paginate(10, ['*'], 'page', $r->page);
            }

            return response()->json([$data]);
        }
    }

    public function store(Request $r)
    {
        $rules = [
            'transaction' => 'required|string',
            'name'        => 'nullable|integer',
            'purpose'     => 'nullable|string',
            'method'      => 'required|string',
            'nominal'     => 'required|string',
        ];
    
        $messages = [
            'transaction.required' => 'Jenis wajib diisi',
            'transaction.string'   => 'Jenis harus string',
            'name.integer'         => 'Nama tidak sesuai pilihan',
            'purpose.string'       => 'Tujuan tidak sesuai pilihan',
            'method.required'      => 'Metode wajib diisi',
            'method.string'        => 'Metode harus string',
            'nominal.required'     => 'Nominal wajib diisi',
            'nominal.string'       => 'Nominal harus string',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }
        
        $trans = $r->input('transaction');
        $method = $r->input('method');
        $idUser = null;
        $purpose = null;
        if(in_array($trans, ['buyer','canteen'])) {
            $idUser = $r->input('name');
            if($trans === 'canteen') {
                $purpose = $r->input('purpose');
            }
        }
        
        $nominalOri = $r->input('nominal');
        $nominalRp = str_replace('Rp','', $nominalOri);
        $nominal = str_replace(',','', $nominalRp);
        $numeric = is_numeric($nominal);

        if($numeric === false) {
            return redirect()->back()->with('error', 'Format Nominal Tidak Sesuai!');
        }
        if($nominal < 1) {
            return redirect()->back()->with('error', 'Nominal tidak boleh 0!');
        }

        $beforeSaldo = 0;
        $afterSaldo = 0;
        $beforeBalanceApp = 0;
        $afterSaldoBalance = 0;
        $nameUser = '';
        $dbTrans = DB::transaction(function() use($trans,$idUser,$purpose,$method,$nominal,&$beforeSaldo,&$afterSaldo,&$beforeBalanceApp,&$afterSaldoBalance,&$nameUser) {
            if(in_array($trans, ['buyer','canteen'])) {
                $balanceApp = DB::table('balance_apps')->select('saldo')->lockForUpdate()->first();
                $beforeBalanceApp = $balanceApp->saldo;
            }
            if($trans === 'coop') {
                $balanceApp = DB::table('balance_apps')->select('cooperative')->lockForUpdate()->first();
                $beforeBalanceApp = $balanceApp->cooperative;
            }
            if($trans === 'it') {
                $balanceApp = DB::table('balance_apps')->select('dept_it')->lockForUpdate()->first();
                $beforeBalanceApp = $balanceApp->dept_it;
            }
            $afterSaldoBalance = $beforeBalanceApp - $nominal;

            if($afterSaldoBalance < 0) {
                return response()->json(['msg' => 'Penarikan Gagal! Saldo Top Up Tidak Cukup!']);
            }

            if(in_array($trans, ['buyer','canteen'])) {
                $balance = DB::table('balances')->select('saldo')->where('id_user', $idUser)->lockForUpdate()->first();
                $beforeSaldoName = 'Rp'.number_format($balance->saldo,0,",",".");
                $beforeSaldo = $balance->saldo;
                $afterSaldo = $beforeSaldo - $nominal;
                if($afterSaldo < 0) {
                    return response()->json(['msg' => 'Penarikan Gagal! Saldo Pembeli/Kantin Tidak Cukup! Saldo Pembeli/Kantin Saat ini: '.$beforeSaldoName]);
                }
                DB::table('balances')->where('id_user', $idUser)->update([
                    'saldo'      => $afterSaldo,
                    'user'       => Auth::user()->username,
                    'updated_at' => now()
                ]);
            }
    
            if(in_array($trans, ['buyer','canteen'])) {
                DB::table('balance_apps')->update([
                    'saldo'      => $afterSaldoBalance,
                    'user'       => Auth::user()->username,
                    'updated_at' => now()
                ]);
            }
            if($trans === 'coop') {
                DB::table('balance_apps')->update([
                    'cooperative' => $afterSaldoBalance,
                    'user'        => Auth::user()->username,
                    'updated_at'  => now()
                ]);
            }
            if($trans === 'it') {
                DB::table('balance_apps')->update([
                    'dept_it'    => $afterSaldoBalance,
                    'user'       => Auth::user()->username,
                    'updated_at' => now()
                ]);
            }

            if(in_array($trans, ['buyer','canteen'])) {
                $nu = DB::table('users')->select('name')->where('id', $idUser)->first();
                if($trans === 'canteen') {
                    $sn = DB::table('sellers')->select('id','canteen')->where('id_user', $idUser)->first();
                    $snId = $sn->id;
                    $nameUser = 'Kantin - '.$nu->name.' - '.$sn->canteen;
                }
                if($trans === 'buyer') {
                    $sn = DB::table('buyers')->select('id_role_position')->where('id_user', $idUser)->first();
                    $snId = $sn->id_role_position;
                    $nameUser = 'Pembeli - '.$nu->name;
                }
                $idTrWithdraw = DB::table('tr_withdraw')->insertGetId([
                    'transaction'           => $trans,
                    'id_user'               => $idUser,
                    'id_seller_id_position' => $snId,
                    'purpose'               => $purpose,
                    'method'                => $method,
                    'withdraw'              => $nominal,
                    'before_saldo'          => $beforeSaldo,
                    'after_saldo'           => $afterSaldo,
                    'before_balance_app'    => $beforeBalanceApp,
                    'after_balance_app'     => $afterSaldoBalance,
                    'user'                  => Auth::user()->username,
                    'created_at'            => now()
                ]);
                DB::table('tr_topup_saldos')->insert([
                    'transaction' => 'withdraw',
                    'id_reff'     => $idTrWithdraw,
                    'type'        => 'D',
                    'nominal'     => $nominal,
                    'saldo'       => $afterSaldoBalance,
                    'user'        => Auth::user()->username,
                    'created_at'  => now()
                ]);
            }
            if(in_array($trans, ['coop','it'])) {
                if($trans === 'coop') {
                    $nameUser = 'Koperasi';
                }
                if($trans === 'it') {
                    $nameUser = 'Dept. IT';
                }
                $idTrWithdraw = DB::table('tr_withdraw')->insertGetId([
                    'transaction'        => $trans,
                    'method'             => $method,
                    'withdraw'           => $nominal,
                    'before_balance_app' => $beforeBalanceApp,
                    'after_balance_app'  => $afterSaldoBalance,
                    'user'               => Auth::user()->username,
                    'created_at'         => now()
                ]);
                DB::table('tr_coop_it_saldos')->insert([
                    'transaction' => 'withdraw',
                    'section'     => $trans,
                    'id_reff'     => $idTrWithdraw,
                    'type'        => 'D',
                    'nominal'     => $nominal,
                    'saldo'       => $afterSaldoBalance,
                    'user'        => Auth::user()->username,
                    'created_at'  => now()
                ]);
            }
        });
        if($dbTrans) {
            return redirect()->back()->with('error', $dbTrans->getData()->msg);
        }

        return redirect()->back()->with('success', 'Berhasil Penarikan saldo '.$nameUser.'. Sebesar: '.$nominalOri);
    }

    public function download(Request $r)
    {
        $dateFirstx = $r->input('date_first_d');
        $dateLastxx = $r->input('date_last_d');
        $dateFirst  = date_format(date_create($dateFirstx), 'Y-m-d');
        $dateLastx  = Carbon::create($dateLastxx)->addDay();
        $dateLast   = date_format($dateLastx, 'Y-m-d');

        $data = DB::table('tr_withdraw as a')
                ->leftJoin('users as b', 'a.id_user','=','b.id')
                ->leftJoin('sellers as c', 'a.id_seller_id_position','=','c.id')
                ->leftJoin('tm_role_positions as d', 'a.id_seller_id_position','=','d.id')
                ->select('a.transaction','b.name','c.canteen','d.name as position','a.purpose','a.method','a.withdraw','a.before_saldo','a.after_saldo','a.before_balance_app','a.after_balance_app','a.user','a.created_at')
                ->whereBetween('a.created_at', [$dateFirst, $dateLast])->orderBy('a.created_at', 'desc')->get();

        return Excel::download(new CanteenWithdrawExport($data,$dateFirstx,$dateLastxx), 'Penarikan_'.$dateFirstx.'_'.$dateLastxx.'.xlsx');
    }
}
