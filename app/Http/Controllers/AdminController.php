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

class AdminController extends Controller implements HasMiddleware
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

    public function index(Request $r)
    {
        $role = $r->input('role') ?? null;
        return view('admin',['role' => $role]);
    }

    public function data(Request $r)
    {
        $role = $r->input('role') ?? null;
        if($r->ajax())
        {
            $data = DB::table('users')
                ->select('id','username','name','role','created_at','updated_at')
                ->whereNull('deleted_at');
            if($role) { 
                $data = $data->where('role', $role); 
            } else {
                $data = $data->whereIn('role', ['1','2','3','4','5','6']); 
            }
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
                switch ($d->role) {
                    case '1':
                        $role = 'Kantin';
                        break;
                    case '2':
                        $role = 'Operator';
                        break;
                    case '3':
                        $role = 'Admin';
                        break;
                    case '4':
                        $role = 'Top Up';
                        break;
                    case '5':
                        $role = 'Bendahara IT';
                        break;
                    case '6':
                        $role = 'Kopasus IT';
                        break;
                }
                $data_fix[] = [
                    'id'           => $d->id,
                    'username'     => $d->username,
                    'name'         => $d->name,
                    'role'         => $d->role,
                    'roleName'     => $role,
                    'created_at'   => $ca
                ];
            }

            return DataTables::of($data_fix)
            ->addColumn('action', function($row){
                if($row['id'] === '1') {
                    $actionBtn = '
                        <button class="btn btn-sm btn-success" type="button" data-coreui-toggle="modal" data-coreui-target="#edit" data-coreui-id="'.$row['id'].'" data-coreui-username="'.$row['username'].'" data-coreui-nama="'.$row['name'].'" data-coreui-role="'.$row['role'].'" data-coreui-role-nama="'.$row['roleName'].'"><i class="cil-pen" style="font-weight:bold"></i></button>
                        <button class="btn btn-sm btn-warning" type="button" data-coreui-toggle="modal" data-coreui-target="#reset" data-coreui-nama="'.$row['name'].'" data-coreui-url="'.route('admin.reset-pass',['id' => $row['id']]).'"><i class="cil-lock-locked" style="font-weight:bold"></i></button>
                        ';
                } else {
                    $actionBtn = '
                        <button class="btn btn-sm btn-success" type="button" data-coreui-toggle="modal" data-coreui-target="#edit" data-coreui-id="'.$row['id'].'" data-coreui-username="'.$row['username'].'" data-coreui-nama="'.$row['name'].'" data-coreui-role="'.$row['role'].'" data-coreui-role-nama="'.$row['roleName'].'"><i class="cil-pen" style="font-weight:bold"></i></button>
                        <button class="btn btn-sm btn-warning" type="button" data-coreui-toggle="modal" data-coreui-target="#reset" data-coreui-nama="'.$row['name'].'" data-coreui-url="'.route('admin.reset-pass',['id' => $row['id']]).'"><i class="cil-lock-locked" style="font-weight:bold"></i></button>
                        <button class="btn btn-sm btn-danger" type="button" data-coreui-toggle="modal" data-coreui-target="#del" data-coreui-nama="'.$row['name'].'" data-coreui-url="'.route('admin.delete',['id' => $row['id']]).'"><i class="cil-trash" style="font-weight:bold"></i></button>
                        ';
                }
                return $actionBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function store(Request $r)
    {
        $rules = [
            'name'     => 'required|string',
            'role'     => 'required|integer',
        ];
    
        $messages = [
            'name.required'     => 'Nama wajib diisi',
            'name.string'       => 'Nama harus berupa string',
            'role.required'     => 'Kategori wajib diisi',
            'role.integer'      => 'Kategori tidak sesuai pilihan',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }
        
        $name = $r->input('name');
        $role = $r->input('role');

        $sChar = [' ','+','=','_','-',')','(','*','&','^','%','$','#','@','!','|','}','{',']','[',':','?','\\','/','\'','"','.',',',';','<','>']; 
        $usernameChar = str_replace($sChar,'',$name);
        $username = strtolower($usernameChar);
        $pass = '123456';

        $userCheck = DB::table('users')->where('username', $username)->count();
        if($userCheck) {
            do {
                $username = $username.'-'.mt_rand(10000,99999);
            } while (DB::table('users')->where('username', $username)->exists());
        }

        DB::table('users')->insertGetId([
            'name'       => $name,
            'role'       => $role,
            'username'   => $username,
            'password'   => Hash::make($pass),
            'created_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil membuat akun '.$name.' !');
    }

    public function update(Request $r)
    {
        $rules = [
            'id'       => 'required|integer',
            'username' => 'required|string',
            'name'     => 'required|string',
            'role'     => 'required|integer',
        ];
    
        $messages = [
            'id.required'       => 'ID tidak ditemukan',
            'id.integer'        => 'ID tidak sesuai',
            'username.required' => 'Username wajib diisi',
            'username.string'   => 'Username harus berupa string',
            'name.required'     => 'Nama wajib diisi',
            'name.string'       => 'Nama harus berupa string',
            'role.required'     => 'Kategori wajib diisi',
            'role.integer'      => 'Kategori tidak sesuai pilihan',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }

        $id       = $r->input('id');
        $username = $r->input('username');
        $name     = $r->input('name');
        $role     = $r->input('role');

        $userOld = DB::table('users')->select('username')->where('id', $id)->first();
        if($userOld->username != $username) {
            $userCheck = DB::table('users')->where('username', $username)->count();
            if($userCheck) {
                do {
                    $username = $username.'-'.mt_rand(10000,99999);
                } while (DB::table('users')->where('username', $username)->exists());
            }
        }

        DB::table('users')->where('id', $id)->update([
            'name'       => $name,
            'username'   => $username,
            'role'       => $role,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil update akun '.$name.' !');
    }

    public function reset_pass($id)
    {
        $d = DB::table('users')->select('name')->where('id', $id)->first();
        DB::table('users')->where('id', $id)->update([
            'password'   => Hash::make('123456'),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil mereset password '.$d->name.' !');
    }

    public function destroy($id)
    {
        $d = DB::table('users')->select('name')->where('id', $id)->first();
        DB::table('users')->where('id', $id)->update(['deleted_at' => now()]);

        return redirect()->back()->with('success', 'Berhasil menghapus akun '.$d->name.' !');
    }
}
