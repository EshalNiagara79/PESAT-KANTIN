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
use App\Exports\TransactionExport;
use App\Exports\TransactionShowExport;

class TransactionController extends Controller implements HasMiddleware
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
        return view('transaction',['dateFirst' => $dateFirst,'dateLast' => $dateLast]);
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
                ->join('users as d', 'c.id_user','=','d.id')
                ->select('a.id','d.name','c.role','a.amount','a.created_at')
                ->where('b.id_user', $idUser)
                ->whereBetween('a.created_at', [$dateFirst, $dateLast]);
            $dataCount = $data->count();
            $data      = $data->get();

            if(empty($dataCount))
            {
                $data_fix = [];
                return DataTables::of($data_fix)->make(true);
            }

            foreach ($data as $d) {
                $ca = date('d-m-Y H:i:s', strtotime($d->created_at));
                $amount = number_format($d->amount,0,",",".");
                switch ($d->role) {
                    case '0':
                        $role = 'Siswa';
                        break;
                    case '1':
                        $role = 'Guru';
                        break;
                    case '2':
                        $role = 'Pimpinan';
                        break;
                    case '3':
                        $role = 'Lainnya';
                        break;
                    case '4':
                        $role = 'Karyawan';
                        break;
                }
                $data_fix[] = [
                    'id'          => $d->id,
                    'name'        => $d->name,
                    'role'        => $role,
                    'amount'      => 'Rp'.$amount,
                    'created_at'  => $ca
                ];
            }

            return DataTables::of($data_fix)
            ->addColumn('action', function($row) {
                $actionBtn = '
                    <a class="btn btn-sm btn-info" href="'.route('transaction.show',['id' => $row['id']]).'"><i class="cil-book" style="font-weight:bold"></i></a>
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
        $idUser = Auth::user()->id;

        $c = DB::table('sellers')->select('canteen')->where('id_user',$idUser)->first();
        $data = DB::table('transactions as a')
                ->join('sellers as b', 'a.id_canteen','=','b.id')
                ->join('buyers as c', 'a.id_buyer','=','c.id')
                ->join('users as d', 'c.id_user','=','d.id')
                ->select('d.name','c.role','a.amount','a.created_at')
                ->where('b.id_user', $idUser)
                ->whereBetween('a.created_at', [$dateFirst, $dateLast])->orderBy('a.created_at', 'desc')->get();

        return Excel::download(new TransactionExport($data,$dateFirstx,$dateLastxx), 'Transaksi_'.$c->canteen.'_'.$dateFirstx.'_'.$dateLastxx.'.xlsx');
    }

    public function show($id)
    {
        $titleTr = DB::table('transactions as a')
            ->join('buyers as b', 'a.id_buyer','=','b.id')
            ->join('users as c', 'b.id_user','=','c.id')
            ->select('a.id','c.name','b.role','a.amount','a.created_at')
            ->where('a.id', $id)->first();
        $data = DB::table('transaction_items as a')->join('menus as b', 'a.id_menu','=','b.id')
            ->select('b.name','a.price','a.quantity','a.amount','a.created_at')
            ->where('a.id_transaction', $id)->get();

        return view('transaction-show',['titleTr' => $titleTr,'data' => $data]);
    }

    public function download_show($id)
    {
        $titleTr = DB::table('transactions as a')
            ->join('buyers as b', 'a.id_buyer','=','b.id')
            ->join('users as c', 'b.id_user','=','c.id')
            ->join('sellers as d', 'a.id_canteen','=','d.id')
            ->select('d.canteen','c.name','b.role','a.amount','a.created_at')
            ->where('a.id', $id)->first();
        $data = DB::table('transaction_items as a')->join('menus as b', 'a.id_menu','=','b.id')
            ->select('b.name','a.price','a.quantity','a.amount','a.created_at')
            ->where('a.id_transaction', $id)->get();

        return Excel::download(new TransactionShowExport($titleTr,$data), 'TransaksiDetail_'.$titleTr->canteen.'_'.$titleTr->name.'-'.$titleTr->amount.'.xlsx');
    }
}
