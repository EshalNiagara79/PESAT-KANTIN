<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;

class ResetController extends Controller implements HasMiddleware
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

    public function index()
    {
        return view('reset');
    }

    public function data(Request $r)
    {
        if($r->ajax())
        {
            $data = DB::table('buyers as a')
                ->join('users as b', 'a.id_user','=','b.id')
                ->join('tm_role_positions as c', 'a.id_role_position','=','c.id')
                ->select('a.id_user','b.username','b.name','a.role','c.name as position','a.hp')
                ->whereNull('a.deleted_at');
            $dataCount = $data->count();
            $data      = $data->get();
            if(empty($dataCount))
            {
                $data_fix = [];
                return DataTables::of($data_fix)->make(true);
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
                    'id'           => $d->id_user,
                    'username'     => $d->username,
                    'name'         => $d->name,
                    'roleName'     => $role,
                    'positionName' => $d->position,
                    'hp'           => $d->hp
                ];
            }

            return DataTables::of($data_fix)
            ->addColumn('action', function($row){
                $actionBtn = '
                    <button class="btn btn-sm btn-warning" type="button" data-coreui-toggle="modal" data-coreui-target="#reset" data-coreui-nama="'.$row['name'].'" data-coreui-id="'.$row['id'].'"><i class="cil-lock-locked" style="font-weight:bold"></i></button>
                    ';
                return $actionBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function reset(Request $r)
    {
        $idUser = $r->input('id');
        $d = DB::table('users')->select('name')->where('id', $idUser)->first();
        DB::table('users')->where('id', $idUser)->update([
            'password'   => Hash::make('123456'),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil mereset password '.$d->name.' !');
    }
}
