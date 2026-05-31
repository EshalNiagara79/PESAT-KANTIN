<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AppCostExport;

class AppCostController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if(Auth::user()->role != '5') {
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
        return view('app-cost',['dateFirst' => $dateFirst,'dateLast' => $dateLast]);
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
            $data = DB::table('tr_app_costs')
                ->select('cost','before_cost','after_cost','created_at')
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
                $cost = number_format($d->cost,0,",",".");
                $beforeCost = number_format($d->before_cost,0,",",".");
                $afterCost = number_format($d->after_cost,0,",",".");
                $data_fix[] = [
                    'cost'       => 'Rp'.$cost,
                    'beforeCost' => 'Rp'.$beforeCost,
                    'afterCost'  => 'Rp'.$afterCost,
                    'created_at' => $ca
                ];
            }

            return DataTables::of($data_fix)->make(true);
        }
    }

    public function store(Request $r)
    {
        $rules = [
            'nominal' => 'required|string',
        ];
    
        $messages = [
            'nominal.required' => 'Nominal wajib diisi',
            'nominal.string'   => 'Nominal harus berupa string',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }

        $nominalOri = $r->input('nominal');
        $nominalRp = str_replace('Rp','', $nominalOri);
        $nominal = str_replace(',','', $nominalRp);
        $numeric = is_numeric($nominal);

        if($numeric === false) {
            return redirect()->back()->with('error', 'Format Nominal Tidak Sesuai!');
        }

        $appCost = DB::table('app_costs')->select('cost')->first();
        $costMin = $appCost->cost - $nominal;

        DB::table('app_costs')->update([
            'cost'       => $costMin,
            'updated_at' => now()
        ]);
        DB::table('tr_app_costs')->insert([
            'cost'        => '-'.$nominal,
            'before_cost' => $appCost->cost,
            'after_cost'  => $costMin,
            'created_at'  => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil membayarkan biaya aplikasi!');
    }

    public function download(Request $r)
    {
        $dateFirstx = $r->input('date_first_d');
        $dateLastxx = $r->input('date_last_d');
        $dateFirst  = date_format(date_create($dateFirstx), 'Y-m-d');
        $dateLastx  = Carbon::create($dateLastxx)->addDay();
        $dateLast   = date_format($dateLastx, 'Y-m-d');

        $data = DB::table('tr_app_costs')
                ->select('cost','before_cost','after_cost','created_at')
                ->whereBetween('created_at', [$dateFirst, $dateLast])->orderBy('created_at', 'desc')->get();

        return Excel::download(new AppCostExport($data,$dateFirstx,$dateLastxx), 'Biaya_'.$dateFirstx.'_'.$dateLastxx.'.xlsx');
    }
}
