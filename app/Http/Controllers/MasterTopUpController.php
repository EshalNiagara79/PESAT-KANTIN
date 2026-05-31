<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class MasterTopUpController extends Controller implements HasMiddleware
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
        return view('master-topup');
    }

    public function data(Request $r)
    {
        if($r->ajax())
        {
            $data      = DB::table('tm_topups');
            $dataCount = $data->count();
            $data      = $data->get();

            if(empty($dataCount))
            {
                $data_fix = [];
                return DataTables::of($data_fix)->make(true);
            }

            foreach ( $data as $d ) {
                if($d->updated_at) {
                    $ca = date('d-m-Y H:i:s', strtotime($d->updated_at));
                } else {
                    $ca = date('d-m-Y H:i:s', strtotime($d->created_at));
                }
                $topup = 'Rp'.number_format($d->topup,0,",",".");
                $price = 'Rp'.number_format($d->price,0,",",".");
                $profit = 'Rp'.number_format($d->profit,0,",",".");
                $data_fix[] = [
                    'id'         => $d->id,
                    'topup'      => $topup,
                    'topup_edit' => $d->topup,
                    'price'      => $price,
                    'price_edit' => $d->price,
                    'profit'     => $profit,
                    'user'       => $d->user,
                    'created_at' => $ca
                ];
            }

            return DataTables::of($data_fix)
            ->addColumn('action', function($row){
                $actionBtn = '
                    <button class="btn btn-sm btn-info" type="button" data-coreui-toggle="modal" data-coreui-target="#edit" 
                    data-coreui-id="'.$row['id'].'" data-coreui-topup="'.$row['topup_edit'].'" data-coreui-price="'.$row['price_edit'].'" 
                    data-coreui-user="'.$row['user'].'" data-coreui-update="'.$row['created_at'].'">
                    <i class="cil-pen" style="font-weight:bold"></i></button>
                    <button class="btn btn-sm btn-danger" type="button" data-coreui-toggle="modal" data-coreui-target="#del" 
                    data-coreui-url="'.route('master-topup.delete',['id' => $row['id']]).'" data-coreui-topup="'.$row['topup'].'" 
                    data-coreui-price="'.$row['price'].'"><i class="cil-trash" style="font-weight:bold"></i></button>
                    ';
                return $actionBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function store(Request $r)
    {
        $rules = [
            'topup' => 'required|string',
            'price' => 'required|string',
        ];
    
        $messages = [
            'topup.required' => 'Top Up wajib diisi',
            'topup.string'   => 'Top Up harus berupa string',
            'price.required' => 'Harga wajib diisi',
            'price.string'   => 'Harga harus berupa string',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }
        
        $topupOri = $r->input('topup');
        $topupRp = str_replace('Rp','', $topupOri);
        $topup = str_replace(',','', $topupRp);
        $numericTopup = is_numeric($topup);

        $priceOri = $r->input('price');
        $priceRp = str_replace('Rp','', $priceOri);
        $price = str_replace(',','', $priceRp);
        $numericPrice = is_numeric($price);

        if($numericTopup === false) {
            return redirect()->back()->with('error', 'Format Top Up Tidak Sesuai!');
        }
        if($numericPrice === false) {
            return redirect()->back()->with('error', 'Format Harga Tidak Sesuai!');
        }

        $profit = $price - $topup;

        DB::table('tm_topups')->insert([
            'topup'      => $topup,
            'price'      => $price,
            'profit'     => $profit,
            'user'       => Auth::user()->username,
            'created_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil membuat master!');
    }

    public function update(Request $r)
    {
        $rules = [
            'id'    => 'required|integer',
            'topup' => 'required|string',
            'price' => 'required|string',
        ];
    
        $messages = [
            'id.required'    => 'ID tidak ditemukan',
            'id.integer'     => 'ID tidak sesuai',
            'topup.required' => 'Top Up wajib diisi',
            'topup.string'   => 'Top Up harus berupa string',
            'price.required' => 'Harga wajib diisi',
            'price.string'   => 'Harga harus berupa string',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }
        
        $topupOri = $r->input('topup');
        $topupRp = str_replace('Rp','', $topupOri);
        $topup = str_replace(',','', $topupRp);
        $numericTopup = is_numeric($topup);

        $priceOri = $r->input('price');
        $priceRp = str_replace('Rp','', $priceOri);
        $price = str_replace(',','', $priceRp);
        $numericPrice = is_numeric($price);

        if($numericTopup === false) {
            return redirect()->back()->with('error', 'Format Top Up Tidak Sesuai!');
        }
        if($numericPrice === false) {
            return redirect()->back()->with('error', 'Format Harga Tidak Sesuai!');
        }

        $id     = $r->input('id');
        $profit = $price - $topup;

        DB::table('tm_topups')->where('id', $id)->update([
            'topup'      => $topup,
            'price'      => $price,
            'profit'     => $profit,
            'user'       => Auth::user()->username,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil merubah master!');
    }

    public function destroy($id)
    {
        DB::table('tm_topups')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Berhasil menghapus master!');
    }
}
