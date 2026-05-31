<?php

namespace App\Http\Controllers;

use Closure;
use Exception;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class GenerateSaldoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if(Auth::user()->role != '3') {
                    return redirect()->route('home');
                }
                return $next($request);
            },
        ];
    }

    public function index()
    {
        $positions = DB::table('tm_role_positions')->get();
        $levels = DB::table('tm_position_levels')->get();
        $schools = DB::table('tm_position_schools')->get();
        $topups = DB::table('tm_topups')->get();
        return view('generate-saldo',['positions' => $positions,'levels' => $levels,'schools' => $schools,
            'topups' => $topups]);
    }

    public function data(Request $r)
    {
        if($r->ajax())
        {
            $data = DB::table('generate_saldos')
                ->select('school','level','position','method','status','process_done','remark','created_at');
            $dataCount = $data->count();
            $data      = $data->get();
            if(empty($dataCount))
            {
                $dataFix = [];
                return DataTables::of($dataFix)->make(true);
            }

            foreach ( $data as $d ) {
                $ca = date('d-m-Y H:i:s', strtotime($d->created_at));
                if($d->process_done) {
                    $pd = date('d-m-Y H:i:s', strtotime($d->process_done));
                } else {
                    $pd = null;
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
                $dataFix[] = [
                    'school'      => $d->school,
                    'level'       => $d->level,
                    'position'    => $d->position,
                    'method'      => $method,
                    'status'      => $d->status,
                    'processDone' => $pd,
                    'remark'      => $d->remark,
                    'created_at'  => $ca
                ];
            }

            return DataTables::of($dataFix)->make(true);
        }
    }

    public function store(Request $r)
    {
        $rules = [
            'school'   => 'required|string',
            'level'    => 'required|string',
            'position' => 'required|string',
            'method'   => 'required|string',
            'topup'    => 'required|integer',
        ];
    
        $messages = [
            'school.required'   => 'Sekolah wajib diisi',
            'school.string'     => 'Sekolah harus berupa string',
            'level.required'    => 'Level wajib diisi',
            'level.string'      => 'Level harus berupa string',
            'position.required' => 'Posisi wajib diisi',
            'position.string'   => 'Posisi harus berupa string',
            'method.required'   => 'Metode wajib diisi',
            'method.string'     => 'Metode harus berupa string',
            'topup.required'    => 'Topup wajib diisi',
            'topup.integer'     => 'Topup harus berupa angka',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }

        $school   = $r->input('school');
        $level    = $r->input('level');
        $position = $r->input('position');
        $method   = $r->input('method');
        $topup    = $r->input('topup');

        $process = null;
        $tu = DB::table('tm_topups')->select('topup','price','profit')->where('id',$topup)->first(); 
        $data = DB::table('buyers as a')
            ->join('tm_role_positions as b', 'a.id_role_position','=','b.id')
            ->select('a.id_user')
            ->whereNotNull('a.rfid')
            ->where([['a.block','N'],['b.active','Y']]);
        if($level === 'all' && $position === 'all') {
            $process = 'Y';
            $data = $data->where('b.school',$school);
        }
        if($level != 'all' && $position === 'all') {
            $process = 'Y';
            $data = $data->where([['b.school',$school],['b.level',$level]]);
        }
        if($level != 'all' && $position != 'all') {
            $process = 'Y';
            $data = $data->where([['b.school',$school],['b.level',$level],['b.code',$position]]);
        }
        $data = $data->get();
        
        if($process) {
            $pd = DB::table('tm_percent_distribution_topups')->select('percent_dept_it','percent_cooperative')->first();
            $idGen = DB::table('generate_saldos')->insertGetId([
                'school'     => $school,
                'level'      => $level,
                'position'   => $position,
                'method'     => $method,
                'topup'      => $tu->topup,
                'profit'     => $tu->profit,
                'created_at' => now()
            ]);

            $topup = $tu->topup;
            $price = $tu->price;
            $profit = $tu->profit;
            foreach ($data as $d) {
                $idUserBuyer = $d->id_user;
                try {
                    DB::transaction(function() use($idUserBuyer,$method,$topup,$price,$profit,$pd) {
                        $balanceApp = DB::table('balance_apps')->select('saldo','dept_it','cooperative')->lockForUpdate()->first();
                        $beforeBuyer = DB::table('balances')->select('saldo')->where('id_user', $idUserBuyer)->lockForUpdate()->first();
                        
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
                
                        DB::table('balances')->where('id_user', $idUserBuyer)->update([
                            'saldo'      => $afterTopup,
                            'user'       => Auth::user()->username,
                            'updated_at' => now()
                        ]);

                        $idTrTopup = DB::table('tr_topup')->insertGetId([
                            'id_buyer'         => $idUserBuyer,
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
                    });
                } catch (Exception $e) {
                    $errorMsg = 'Gagal di ID '.$idUserBuyer.' - '.$e->getMessage();
                    DB::table('generate_saldos')->where('id',$idGen)->update([
                        'status'       => 'fail',
                        'remark'       => $errorMsg,
                        'process_done' => now()
                    ]);
                    return redirect()->back()->with('error', 'Gagal di ID '.$idUserBuyer);
                }
            }

            DB::table('generate_saldos')->where('id',$idGen)->update([
                'status'       => 'done',
                'process_done' => now()
            ]);
            return redirect()->back()->with('success', 'Berhasil generate!');
        }
        
        return redirect()->back()->with('error', 'Tidak ada data yang di generate!');
    }

    public function update_class()
    {
        $data = DB::table('kelas_baru')->get();

        foreach ($data as $d) {
            $k = DB::table('tm_role_positions')->select('id')->where('code',$d->kelas_baru)->first();
            DB::table('buyers')->where('id_user',$d->id)->update(['id_role_position' => $k->id]);
        }
        return response()->json('Berhasil');
    }

    public function update_histori()
    {
        $data = DB::table('tr_topup')->where('id','>',604)->get();

        foreach ($data as $d) {
            $id = $d->id - 1;
            $beforeSaldoApp = $d->before_saldo_app - 50000;
            $afterSaldoApp = $d->after_saldo_app - 50000;
            $beforeDeptIt = $d->before_dept_it - 250;
            $afterDeptIt = $d->after_dept_it - 250;
            $beforeCoop = $d->before_coop - 750;
            $afterCoop = $d->after_coop - 750;
            DB::table('tr_topup')->where('id',$d->id)->update([
                'id' => $id,
                'before_saldo_app' => $beforeSaldoApp,
                'after_saldo_app' => $afterSaldoApp,
                'before_dept_it' => $beforeDeptIt,
                'after_dept_it' => $afterDeptIt,
                'before_coop' => $beforeCoop,
                'after_coop' => $afterCoop,
            ]);
        }
        return response()->json('Berhasil');
    }

    public function update_histori_kd()
    {
        $data = DB::table('tr_topup_saldos')->where('id','>',604)->get();

        foreach ($data as $d) {
            $id = $d->id - 1;
            $idReff = $d->id_reff - 1;
            $saldo = $d->saldo - 50000;
            DB::table('tr_topup_saldos')->where('id',$d->id)->update([
                'id' => $id,
                'id_reff' => $idReff,
                'saldo' => $saldo,
            ]);
        }
        return response()->json('Berhasil');
    }
}
