<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CanteenSaldoExport;
use App\Exports\CanteenSaldoShowExport;
use App\Exports\TransactionOperatorExport;
use App\Exports\TransactionShowOperatorExport;

class CanteenSaldoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if(Auth::user()->role != '2') {
                    return redirect()->route('home');
                }
                return $next($request);
            },
        ];
    }

    public function index(Request $r)
    {
        return view('canteen-saldo');
    }

    public function data(Request $r)
    {
        if($r->ajax())
        {
            $data = DB::table('sellers as a')
                ->join('balances as b', 'a.id_user','=','b.id_user')
                ->join('users as c', 'a.id_user','=','c.id')
                ->select('c.id','c.name','a.canteen','a.hp','b.saldo')
                ->whereNull('c.deleted_at');
            $dataCount = $data->count();
            $data      = $data->get();

            if(empty($dataCount))
            {
                $data_fix = [];
                return DataTables::of($data_fix)->make(true);
            }

            foreach ( $data as $d ) {
                $saldo = number_format($d->saldo,0,",",".");
                $data_fix[] = [
                    'id'      => $d->id,
                    'name'    => $d->name,
                    'canteen' => $d->canteen,
                    'hp'      => $d->hp,
                    'saldo'   => 'Rp'.$saldo,
                ];
            }

            return DataTables::of($data_fix)
            ->addColumn('action', function($row){
                $actionBtn = '
                    <a class="btn btn-sm btn-info" href="'.route('canteen-saldo.show',['id' => $row['id']]).'"><i class="cil-book" style="font-weight:bold"></i></a>
                    <button class="btn btn-sm btn-danger" type="button" data-coreui-toggle="modal" data-coreui-target="#delete" 
                    data-coreui-kantin="'.$row['canteen'].'" data-coreui-url="'.route('canteen-saldo.delete',['id' => $row['id']]).'">
                    <i class="cil-trash" style="font-weight:bold"></i></button>
                    ';
                return $actionBtn;
            })
            ->rawColumns(['action'])->make(true);
        }
    }

    public function store(Request $r)
    {
        $rules = [
            'name'    => 'required|string',
            'canteen' => 'required|string',
            'hp'      => 'required|string',
        ];
    
        $messages = [
            'name.required'    => 'Nama wajib diisi',
            'name.string'      => 'Nama harus string',
            'canteen.required' => 'Kantin wajib diisi',
            'canteen.string'   => 'Kantin harus string',
            'hp.required'      => 'HP wajib diisi',
            'hp.string'        => 'HP harus string',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }

        $name = $r->input('name');
        $canteen = $r->input('canteen');
        $hp = $r->input('hp');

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

        $idUser = DB::table('users')->insertGetId([
            'name'       => $name,
            'role'       => '1',
            'username'   => $username,
            'password'   => Hash::make($pass),
            'created_at' => now()
        ]);

        $idCanteen = DB::table('sellers')->insertGetId([
            'id_user'    => $idUser,
            'canteen'    => $canteen,
            'hp'         => $hp,
            'user'       => Auth::user()->username,
            'created_at' => now()
        ]);

        DB::table('balances')->insert([
            'id_user'    => $idUser,
            'saldo'      => 0,
            'user'       => Auth::user()->username,
            'created_at' => now()
        ]);

        $wa = DB::table('tm_was')->select('canteen')->first();
        $url = url('/');

        if($hp) {
            $waMsg = $wa->canteen;
            $waMsg = preg_replace("/%nama%/i", $name, $waMsg);
            $waMsg = preg_replace("/%kantin%/i", $canteen, $waMsg);
            $waMsg = preg_replace("/%url%/i", $url, $waMsg);
            $waMsg = preg_replace("/%username%/i", $username, $waMsg);
            $waMsg = preg_replace("/%password%/i", $pass, $waMsg);
            
            DB::table('tr_was')->insert(['id_canteen' => $idCanteen,'wa' => $hp,'type' => 'canteen','msg' => $waMsg, 'created_at' => now()]);
        }

        return redirect()->back()->with('success','Berhasil membuat Kantin!');
    }

    public function download()
    {
        $data = DB::table('sellers as a')
                ->join('balances as b', 'a.id_user','=','b.id_user')
                ->join('users as c', 'a.id_user','=','c.id')
                ->select('c.name','a.canteen','a.hp','b.saldo')->whereNull('c.deleted_at')->get();

        return Excel::download(new CanteenSaldoExport($data), 'Kantin.xlsx');
    }

    public function show($id)
    {
        $dataTop = DB::table('users as a')
            ->join('sellers as b', 'a.id','=','b.id_user')
            ->join('balances as c', 'a.id','=','c.id_user')
            ->select('a.name','b.canteen','b.hp','c.saldo')
            ->where('a.id', $id)->first();

        return view('canteen-saldo-show',['dt' => $dataTop,'id' => $id]);
    }

    public function show_data(Request $r)
    {
        $id = $r->input('id');
        if($r->ajax())
        {
            $data = DB::table('menus as a')
                ->join('menu_types as b', 'a.id_menu_type','=','b.id')
                ->select('a.name','b.name as type','a.price','a.image','a.created_at','a.updated_at')
                ->whereNull('deleted_at')
                ->where('a.id_seller', $id);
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
                if($d->image) { $image = '<img data-coreui-toggle="modal" data-coreui-target="#photo" data-coreui-nama="'.$d->name.'" data-coreui-url="'.asset('images/menus/'.$d->image).'" src="'.asset('images/menus/'.$d->image).'" class="photo" width="100px" alt="'.$d->name.'">'; } else { $image = ''; }
                $price = number_format($d->price,0,",",".");
                $data_fix[] = [
                    'name'         => $d->name,
                    'type'         => $d->type,
                    'prices'       => 'Rp'.$price,
                    'image'        => $image,
                    'created_at'   => $ca
                ];
            }

            return DataTables::of($data_fix)->rawColumns(['image'])->make(true);
        }
    }

    public function show_download($id)
    {
        $dataTop = DB::table('users as a')
            ->join('sellers as b', 'a.id','=','b.id_user')
            ->join('balances as c', 'a.id','=','c.id_user')
            ->select('a.name','b.canteen','b.hp','c.saldo')
            ->where('a.id', $id)->first();

        $data = DB::table('menus as a')
                ->join('menu_types as b', 'a.id_menu_type','=','b.id')
                ->select('a.name','b.name as type','a.price','a.image','a.created_at','a.updated_at')
                ->whereNull('deleted_at')
                ->where('a.id_seller', $id)->get();

        return Excel::download(new CanteenSaldoShowExport($dataTop,$data), 'Kantin_'.$dataTop->canteen.'.xlsx');
    }

    public function destroy($id)
    {
        $d = DB::table('sellers')->select('canteen')->where('id_user', $id)->first();

        DB::table('users')->where('id', $id)->update(['deleted_at' => now()]);
        return redirect()->back()->with('success', 'Berhasil Hapus '.$d->canteen);
    }

    public function transaction(Request $r, $id)
    {
        $dateFirst = $r->input('date_first') ?? now()->format('d-m-Y');
        $dateLast = $r->input('date_last') ?? now()->format('d-m-Y');

        $dataTop = DB::table('users as a')
            ->join('sellers as b', 'a.id','=','b.id_user')
            ->select('b.canteen')
            ->where('a.id', $id)->first();

        return view('canteen-saldo-transaction',['dateFirst' => $dateFirst,'dateLast' => $dateLast,'dt' => $dataTop,'id' => $id]);
    }

    public function transaction_data(Request $r)
    {
        $idUserCanteen = $r->input('id');
        $dateFirstx = $r->input('date_first');
        $dateLastxx = $r->input('date_last');
        $dateFirst  = date_format(date_create($dateFirstx), 'Y-m-d');
        $dateLastx  = Carbon::create($dateLastxx)->addDay();
        $dateLast   = date_format($dateLastx, 'Y-m-d');
        if($r->ajax())
        {
            $data = DB::table('transactions as a')
                ->join('sellers as b', 'a.id_canteen','=','b.id')
                ->join('buyers as c', 'a.id_buyer','=','c.id')
                ->join('users as d', 'c.id_user','=','d.id')
                ->select('a.id','d.name','c.role','a.amount','a.before_saldo','a.after_saldo','a.created_at')
                ->where('b.id_user', $idUserCanteen)
                ->whereBetween('a.created_at', [$dateFirst, $dateLast]);
            $dataCount = $data->count();
            $data      = $data->get();

            if(empty($dataCount))
            {
                $data_fix = [];
                return DataTables::of($data_fix)->make(true);
            }

            foreach ( $data as $d ) {
                $ca = date('d-m-Y H:i:s', strtotime($d->created_at));
                $amount = number_format($d->amount,0,",",".");
                $beforeSaldo = number_format($d->before_saldo,0,",",".");
                $afterSaldo = number_format($d->after_saldo,0,",",".");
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
                    'id'            => $d->id,
                    'idUserCanteen' => $idUserCanteen,
                    'name'          => $d->name,
                    'role'          => $role,
                    'amount'        => 'Rp'.$amount,
                    'beforeSaldo'   => 'Rp'.$beforeSaldo,
                    'afterSaldo'    => 'Rp'.$afterSaldo,
                    'created_at'    => $ca
                ];
            }

            return DataTables::of($data_fix)
            ->addColumn('action', function($row) {
                $actionBtn = '
                    <a class="btn btn-sm btn-info" href="'.route('canteen-saldo.transaction.show',['id_user_canteen' => $row['idUserCanteen'],'id_trans' => $row['id']]).'"><i class="cil-book" style="font-weight:bold"></i></a>
                    ';
                return $actionBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function transaction_download(Request $r)
    {
        $idUserCanteen = $r->input('id_d');
        $dateFirstx = $r->input('date_first_d');
        $dateLastxx = $r->input('date_last_d');
        $dateFirst  = date_format(date_create($dateFirstx), 'Y-m-d');
        $dateLastx  = Carbon::create($dateLastxx)->addDay();
        $dateLast   = date_format($dateLastx, 'Y-m-d');

        $canteen = DB::table('sellers')->select('id','canteen')->where('id_user',$idUserCanteen)->first();
        $data = DB::table('transactions as a')
                ->join('users as b', 'a.id_buyer','=','b.id')
                ->join('buyers as c', 'a.id_buyer','=','c.id_user')
                ->select('b.name','c.role','a.amount','a.before_saldo','a.after_saldo','a.created_at')
                ->where('a.id_canteen', $canteen->id)
                ->whereBetween('a.created_at', [$dateFirst, $dateLast])->orderBy('a.created_at', 'desc')->get();

        return Excel::download(new TransactionOperatorExport($data,$canteen,$dateFirstx,$dateLastxx), 'Transaksi_'.$dateFirstx.'_'.$dateLastxx.'.xlsx');
    }

    public function transaction_show($idUserCanteen,$idTrans)
    {
        $canteen = DB::table('sellers')->select('canteen')->where('id_user',$idUserCanteen)->first();
        $titleTr = DB::table('transactions as a')
            ->join('users as b', 'a.id_buyer','=','b.id')
            ->join('buyers as c', 'a.id_buyer','=','c.id_user')
            ->select('a.id','b.name','c.role','a.amount','a.before_saldo','a.after_saldo','a.created_at')
            ->where('a.id', $idTrans)->first();
        $data = DB::table('transaction_items as a')->join('menus as b', 'a.id_menu','=','b.id')
            ->select('b.name','a.price','a.quantity','a.amount','a.created_at')
            ->where('a.id_transaction', $idTrans)->get();

        return view('canteen-saldo-transaction-show',['titleTr' => $titleTr,'data' => $data,'idUserCanteen' => $idUserCanteen,'canteen' => $canteen]);
    }

    public function transaction_show_download($id)
    {
        $titleTr = DB::table('transactions as a')
            ->join('users as b', 'a.id_buyer','=','b.id')
            ->join('buyers as c', 'a.id_buyer','=','c.id_user')
            ->select('a.id','id_canteen','b.name','c.role','a.amount','a.before_saldo','a.after_saldo','a.created_at')
            ->where('a.id', $id)->first();
        $canteen = DB::table('sellers')->select('canteen')->where('id_user',$titleTr->id_canteen)->first();
        $data = DB::table('transaction_items as a')->join('menus as b', 'a.id_menu','=','b.id')
            ->select('b.name','a.price','a.quantity','a.amount','a.created_at')
            ->where('a.id_transaction', $id)->get();

        return Excel::download(new TransactionShowOperatorExport($titleTr,$canteen,$data), 'TransaksiDetail_'.$titleTr->name.'-'.$titleTr->amount.'.xlsx');
    }
}
