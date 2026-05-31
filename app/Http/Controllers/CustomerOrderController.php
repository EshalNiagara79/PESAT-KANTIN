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
use App\Exports\CustomerOrderExport;

class CustomerOrderController extends Controller implements HasMiddleware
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
        $idUser    = Auth::user()->id;
        $today     = now()->format('Y-m-d');
        $todayIndo = now()->format('d-m-Y');
        $dateFirst = $r->input('date_first') ?? $todayIndo;
        $dateLast  = $r->input('date_last') ?? $todayIndo;
        $dataCount = DB::table('transactions as a')
            ->join('sellers as b', 'a.id_canteen','=','b.id')
            ->where('b.id_user',$idUser)->whereDate('a.created_at',$today)->count();
        return view('customer-order',['dateFirst' => $dateFirst,'dateLast' => $dateLast,'dataCount' => $dataCount]);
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
                ->select('a.id','d.name','c.role','a.status_order','a.created_at','a.updated_at')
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
                $orderItem = null;
                $dItem = DB::table('transaction_items as a')->join('menus as b', 'a.id_menu','=','b.id')
                    ->select('b.name','a.quantity')->where('a.id_transaction', $d->id)->get();
                foreach ($dItem as $key => $di) {
                    if($key) {
                        $orderItem = $orderItem.'<br>'.$di->name.' -> <b>'.$di->quantity.'</b>';
                    } else {
                        $orderItem = $di->name.' -> <b>'.$di->quantity.'</b>';
                    }
                }
                $ca = date('d-m-Y H:i:s', strtotime($d->created_at));
                if($d->updated_at) {
                    $ua = date('d-m-Y H:i:s', strtotime($d->updated_at));
                } else { $ua = null; }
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
                switch ($d->status_order) {
                    case '0':
                        $statusOrderName = '<div class="text-warning">Belum</div>';
                        break;
                    case '1':
                        $statusOrderName = '<div class="text-success">Selesai</div>';
                        break;
                    case '2':
                        $statusOrderName = '<div class="text-danger">Dibatalkan</div>';
                        break;
                }
                $data_fix[] = [
                    'id'              => $d->id,
                    'name'            => $d->name,
                    'role'            => $role,
                    'orderItem'       => $orderItem,
                    'statusOrder'     => $d->status_order,
                    'statusOrderName' => $statusOrderName,
                    'created_at'      => $ca,
                    'updated_at'      => $ua
                ];
            }
            
            return DataTables::of($data_fix)
            ->addColumn('action', function($row) {
                $finishBtn = '<button class="btn btn-sm btn-success" type="button" data-coreui-toggle="modal" data-coreui-target="#finishOrder" data-coreui-id="'.$row['id'].'" data-coreui-nama="'.$row['name'].'" data-coreui-pesanan="'.$row['orderItem'].'"><i class="cil-check" style="font-weight:bold"></i></button>';
                $cancelBtn = '<button class="btn btn-sm btn-danger" type="button" data-coreui-toggle="modal" data-coreui-target="#cancelOrder" data-coreui-id="'.$row['id'].'" data-coreui-nama="'.$row['name'].'" data-coreui-pesanan="'.$row['orderItem'].'"><i class="cil-x" style="font-weight:bold"></i></button>';
                $actionBtn = null;
                if($row['statusOrder'] === '0') {
                    $actionBtn = $finishBtn.' '.$cancelBtn;
                }
                if($row['statusOrder'] === '1') {
                    $actionBtn = $cancelBtn;
                }
                return $actionBtn;
            })
            ->rawColumns(['action','orderItem','statusOrderName'])
            ->make(true);
        }
    }

    public function data_check_plus($old)
    {
        $idUser = Auth::user()->id;
        $today = now()->format('Y-m-d');
        $dataCount = DB::table('transactions as a')
            ->join('sellers as b', 'a.id_canteen','=','b.id')
            ->where('b.id_user',$idUser)->whereDate('a.created_at',$today)->count();
        if($dataCount > $old) {
            $diff = $dataCount - $old;
            $msg = 'new';
        } else {
            $diff = null;
            $msg  = null;
        }
        return response()->json([
            'msg'    => $msg,
            'diff'   => $diff,
            'dCount' => $dataCount
        ]);
    }

    public function finish(Request $r)
    {
        $id = $r->input('id');
        DB::table('transactions')->where('id',$id)->update([
            'status_order' => '1',
            'updated_at'   => now()
        ]);
        return redirect()->back()->with('success', 'Pesanan berhasil diselesaikan!');
    }

    public function cancel_order(Request $r)
    {
        $idUser = Auth::user()->id;
        $id = $r->input('id');
        $now = now();
        $dt = DB::table('transactions')
            ->select('id_canteen','id_buyer','amount_ori','amount')
            ->where('id',$id)->first();
        $trDistBase = DB::table('tr_distributions')
            ->select('account','nominal')
            ->where([['id_transaction',$id],['type','K']]);
        $trDistCount = $trDistBase->count();
        if($trDistCount) {
            $trDist = $trDistBase->get();
        }
        $buyer = DB::table('buyers')->select('id_user')->where('id',$dt->id_buyer)->first();

        $ds = DB::table('balances')->select('saldo')->where('id_user',$idUser)->first();
        $saldoSeller = $ds->saldo - $dt->amount_ori;
        if($saldoSeller < 0) {
            $saldoBeforeSellerName = number_format($ds->saldo,0,",",".");
            return redirect()->back()->with('error', 'Pembatalan Pesanan Gagal! Saldo Tidak Cukup! Saldo Saat ini: '.$saldoBeforeSellerName);
        }
        if($trDistCount) {
            $bd = DB::table('balance_distributions')->select('dept_it','cooperative')->first();
            foreach ($trDist as $td) {
                if($td->account === 'coop') {
                    $coopNominal = $td->nominal;
                }
                if($td->account === 'it') {
                    $itNominal = $td->nominal;
                }
            }
            $coopMin = $bd->cooperative - $coopNominal;
            $itMin = $bd->dept_it - $itNominal;
            DB::table('balance_distributions')->update([
                'dept_it'     => $itMin,
                'cooperative' => $coopMin,
                'updated_at'  => $now
            ]);
            DB::table('tr_distributions')->insert([
                'id_transaction' => $id,
                'account'        => 'coop',
                'type'           => 'D',
                'nominal'        => $coopNominal,
                'saldo'          => $coopMin,
                'user'           => 'cancel',
                'created_at'     => now()
            ]);
            DB::table('tr_distributions')->insert([
                'id_transaction' => $id,
                'account'        => 'it',
                'type'           => 'D',
                'nominal'        => $itNominal,
                'saldo'          => $itMin,
                'user'           => 'cancel',
                'created_at'     => now()
            ]);
        }
        $db = DB::table('balances')->select('saldo')->where('id_user',$buyer->id_user)->first();
        $saldoBuyer = $db->saldo + $dt->amount;
        DB::table('balances')->where('id_user',$idUser)->update([
            'saldo'      => $saldoSeller,
            'updated_at' => $now
        ]);
        DB::table('balances')->where('id_user',$buyer->id_user)->update([
            'saldo'      => $saldoBuyer,
            'updated_at' => $now
        ]);
        DB::table('transaction_cancels')->insert([
            'id_transaction'       => $id,
            'id_canteen'           => $dt->id_canteen,
            'id_buyer'             => $dt->id_buyer,
            'amount'               => $dt->amount,
            'before_saldo_canteen' => $ds->saldo,
            'after_saldo_canteen'  => $saldoSeller,
            'before_saldo_buyer'   => $db->saldo,
            'after_saldo_buyer'    => $saldoBuyer,
            'created_at'           => $now
        ]);
        DB::table('transactions')->where('id',$id)->update([
            'status_order' => '2',
            'updated_at'   => $now
        ]);
        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan! Saldo pembeli berhasil dikembalikan!');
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
                ->select('a.id','d.name','c.role','a.status_order','a.created_at','a.updated_at')
                ->where('b.id_user', $idUser)
                ->whereBetween('a.created_at', [$dateFirst, $dateLast])->orderBy('a.created_at', 'desc');
        $dataCount = $data->count();
        $data = $data->get();
        
        $dataFix = [];
        if($dataCount) {
            foreach ($data as $d) {
                $orderItem = null;
                $dItem = DB::table('transaction_items as a')->join('menus as b', 'a.id_menu','=','b.id')
                    ->select('b.name','a.quantity')->where('a.id_transaction', $d->id)->get();
                foreach ($dItem as $key => $di) {
                    if($key) {
                        $orderItem = $orderItem.'
'.$di->name.' -> '.$di->quantity;
                    } else {
                        $orderItem = $di->name.' -> '.$di->quantity;
                    }
                }
                $ca = date('d-m-Y H:i:s', strtotime($d->created_at));
                if($d->updated_at) {
                    $ua = date('d-m-Y H:i:s', strtotime($d->updated_at));
                } else { $ua = null; }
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
                switch ($d->status_order) {
                    case '0':
                        $statusOrderName = 'Belum';
                        break;
                    case '1':
                        $statusOrderName = 'Selesai';
                        break;
                    case '2':
                        $statusOrderName = 'Dibatalkan';
                        break;
                }
                $dataFix[] = [
                    'name'            => $d->name,
                    'role'            => $role,
                    'orderItem'       => $orderItem,
                    'statusOrderName' => $statusOrderName,
                    'created_at'      => $ca,
                    'updated_at'      => $ua
                ];
            }
        }
        $dataCollect = collect($dataFix);

        return Excel::download(new CustomerOrderExport($dataCollect,$dateFirstx,$dateLastxx), 'Pesanan_'.$c->canteen.'_'.$dateFirstx.'_'.$dateLastxx.'.xlsx');
    }
}
