<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class MasterCanteenCostController extends Controller implements HasMiddleware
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

    public function index()
    {
        $data = DB::table('tm_canteen_costs')->first();
        return view('master-canteen-cost',['data' => $data]);
    }

    public function update(Request $r)
    {
        $rules = [
            'cost' => 'required|string',
        ];
    
        $messages = [
            'cost.required' => 'Biaya wajib diisi',
            'cost.string'   => 'Biaya harus berupa string',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }
        
        $costOri = $r->input('cost');
        $costRp = str_replace('Rp','', $costOri);
        $cost = str_replace(',','', $costRp);
        $numeric = is_numeric($cost);

        if($numeric === false) {
            return redirect()->back()->with('error', 'Format Biaya Tidak Sesuai!');
        }

        DB::table('tm_canteen_costs')->update([
            'cost'       => $cost,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil merubah master!');
    }
}
