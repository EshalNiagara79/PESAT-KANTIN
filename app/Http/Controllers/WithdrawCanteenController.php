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
use App\Exports\WithdrawCanteenExport;

class WithdrawCanteenController extends Controller implements HasMiddleware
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

    public function index(Request $r)
    {
        $dateFirst = $r->input('date_first') ?? now()->format('d-m-Y');
        $dateLast = $r->input('date_last') ?? now()->format('d-m-Y');
        $dateFirstx = date_format(date_create($dateFirst), 'Y-m-d');
        $dateLastxx = Carbon::create($dateLast)->addDay();
        $dateLastx  = date_format($dateLastxx, 'Y-m-d');
        $idUser = Auth::user()->id;

        $data = DB::table('tr_withdraw')
            ->where('id_user',$idUser)
            ->whereBetween('created_at', [$dateFirstx, $dateLastx]);
        $wdDayx = $data->sum('withdraw');
        $wdDay = 'Rp'.number_format($wdDayx,0,",",".");
        return view('withdraw-canteen',['dateFirst' => $dateFirst,'dateLast' => $dateLast,'wdDay' => $wdDay]);
    }

    public function data(Request $r)
    {
        $dateFirstx = $r->input('date_first');
        $dateLastxx = $r->input('date_last');
        $dateFirst  = date_format(date_create($dateFirstx), 'Y-m-d');
        $dateLastx  = Carbon::create($dateLastxx)->addDay();
        $dateLast   = date_format($dateLastx, 'Y-m-d');
        $idUser = Auth::user()->id;
        if($r->ajax())
        {
            $data = DB::table('tr_withdraw as a')
                ->leftJoin('users as b', 'a.id_user','=','b.id')
                ->leftJoin('sellers as c', 'a.id_seller_id_position','=','c.id')
                ->select('b.name','c.canteen','a.purpose','a.method','a.withdraw','a.before_saldo','a.after_saldo','a.user','a.created_at')
                ->where('a.id_user',$idUser)
                ->whereBetween('a.created_at', [$dateFirst, $dateLast]);
            $dataCount = $data->count();
            $data      = $data->get();

            if(empty($dataCount))
            {
                $dataFix = [];
                return DataTables::of($dataFix)->make(true);
            }

            foreach ( $data as $d ) {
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
                    'name'        => $d->name,
                    'position'    => $d->canteen,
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

    public function download(Request $r)
    {
        $dateFirstx = $r->input('date_first_d');
        $dateLastxx = $r->input('date_last_d');
        $dateFirst  = date_format(date_create($dateFirstx), 'Y-m-d');
        $dateLastx  = Carbon::create($dateLastxx)->addDay();
        $dateLast   = date_format($dateLastx, 'Y-m-d');
        $idUser = Auth::user()->id;

        $data = DB::table('tr_withdraw as a')
                ->leftJoin('users as b', 'a.id_user','=','b.id')
                ->leftJoin('sellers as c', 'a.id_seller_id_position','=','c.id')
                ->select('b.name','c.canteen','a.purpose','a.method','a.withdraw','a.before_saldo','a.after_saldo','a.before_balance_app','a.after_balance_app','a.user','a.created_at')
                ->where('a.id_user',$idUser)
                ->whereBetween('a.created_at', [$dateFirst, $dateLast])->orderBy('a.created_at', 'desc')->get();

        return Excel::download(new WithdrawCanteenExport($data,$dateFirstx,$dateLastxx), 'Penarikan_'.$dateFirstx.'_'.$dateLastxx.'.xlsx');
    }
}
