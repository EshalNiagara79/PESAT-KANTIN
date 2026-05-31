<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class MasterAppCostController extends Controller implements HasMiddleware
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
        $data = DB::table('tm_app_costs')->first();
        $d = DB::table('app_costs')->select('active')->first();
        return view('master-app-cost',['data' => $data,'d' => $d]);
    }

    public function update(Request $r)
    {
        $rules = [
            'active' => 'required|in:Y,N',
            'cost'   => 'required|string',
        ];
    
        $messages = [
            'active.required' => 'Aktif wajib diisi',
            'active.in'       => 'Aktif tidak sesuai pilihan',
            'cost.required'   => 'Biaya wajib diisi',
            'cost.string'     => 'Biaya harus berupa string',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }
        
        $active = $r->input('active');
        $costOri = $r->input('cost');
        $costRp = str_replace('Rp','', $costOri);
        $cost = str_replace(',','', $costRp);
        $numeric = is_numeric($cost);

        if($numeric === false) {
            return redirect()->back()->with('error', 'Format Biaya Tidak Sesuai!');
        }

        DB::table('app_costs')->update([
            'active'     => $active,
            'updated_at' => now()
        ]);
        DB::table('tm_app_costs')->update([
            'cost'       => $cost,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil merubah master!');
    }
}
