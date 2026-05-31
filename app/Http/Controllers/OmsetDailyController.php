<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OmsetDailyExport;

class OmsetDailyController extends Controller implements HasMiddleware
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
        $dateFirst = $r->input('date_first') ?? now()->format('d-m-Y');
        $dateLast = $r->input('date_last') ?? now()->format('d-m-Y');
        $dateFirstx = date_format(date_create($dateFirst), 'Y-m-d');
        $dateLastx = date_format(date_create($dateLast), 'Y-m-d');

        $data = DB::table('generate_omsets')
            ->whereBetween('date', [$dateFirstx, $dateLastx]);
        $omsetx = $data->sum('omset');
        $omset = 'Rp'.number_format($omsetx,0,",",".");
        return view('omset-daily',['dateFirst' => $dateFirst,'dateLast' => $dateLast,'omset' => $omset]);
    }

    public function data(Request $r)
    {
        $dateFirstx = $r->input('date_first');
        $dateLastx = $r->input('date_last');
        $dateFirst  = date_format(date_create($dateFirstx), 'Y-m-d');
        $dateLast  = date_format(date_create($dateLastx), 'Y-m-d');
        if($r->ajax())
        {
            $data = DB::table('generate_omsets as a')
                ->join('users as b', 'a.id_user','=','b.id')
                ->join('sellers as c', 'a.id_user','=','c.id_user')
                ->select('b.name','c.canteen','a.date','a.omset','a.user','a.created_at','a.updated_at')
                ->whereBetween('a.date', [$dateFirst, $dateLast]);
            $dataCount = $data->count();
            $data      = $data->get();

            if(empty($dataCount))
            {
                $dataFix = [];
                return DataTables::of($dataFix)->make(true);
            }

            foreach ( $data as $d ) {
                if($d->updated_at) {
                    $ca = date('d-m-Y H:i:s', strtotime($d->updated_at));
                } else {
                    $ca = date('d-m-Y H:i:s', strtotime($d->created_at));
                }
                $date = date('d-m-Y', strtotime($d->date));
                $omset = 'Rp'.number_format($d->omset,0,",",".");
                $dataFix[] = [
                    'name'       => $d->name,
                    'canteen'    => $d->canteen,
                    'date'       => $date,
                    'omset'      => $omset,
                    'user'       => $d->user,
                    'created_at' => $ca
                ];
            }

            return DataTables::of($dataFix)->make(true);
        }
    }

    public function download(Request $r)
    {
        $dateFirstx = $r->input('date_first_d');
        $dateLastx = $r->input('date_last_d');
        $dateFirst = date_format(date_create($dateFirstx), 'Y-m-d');
        $dateLast  = date_format(date_create($dateLastx), 'Y-m-d');

        $data = DB::table('generate_omsets as a')
            ->join('users as b', 'a.id_user','=','b.id')
            ->join('sellers as c', 'a.id_user','=','c.id_user')
            ->select('b.name','c.canteen','a.date','a.omset','a.user','a.created_at','a.updated_at')
            ->whereBetween('a.date', [$dateFirst, $dateLast])->orderBy('a.date','desc')->get();

        return Excel::download(new OmsetDailyExport($data,$dateFirstx,$dateLastx), 'OmsetHarian_'.$dateFirstx.'_'.$dateLastx.'.xlsx');
    }

    public function generate(Request $r)
    {
        $dateFirstx = $r->input('date_first_g');
        $dateLastx  = $r->input('date_last_g');
        $dateFirst  = date_format(date_create($dateFirstx), 'Y-m-d');
        $dateLast   = date_format(date_create($dateLastx), 'Y-m-d');
        $now = now();
        $user = Auth::user()->username;

        $sellers = DB::table('sellers')
            ->select('id','id_user')
            ->whereNull('deleted_at');
        $sellersCount = $sellers->count();
        $sellers = $sellers->get();

        $periodDate = CarbonPeriod::create($dateFirst,$dateLast);
        if($sellersCount) {
            foreach($sellers as $s) {
                foreach ($periodDate as $pd) {
                    $dateOm = $pd->format('Y-m-d');
                    $genOm = DB::table('generate_omsets')->select('id')->where([['id_user',$s->id_user],['date',$dateOm]]);
                    $genOmCount = $genOm->count();
                    $genOm = $genOm->first();
                    $omset = DB::table('transactions')->where('id_canteen',$s->id)->whereDate('created_at',$dateOm)->whereIn('status_order',['0','1'])->sum('amount_ori');
                    if($genOmCount) {
                        DB::table('generate_omsets')->where('id',$genOm->id)->update([
                            'omset'      => $omset,
                            'user'       => $user,
                            'updated_at' => $now,
                        ]);    
                    } else {
                        DB::table('generate_omsets')->insert([
                            'id_user'    => $s->id_user,
                            'date'       => $dateOm,
                            'omset'      => $omset,
                            'user'       => $user,
                            'created_at' => $now,
                        ]);
                    }
                }
            }
        }

        if($dateFirstx === $dateLastx) {
            $dateShow = $dateFirstx;
        } else {
            $dateShow = $dateFirstx.' s.d. '.$dateLastx;
        }
        return redirect()->back()->with('success', 'Omset tanggal '.$dateShow.' berhasil digenerate!');
    }
}
