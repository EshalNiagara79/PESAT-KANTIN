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

class BuyerController extends Controller implements HasMiddleware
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
        $positions = DB::table('tm_role_positions')->get();
        $position = $r->input('type') ?? 1;
        return view('buyer',['types' => $positions,'type' => $position]);
    }

    public function data(Request $r)
    {
        $position = $r->input('type') ?? null;
        if($r->ajax())
        {
            $data = DB::table('buyers as a')
                ->join('users as b', 'a.id_user','=','b.id')
                ->join('tm_role_positions as c', 'a.id_role_position','=','c.id')
                ->select('a.id','b.username','b.name','a.rfid','a.role','a.id_role_position','c.name as position','a.hp','a.created_at','a.updated_at')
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
                    'id'           => $d->id,
                    'username'     => $d->username,
                    'name'         => $d->name,
                    'rfid'         => $d->rfid,
                    'role'         => $d->role,
                    'roleName'     => $role,
                    'position'     => $d->id_role_position,
                    'positionName' => $d->position,
                    'hp'           => $d->hp,
                    'created_at'   => $ca
                ];
            }

            return DataTables::of($data_fix)
            ->addColumn('action', function($row){
                $actionBtn = '
                    <button class="btn btn-sm btn-success" type="button" data-coreui-toggle="modal" data-coreui-target="#edit" data-coreui-id="'.$row['id'].'" data-coreui-username="'.$row['username'].'" data-coreui-nama="'.$row['name'].'" data-coreui-rfid="'.$row['rfid'].'" data-coreui-kategori="'.$row['role'].'" data-coreui-kategori-nama="'.$row['roleName'].'" data-coreui-posisi="'.$row['position'].'" data-coreui-posisi-nama="'.$row['positionName'].'" data-coreui-hp="'.$row['hp'].'"><i class="cil-pen" style="font-weight:bold"></i></button>
                    <button class="btn btn-sm btn-warning" type="button" data-coreui-toggle="modal" data-coreui-target="#reset" data-coreui-nama="'.$row['name'].'" data-coreui-url="'.route('buyer.reset-pass',['id' => $row['id']]).'"><i class="cil-lock-locked" style="font-weight:bold"></i></button>
                    <button class="btn btn-sm btn-danger" type="button" data-coreui-toggle="modal" data-coreui-target="#del" data-coreui-nama="'.$row['name'].'" data-coreui-url="'.route('buyer.delete',['id' => $row['id']]).'"><i class="cil-trash" style="font-weight:bold"></i></button>
                    ';
                return $actionBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function download_template()
    {
        $file= base_path()."/../public_html/template/pembeli.xlsx";
        $headers = array(
              'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            );
        return Response::download($file, 'pembeli.xlsx', $headers);
        return asset('template/pembeli.xlsx');
    }

    public function upload(Request $r)
    {
        $rules = [
            'file' => 'required|mimes:xls,xlsx',
        ];
    
        $messages = [
            'file.required' => 'File wajib diisi',
            'file.mimes'    => 'File hanya bisa berekstensi xls/xlsx',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }
        
        $fileExcel = $r->file('file');
        $user = Auth::user()->username;
        $now = now();

        $arrayFirst = Excel::toArray([], $fileExcel);
        foreach($arrayFirst as $af) {
            foreach($af as $k => $a) {
                if($k > 0) {
                    if(empty($a[0]) || empty($a[2])) {
                        return redirect()->back()->with('error','Kolom tidak boleh kosong! Silahkan cek kembali template!');
                    }
                    if(empty($a[1])) {
                        if($a[1] != 0) {
                            return redirect()->back()->with('error','Kolom tidak boleh kosong! Silahkan cek kembali template!');
                        }
                    }
                }
            }
        }
        $pass = Hash::make('123456');
        $dataBuyer = [];
        $dataBalance = [];
        foreach($arrayFirst as $af) {
            foreach($af as $k => $a) {
                if($k > 0) {
                    $sChar = [' ','+','=','_','-',')','(','*','&','^','%','$','#','@','!','|','}','{',']','[',':','?','\\','/','\'','"','.',',',';','<','>']; 
                    $usernameChar = str_replace($sChar,'',$a[0]);
                    $username = strtolower($usernameChar);
                    $userCheck = DB::table('users')->where('username', $username)->count();
                    if($userCheck) {
                        do {
                            $username = $username.'-'.mt_rand(10000,99999);
                        } while (DB::table('users')->where('username', $username)->exists());
                    }
                    $idUser = DB::table('users')->insertGetId([
                        'name' => $a[0],
                        'role' => '0',
                        'username' => $username,
                        'password' => $pass,
                        'created_at' => $now
                    ]);
                    $role = strval($a[1]);
                    array_push($dataBuyer,['id_user' => $idUser,'role' => $role,'id_role_position' => $a[2],'user' => $user,'created_at' => $now]);
                    array_push($dataBalance,['id_user' => $idUser,'saldo' => 0,'user' => $user,'created_at' => $now]);
                }
            }
        }

        DB::table('buyers')->insert($dataBuyer);
        DB::table('balances')->insert($dataBalance);

        return redirect()->back()->with('success', 'Berhasil upload data!');
    }

    public function store(Request $r)
    {
        $rules = [
            'name'     => 'required|string',
            'role'     => 'required|integer',
            'position' => 'required|integer',
            'rfid'     => 'required|string',
        ];
    
        $messages = [
            'name.required'     => 'Nama wajib diisi',
            'name.string'       => 'Nama harus berupa string',
            'role.required'     => 'Kategori wajib diisi',
            'role.integer'      => 'Kategori tidak sesuai pilihan',
            'position.required' => 'Posisi wajib diisi',
            'position.integer'  => 'Posisi tidak sesuai pilihan',
            'rfid.required'     => 'RFID wajib diisi',
            'rfid.string'       => 'RFID harus berupa string',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }
        
        $name     = $r->input('name');
        $role     = $r->input('role');
        $position = $r->input('position');
        $hp       = $r->input('hp');
        $rfid     = $r->input('rfid');

        $check = DB::table('buyers')->where('rfid', $rfid)->whereNull('deleted_at')->count();
        if($check) {
            $d = DB::table('buyers as a')
                ->join('users as b', 'a.id_user','=','b.id')
                ->join('tm_role_positions as c', 'a.id_role_position','=','c.id')
                ->select('b.name','c.name as position')->where('a.rfid', $rfid)->whereNull('a.deleted_at')->first();
            return back()->with('error','Gagal! RFID sudah terdaftar milik '.$d->name.' - '.$d->position.' !');
        }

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

        $user = Auth::user()->username;
        $now = now();
        $idUser = DB::table('users')->insertGetId([
            'name'       => $name,
            'role'       => '0',
            'username'   => $username,
            'password'   => Hash::make($pass),
            'created_at' => $now
        ]);

        $idBuyer = DB::table('buyers')->insertGetId([
            'id_user'          => $idUser,
            'rfid'             => $rfid,
            'role'             => $role,
            'id_role_position' => $position,
            'hp'               => $hp,
            'user'             => $user,
            'created_at'       => $now
        ]);

        DB::table('balances')->insert([
            'id_user' => $idUser,
            'saldo' => 0,
            'user' => $user,
            'created_at' => $now
        ]);

        if($hp) {
            $wa = DB::table('tm_was')->first();
            $url = url('/');
            $waMsg = $wa->buyer;
            $waMsg = preg_replace("/%nama%/i", $name, $waMsg);
            $waMsg = preg_replace("/%url%/i", $url, $waMsg);
            $waMsg = preg_replace("/%username%/i", $username, $waMsg);
            $waMsg = preg_replace("/%password%/i", $pass, $waMsg);

            DB::table('tr_was')->insert(['id_buyer' => $idBuyer,'wa' => $hp,'type' => 'buyer','msg' => $waMsg, 'created_at' => now()]);
        }

        return redirect()->back()->with('success', 'Berhasil membuat akun '.$name.' !');
    }

    public function update(Request $r)
    {
        $rules = [
            'id'       => 'required|integer',
            'username' => 'required|string',
            'name'     => 'required|string',
            'role'     => 'required|integer',
            'position' => 'required|integer',
            'rfid'     => 'required|string',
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
            'position.required' => 'Posisi wajib diisi',
            'position.integer'  => 'Posisi tidak sesuai pilihan',
            'rfid.required'     => 'RFID wajib diisi',
            'rfid.string'       => 'RFID harus berupa string',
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
        $position = $r->input('position');
        $hp       = $r->input('hp');
        $rfid     = $r->input('rfid');

        $dataOld = DB::table('buyers')->select('rfid','id_user')->where('id', $id)->first();
        if($dataOld->rfid != $rfid) {
            $check = DB::table('buyers')->where('rfid', $rfid)->whereNull('deleted_at')->count();
            if($check) {
                $d = DB::table('buyers as a')
                    ->join('users as b', 'a.id_user','=','b.id')
                    ->join('tm_role_positions as c', 'a.id_role_position','=','c.id')
                    ->select('b.name','c.name as position')->where('a.rfid', $rfid)->whereNull('a.deleted_at')->first();
                return back()->with('error','Gagal! RFID sudah terdaftar milik '.$d->name.' - '.$d->position.' !');
            }

        }

        $userOld = DB::table('users')->select('username')->where('id', $dataOld->id_user)->first();
        if($userOld->username != $username) {
            $userCheck = DB::table('users')->where('username', $username)->count();
            if($userCheck) {
                do {
                    $username = $username.'-'.mt_rand(10000,99999);
                } while (DB::table('users')->where('username', $username)->exists());
            }
        }

        $hp = $hp ?? null;

        DB::table('users')->where('id', $dataOld->id_user)->update([
            'name'       => $name,
            'username'   => $username,
            'updated_at' => now()
        ]);

        DB::table('buyers')->where('id', $id)->update([
            'rfid'             => $rfid,
            'role'             => $role,
            'id_role_position' => $position,
            'hp'               => $hp,
            'user'             => Auth::user()->username,
            'updated_at'       => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil update akun '.$name.' !');
    }

    public function reset_pass($id)
    {
        $d = DB::table('buyers as a')->join('users as b', 'a.id_user','=','b.id')->select('b.name','a.id_user')->where('a.id', $id)->first();
        DB::table('users')->where('id', $d->id_user)->update([
            'password'   => Hash::make('123456'),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil mereset password '.$d->name.' !');
    }

    public function destroy($id)
    {
        $d = DB::table('buyers as a')->join('users as b', 'a.id_user','=','b.id')->select('b.name','a.id_user')->where('a.id', $id)->first();
        DB::table('buyers')->where('id', $id)->update(['deleted_at' => now()]);
        DB::table('users')->where('id', $d->id_user)->update(['deleted_at' => now()]);

        return redirect()->back()->with('success', 'Berhasil menghapus akun '.$d->name.' !');
    }
}
