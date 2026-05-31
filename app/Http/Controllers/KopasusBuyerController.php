<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class KopasusBuyerController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if(Auth::user()->role != '6') {
                    return redirect()->route('home');
                }
                return $next($request);
            },
        ];
    }

    public function index(Request $r)
    {
        $positions = DB::table('tm_role_positions')->get();
        $position = $r->input('type') ?? null;
        return view('kopasus-buyer',['types' => $positions,'type' => $position]);
    }

    public function data(Request $r)
    {
        $position = $r->input('type') ?? null;
        if($r->ajax())
        {
            $data = DB::table('buyers as a')
                ->join('users as b', 'a.id_user','=','b.id')
                ->join('tm_role_positions as c', 'a.id_role_position','=','c.id')
                ->select('a.id','b.name','a.rfid','c.name as position','a.user','a.created_at','a.updated_at')
                ->whereNull('a.deleted_at');
            if($position) { $data = $data->where('a.id_role_position', $position); }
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
                if($d->rfid) {
                    $rfid = 'Sudah';
                } else {
                    $rfid = '';
                }
                $data_fix[] = [
                    'id'         => $d->id,
                    'name'       => $d->name,
                    'rfid'       => $rfid,
                    'position'   => $d->position,
                    'user'       => $d->user,
                    'created_at' => $ca
                ];
            }

            return DataTables::of($data_fix)
            ->addColumn('action', function($row){
                $actionBtn = '
                    <button class="btn btn-sm btn-success" type="button" data-coreui-toggle="modal" data-coreui-target="#edit" data-coreui-id="'.$row['id'].'" data-coreui-nama="'.$row['name'].'" data-coreui-posisi="'.$row['position'].'"><i class="cil-pen" style="font-weight:bold"></i></button>
                    ';
                return $actionBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function update(Request $r)
    {
        $rules = [
            'id'   => 'required|integer',
            'rfid' => 'required|string',
        ];
    
        $messages = [
            'id.required'   => 'ID tidak ditemukan',
            'id.integer'    => 'ID tidak sesuai',
            'rfid.required' => 'RFID wajib diisi',
            'rfid.string'   => 'RFID harus berupa string',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }

        $id   = $r->input('id');
        $rfid = $r->input('rfid');

        $check = DB::table('buyers')->where([['id','!=',$id],['rfid',$rfid]])->whereNull('deleted_at')->count();
        if($check) {
            $d = DB::table('buyers as a')
                ->join('users as b', 'a.id_user','=','b.id')
                ->join('tm_role_positions as c', 'a.id_role_position','=','c.id')
                ->select('b.name','c.name as position')
                ->where([['a.id','!=',$id],['a.rfid',$rfid]])->whereNull('a.deleted_at')->first();
            return redirect()->back()->with('error','Gagal! RFID sudah terdaftar milik '.$d->name.' - '.$d->position.' !');
        }

        $d = DB::table('buyers as a')
                ->join('users as b', 'a.id_user','=','b.id')
                ->join('tm_role_positions as c', 'a.id_role_position','=','c.id')
                ->select('b.name','c.name as position')
                ->where('a.id',$id)->whereNull('a.deleted_at')->first();
        DB::table('buyers')->where('id', $id)->update([
            'rfid'       => $rfid,
            'user'       => Auth::user()->username,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil update RFID '.$d->name.' - '.$d->position.' !');
    }
}
