<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CanteenCostExport;

class CanteenCostController extends Controller implements HasMiddleware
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
        $name = $r->input('name') ?? null;
        if($name) {
            $nd = DB::table('sellers as a')
            ->join('users as b', 'a.id_user','=','b.id')
            ->select('a.id','b.name','a.canteen')
            ->where('a.id', $name)->first();
        } else {
            $nd = null;
        }
        $month = $r->input('month') ?? now()->format('m-Y');
        $paid  = $r->input('paid') ?? null;
        return view('canteen-cost',['name' => $name,'nd' => $nd,'month' => $month,'paid' => $paid]);
    }

    public function data(Request $r)
    {
        $idCanteen = $r->input('name') ?? null;
        $monthx = $r->input('month');
        $paid = $r->input('paid') ?? null;
        if($r->ajax())
        {
            $monthxx = explode("-", $monthx);
            $month = $monthxx[0];
            $year = $monthxx[1];
            $datex = $year.'-'.$month.'-01';
            $month  = date_format(date_create($datex), 'Y-m-d');
            
            $data = DB::table('tr_canteen_costs as a')
                ->join('sellers as b', 'a.id_canteen','=','b.id')
                ->select('a.id','a.month','b.canteen','a.cost','a.paid','a.method','a.before_saldo_canteen','a.after_saldo_canteen','a.user','a.created_at','a.updated_at')
                ->where('a.month', $month);
            if($idCanteen) { $data = $data->where('a.id_canteen', $idCanteen); }
            if($paid) { $data = $data->where('a.paid', $paid); }
            $dataCount = $data->count();
            $data      = $data->get();

            if(empty($dataCount))
            {
                $data_fix = [];
                return DataTables::of($data_fix)->make(true);
            }

            foreach ( $data as $d ) {
                $monthxx = date('m-Y', strtotime($d->month));
                $monthx = array (
                    1 => 'Januari',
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
                $split = explode('-', $monthxx);
                $month = $monthx[ (int)$split[0] ] . ' ' . $split[1];

                if($d->updated_at) { $ca = date('d-m-Y H:i:s', strtotime($d->updated_at)); } else { $ca = date('d-m-Y H:i:s', strtotime($d->created_at)); }
                $cost = number_format($d->cost,0,",",".");
                $beforeSaldo = number_format($d->before_saldo_canteen,0,",",".");
                $afterSaldo = number_format($d->after_saldo_canteen,0,",",".");
                if($d->paid === 'Y') { $paid = '<i class="cil cil-check-circle" style="color: #04ff00; font-size: 25px;"></i>'; } else { $paid = '<i class="cil cil-x-circle" style="color: #ff00000; font-size: 25px;"></i>'; }
                switch ($d->method) {
                    case '0':
                        $method = 'Saldo';
                        break;
                    case '1':
                        $method = 'Uang Tunai';
                        break;
                    case '2':
                        $method = 'Tahe';
                        break;
                    default:
                        $method = NULL;
                        break;
                }
                $data_fix[] = [
                    'month'       => $month,
                    'canteen'     => $d->canteen,
                    'cost'        => 'Rp'.$cost,
                    'paid'        => $paid,
                    'paidShow'    => $d->paid,
                    'method'      => $method,
                    'beforeSaldo' => 'Rp'.$beforeSaldo,
                    'afterSaldo'  => 'Rp'.$afterSaldo,
                    'user'        => $d->user,
                    'created_at'  => $ca
                ];
            }

            return DataTables::of($data_fix)
            ->addColumn('action', function($row){
                $actionBtn = '
                    <button class="btn btn-sm btn-info" type="button" data-coreui-toggle="modal" data-coreui-target="#show" 
                    data-coreui-bulan="'.$row['month'].'" data-coreui-kantin="'.$row['canteen'].'" data-coreui-tagihan="'.$row['cost'].'" 
                    data-coreui-dibayar="'.$row['paidShow'].'" data-coreui-metode="'.$row['method'].'" data-coreui-sebelum="'.$row['beforeSaldo'].'" 
                    data-coreui-sesudah="'.$row['afterSaldo'].'" data-coreui-user="'.$row['user'].'" data-coreui-update="'.$row['created_at'].'">
                    <i class="cil-book" style="font-weight:bold"></i></button>
                    ';
                return $actionBtn;
            })
            ->rawColumns(['paid','action'])->make(true);
        }
    }

    public function name_search(Request $r)
    {
        if($r->ajax())
        {
            $data = DB::table('sellers as a')
                ->join('users as b', 'a.id_user','=','b.id')
                ->select('a.id','b.name','a.canteen')
                ->where('b.name','LIKE','%'.$r->term.'%')
                ->orWhere('a.canteen','LIKE','%'.$r->term.'%')
                ->paginate(10, ['*'], 'page', $r->page);

            return response()->json([$data]);
        }
    }

    public function store(Request $r)
    {
        $rules = [
            'name'   => 'required|integer',
            'month'  => 'required|string',
            'method' => 'required|integer',
        ];
    
        $messages = [
            'name.required'   => 'Nama wajib diisi',
            'name.integer'    => 'Nama tidak sesuai pilihan',
            'month.required'  => 'Bulan wajib diisi',
            'month.string'    => 'Bulan harus string',
            'method.required' => 'Metode wajib diisi',
            'method.integer'  => 'Metode tidak sesuai pilihan',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }
        
        $idCanteen = $r->input('name');
        $monthx = $r->input('month');
        $method = $r->input('method');
        $username = Auth::user()->username;

        $monthxx = explode("-", $monthx);
        $monthxx0 = $monthxx[0];
        $yearxx1 = $monthxx[1];
        $datex = $yearxx1.'-'.$monthxx0.'-01';
        $month  = date_format(date_create($datex), 'Y-m-d');
        
        $checkExistTrPaid = DB::table('tr_canteen_costs')->where([['id_canteen', $idCanteen],['month', $month],['paid', 'Y']])->count();

        if($checkExistTrPaid) {
            return redirect()->back()->with('error', 'Pembayaran Tagihan Gagal! Tagihan sudah terbayar!');
        }

        $d = DB::table('sellers')->select('id_user')->where('id',$idCanteen)->first();
        $checkExistTr = DB::table('tr_canteen_costs')->where([['id_canteen', $idCanteen],['month', $month]])->count();
        $canteenCost = DB::table('tm_canteen_costs')->select('cost')->first();

        if($method === '0') {
            $methodPay = 'Saldo';
            $afterSaldo = 0;
            $beforeSaldo = 0;
            $dbTrans = DB::transaction(function() use($idCanteen,$canteenCost,$d,$username,$month,$checkExistTr,&$beforeSaldo,&$afterSaldo) {
                $balanceApp = DB::table('balance_apps')->select('saldo')->lockForUpdate()->first();
                $afterSaldoBalance = $balanceApp->saldo - $canteenCost->cost;

                if($afterSaldoBalance < 0) {
                    return response()->json(['msg' => 'Pembayaran Tagihan Gagal! Saldo Top Up Tidak Cukup! Silahkan hubungi petugas Top Up']);
                }
                
                $balance = DB::table('balances')->select('saldo')->where('id_user', $d->id_user)->lockForUpdate()->first();
                $beforeSaldo = $balance->saldo;
                $beforeSaldoName = 'Rp'.number_format($beforeSaldo,0,",",".");
                $afterSaldo  = $beforeSaldo - $canteenCost->cost;
    
                if($afterSaldo < 0) {
                    return response()->json(['msg' => 'Pembayaran Tagihan Gagal! Saldo Kantin Tidak Cukup! Saldo Kantin Saat ini: '.$beforeSaldoName]);
                }

                DB::table('balances')->where('id_user', $d->id_user)->update([
                    'saldo'      => $afterSaldo,
                    'user'       => $username,
                    'updated_at' => now()
                ]);
                DB::table('balance_apps')->update([
                    'saldo'      => $afterSaldoBalance,
                    'user'       => $username,
                    'updated_at' => now()
                ]);

                if($checkExistTr) {
                    $idTCCost = DB::table('tr_canteen_costs')->select('id')->where([['id_canteen', $idCanteen],['month', $month]])->first();
                    $idTrCanteenCost = $idTCCost->id;
                    DB::table('tr_canteen_costs')->where('id',$idTrCanteenCost)->update([
                        'paid'                 => 'Y',
                        'method'               => '0',
                        'before_saldo_canteen' => $beforeSaldo,
                        'after_saldo_canteen'  => $afterSaldo,
                        'user'                 => $username,
                        'updated_at'           => now()
                    ]);
                } else {
                    $idTrCanteenCost = DB::table('tr_canteen_costs')->insertGetId([
                        'id_canteen'           => $idCanteen,
                        'month'                => $month,
                        'cost'                 => $canteenCost->cost,
                        'paid'                 => 'Y',
                        'method'               => '0',
                        'before_saldo_canteen' => $beforeSaldo,
                        'after_saldo_canteen'  => $afterSaldo,
                        'user'                 => $username,
                        'created_at'           => now()
                    ]);
                }

                DB::table('tr_topup_saldos')->insert([
                    'transaction' => 'canteen_cost',
                    'id_reff'     => $idTrCanteenCost,
                    'type'        => 'D',
                    'nominal'     => $canteenCost->cost,
                    'saldo'       => $afterSaldo,
                    'user'        => $username,
                    'created_at'  => now()
                ]);
            });
            if($dbTrans) {
                return redirect()->back()->with('error', $dbTrans->getData()->msg);
            }
        }

        if(in_array($method,['1','2'])) {
            if($method === '1') { $methodPay = 'Uang Tunai'; }
            if($method === '2') { $methodPay = 'Tahe'; }
            if($checkExistTr) {
                DB::table('tr_canteen_costs')->where([['id_canteen', $idCanteen],['month', $month]])->update([
                    'paid'                 => 'Y',
                    'method'               => $method,
                    'user'                 => $username,
                    'updated_at'           => now()
                ]);
            } else {
                DB::table('tr_canteen_costs')->insert([
                    'id_canteen'           => $idCanteen,
                    'month'                => $month,
                    'cost'                 => $canteenCost->cost,
                    'paid'                 => 'Y',
                    'method'               => $method,
                    'user'                 => $username,
                    'created_at'           => now()
                ]);
            }
        }

        $canteenCostName = 'Rp'.number_format($canteenCost->cost,0,",",".");
        $canteen = DB::table('sellers as a')->join('users as b', 'a.id_user','=','b.id')
            ->select('b.name','a.canteen','a.hp')->where('a.id', $idCanteen)->first();

        $monthAr = array (
            1 => 'Januari',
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
        $monthName = $monthAr[ (int)$monthxx0 ] . ' ' . $yearxx1;

        if($canteen->hp) {
            $wa = DB::table('tm_was')->first();
            $waMsg = $wa->cost;
            $waMsg = preg_replace("/%nama%/i", $canteen->name, $waMsg);
            $waMsg = preg_replace("/%kantin%/i", $canteen->canteen, $waMsg);
            $waMsg = preg_replace("/%tagihan%/i", $canteenCostName, $waMsg);
            $waMsg = preg_replace("/%bulan%/i", $monthName, $waMsg);
            $waMsg = preg_replace("/%metode%/i", $methodPay, $waMsg);
            
            DB::table('tr_was')->insert(['id_canteen' => $idCanteen,'wa' => $canteen->hp,'type' => 'cost','msg' => $waMsg, 'created_at' => now()]);
        }

        return redirect()->back()->with('success', 'Berhasil Pembayaran Tagihan '.$canteen->canteen.', bulan '.$monthName.'. Sebesar: '.$canteenCostName);
    }

    public function download(Request $r)
    {
        $idCanteen = $r->input('name_d') ?? null;
        $monthx = $r->input('month_d');
        $paid = $r->input('paid_d') ?? null;

        $monthxx = explode("-", $monthx);
        $monthxAr = $monthxx[0];
        $yearxAr = $monthxx[1];
        $datex = $yearxAr.'-'.$monthxAr.'-01';
        $month  = date_format(date_create($datex), 'Y-m-d');

        $monthAr = array (
            1 => 'Januari',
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
        $split = explode('-', $monthx);
        $monthName = $monthAr[ (int)$split[0] ] . ' ' . $split[1];

        $data = DB::table('tr_canteen_costs as a')
                ->join('sellers as b', 'a.id_canteen','=','b.id')
                ->select('a.month','b.canteen','a.cost','a.paid','a.method','a.before_saldo_canteen','a.after_saldo_canteen','a.user','a.created_at','a.updated_at')
                ->where('a.month', $month);
        if($idCanteen) { $data = $data->where('a.id_canteen', $idCanteen); }
        if($paid) { $data = $data->where('a.paid', $paid); }
        $data = $data->get();

        return Excel::download(new CanteenCostExport($data,$monthName), 'TagihanKantin_'.$monthName.'.xlsx');
    }
}
