<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TopUpExport;

class BlockCardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if(Auth::user()->role != '4') {
                    return redirect()->route('home');
                }
                return $next($request);
            },
        ];
    }

    public function index(Request $r)
    {
        $positions = DB::table('tm_role_positions')->select('id','name')->where('active','Y')->get();
        $position = $r->input('position') ?? null;
        return view('block-card',['positions' => $positions,'position' => $position]);
    }

    public function data(Request $r)
    {
        $pos = $r->input('position') ?? null;
        if($r->ajax())
        {
            $data = DB::table('buyers as a')
                ->join('users as b', 'a.id_user','=','b.id')
                ->join('tm_role_positions as c', 'a.id_role_position','=','c.id')
                ->select('a.id_user','b.name','a.role','c.name as position','c.school','a.block')
                ->whereNotNull('a.rfid')
                ->whereNull('a.deleted_at');
            if($pos) { $data = $data->where('a.id_role_position',$pos); }
            $dataCount = $data->count();
            $data      = $data->get();

            if(empty($dataCount))
            {
                $dataFix = [];
                return DataTables::of($dataFix)->make(true);
            }

            foreach ( $data as $d ) {
                switch ($d->role) {
                    case '0':
                        $role = 'Siswa';
                        break;
                    case '1':
                        $role = 'Guru';
                        break;
                    case '2':
                        $role = 'Pimpinan';
                        break;
                    case '3':
                        $role = 'Lainnya';
                        break;
                    case '4':
                        $role = 'Karyawan';
                        break;
                }
                $data_fix[] = [
                    'idUser'   => $d->id_user,
                    'name'     => $d->name,
                    'school'   => $d->school,
                    'role'     => $role,
                    'position' => $d->position,
                    'block'    => $d->block
                ];
            }

            return DataTables::of($data_fix)
            ->addColumn('action', function($row){
                if($row['block'] === 'N') {
                    $actionBtn = '
                        <button class="btn btn-sm btn-danger tooltips" type="button" data-coreui-toggle="modal" data-coreui-target="#block" 
                        data-coreui-id="'.$row['idUser'].'" data-coreui-name="'.$row['name'].'" data-coreui-position="'.$row['position'].'">
                        <i class="cil-lock-locked" style="font-weight:bold"></i><span class="tooltiptext">Blokir Kartu</span></button>
                        ';
                } else {
                    $actionBtn = '
                        <button class="btn btn-sm btn-warning tooltips" type="button" data-coreui-toggle="modal" data-coreui-target="#unblock" 
                        data-coreui-id="'.$row['idUser'].'" data-coreui-name="'.$row['name'].'" data-coreui-position="'.$row['position'].'">
                        <i class="cil-lock-unlocked" style="font-weight:bold"></i><span class="tooltiptext">Buka Blokir</span></button>
                        ';
                }
                return $actionBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function block(Request $r)
    {
        $idUser = $r->input('id') ?? null;
        if(!$idUser) {
            return redirect()->back()->with('error', 'GAGAL ! ID salah!');
        }

        $d = DB::table('users')->select('name')->where('id',$idUser)->first();
        DB::table('buyers')->where('id_user',$idUser)->update([
            'block'      => 'Y',
            'user'       => Auth::user()->username,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil mem-blokir kartu '.$d->name.' !');
    }

    public function unblock(Request $r)
    {
        $idUser = $r->input('id') ?? null;
        if(!$idUser) {
            return redirect()->back()->with('error', 'GAGAL ! ID salah!');
        }

        $d = DB::table('users')->select('name')->where('id',$idUser)->first();
        DB::table('buyers')->where('id_user',$idUser)->update([
            'block'      => 'N',
            'user'       => Auth::user()->username,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil membuka blokir kartu '.$d->name.' !');
    }
}
