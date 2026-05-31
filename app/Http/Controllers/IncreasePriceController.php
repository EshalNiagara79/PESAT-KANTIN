<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class IncreasePriceController extends Controller implements HasMiddleware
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
        $increasePrice = DB::table('tm_percent_increase_prices')->select('active','price','percent_more_than','percent_less_than')->first();
        return view('increase-price',['tip' => $increasePrice]);
    }

    public function update(Request $r)
    {
        $rules = [
            'active'            => 'required|in:Y,N',
            'price'             => 'required|string',
            'percent_more_than' => 'required|integer',
            'percent_less_than' => 'required|integer',
        ];
    
        $messages = [
            'active.required'            => 'Aktif wajib diisi',
            'active.in'                  => 'Aktif tidak sesuai',
            'price.required'             => 'Harga wajib diisi',
            'price.string'               => 'Harga tidak sesuai Format',
            'percent_more_than.required' => 'Persen Lebih dari Harga wajib diisi',
            'percent_more_than.integer'  => 'Persen Lebih dari Harga harus bilangan bulat',
            'percent_less_than.required' => 'Persen Kurang dari Harga wajib diisi',
            'percent_less_than.integer'  => 'Persen Kurang dari Harga harus bilangan bulat',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }

        
        $priceOri  = $r->input('price');
        $priceRp = str_replace('Rp','', $priceOri);
        $price = str_replace(',','', $priceRp);
        $numeric = is_numeric($price);
        
        if($numeric === false) {
            return redirect()->back()->with('error', 'Format Harga Tidak Sesuai!');
        }
        $active = $r->input('active');
        $percentMoreThan = $r->input('percent_more_than');
        $percentLessThan = $r->input('percent_less_than');

        DB::table('tm_percent_increase_prices')->update([
            'active'            => $active,
            'price'             => $price,
            'percent_more_than' => $percentMoreThan,
            'percent_less_than' => $percentLessThan,
            'updated_at'        => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil update data!');
    }
}
