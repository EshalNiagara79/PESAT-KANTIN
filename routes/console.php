<?php

use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

Schedule::call(function () {
    $d = DB::table('tr_was')->select('id','wa','msg')->whereNull('process_at')->orderBy('id');
    $dCount = $d->count();
    $d = $d->first();
    
    if($dCount) {
        $url = 'https://notifapi.com/send_message';
        $key = '2434bd87a6b88e902ac086bdcb9fde85ec637f2d1db7180f';
        $resMsg = Http::withHeaders([
            'Content-Type' => 'application/json'
        ])->withOptions([
            'debug' => false,
            'connect_timeout' => false,
            'timeout' => 360,
            'verify' => false
        ])->post($url, [
            "phone_no" => $d->wa,
            "key"      => $key,
            "message"  => $d->msg
        ]);

        DB::table('tr_was')->where('id',$d->id)->update([
            'response'   => $resMsg,
            'process_at' => now()
        ]);
    }
})->everySecond()->name('job_wa')->withoutOverlapping();

Schedule::call(function () {
    $monthxx = now()->format('Y-m');
    $month = $monthxx.'-01';
    $checkExistCost = DB::table('canteen_cost_nons')->where('month', $month)->whereNull('deleted_at')->count();

    if(!$checkExistCost) {
        $canteen = DB::table('sellers as a')->join('users as b', 'a.id_user','=','b.id')
            ->select('a.id','b.name','a.canteen','a.hp')
            ->whereNull('b.deleted_at')
            ->whereNotIn('a.id',[31])->get();
        $cost = DB::table('tm_canteen_costs')->select('cost')->first();
        $monthx = now()->format('m');
        $yearx = now()->format('Y');
        $dateNow = now()->format('d-m-Y');
        $wa = DB::table('tm_was')->first();
        $canteenCostName = 'Rp'.number_format($cost->cost,0,",",".");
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
        $monthName = $monthAr[ (int)$monthx ] . ' ' . $yearx;
        foreach($canteen as $c) {
            $checkExistTr = DB::table('tr_canteen_costs')->where([['id_canteen', $c->id],['month', $month]])->count();
            if(!$checkExistTr) {
                DB::table('tr_canteen_costs')->insert([
                    'id_canteen'           => $c->id,
                    'month'                => $month,
                    'cost'                 => $cost->cost,
                    'user'                 => 'system',
                    'created_at'           => now()
                ]);

                if($c->hp) {
                    $waMsg = $wa->cost_oto;
                    $waMsg = preg_replace("/%nama%/i", $c->name, $waMsg);
                    $waMsg = preg_replace("/%tanggal%/i", $dateNow, $waMsg);
                    $waMsg = preg_replace("/%kantin%/i", $c->canteen, $waMsg);
                    $waMsg = preg_replace("/%tagihan%/i", $canteenCostName, $waMsg);
                    $waMsg = preg_replace("/%bulan%/i", $monthName, $waMsg);

                    DB::table('tr_was')->insert([
                        'id_canteen' => $c->id,
                        'wa'         => $c->hp,
                        'type'       => 'cost_oto',
                        'msg'        => $waMsg,
                        'created_at' => now()
                    ]);
                }
            }
        }
    }
})->lastDayOfMonth('16:00');

Schedule::call(function () {
    $old = DB::table('app_costs')->select('cost','active')->first();
    if($old->active === 'Y') { 
        $costApp = DB::table('tm_app_costs')->select('cost')->first();
        $cost = $old->cost + $costApp->cost;
        DB::table('app_costs')->update([
            'cost' => $cost,
            'updated_at' => now()
        ]);
        DB::table('tr_app_costs')->insert([
            'cost'        => $costApp->cost,
            'before_cost' => $old->cost,
            'after_cost'  => $cost,
            'created_at'  => now()
        ]);
    }
})->days([1,2,3,4,5,6])->dailyAt('01:00');
