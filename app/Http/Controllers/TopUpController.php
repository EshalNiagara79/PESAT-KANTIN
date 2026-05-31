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
use App\Exports\TopUpExport;


class TopUpController extends Controller implements HasMiddleware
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
        $method = $r->input('method') ?? NULL;
        $username = $r->input('username') ?? NULL;
        // $positions = DB::table('tm_role_positions')->select('id','name')->where('active','Y')->orderBy('name')->get();
        $topUp = DB::table('tm_topups')->select('id','topup','price')->orderBy('orderby')->get();
        $listUser = DB::table('tr_topup')->distinct()->get(['user']);

        $dateFirstx  = date_format(date_create($dateFirst), 'Y-m-d');
        $dateLastxx  = Carbon::create($dateLast)->addDay();
        $dateLastx   = date_format($dateLastxx, 'Y-m-d');
        $data = DB::table('tr_topup')
            ->whereBetween('created_at', [$dateFirstx, $dateLastx]);
        if($method) { $data = $data->where('method',$method); }
        if($username) { $data = $data->where('user',$username); }
        $topupSumx = $data->sum('topup');
        $totalSumx = $data->sum('price');
        $profitSumx = $data->sum('profit');
        $topupSum = 'Rp'.number_format($topupSumx,0,",",".");
        $totalSum = 'Rp'.number_format($totalSumx,0,",",".");
        $profitSum = 'Rp'.number_format($profitSumx,0,",",".");
        // return view('topup',['dateFirst' => $dateFirst,'dateLast' => $dateLast,'positions' => $positions,'topUp' => $topUp]);
        return view('topup',['dateFirst' => $dateFirst,'dateLast' => $dateLast,'topUp' => $topUp,
            'listUser' => $listUser,'method' => $method,'username' => $username,'topupSum' => $topupSum,
            'totalSum' => $totalSum,'profitSum' => $profitSum]);
    }

    public function data(Request $r)
    {
        $dateFirstx = $r->input('date_first');
        $dateLastxx = $r->input('date_last');
        $dateFirst  = date_format(date_create($dateFirstx), 'Y-m-d');
        $dateLastx  = Carbon::create($dateLastxx)->addDay();
        $dateLast   = date_format($dateLastx, 'Y-m-d');
        $methodx    = $r->input('method') ?? null;
        $username   = $r->input('username') ?? null;
        if($r->ajax())
        {
            $data = DB::table('tr_topup as a')
                ->join('users as b', 'a.id_buyer','=','b.id')
                ->join('buyers as c', 'a.id_buyer','=','c.id_user')
                ->join('tm_role_positions as d', 'c.id_role_position','=','d.id')
                ->select('a.id','b.name','c.role','d.name as position','a.method','a.topup','a.before_topup','a.after_topup','a.price','a.before_saldo_app',
                'a.after_saldo_app','a.profit','a.profit_dept_it','a.profit_coop','a.before_dept_it','a.after_dept_it','a.before_coop',
                'a.after_coop','a.user','a.created_at')
                ->whereBetween('a.created_at', [$dateFirst, $dateLast]);
            if($methodx) { $data = $data->where('a.method',$methodx); }
            if($username) { $data = $data->where('a.user',$username); }
            $dataCount = $data->count();
            $data      = $data->get();

            if(empty($dataCount))
            {
                $data_fix = [];
                return DataTables::of($data_fix)->make(true);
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
                $data_fix[] = [
                    'id'           => $d->id,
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

            return DataTables::of($data_fix)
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
                    <button class="btn btn-sm btn-danger" type="button" data-coreui-toggle="modal" data-coreui-target="#cancel" 
                    data-coreui-id="'.$row['id'].'" data-coreui-name="'.$row['name'].'" data-coreui-position="'.$row['position'].'"
                    data-coreui-topup="'.$row['topup'].'"><i class="cil-x" style="font-weight:bold"></i></button>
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
        $methodx    = $r->input('method_d') ?? null;
        $username   = $r->input('username_d') ?? null;

        $data = DB::table('tr_topup as a')
                ->join('users as b', 'a.id_buyer','=','b.id')
                ->join('buyers as c', 'a.id_buyer','=','c.id_user')
                ->join('tm_role_positions as d', 'c.id_role_position','=','d.id')
                ->select('b.name','c.role','d.name as position','a.method','a.topup','a.before_topup','a.after_topup',
                'a.price','a.before_saldo_app','a.after_saldo_app','a.profit','a.profit_dept_it',
                'a.profit_coop','a.before_dept_it','a.after_dept_it','a.before_coop','a.after_coop',
                'a.user','a.created_at')
                ->whereBetween('a.created_at', [$dateFirst, $dateLast]);
        if($methodx) { $data = $data->where('a.method',$methodx); }
        if($username) { $data = $data->where('a.user',$username); }
        $data = $data->get();

        return Excel::download(new TopUpExport($data,$dateFirstx,$dateLastxx), 'TopUp_'.$dateFirstx.'_'.$dateLastxx.'.xlsx');
    }

    public function pos_search(Request $r)
    {
        if($r->ajax())
        {
            $data = DB::table('tm_role_positions')
                ->select('id','name')
                ->where([['active', 'Y'],['name','LIKE','%'.$r->term.'%']])
                ->paginate(10, ['*'], 'page', $r->page);

            return response()->json([$data]);
        }
    }

    public function name_search(Request $r)
    {
        $pos = $r->input('pos');
        if($r->ajax())
        {
            if(!$pos) {
                return response()->json('Silahkan pilih dahulu Posisi !!!', 404);
            }
            $data = DB::table('buyers as a')
                ->join('users as b', 'a.id_user','=','b.id')
                ->select('b.id','b.name')
                ->where([['a.id_role_position', $pos],['b.name','LIKE','%'.$r->term.'%']])
                ->whereNull('a.deleted_at')
                ->paginate(10, ['*'], 'page', $r->page);

            return response()->json([$data]);
        }
    }

    public function store(Request $r)
    {
        $rules = [
            'position' => 'required|integer',
            'name'     => 'required|integer',
            'method'   => 'required|string',
            'nominal'  => 'required|integer',
        ];
    
        $messages = [
            'posotion.required' => 'Posisi wajib diisi',
            'posotion.integer'  => 'Posisi tidak sesuai pilihan',
            'name.required'     => 'Nama wajib diisi',
            'name.integer'      => 'Nama tidak sesuai pilihan',
            'method.required'   => 'Metode wajib diisi',
            'method.string'     => 'Metode tidak sesuai pilihan',
            'nominal.required'  => 'Nominal wajib diisi',
            'nominal.integer'   => 'Nominal tidak sesuai pilihan',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }
        
        $name = $r->input('name');
        $method = $r->input('method');
        $nominalInput = $r->input('nominal');

        $nominalData = DB::table('tm_topups')->select('topup','price','profit')->where('id', $nominalInput)->first();
        $topup = $nominalData->topup;
        $price = $nominalData->price;
        $profit = $nominalData->profit;
        $dBuyer = DB::table('users')->select('name')->where('id', $name)->first();
        $pd = DB::table('tm_percent_distribution_topups')->select('percent_dept_it','percent_cooperative')->first();
        DB::transaction(function() use($name,$method,$topup,$price,$profit,$pd) {
            $balanceApp = DB::table('balance_apps')->select('saldo','dept_it','cooperative')->lockForUpdate()->first();
            $beforeBuyer = DB::table('balances')->select('saldo')->where('id_user', $name)->lockForUpdate()->first();
            
            $afterTopup = $beforeBuyer->saldo + $topup;
            
            $profitIt = ($profit * $pd->percent_dept_it) / 100;
            $profitCoop = ($profit * $pd->percent_cooperative) / 100;
            $balanceSaldo = $balanceApp->saldo + $topup;
            $balanceIt = $balanceApp->dept_it + $profitIt;
            $balanceCoop = $balanceApp->cooperative + $profitCoop;
    
            DB::table('balance_apps')->update([
                'saldo'       => $balanceSaldo,
                'dept_it'     => $balanceIt,
                'cooperative' => $balanceCoop,
                'user'        => Auth::user()->username,
                'updated_at'  => now()
            ]);
    
            DB::table('balances')->where('id_user', $name)->update([
                'saldo'      => $afterTopup,
                'user'       => Auth::user()->username,
                'updated_at' => now()
            ]);

            $idTrTopup = DB::table('tr_topup')->insertGetId([
                'id_buyer'         => $name,
                'method'           => $method,
                'topup'            => $topup,
                'before_topup'     => $beforeBuyer->saldo,
                'after_topup'      => $afterTopup,
                'price'            => $price,
                'before_saldo_app' => $balanceApp->saldo,
                'after_saldo_app'  => $balanceSaldo,
                'profit'           => $profit,
                'profit_dept_it'   => $profitIt,
                'profit_coop'      => $profitCoop,
                'before_dept_it'   => $balanceApp->dept_it,
                'after_dept_it'    => $balanceIt,
                'before_coop'      => $balanceApp->cooperative,
                'after_coop'       => $balanceCoop,
                'user'             => Auth::user()->username,
                'created_at'       => now()
            ]);
    
            DB::table('tr_topup_saldos')->insert([
                'transaction' => 'topup',
                'id_reff'     => $idTrTopup,
                'type'        => 'K',
                'nominal'     => $topup,
                'saldo'       => $balanceSaldo,
                'user'        => Auth::user()->username,
                'created_at'  => now()
            ]);

            DB::table('tr_coop_it_saldos')->insert([
                'transaction' => 'topup',
                'section'     => 'it',
                'id_reff'     => $idTrTopup,
                'type'        => 'K',
                'nominal'     => $profitIt,
                'saldo'       => $balanceIt,
                'user'        => Auth::user()->username,
                'created_at'  => now()
            ]);
            DB::table('tr_coop_it_saldos')->insert([
                'transaction' => 'topup',
                'section'     => 'coop',
                'id_reff'     => $idTrTopup,
                'type'        => 'K',
                'nominal'     => $profitCoop,
                'saldo'       => $balanceCoop,
                'user'        => Auth::user()->username,
                'created_at'  => now()
            ]);
        });
        $topupName = 'Rp'.number_format($topup,0,",",".");        

        return redirect()->back()->with('success', 'Berhasil Top Up kepada '.$dBuyer->name.'. Sebesar: '.$topupName);
    }

    public function cancel(Request $r)
    {
        $id = $r->input('id');
        if(!$id) {
            return redirect()->back()->with('error', 'Gagal !!! ID kosong!');
        }

        $check = DB::table('tr_topup_cancels')->where('id_tr_topup',$id)->count();
        if($check) {
            return redirect()->back()->with('error', 'Gagal !!! Data sudah di proses!');
        }

        $d = DB::table('tr_topup')->where('id',$id)->first();
        $dBuyer = DB::table('users')->select('name')->where('id', $d->id_buyer)->first();
        $topupName = 'Rp'.number_format($d->topup,0,",",".");

        DB::transaction(function() use($d) {
            $balanceApp = DB::table('balance_apps')->select('saldo','dept_it','cooperative')->lockForUpdate()->first();
            $beforeBuyer = DB::table('balances')->select('saldo')->where('id_user', $d->id_buyer)->lockForUpdate()->first();
            
            $afterTopup = $beforeBuyer->saldo - $d->topup;
            
            $profitIt = $d->profit_dept_it;
            $profitCoop = $d->profit_coop;
            $balanceSaldo = $balanceApp->saldo - $d->topup;
            $balanceIt = $balanceApp->dept_it - $profitIt;
            $balanceCoop = $balanceApp->cooperative - $profitCoop;
    
            DB::table('balance_apps')->update([
                'saldo'       => $balanceSaldo,
                'dept_it'     => $balanceIt,
                'cooperative' => $balanceCoop,
                'user'        => Auth::user()->username,
                'updated_at'  => now()
            ]);
    
            DB::table('balances')->where('id_user', $d->id_buyer)->update([
                'saldo'      => $afterTopup,
                'user'       => Auth::user()->username,
                'updated_at' => now()
            ]);

            $idTrTopup = DB::table('tr_topup_cancels')->insertGetId([
                'id_tr_topup'      => $d->id,
                'id_buyer'         => $d->id_buyer,
                'method'           => $d->method,
                'topup'            => $d->topup,
                'before_topup'     => $beforeBuyer->saldo,
                'after_topup'      => $afterTopup,
                'price'            => $d->price,
                'before_saldo_app' => $balanceApp->saldo,
                'after_saldo_app'  => $balanceSaldo,
                'profit'           => $d->profit,
                'profit_dept_it'   => $profitIt,
                'profit_coop'      => $profitCoop,
                'before_dept_it'   => $balanceApp->dept_it,
                'after_dept_it'    => $balanceIt,
                'before_coop'      => $balanceApp->cooperative,
                'after_coop'       => $balanceCoop,
                'user'             => Auth::user()->username,
                'created_at'       => now()
            ]);
    
            DB::table('tr_topup_saldos')->insert([
                'transaction' => 'topup_cancel',
                'id_reff'     => $idTrTopup,
                'type'        => 'D',
                'nominal'     => $d->topup,
                'saldo'       => $balanceSaldo,
                'user'        => Auth::user()->username,
                'created_at'  => now()
            ]);

            DB::table('tr_coop_it_saldos')->insert([
                'transaction' => 'topup_cancel',
                'section'     => 'it',
                'id_reff'     => $idTrTopup,
                'type'        => 'D',
                'nominal'     => $profitIt,
                'saldo'       => $balanceIt,
                'user'        => Auth::user()->username,
                'created_at'  => now()
            ]);
            DB::table('tr_coop_it_saldos')->insert([
                'transaction' => 'topup_cancel',
                'section'     => 'coop',
                'id_reff'     => $idTrTopup,
                'type'        => 'D',
                'nominal'     => $profitCoop,
                'saldo'       => $balanceCoop,
                'user'        => Auth::user()->username,
                'created_at'  => now()
            ]);
        });

        return redirect()->back()->with('success', 'Berhasil membatalkan Top Up '.$dBuyer->name.'. Sebesar: '.$topupName);
    }

    // public function gen_data()
    // {
    //     $data = DB::table('tr_topup')
    //         ->select('id','profit_dept_it','profit_coop','after_dept_it','after_coop','user','created_at')
    //         ->get();

    //     foreach ($data as $d) {
    //         DB::table('tr_coop_it_saldos')->insert([
    //             'transaction' => 'topup',
    //             'section'     => 'it',
    //             'id_reff'     => $d->id,
    //             'type'        => 'K',
    //             'nominal'     => $d->profit_dept_it,
    //             'saldo'       => $d->after_dept_it,
    //             'user'        => $d->user,
    //             'created_at'  => $d->created_at,
    //         ]);
    //         DB::table('tr_coop_it_saldos')->insert([
    //             'transaction' => 'topup',
    //             'section'     => 'coop',
    //             'id_reff'     => $d->id,
    //             'type'        => 'K',
    //             'nominal'     => $d->profit_coop,
    //             'saldo'       => $d->after_coop,
    //             'user'        => $d->user,
    //             'created_at'  => $d->created_at,
    //         ]);
    //     }
    // }
}
