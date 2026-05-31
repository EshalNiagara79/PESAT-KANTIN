<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MenuExport;

class MenuController extends Controller implements HasMiddleware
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
        $types = DB::table('menu_types')->get();
        $type = $r->input('type') ?? null;
        $ipr = DB::table('tm_percent_increase_prices')->select('active','price','percent_more_than','percent_less_than')->first();
        return view('menu',['types' => $types,'type' => $type,'ipr' => $ipr]);
    }

    public function data(Request $r)
    {
        $idUser = Auth::user()->id;
        $type = $r->input('type') ?? null;
        if($r->ajax())
        {
            $canteen = DB::table('sellers')->select('id')->where('id_user',$idUser)->first();
            $data = DB::table('menus as a')->join('menu_types as b', 'a.id_menu_type','=','b.id')
                    ->select('a.id','a.name','a.active','a.id_menu_type as id_type','b.name as type','a.price_ori','a.price','a.image','a.created_at','a.updated_at')
                    ->where('a.id_seller', $canteen->id)
                    ->whereNull('a.deleted_at');
            if($type) { $data = $data->where('a.id_menu_type', $type); }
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
                if($d->image) { $images = asset('images/menus/'.$d->image); } else { $images = ''; }
                $price = number_format($d->price,0,",",".");
                $data_fix[] = [
                    'id'         => $d->id,
                    'name'       => $d->name,
                    'active'     => $d->active,
                    'id_type'    => $d->id_type,
                    'type'       => $d->type,
                    'price'      => $d->price_ori,
                    'prices'     => 'Rp'.$price,
                    'image'      => $image,
                    'images'     => $images,
                    'created_at' => $ca
                ];
            }

            return DataTables::of($data_fix)
            ->addColumn('action', function($row){
                $actionBtn = '
                    <button class="btn btn-sm btn-success" type="button" data-coreui-toggle="modal" data-coreui-target="#edit" data-coreui-id="'.$row['id'].'" data-coreui-nama="'.$row['name'].'" data-coreui-aktif="'.$row['active'].'" data-coreui-kategori="'.$row['id_type'].'" data-coreui-harga="'.$row['price'].'" data-coreui-gambar="'.$row['images'].'"><i class="cil-pen" style="font-weight:bold"></i></button>
                    <button class="btn btn-sm btn-danger" type="button" data-coreui-toggle="modal" data-coreui-target="#del" data-coreui-nama="'.$row['name'].'" data-coreui-url="'.route('menu.delete',['id' => $row['id']]).'"><i class="cil-trash" style="font-weight:bold"></i></button>
                    ';
                return $actionBtn;
            })
            ->rawColumns(['action','image'])
            ->make(true);
        }
    }

    public function store(Request $r)
    {
        $rules = [
            'name'  => 'required|string',
            'type'  => 'required|integer',
            'price' => 'required|string',
            'image' => 'required|mimes:jpg,jpeg,png|max:2048',
        ];
    
        $messages = [
            'name.required'  => 'Nama Menu wajib diisi',
            'name.string'    => 'Nama Menu harus berupa string',
            'type.required'  => 'Ketegori wajib diisi',
            'type.integer'   => 'Ketegori tidak sesuai pilihan',
            'price.required' => 'Harga wajib diisi',
            'price.string'   => 'Harga harus berupa string',
            'image.required' => 'Gambar wajib diisi',
            'image.mimes'    => 'Gambar hanya bisa berekstensi jpg/png',
            'image.max'      => 'Gambar maksimal 1MB',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }

        $hasFile = $r->hasFile('image');
        $valid   = $r->file('image')->isValid();
        if($hasFile === false) { return redirect()->back()->with('error', 'Gambar Gagal Upload! Silahkan input ulang!'); }
        if($valid === false) { return redirect()->back()->with('error', 'Gambar Korup! Silahkan upload gambar lain!'); }
        
        $priceOri = $r->input('price');
        $priceRp = str_replace('Rp','', $priceOri);
        $price = str_replace(',','', $priceRp);
        $numeric = is_numeric($price);

        if($numeric === false) {
            return redirect()->back()->with('error', 'Format Harga Tidak Sesuai!');
        }

        $priceOri = $price;
        $priceProfit = null;
        $priceProfitCoop = null;
        $priceProfitIt = null;
        $ipr = DB::table('tm_percent_increase_prices')->select('active','price','percent_more_than','percent_less_than')->first();
        if($ipr->active === 'Y') {
            if($price != 0) {
                $pd = DB::table('tm_percent_distributions')->select('percent_dept_it','percent_cooperative')->first();
                if($price > $ipr->price) {
                    $priceProfit = ($price * $ipr->percent_more_than) / 100;
                    $price = $price + $priceProfit;
                    $priceProfitCoop = ($priceProfit * $pd->percent_cooperative) / 100;
                    $priceProfitIt = ($priceProfit * $pd->percent_dept_it) / 100;
                } else {
                    $priceProfit = ($price * $ipr->percent_less_than) / 100;
                    $price = $price + $priceProfit;
                    $priceProfitCoop = ($priceProfit * $pd->percent_cooperative) / 100;
                    $priceProfitIt = ($priceProfit * $pd->percent_dept_it) / 100;
                }
            }
        }
        
        $name  = $r->input('name');
        $type  = $r->input('type');
        $image = $r->file('image');

        $canteen = DB::table('sellers')->select('id')->where('id_user', Auth::user()->id)->first();
        $idMenu = DB::table('menus')->insertGetId([
                'id_seller'         => $canteen->id,
                'name'              => $name,
                'id_menu_type'      => $type,
                'price_ori'         => $priceOri,
                'price_profit'      => $priceProfit,
                'price_profit_coop' => $priceProfitCoop,
                'price_profit_it'   => $priceProfitIt,
                'price'             => $price,
                'created_at'        => now()
            ]);

        $nama_photox         = $image->getClientOriginalName();
        $image_info          = explode(".", $nama_photox); 
        $ext                 = end($image_info);
        $imgName             = $idMenu.'-'.now()->format('dmYHis');
        $nama_photo          = $imgName.".".$ext;
        $tujuan_upload_photo = 'images/menus';
        if(!file_exists($tujuan_upload_photo)) {
            mkdir($tujuan_upload_photo, 0777, true);
        }
        if(!file_exists($tujuan_upload_photo)) {
            return back()->with('error','Gagal! Directory cannot be created! Silahkan hubungi Administrator!'); 
        }
        $image->move($tujuan_upload_photo,$nama_photo);

        DB::table('menus')->where('id', $idMenu)->update(['image' => $nama_photo]);

        return redirect()->back()->with('success', 'Berhasil membuat menu!');
    }

    public function update(Request $r)
    {
        $rules = [
            'id'     => 'required|integer',
            'name'   => 'required|string',
            'active' => 'required|in:Y,N',
            'type'   => 'required|integer',
            'price'  => 'required|string',
            'image'  => 'nullable|mimes:jpg,jpeg,png|max:2048',
        ];
    
        $messages = [
            'id.required'     => 'ID tidak ditemukan',
            'id.integer'      => 'ID tidak sesuai',
            'name.required'   => 'Nama Menu wajib diisi',
            'name.string'     => 'Nama Menu harus berupa string',
            'active.required' => 'Aktif wajib diisi',
            'active.in'       => 'Aktif tidak sesuai pilihan',
            'type.required'   => 'Ketegori wajib diisi',
            'type.integer'    => 'Ketegori tidak sesuai pilihan',
            'price.required'  => 'Harga wajib diisi',
            'price.string'    => 'Harga harus berupa string',
            'image.mimes'     => 'Gambar hanya bisa berekstensi jpg/png',
            'image.max'       => 'Gambar maksimal 1MB',
        ];
  
        $validator = Validator::make($r->all(), $rules, $messages);

        if($validator->fails()){
            $errorMsg = $validator->errors();
            return redirect()->back()->with('errorx', $errorMsg);
        }

        $hasFile = $r->hasFile('image');
        if($hasFile) {
            $valid   = $r->file('image')->isValid();
            if($valid === false) { return redirect()->back()->with('error', 'Gambar Korup! Silahkan upload gambar lain!'); }
        }

        $priceOri = $r->input('price');
        $priceRp = str_replace('Rp','', $priceOri);
        $price = str_replace(',','', $priceRp);
        $numeric = is_numeric($price);

        if($numeric === false) {
            return redirect()->back()->with('error', 'Format Harga Tidak Sesuai!');
        }

        $priceOri = $price;
        $priceProfit = null;
        $priceProfitCoop = null;
        $priceProfitIt = null;
        $ipr = DB::table('tm_percent_increase_prices')->select('active','price','percent_more_than','percent_less_than')->first();
        if($ipr->active === 'Y') {
            if($price != 0) {
                $pd = DB::table('tm_percent_distributions')->select('percent_dept_it','percent_cooperative')->first();
                if($price > $ipr->price) {
                    $priceProfit = ($price * $ipr->percent_more_than) / 100;
                    $price = $price + $priceProfit;
                    $priceProfitCoop = ($priceProfit * $pd->percent_cooperative) / 100;
                    $priceProfitIt = ($priceProfit * $pd->percent_dept_it) / 100;
                } else {
                    $priceProfit = ($price * $ipr->percent_less_than) / 100;
                    $price = $price + $priceProfit;
                    $priceProfitCoop = ($priceProfit * $pd->percent_cooperative) / 100;
                    $priceProfitIt = ($priceProfit * $pd->percent_dept_it) / 100;
                }
            }
        }
        
        $id     = $r->input('id');
        $name   = $r->input('name');
        $active = $r->input('active');
        $type   = $r->input('type');
        $image  = $r->file('image');

        if($hasFile) {
            $nama_photox         = $image->getClientOriginalName();
            $image_info          = explode(".", $nama_photox); 
            $ext                 = end($image_info);
            $imgName             = $id.'-'.now()->format('dmYHis');
            $nama_photo          = $imgName.".".$ext;
            $tujuan_upload_photo = 'images/menus';
            if(!file_exists($tujuan_upload_photo)) {
                mkdir($tujuan_upload_photo, 0777, true);
            }
            if(!file_exists($tujuan_upload_photo)) {
                return back()->with('error','Gagal! Directory cannot be created! Silahkan hubungi Administrator!'); 
            }
            $image->move($tujuan_upload_photo,$nama_photo);
    
            DB::table('menus')->where('id', $id)->update([
                'name'              => $name,
                'active'            => $active,
                'id_menu_type'      => $type,
                'price_ori'         => $priceOri,
                'price_profit'      => $priceProfit,
                'price_profit_coop' => $priceProfitCoop,
                'price_profit_it'   => $priceProfitIt,
                'price'             => $price,
                'image'             => $nama_photo,
                'updated_at'        => now()
            ]);
    
            return redirect()->back()->with('success', 'Berhasil update menu!');
        }

        DB::table('menus')->where('id', $id)->update([
            'name'              => $name,
            'active'            => $active,
            'id_menu_type'      => $type,
            'price_ori'         => $priceOri,
            'price_profit'      => $priceProfit,
            'price_profit_coop' => $priceProfitCoop,
            'price_profit_it'   => $priceProfitIt,
            'price'             => $price,
            'updated_at'        => now()
        ]);

        return redirect()->back()->with('success', 'Berhasil update menu!');
    }

    public function destroy($id)
    {
        DB::table('menus')->where('id', $id)->update(['deleted_at' => now()]);

        return redirect()->back()->with('success', 'Berhasil menghapus menu!');
    }

    public function download()
    {
        $canteen = DB::table('sellers')->select('id')->where('id_user', Auth::user()->id)->first();
        $data = DB::table('menus as a')->join('menu_types as b', 'a.id_menu_type','=','b.id')
                    ->select('a.name','b.name as type','a.price','a.image','a.created_at','a.updated_at')
                    ->where('a.id_seller', $canteen->id)
                    ->whereNull('a.deleted_at')->get();

        return Excel::download(new MenuExport($data), 'Menu.xlsx');
    }
}
