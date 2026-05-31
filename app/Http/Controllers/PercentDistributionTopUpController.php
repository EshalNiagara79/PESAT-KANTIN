<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PercentDistributionTopUpController extends Controller implements HasMiddleware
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
        $percentDistrib = DB::table('tm_percent_distribution_topups')->select('percent_dept_it','percent_cooperative')->first();
        return view('percent-distrib-topup',['pd' => $percentDistrib]);
    }

    public function update(Request $r)
    {
        $rules = [
            'percent_cooperative' => 'required|integer',
        ];
    
        $messages = [
            'percent_cooperative.required' => 'Persen Koperasi wajib diisi',
            'percent_cooperative.integer'  => 'Persen Koperasi harus bilangan bulat',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }
        
        $percentCooperative = $r->input('percent_cooperative');
        $percentDeptIt = 100 - $percentCooperative;

        DB::table('tm_percent_distribution_topups')->update([
            'percent_dept_it'     => $percentDeptIt,
            'percent_cooperative' => $percentCooperative,
            'updated_at'          => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil update data!');
    }
}
