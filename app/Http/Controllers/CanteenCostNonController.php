<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class CanteenCostNonController extends Controller implements HasMiddleware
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
        $year = $r->input('year') ?? now()->format('Y');
        $month = now()->addMonth()->format('m-Y');
        return view('canteen-cost-non',['year' => $year,'month' => $month]);
    }

    public function data(Request $r)
    {
        $year = $r->input('year');
        if($r->ajax())
        {
            $data = DB::table('canteen_cost_nons')
                ->select('id','month','user','created_at')
                ->whereNull('deleted_at')
                ->whereYear('month', $year);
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

                $ca = date('d-m-Y H:i:s', strtotime($d->created_at));
                $data_fix[] = [
                    'id'         => $d->id,
                    'month'      => $month,
                    'user'       => $d->user,
                    'created_at' => $ca
                ];
            }

            return DataTables::of($data_fix)
            ->addColumn('action', function($row){
                $actionBtn = '
                    <button class="btn btn-sm btn-danger" type="button" data-coreui-toggle="modal" data-coreui-target="#delete" 
                    data-coreui-bulan="'.$row['month'].'" data-coreui-url="'.route('canteen-cost-non.delete',['id' => $row['id']]).'">
                    <i class="cil-trash" style="font-weight:bold"></i></button>
                    ';
                return $actionBtn;
            })
            ->rawColumns(['action'])->make(true);
        }
    }

    public function store(Request $r)
    {
        $rules = [
            'month'  => 'required|string',
        ];
    
        $messages = [
            'month.required'  => 'Bulan wajib diisi',
            'month.string'    => 'Bulan harus string',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }
        
        $monthx = $r->input('month');

        $monthxx = explode("-", $monthx);
        $monthxx0 = $monthxx[0];
        $yearxx1 = $monthxx[1];
        $datex = $yearxx1.'-'.$monthxx0.'-01';
        $month  = date_format(date_create($datex), 'Y-m-d');
        
        $checkExist = DB::table('canteen_cost_nons')->where('month', $month)->whereNull('deleted_at')->count();

        if($checkExist) {
            return redirect()->back()->with('error', 'Off Tagihan Gagal! Off Tagihan sudah ada!');
        }

        DB::table('canteen_cost_nons')->insert([
            'month'                => $month,
            'user'                 => Auth::user()->username,
            'created_at'           => now()
        ]);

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

        return redirect()->back()->with('success', 'Berhasil Off Tagihan bulan '.$monthName);
    }

    public function destroy($id)
    {
        $d = DB::table('canteen_cost_nons')->select('month')->where('id', $id)->first();
        $month = explode("-", $d->month);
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
        $monthName = $monthAr[ (int)$month[1] ] . ' ' . $month[0];

        DB::table('canteen_cost_nons')->where('id', $id)->update(['deleted_at' => now()]);
        return redirect()->back()->with('success', 'Berhasil Hapus Off Tagihan bulan '.$monthName);
    }
}
