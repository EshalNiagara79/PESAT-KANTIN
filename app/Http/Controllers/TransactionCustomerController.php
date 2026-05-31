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
use App\Exports\TransactionCustomerExport;
use App\Exports\TransactionCustomerShowExport;

class TransactionCustomerController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if(Auth::user()->role != '0') {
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
        return view('transaction-customer',['dateFirst' => $dateFirst,'dateLast' => $dateLast]);
    }

    public function data(Request $r)
    {
        $idUser     = Auth::user()->id;
        $dateFirstx = $r->input('date_first');
        $dateLastxx = $r->input('date_last');
        $dateFirst  = date_format(date_create($dateFirstx), 'Y-m-d');
        $dateLastx  = Carbon::create($dateLastxx)->addDay();
        $dateLast   = date_format($dateLastx, 'Y-m-d');
        if($r->ajax())
        {
            $data = DB::table('transactions as a')
                ->join('sellers as b', 'a.id_canteen','=','b.id')
                ->join('buyers as c', 'a.id_buyer','=','c.id')
                ->select('a.id','b.canteen as name','a.amount','a.before_saldo','a.after_saldo','a.created_at')
                ->where('c.id_user', $idUser)
                ->whereBetween('a.created_at', [$dateFirst, $dateLast]);
            $dataCount = $data->count();
            $data      = $data->get();

            if(empty($dataCount))
            {
                $data_fix = [];
                return DataTables::of($data_fix)->make(true);
            }

            foreach ( $data as $d ) {
                $ca = date('d-m-Y H:i:s', strtotime($d->created_at));
                $amount = number_format($d->amount,0,",",".");
                $beforeSaldo = number_format($d->before_saldo,0,",",".");
                $afterSaldo = number_format($d->after_saldo,0,",",".");
                $data_fix[] = [
                    'id'          => $d->id,
                    'name'        => $d->name,
                    'amount'      => 'Rp'.$amount,
                    'beforeSaldo' => 'Rp'.$beforeSaldo,
                    'afterSaldo'  => 'Rp'.$afterSaldo,
                    'created_at'  => $ca
                ];
            }

            return DataTables::of($data_fix)
            ->addColumn('action', function($row) {
                $actionBtn = '
                    <a class="btn btn-sm btn-info" href="'.route('transaction-customer.show',['id' => $row['id']]).'"><i class="cil-book" style="font-weight:bold"></i></a>
                    ';
                return $actionBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function download(Request $r)
    {
        $dateFirstx = $r->input('date_first_d');
        $dateLastxx = $r->input('date_last_d');
        $dateFirst  = date_format(date_create($dateFirstx), 'Y-m-d');
        $dateLastx  = Carbon::create($dateLastxx)->addDay();
        $dateLast   = date_format($dateLastx, 'Y-m-d');

        $data = DB::table('transactions as a')
            ->join('sellers as b', 'a.id_canteen','=','b.id')
            ->join('buyers as c', 'a.id_buyer','=','c.id')
            ->select('a.id','b.canteen as name','a.amount','a.before_saldo','a.after_saldo','a.created_at')
            ->where('c.id_user', Auth::user()->id)
            ->whereBetween('a.created_at', [$dateFirst, $dateLast])->orderBy('a.created_at', 'desc')->get();

        return Excel::download(new TransactionCustomerExport($data,$dateFirstx,$dateLastxx), 'Transaksi_'.$dateFirstx.'_'.$dateLastxx.'.xlsx');
    }

    public function show($id)
    {
        $titleTr = DB::table('transactions as a')
            ->join('sellers as b', 'a.id_canteen','=','b.id')
            ->select('a.id','b.canteen as name','a.amount','a.before_saldo','a.after_saldo','a.created_at')
            ->where('a.id', $id)->first();
        $data = DB::table('transaction_items as a')->join('menus as b', 'a.id_menu','=','b.id')
            ->select('b.name','a.price','a.quantity','a.amount','a.created_at')
            ->where('a.id_transaction', $id)->get();

        return view('transaction-customer-show',['titleTr' => $titleTr,'data' => $data]);
    }

    public function download_show($id)
    {
        $titleTr = DB::table('transactions as a')
            ->join('sellers as b', 'a.id_canteen','=','b.id_user')
            ->select('a.id','b.canteen as name','a.amount','a.before_saldo','a.after_saldo','a.created_at')
            ->where('a.id', $id)->first();
        $data = DB::table('transaction_items as a')->join('menus as b', 'a.id_menu','=','b.id')
            ->select('b.name','a.price','a.quantity','a.amount','a.created_at')
            ->where('a.id_transaction', $id)->get();

        return Excel::download(new TransactionCustomerShowExport($titleTr,$data), 'TransaksiDetail_'.$titleTr->name.'-'.$titleTr->amount.'.xlsx');
    }
}
