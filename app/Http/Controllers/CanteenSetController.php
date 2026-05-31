<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CanteenSetController extends Controller implements HasMiddleware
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
        $canteen = DB::table('sellers')->select('id','canteen','close')->where('id_user', Auth::user()->id)->first();
        return view('canteen-set',['c' => $canteen]);
    }

    public function update(Request $r)
    {
        $rules = [
            'id'    => 'required|integer',
            'name'  => 'required|string',
            'close' => 'required|string',
        ];
    
        $messages = [
            'id.required'    => 'ID tidak ditemukan',
            'id.integer'     => 'ID tidak sesuai',
            'name.required'  => 'Nama Menu wajib diisi',
            'name.string'    => 'Nama Menu harus berupa string',
            'close.required' => 'Tutup wajib diisi',
            'close.string'   => 'Tutup harus berupa string',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }

        $id   = $r->input('id');
        $name = $r->input('name');
        $close = $r->input('close');

        DB::table('sellers')->where('id', $id)->update([
            'canteen'    => $name,
            'close'      => $close,
            'user'       => Auth::user()->username,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil update nama kantin!');
    }
}
