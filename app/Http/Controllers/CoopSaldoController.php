<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CoopSaldoExport;

class CoopSaldoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if(Auth::user()->role != '4') {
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
        return view('coop-saldo',['dateFirst' => $dateFirst,'dateLast' => $dateLast]);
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
            $data = DB::table('tr_coop_it_saldos')
                ->select('transaction','type','nominal','saldo','user','created_at')
                ->where('section','coop')
                ->whereBetween('created_at', [$dateFirst, $dateLast]);
            $dataCount = $data->count();
            $data      = $data->get();

            if(empty($dataCount))
            {
                $data_fix = [];
                return DataTables::of($data_fix)->make(true);
            }

            foreach ( $data as $d ) {
                $ca = date('d-m-Y H:i:s', strtotime($d->created_at));
                switch ($d->transaction) {
                    case 'topup':
                        $transaction = 'Top Up';
                        break;
                    case 'topup_cancel':
                        $transaction = 'Pembatalan Top Up';
                        break;
                    case 'withdraw':
                        $transaction = 'Penarikan';
                        break;
                }
                switch ($d->type) {
                    case 'K':
                        $type = 'Masuk';
                        break;
                    case 'D':
                        $type = 'Keluar';
                        break;
                }
                $nominal = 'Rp'.number_format($d->nominal,0,",",".");
                $saldo = 'Rp'.number_format($d->saldo,0,",",".");
                $data_fix[] = [
                    'transaction' => $transaction,
                    'type'        => $type,
                    'nominal'     => $nominal,
                    'saldo'       => $saldo,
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

        $data = DB::table('tr_coop_it_saldos')
            ->select('transaction','type','nominal','saldo','user','created_at')
            ->where('section','coop')
            ->whereBetween('created_at', [$dateFirst, $dateLast])->orderBy('created_at', 'desc')->get();

        return Excel::download(new CoopSaldoExport($data,$dateFirstx,$dateLastxx), 'SaldoKoperasi_'.$dateFirstx.'_'.$dateLastxx.'.xlsx');
    }
}
