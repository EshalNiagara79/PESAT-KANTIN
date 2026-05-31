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
use App\Exports\TopUpCancelExport;

class TopUpCancelController extends Controller implements HasMiddleware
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

        $dateFirstx  = date_format(date_create($dateFirst), 'Y-m-d');
        $dateLastxx  = Carbon::create($dateLast)->addDay();
        $dateLastx   = date_format($dateLastxx, 'Y-m-d');
        $data = DB::table('tr_topup_cancels')
            ->whereBetween('created_at', [$dateFirstx, $dateLastx]);
        $totalSumx = $data->sum('price');
        $totalSum = 'Rp'.number_format($totalSumx,0,",",".");
        return view('topup-cancel',['dateFirst' => $dateFirst,'dateLast' => $dateLast,'totalSum' => $totalSum]);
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
            $data = DB::table('tr_topup_cancels as a')
                ->join('users as b', 'a.id_buyer','=','b.id')
                ->join('buyers as c', 'a.id_buyer','=','c.id_user')
                ->join('tm_role_positions as d', 'c.id_role_position','=','d.id')
                ->select('b.name','c.role','d.name as position','a.method','a.topup','a.before_topup','a.after_topup','a.price','a.before_saldo_app',
                'a.after_saldo_app','a.profit','a.profit_dept_it','a.profit_coop','a.before_dept_it','a.after_dept_it','a.before_coop',
                'a.after_coop','a.user','a.created_at')
                ->whereBetween('a.created_at', [$dateFirst, $dateLast]);
            $dataCount = $data->count();
            $data      = $data->get();

            if(empty($dataCount))
            {
                $dataFix = [];
                return DataTables::of($dataFix)->make(true);
            }

            foreach ( $data as $d ) {
                $ca = date('d-m-Y H:i:s', strtotime($d->created_at));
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
                switch ($d->method) {
                    case 'cash':
                        $method = 'Tunai';
                        break;
                    case 'transfer':
                        $method = 'Transfer';
                        break;
                    case 'qris':
                        $method = 'Qris';
                        break;
                    case 'savings':
                        $method = 'Tabungan';
                        break;
                }
                $topup = 'Rp'.number_format($d->topup,0,",",".");
                $beforeTopup = 'Rp'.number_format($d->before_topup,0,",",".");
                $afterTopup = 'Rp'.number_format($d->after_topup,0,",",".");
                $price = 'Rp'.number_format($d->price,0,",",".");
                $beforePrice = 'Rp'.number_format($d->before_saldo_app,0,",",".");
                $afterPrice = 'Rp'.number_format($d->after_saldo_app,0,",",".");
                $profit = 'Rp'.number_format($d->profit,0,",",".");
                $profitDeptIt = 'Rp'.number_format($d->profit_dept_it,0,",",".");
                $profitCoop = 'Rp'.number_format($d->profit_coop,0,",",".");
                $beforeDeptIt = 'Rp'.number_format($d->before_dept_it,0,",",".");
                $afterDeptIt = 'Rp'.number_format($d->after_dept_it,0,",",".");
                $beforeCoop = 'Rp'.number_format($d->before_coop,0,",",".");
                $afterCoop = 'Rp'.number_format($d->after_coop,0,",",".");
                $dataFix[] = [
                    'name'         => $d->name,
                    'role'         => $role,
                    'position'     => $d->position,
                    'method'       => $method,
                    'topup'        => $topup,
                    'beforeTopup'  => $beforeTopup,
                    'afterTopup'   => $afterTopup,
                    'price'        => $price,
                    'beforePrice'  => $beforePrice,
                    'afterPrice'   => $afterPrice,
                    'profit'       => $profit,
                    'profitDeptIt' => $profitDeptIt,
                    'profitCoop'   => $profitCoop,
                    'beforeDeptIt' => $beforeDeptIt,
                    'afterDeptIt'  => $afterDeptIt,
                    'beforeCoop'   => $beforeCoop,
                    'afterCoop'    => $afterCoop,
                    'user'         => $d->user,
                    'created_at'   => $ca
                ];
            }

            return DataTables::of($dataFix)
            ->addColumn('action', function($row){
                $actionBtn = '
                    <button class="btn btn-sm btn-info" type="button" data-coreui-toggle="modal" data-coreui-target="#show" 
                    data-coreui-nama="'.$row['name'].'" data-coreui-kelompok="'.$row['role'].'" data-coreui-posisi="'.$row['position'].'" 
                    data-coreui-metode="'.$row['method'].'" data-coreui-topup="'.$row['topup'].'" data-coreui-user="'.$row['user'].'" data-coreui-update="'.$row['created_at'].'" 
                    data-coreui-sebelum-topup="'.$row['beforeTopup'].'" data-coreui-sesudah-topup="'.$row['afterTopup'].'" 
                    data-coreui-harga="'.$row['price'].'" data-coreui-sebelum-harga="'.$row['beforePrice'].'" 
                    data-coreui-sesudah-harga="'.$row['afterPrice'].'" data-coreui-untung="'.$row['profit'].'" 
                    data-coreui-untung-deptit="'.$row['profitDeptIt'].'" data-coreui-untung-koperasi="'.$row['profitCoop'].'"
                    data-coreui-sebelum-deptit="'.$row['beforeDeptIt'].'" data-coreui-sesudah-deptit="'.$row['afterDeptIt'].'"
                    data-coreui-sebelum-koperasi="'.$row['beforeCoop'].'" data-coreui-sesudah-koperasi="'.$row['afterCoop'].'">
                    <i class="cil-book" style="font-weight:bold"></i></button>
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

        $data = DB::table('tr_topup_cancels as a')
                ->join('users as b', 'a.id_buyer','=','b.id')
                ->join('buyers as c', 'a.id_buyer','=','c.id_user')
                ->join('tm_role_positions as d', 'c.id_role_position','=','d.id')
                ->select('b.name','c.role','d.name as position','a.method','a.topup','a.before_topup','a.after_topup',
                'a.price','a.before_saldo_app','a.after_saldo_app','a.profit','a.profit_dept_it',
                'a.profit_coop','a.before_dept_it','a.after_dept_it','a.before_coop','a.after_coop',
                'a.user','a.created_at')
                ->whereBetween('a.created_at', [$dateFirst, $dateLast])->get();

        return Excel::download(new TopUpCancelExport($data,$dateFirstx,$dateLastxx), 'TopUpCancel_'.$dateFirstx.'_'.$dateLastxx.'.xlsx');
    }
}
