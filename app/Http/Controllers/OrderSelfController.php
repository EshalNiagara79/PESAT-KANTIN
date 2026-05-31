<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Encryption\DecryptException;

class OrderSelfController extends Controller
{
    public function index()
    {
        $seller = DB::table('sellers')->select('id','canteen')->where('close','N')->orderBy('canteen');
        $sellerCount = $seller->count();
        $seller      = $seller->get();
        if($sellerCount) {
            $seller = $seller->map(function ($s, $key) {
                $s->id = Crypt::encryptString($s->id);
                return $s;
            });
        }
        $menuType      = DB::table('menu_types')->select('id','name');
        $menuTypeCount = $menuType->count();
        $menuType      = $menuType->get();
        if($menuTypeCount) {
            $menuType = $menuType->map(function ($mt, $key) {
                $mt->id = Crypt::encryptString($mt->id);
                return $mt;
            });
        }
        return view('order-self',['sellerCount' => $sellerCount,'seller' => $seller,'menuTypeCount' => $menuTypeCount,'menuType' => $menuType]);
    }

    public function coba()
    {
        $seller = DB::table('sellers')->select('id','canteen')->where('close','N')->orderBy('canteen');
        $sellerCount = $seller->count();
        $seller      = $seller->get();
        if($sellerCount) {
            $seller = $seller->map(function ($s, $key) {
                $s->id = Crypt::encryptString($s->id);
                return $s;
            });
        }
        $menuType      = DB::table('menu_types')->select('id','name');
        $menuTypeCount = $menuType->count();
        $menuType      = $menuType->get();
        if($menuTypeCount) {
            $menuType = $menuType->map(function ($mt, $key) {
                $mt->id = Crypt::encryptString($mt->id);
                return $mt;
            });
        }
        return view('coba-order-self',['sellerCount' => $sellerCount,'seller' => $seller,'menuTypeCount' => $menuTypeCount,'menuType' => $menuType]);
    }

    public function building_1()
    {
        $seller = DB::table('sellers')->select('id','canteen')->where([['location','1'],['close','N']])->orderBy('canteen');
        $sellerCount = $seller->count();
        $seller      = $seller->get();
        if($sellerCount) {
            $seller = $seller->map(function ($s, $key) {
                $s->id = Crypt::encryptString($s->id);
                return $s;
            });
        }
        $menuType      = DB::table('menu_types')->select('id','name');
        $menuTypeCount = $menuType->count();
        $menuType      = $menuType->get();
        if($menuTypeCount) {
            $menuType = $menuType->map(function ($mt, $key) {
                $mt->id = Crypt::encryptString($mt->id);
                return $mt;
            });
        }
        return view('order-self',['sellerCount' => $sellerCount,'seller' => $seller,'menuTypeCount' => $menuTypeCount,'menuType' => $menuType]);
    }

    public function building_3()
    {
        $seller = DB::table('sellers')->select('id','canteen')->where([['location','3'],['close','N']])->orderBy('canteen');
        $sellerCount = $seller->count();
        $seller      = $seller->get();
        if($sellerCount) {
            $seller = $seller->map(function ($s, $key) {
                $s->id = Crypt::encryptString($s->id);
                return $s;
            });
        }
        $menuType      = DB::table('menu_types')->select('id','name');
        $menuTypeCount = $menuType->count();
        $menuType      = $menuType->get();
        if($menuTypeCount) {
            $menuType = $menuType->map(function ($mt, $key) {
                $mt->id = Crypt::encryptString($mt->id);
                return $mt;
            });
        }
        return view('order-self',['sellerCount' => $sellerCount,'seller' => $seller,'menuTypeCount' => $menuTypeCount,'menuType' => $menuType]);
    }

    public function penus()
    {
        $seller = DB::table('sellers')->select('id','canteen')->where([['location','penus'],['close','N']])->orderBy('canteen');
        $sellerCount = $seller->count();
        $seller      = $seller->get();
        if($sellerCount) {
            $seller = $seller->map(function ($s, $key) {
                $s->id = Crypt::encryptString($s->id);
                return $s;
            });
        }
        $menuType      = DB::table('menu_types')->select('id','name');
        $menuTypeCount = $menuType->count();
        $menuType      = $menuType->get();
        if($menuTypeCount) {
            $menuType = $menuType->map(function ($mt, $key) {
                $mt->id = Crypt::encryptString($mt->id);
                return $mt;
            });
        }
        return view('order-self',['sellerCount' => $sellerCount,'seller' => $seller,'menuTypeCount' => $menuTypeCount,'menuType' => $menuType]);
    }

    public function kbs()
    {
        $seller = DB::table('sellers')->select('id','canteen')->where([['location','kbs'],['close','N']])->orderBy('canteen');
        $sellerCount = $seller->count();
        $seller      = $seller->get();
        if($sellerCount) {
            $seller = $seller->map(function ($s, $key) {
                $s->id = Crypt::encryptString($s->id);
                return $s;
            });
        }
        $menuType      = DB::table('menu_types')->select('id','name');
        $menuTypeCount = $menuType->count();
        $menuType      = $menuType->get();
        if($menuTypeCount) {
            $menuType = $menuType->map(function ($mt, $key) {
                $mt->id = Crypt::encryptString($mt->id);
                return $mt;
            });
        }
        return view('order-self',['sellerCount' => $sellerCount,'seller' => $seller,'menuTypeCount' => $menuTypeCount,'menuType' => $menuType]);
    }

    public function menu(Request $r)
    {
        $keyx = $r->input('key') ?? null;
        $typex = $r->input('category') ?? null;
        $search = $r->input('search') ?? null;
        if(!$keyx) {
            return redirect()->route('order-self')->with('error','Kantin Kosong!');
        }
        if($r->ajax())
        {
            try {
                $key = Crypt::decryptString($keyx);
            } catch (DecryptException $e) {
                Log::error($keyx.': ID Kantin Self Order Tidak Sesuai');
    
                return redirect()->route('order-self')-with('error','Kantin Tidak Dikenali! Silahkan hubungi Administrator!');
            }
            
            $data = DB::table('menus as a')
                    ->join('menu_types as b', 'a.id_menu_type','=','b.id')
                    ->select('a.id','a.name','a.id_menu_type as id_type','b.name as type','a.price','a.image')
                    ->where([['a.id_seller', $key],['a.active','Y']])->whereNull('a.deleted_at');
            if($typex && $typex != 'undefined') {
                try {
                    $type = Crypt::decryptString($typex);
                } catch (DecryptException $e) {
                    Log::error($typex.': Kategori Kantin Self Order Tidak Sesuai');
                    return redirect()->route('order-self')->with('error','Kategori Kantin Tidak Dikenali! Silahkan hubungi Administrator!');
                }
                if($type) { $data = $data->where('a.id_menu_type', $type); }
            }
            if($search) { $data = $data->where('a.name', 'LIKE', '%'.$search.'%'); }
            $data = $data->get();
            return response()->json(['data' => $data]);
        }
    }

    public function pay(Request $r)
    {
        $canteen = $r->input('canteen') ?? null;
        try {
            $idCanteen = Crypt::decryptString($canteen);
        } catch (DecryptException $e) {
            Log::error($canteen.': ID Kantin Pembayaran Self Order Tidak Sesuai');

            return response()->json(['status' => 'error','msg' => 'Kantin Tidak Dikenali! Silahkan hubungi Administrator!']);
        }
        $rfid = $r->input('rfid') ?? null;
        $check = DB::table('buyers')->where('rfid', $rfid)->whereNull('deleted_at')->count();
        if(!$check) {
            return response()->json(['status' => 'error','msg' => 'Pembayaran Gagal! Pembeli tidak ditemukan! Silahkan hubungi administrator!']);
        }
        $check = DB::table('buyers')->where([['rfid', $rfid],['block','Y']])->whereNull('deleted_at')->count();
        if($check) {
            return response()->json(['status' => 'error','msg' => 'Pembayaran Gagal! Kartu telah diblokir! Silahkan hubungi administrator!']);
        }
        $check = DB::table('sellers')->where('id', $idCanteen)->whereNull('deleted_at')->count();
        if(!$check) {
            return response()->json(['status' => 'error','msg' => 'Pembayaran Gagal! Penjual tidak ditemukan! Silahkan pilih kantin lain, atau hubungi administrator!']);
        }
        $dataBuyer = DB::table('buyers')->select('id','id_user','hp')->where('rfid', $rfid)->whereNull('deleted_at')->first();
        $dataSeller = DB::table('sellers')->select('id_user','canteen')->where('id', $idCanteen)->first();
        
        $dpay = $r->input('dpay') ?? null;
        parse_str($dpay, $dataParse);
        $total = 0;
        $idArr = [];
        foreach($dataParse['data'] as $d) {
            array_push($idArr,$d['id']);
            $total = $total + $d['total'];
        }

        $increase = DB::table('tm_percent_increase_prices')->select('active')->first();
        if($increase->active === 'Y') {
            $check = DB::table('menus')->whereIn('id',$idArr)->whereNull('price_profit')->count();
            if($check) {
                $menuNames = DB::table('menus')->select('name')->whereIn('id',$idArr)->whereNull('price_profit')->get();
                $menuName = null;
                foreach ($menuNames as $mn) {
                    if($menuName) {
                        $menuName = $menuName.', '.$mn->name;
                    } else {
                        $menuName = $mn->name;
                    }
                }
                return response()->json(['status' => 'error','msg' => 'Gagal! Menu '.$menuName.' belum di update! Silahkan hubungi Penjual!']);
            }
        } else {
            $check = DB::table('menus')->whereIn('id',$idArr)->whereNotNull('price_profit')->count();
            if($check) {
                $menuNames = DB::table('menus')->select('name')->whereIn('id',$idArr)->whereNotNull('price_profit')->get();
                $menuName = null;
                foreach ($menuNames as $mn) {
                    if($menuName) {
                        $menuName = $menuName.', '.$mn->name;
                    } else {
                        $menuName = $mn->name;
                    }
                }
                return response()->json(['status' => 'error','msg' => 'Gagal! Menu '.$menuName.' belum di update! Silahkan hubungi Penjual!']);
            }
        }

        $profitCoop = null;
        $profitIt = null;
        $menuPrice = DB::table('menus')->select('id','price_ori','price_profit_coop','price_profit_it')->whereIn('id',$idArr)->get();
        if($increase->active === 'Y') {
            foreach ($menuPrice as $mp) {
                foreach ($dataParse['data'] as $d) {
                    if($d['id'] == $mp->id) {
                        $profitMenuCoop = $mp->price_profit_coop * $d['qty'];
                        if($profitCoop) {
                            $profitCoop = $profitCoop + $profitMenuCoop;
                        } else {
                            $profitCoop = $profitMenuCoop;
                        }
                    }
                }
            }
            foreach ($menuPrice as $mp) {
                foreach ($dataParse['data'] as $d) {
                    if($d['id'] == $mp->id) {
                        $profitMenuIt = $mp->price_profit_it * $d['qty'];
                        if($profitIt) {
                            $profitIt = $profitIt + $profitMenuIt;
                        } else {
                            $profitIt = $profitMenuIt;
                        }
                    }
                }
            }
        }

        $priceOri = null;
        foreach ($menuPrice as $mp) {
            foreach ($dataParse['data'] as $d) {
                if($d['id'] == $mp->id) {
                    $priceMenuOri = $mp->price_ori * $d['qty'];
                    if($priceOri) {
                        $priceOri = $priceOri + $priceMenuOri;
                    } else {
                        $priceOri = $priceMenuOri;
                    }
                }
            }
        }
        
        $saldoProfitCoop = 0;
        $saldoProfitIt = 0;
        $saldoBefore = 0;
        $saldoAfter = 0;
        $saldoCanteen = 0;
        $totalName = '';
        $saldoBeforeName = '';
        $dbTrans = DB::transaction(function () use($idCanteen,$dataParse,$menuPrice,$total,$priceOri,$dataBuyer,$dataSeller,$profitCoop,$profitIt,&$saldoBefore,&$saldoAfter,&$saldoCanteen,&$totalName,&$saldoBeforeName,&$saldoProfitCoop,&$saldoProfitIt) {
            $saldoBeforex = DB::table('balances')->select('saldo')->where('id_user', $dataBuyer->id_user)->lockForUpdate()->first();
            $saldoBefore = $saldoBeforex->saldo;
            $saldoCanteenx = DB::table('balances')->select('saldo')->where('id_user', $dataSeller->id_user)->lockForUpdate()->first();
            $saldoCanteen = $saldoCanteenx->saldo;

            $saldoBeforeName = number_format($saldoBefore,0,",",".");
            $totalName = number_format($total,0,",",".");
            $saldoAfter = $saldoBefore - $total;
            $saldoCanteen = $saldoCanteen + $priceOri;
            
            if($saldoAfter < 0) {
                return response()->json(['status' => 'error','msg' => 'Pembayaran '.$totalName.' Gagal! Saldo Tidak Cukup! Saldo Saat ini: '.$saldoBeforeName]);
            }
            
            DB::table('balances')->where('id_user', $dataBuyer->id_user)->update([
                'saldo' => $saldoAfter,
                'updated_at' => now()
            ]);
            DB::table('balances')->where('id_user', $dataSeller->id_user)->update([
                'saldo' => $saldoCanteen,
                'updated_at' => now()
            ]);
            if($profitCoop) {
                $saldoProfit = DB::table('balance_distributions')->select('dept_it','cooperative')->lockForUpdate()->first();
                $saldoProfitCoop = $saldoProfit->cooperative + $profitCoop;
                $saldoProfitIt = $saldoProfit->dept_it + $profitIt;
                DB::table('balance_distributions')->update([
                    'dept_it'     => $saldoProfitIt,
                    'cooperative' => $saldoProfitCoop,
                    'updated_at'  => now()
                ]);
            }

            $idTransaction = DB::table('transactions')->insertGetId([
                'id_canteen'   => $idCanteen,
                'id_buyer'     => $dataBuyer->id,
                'amount_ori'   => $priceOri,
                'amount'       => $total,
                'before_saldo' => $saldoBefore,
                'after_saldo'  => $saldoAfter,
                'created_at'   => now()
            ]);

            foreach($dataParse['data'] as $d) {
                foreach ($menuPrice as $mp) {
                    if($d['id'] == $mp->id) {
                        $amountOri = $mp->price_ori * $d['qty'];
                        DB::table('transaction_items')->insert([
                            'id_transaction' => $idTransaction,
                            'id_menu'        => $d['id'],
                            'price_ori'      => $mp->price_ori,
                            'price'          => $d['price'],
                            'quantity'       => $d['qty'],
                            'amount_ori'     => $amountOri,
                            'amount'         => $d['total'],
                            'created_at'     => now()
                        ]);
                    }
                }
            }
            if($profitCoop) {
                DB::table('tr_distributions')->insert([
                    'id_transaction' => $idTransaction,
                    'account'        => 'coop',
                    'type'           => 'K',
                    'nominal'        => $profitCoop,
                    'saldo'          => $saldoProfitCoop,
                    'user'           => 'buyer',
                    'created_at'     => now()
                ]);
                DB::table('tr_distributions')->insert([
                    'id_transaction' => $idTransaction,
                    'account'        => 'it',
                    'type'           => 'K',
                    'nominal'        => $profitIt,
                    'saldo'          => $saldoProfitIt,
                    'user'           => 'buyer',
                    'created_at'     => now()
                ]);
            }
        });
        if($dbTrans) {
            return response()->json(['status' => 'error','msg' => $dbTrans->getData()->msg]);
        }        

        $saldoNowName = number_format($saldoAfter,0,",",".");

        if($dataBuyer->hp) {
            $resMsg = 'Pesanan Berhasil Terbayar. Total Pembayaran: '.$totalName.', Saldo Sebelumnya: '.$saldoBeforeName.', Saldo Saat Ini: '.$saldoNowName;
            $wa = DB::table('tm_was')->first();
            $waMsg = $wa->order;
            $waMsg = preg_replace("/%kantin%/i", $dataSeller->canteen, $waMsg);
            $waMsg = preg_replace("/%bayar%/i", $totalName, $waMsg);
            $waMsg = preg_replace("/%saldo-sebelumnya%/i", $saldoBeforeName, $waMsg);
            $waMsg = preg_replace("/%saldo%/i", $saldoNowName, $waMsg);

            DB::table('tr_was')->insert([
                'id_buyer'   => $dataBuyer->id,
                'id_canteen' => $idCanteen,
                'wa'         => $dataBuyer->hp,
                'type'       => 'order',
                'msg'        => $waMsg,
                'created_at' => now(),
            ]);
        } else {
            $resMsg = '(Info Gagal Terkirim! Silahkan update nomor Whatsapp Anda!) Pesanan Berhasil Terbayar. Total Pembayaran: '.$totalName.', Saldo Sebelumnya: '.$saldoBeforeName.', Saldo Saat Ini: '.$saldoNowName;
        }
        
        return response()->json([
            'status' => 'success',
            'msg' => $resMsg,
        ]);
    }

    public function pay_coba(Request $r)
    {
        $canteen = $r->input('canteen') ?? null;
        try {
            $idCanteen = Crypt::decryptString($canteen);
        } catch (DecryptException $e) {
            Log::error($canteen.': ID Kantin Pembayaran Self Order Tidak Sesuai');

            return response()->json(['status' => 'error','msg' => 'Kantin Tidak Dikenali! Silahkan hubungi Administrator!']);
        }
        $rfid = $r->input('rfid') ?? null;
        $check = DB::table('buyers')->where('rfid', $rfid)->whereNull('deleted_at')->count();
        if(!$check) {
            return response()->json(['status' => 'error','msg' => 'Pembayaran Gagal! Pembeli tidak ditemukan! Silahkan hubungi administrator!']);
        }
        $check = DB::table('buyers')->where([['rfid', $rfid],['block','Y']])->whereNull('deleted_at')->count();
        if($check) {
            return response()->json(['status' => 'error','msg' => 'Pembayaran Gagal! Kartu telah diblokir! Silahkan hubungi administrator!']);
        }
        $check = DB::table('sellers')->where('id', $idCanteen)->whereNull('deleted_at')->count();
        if(!$check) {
            return response()->json(['status' => 'error','msg' => 'Pembayaran Gagal! Penjual tidak ditemukan! Silahkan pilih kantin lain, atau hubungi administrator!']);
        }
        $dataBuyer = DB::table('buyers')->select('id','id_user','hp')->where('rfid', $rfid)->whereNull('deleted_at')->first();
        $dataSeller = DB::table('sellers')->select('id_user','canteen')->where('id', $idCanteen)->first();
        
        $dpay = $r->input('dpay') ?? null;
        parse_str($dpay, $dataParse);
        $total = 0;
        $idArr = [];
        foreach($dataParse['data'] as $d) {
            array_push($idArr,$d['id']);
            $total = $total + $d['total'];
        }

        $increase = DB::table('tm_percent_increase_prices')->select('active')->first();
        if($increase->active === 'Y') {
            $check = DB::table('menus')->whereIn('id',$idArr)->whereNull('price_profit')->count();
            if($check) {
                $menuNames = DB::table('menus')->select('name')->whereIn('id',$idArr)->whereNull('price_profit')->get();
                $menuName = null;
                foreach ($menuNames as $mn) {
                    if($menuName) {
                        $menuName = $menuName.', '.$mn->name;
                    } else {
                        $menuName = $mn->name;
                    }
                }
                return response()->json(['status' => 'error','msg' => 'Gagal! Menu '.$menuName.' belum di update! Silahkan hubungi Penjual!']);
            }
        } else {
            $check = DB::table('menus')->whereIn('id',$idArr)->whereNotNull('price_profit')->count();
            if($check) {
                $menuNames = DB::table('menus')->select('name')->whereIn('id',$idArr)->whereNotNull('price_profit')->get();
                $menuName = null;
                foreach ($menuNames as $mn) {
                    if($menuName) {
                        $menuName = $menuName.', '.$mn->name;
                    } else {
                        $menuName = $mn->name;
                    }
                }
                return response()->json(['status' => 'error','msg' => 'Gagal! Menu '.$menuName.' belum di update! Silahkan hubungi Penjual!']);
            }
        }

        $profitCoop = null;
        $profitIt = null;
        $menuPrice = DB::table('menus')->select('id','price_ori','price_profit_coop','price_profit_it')->whereIn('id',$idArr)->get();
        if($increase->active === 'Y') {
            foreach ($menuPrice as $mp) {
                foreach ($dataParse['data'] as $d) {
                    if($d['id'] == $mp->id) {
                        $profitMenuCoop = $mp->price_profit_coop * $d['qty'];
                        if($profitCoop) {
                            $profitCoop = $profitCoop + $profitMenuCoop;
                        } else {
                            $profitCoop = $profitMenuCoop;
                        }
                    }
                }
            }
            foreach ($menuPrice as $mp) {
                foreach ($dataParse['data'] as $d) {
                    if($d['id'] == $mp->id) {
                        $profitMenuIt = $mp->price_profit_it * $d['qty'];
                        if($profitIt) {
                            $profitIt = $profitIt + $profitMenuIt;
                        } else {
                            $profitIt = $profitMenuIt;
                        }
                    }
                }
            }
        }

        $priceOri = null;
        foreach ($menuPrice as $mp) {
            foreach ($dataParse['data'] as $d) {
                if($d['id'] == $mp->id) {
                    $priceMenuOri = $mp->price_ori * $d['qty'];
                    if($priceOri) {
                        $priceOri = $priceOri + $priceMenuOri;
                    } else {
                        $priceOri = $priceMenuOri;
                    }
                }
            }
        }
        
        $saldoProfitCoop = 0;
        $saldoProfitIt = 0;
        $saldoBefore = 0;
        $saldoAfter = 0;
        $saldoCanteen = 0;
        $totalName = '';
        $saldoBeforeName = '';
        $balancesBuyer = null;
        $balancesSeller = null;
        $balanceDistributions = null;
        $dbTrans = DB::transaction(function () use(&$balancesBuyer,&$balancesSeller,&$balanceDistributions,$total,$priceOri,$dataBuyer,$dataSeller,$profitCoop,$profitIt,&$saldoBefore,&$saldoAfter,&$saldoCanteen,&$totalName,&$saldoBeforeName,&$saldoProfitCoop,&$saldoProfitIt) {
            $saldoBeforex = DB::table('balances')->select('saldo')->where('id_user', $dataBuyer->id_user)->first();
            $saldoBefore = $saldoBeforex->saldo;
            $saldoCanteenx = DB::table('balances')->select('saldo')->where('id_user', $dataSeller->id_user)->first();
            $saldoCanteen = $saldoCanteenx->saldo;

            $saldoBeforeName = number_format($saldoBefore,0,",",".");
            $totalName = number_format($total,0,",",".");
            $saldoAfter = $saldoBefore - $total;
            $saldoCanteen = $saldoCanteen + $priceOri;
            
            if($saldoAfter < 0) {
                return response()->json(['status' => 'error','msg' => 'Pembayaran '.$totalName.' Gagal! Saldo Tidak Cukup! Saldo Saat ini: '.$saldoBeforeName]);
            }
            
            // DB::table('balances')->where('id_user', $dataBuyer->id_user)->update([
            //     'saldo' => $saldoAfter,
            //     'updated_at' => now()
            // ]);
            // DB::table('balances')->where('id_user', $dataSeller->id_user)->update([
            //     'saldo' => $saldoCanteen,
            //     'updated_at' => now()
            // ]);
            $balancesBuyer = [
                'saldo' => $saldoAfter,
                'updated_at' => now()
            ];

            $balancesSeller = [
                'saldo' => $saldoCanteen,
                'updated_at' => now()
            ];
            if($profitCoop) {
                $saldoProfit = DB::table('balance_distributions')->select('dept_it','cooperative')->first();
                $saldoProfitCoop = $saldoProfit->cooperative + $profitCoop;
                $saldoProfitIt = $saldoProfit->dept_it + $profitIt;
                // DB::table('balance_distributions')->update([
                //     'dept_it'     => $saldoProfitIt,
                //     'cooperative' => $saldoProfitCoop,
                //     'updated_at'  => now()
                // ]);
                $balanceDistributions = [
                    'dept_it'     => $saldoProfitIt,
                    'cooperative' => $saldoProfitCoop,
                    'updated_at'  => now()
                ];
            }
        });
        if($dbTrans) {
            return response()->json(['status' => 'error','msg' => $dbTrans->getData()->msg]);
        }

        // $idTransaction = DB::table('transactions')->insertGetId([
        //     'id_canteen'   => $idCanteen,
        //     'id_buyer'     => $dataBuyer->id,
        //     'amount_ori'   => $priceOri,
        //     'amount'       => $total,
        //     'before_saldo' => $saldoBefore,
        //     'after_saldo'  => $saldoAfter,
        //     'created_at'   => now()
        // ]);

        $idTransaction = 123;
        $transactions = [
            'id_canteen'   => $idCanteen,
            'id_buyer'     => $dataBuyer->id,
            'amount_ori'   => $priceOri,
            'amount'       => $total,
            'before_saldo' => $saldoBefore,
            'after_saldo'  => $saldoAfter,
            'created_at'   => now()
        ];

        $transactionItems = null;
        foreach($dataParse['data'] as $d) {
            foreach ($menuPrice as $mp) {
                if($d['id'] == $mp->id) {
                    $amountOri = $mp->price_ori * $d['qty'];
                    // DB::table('transaction_items')->insert([
                    //     'id_transaction' => $idTransaction,
                    //     'id_menu'        => $d['id'],
                    //     'price_ori'      => $mp->price_ori,
                    //     'price'          => $d['price'],
                    //     'quantity'       => $d['qty'],
                    //     'amount_ori'     => $amountOri,
                    //     'amount'         => $d['total'],
                    //     'created_at'     => now()
                    // ]);
                    $transactionItems[] = [
                        'id_transaction' => $idTransaction,
                        'id_menu'        => $d['id'],
                        'price_ori'      => $mp->price_ori,
                        'price'          => $d['price'],
                        'quantity'       => $d['qty'],
                        'amount_ori'     => $amountOri,
                        'amount'         => $d['total'],
                        'created_at'     => now()
                    ];
                }
            }
        }
        if($profitCoop) {
            // DB::table('tr_distributions')->insert([
            //     'id_transaction' => $idTransaction,
            //     'account'        => 'coop',
            //     'type'           => 'K',
            //     'nominal'        => $profitCoop,
            //     'saldo'          => $saldoProfitCoop,
            //     'user'           => 'buyer',
            //     'created_at'     => now()
            // ]);
            // DB::table('tr_distributions')->insert([
            //     'id_transaction' => $idTransaction,
            //     'account'        => 'it',
            //     'type'           => 'K',
            //     'nominal'        => $profitIt,
            //     'saldo'          => $saldoProfitIt,
            //     'user'           => 'buyer',
            //     'created_at'     => now()
            // ]);
            $trDistributionsCoop = [
                'id_transaction' => $idTransaction,
                'account'        => 'coop',
                'type'           => 'K',
                'nominal'        => $profitCoop,
                'saldo'          => $saldoProfitCoop,
                'user'           => 'buyer',
                'created_at'     => now()
            ];
            $trDistributionsIt = [
                'id_transaction' => $idTransaction,
                'account'        => 'it',
                'type'           => 'K',
                'nominal'        => $profitIt,
                'saldo'          => $saldoProfitIt,
                'user'           => 'buyer',
                'created_at'     => now()
            ];
        }

        $saldoNowName = number_format($saldoAfter,0,",",".");

        if($dataBuyer->hp) {
            $resMsg = 'Pesanan Berhasil Terbayar. Total Pembayaran: '.$totalName.', Saldo Sebelumnya: '.$saldoBeforeName.', Saldo Saat Ini: '.$saldoNowName;
            // $wa = DB::table('tm_was')->first();
            // $waMsg = $wa->order;
            // $waMsg = preg_replace("/%kantin%/i", $dataSeller->canteen, $waMsg);
            // $waMsg = preg_replace("/%bayar%/i", $totalName, $waMsg);
            // $waMsg = preg_replace("/%saldo-sebelumnya%/i", $saldoBeforeName, $waMsg);
            // $waMsg = preg_replace("/%saldo%/i", $saldoNowName, $waMsg);

            // DB::table('tr_was')->insert([
            //     'id_buyer'   => $dataBuyer->id,
            //     'id_canteen' => $idCanteen,
            //     'wa'         => $dataBuyer->hp,
            //     'type'       => 'order',
            //     'msg'        => $waMsg,
            //     'created_at' => now(),
            // ]);
        } else {
            $resMsg = '(Info Gagal Terkirim! Silahkan update nomor Whatsapp Anda!) Pesanan Berhasil Terbayar. Total Pembayaran: '.$totalName.', Saldo Sebelumnya: '.$saldoBeforeName.', Saldo Saat Ini: '.$saldoNowName;
        }

        $response = [
            'balancesBuyer' => $balancesBuyer,
            'balancesSeller' => $balancesSeller,
            'balanceDistributions' => $balanceDistributions,
            'idTransaction' => $idTransaction,
            'transactions' => $transactions,
            'transactionItems' => $transactionItems,
            'trDistributionsCoop' => $trDistributionsCoop,
            'trDistributionsIt' => $trDistributionsIt,
        ];
        
        return response()->json([
            'status' => 'success',
            'msg' => $resMsg,
            'respon' => $response
        ]);
    }

    public function pay_voucher(Request $r)
    {
        $canteen = $r->input('canteen') ?? null;
        try {
            $idCanteen = Crypt::decryptString($canteen);
        } catch (DecryptException $e) {
            Log::error($canteen.': ID Kantin Pembayaran Self Order Tidak Sesuai');

            return response()->json(['status' => 'error','msg' => 'Kantin Tidak Dikenali! Silahkan hubungi Administrator!']);
        }
        $rfid = $r->input('rfid') ?? null;
        $check = DB::table('buyers')->where('rfid', $rfid)->whereNull('deleted_at')->count();
        if(!$check) {
            return response()->json(['status' => 'error','msg' => 'Pembayaran Gagal! Pembeli tidak ditemukan! Silahkan hubungi administrator!']);
        }
        $check = DB::table('buyers')->where([['rfid', $rfid],['block','Y']])->whereNull('deleted_at')->count();
        if($check) {
            return response()->json(['status' => 'error','msg' => 'Pembayaran Gagal! Kartu telah diblokir! Silahkan hubungi administrator!']);
        }
        $check = DB::table('sellers')->where('id', $idCanteen)->whereNull('deleted_at')->count();
        if(!$check) {
            return response()->json(['status' => 'error','msg' => 'Pembayaran Gagal! Penjual tidak ditemukan! Silahkan pilih kantin lain, atau hubungi administrator!']);
        }
        $dataBuyer = DB::table('buyers')->select('id','id_user','hp')->where('rfid', $rfid)->whereNull('deleted_at')->first();
        $dataSeller = DB::table('sellers')->select('id_user','canteen')->where('id', $idCanteen)->first();
        
        $dpay = $r->input('dpay') ?? null;
        parse_str($dpay, $dataParse);
        $total = 0;
        $idArr = [];
        foreach($dataParse['data'] as $d) {
            array_push($idArr,$d['id']);
            $total = $total + $d['total'];
        }

        $increase = DB::table('tm_percent_increase_prices')->select('active')->first();
        if($increase->active === 'Y') {
            $check = DB::table('menus')->whereIn('id',$idArr)->whereNull('price_profit')->count();
            if($check) {
                $menuNames = DB::table('menus')->select('name')->whereIn('id',$idArr)->whereNull('price_profit')->get();
                $menuName = null;
                foreach ($menuNames as $mn) {
                    if($menuName) {
                        $menuName = $menuName.', '.$mn->name;
                    } else {
                        $menuName = $mn->name;
                    }
                }
                return response()->json(['status' => 'error','msg' => 'Gagal! Menu '.$menuName.' belum di update! Silahkan hubungi Penjual!']);
            }
        } else {
            $check = DB::table('menus')->whereIn('id',$idArr)->whereNotNull('price_profit')->count();
            if($check) {
                $menuNames = DB::table('menus')->select('name')->whereIn('id',$idArr)->whereNotNull('price_profit')->get();
                $menuName = null;
                foreach ($menuNames as $mn) {
                    if($menuName) {
                        $menuName = $menuName.', '.$mn->name;
                    } else {
                        $menuName = $mn->name;
                    }
                }
                return response()->json(['status' => 'error','msg' => 'Gagal! Menu '.$menuName.' belum di update! Silahkan hubungi Penjual!']);
            }
        }

        $profitCoop = null;
        $profitIt = null;
        $menuPrice = DB::table('menus')->select('id','price_ori','price_profit_coop','price_profit_it')->whereIn('id',$idArr)->get();
        if($increase->active === 'Y') {
            foreach ($menuPrice as $mp) {
                foreach ($dataParse['data'] as $d) {
                    if($d['id'] == $mp->id) {
                        $profitMenuCoop = $mp->price_profit_coop * $d['qty'];
                        if($profitCoop) {
                            $profitCoop = $profitCoop + $profitMenuCoop;
                        } else {
                            $profitCoop = $profitMenuCoop;
                        }
                    }
                }
            }
            foreach ($menuPrice as $mp) {
                foreach ($dataParse['data'] as $d) {
                    if($d['id'] == $mp->id) {
                        $profitMenuIt = $mp->price_profit_it * $d['qty'];
                        if($profitIt) {
                            $profitIt = $profitIt + $profitMenuIt;
                        } else {
                            $profitIt = $profitMenuIt;
                        }
                    }
                }
            }
        }

        $priceOri = null;
        foreach ($menuPrice as $mp) {
            foreach ($dataParse['data'] as $d) {
                if($d['id'] == $mp->id) {
                    $priceMenuOri = $mp->price_ori * $d['qty'];
                    if($priceOri) {
                        $priceOri = $priceOri + $priceMenuOri;
                    } else {
                        $priceOri = $priceMenuOri;
                    }
                }
            }
        }
        
        $saldoProfitCoop = 0;
        $saldoProfitIt = 0;
        $saldoBefore = 0;
        $saldoAfter = 0;
        $saldoCanteen = 0;
        $totalName = '';
        $saldoBeforeName = '';
        $balancesBuyer = null;
        $balancesSeller = null;
        $balanceDistributions = null;
        $dbTrans = DB::transaction(function () use(&$balancesBuyer,&$balancesSeller,&$balanceDistributions,$total,$priceOri,$dataBuyer,$dataSeller,$profitCoop,$profitIt,&$saldoBefore,&$saldoAfter,&$saldoCanteen,&$totalName,&$saldoBeforeName,&$saldoProfitCoop,&$saldoProfitIt) {
            $saldoBeforex = DB::table('balances')->select('saldo')->where('id_user', $dataBuyer->id_user)->first();
            $saldoBefore = $saldoBeforex->saldo;
            $saldoCanteenx = DB::table('balances')->select('saldo')->where('id_user', $dataSeller->id_user)->first();
            $saldoCanteen = $saldoCanteenx->saldo;

            $saldoBeforeName = number_format($saldoBefore,0,",",".");
            $totalName = number_format($total,0,",",".");
            $saldoAfter = $saldoBefore - $total;
            $saldoCanteen = $saldoCanteen + $priceOri;
            
            if($saldoAfter < 0) {
                return response()->json(['status' => 'error','msg' => 'Pembayaran '.$totalName.' Gagal! Saldo Tidak Cukup! Saldo Saat ini: '.$saldoBeforeName]);
            }
            
            // DB::table('balances')->where('id_user', $dataBuyer->id_user)->update([
            //     'saldo' => $saldoAfter,
            //     'updated_at' => now()
            // ]);
            // DB::table('balances')->where('id_user', $dataSeller->id_user)->update([
            //     'saldo' => $saldoCanteen,
            //     'updated_at' => now()
            // ]);
            $balancesBuyer = [
                'saldo' => $saldoAfter,
                'updated_at' => now()
            ];

            $balancesSeller = [
                'saldo' => $saldoCanteen,
                'updated_at' => now()
            ];
            if($profitCoop) {
                $saldoProfit = DB::table('balance_distributions')->select('dept_it','cooperative')->first();
                $saldoProfitCoop = $saldoProfit->cooperative + $profitCoop;
                $saldoProfitIt = $saldoProfit->dept_it + $profitIt;
                // DB::table('balance_distributions')->update([
                //     'dept_it'     => $saldoProfitIt,
                //     'cooperative' => $saldoProfitCoop,
                //     'updated_at'  => now()
                // ]);
                $balanceDistributions = [
                    'dept_it'     => $saldoProfitIt,
                    'cooperative' => $saldoProfitCoop,
                    'updated_at'  => now()
                ];
            }
        });
        if($dbTrans) {
            return response()->json(['status' => 'error','msg' => $dbTrans->getData()->msg]);
        }

        // $idTransaction = DB::table('transactions')->insertGetId([
        //     'id_canteen'   => $idCanteen,
        //     'id_buyer'     => $dataBuyer->id,
        //     'amount_ori'   => $priceOri,
        //     'amount'       => $total,
        //     'before_saldo' => $saldoBefore,
        //     'after_saldo'  => $saldoAfter,
        //     'created_at'   => now()
        // ]);

        $idTransaction = 123;
        $transactions = [
            'id_canteen'   => $idCanteen,
            'id_buyer'     => $dataBuyer->id,
            'amount_ori'   => $priceOri,
            'amount'       => $total,
            'before_saldo' => $saldoBefore,
            'after_saldo'  => $saldoAfter,
            'created_at'   => now()
        ];

        $transactionItems = null;
        foreach($dataParse['data'] as $d) {
            foreach ($menuPrice as $mp) {
                if($d['id'] == $mp->id) {
                    $amountOri = $mp->price_ori * $d['qty'];
                    // DB::table('transaction_items')->insert([
                    //     'id_transaction' => $idTransaction,
                    //     'id_menu'        => $d['id'],
                    //     'price_ori'      => $mp->price_ori,
                    //     'price'          => $d['price'],
                    //     'quantity'       => $d['qty'],
                    //     'amount_ori'     => $amountOri,
                    //     'amount'         => $d['total'],
                    //     'created_at'     => now()
                    // ]);
                    $transactionItems[] = [
                        'id_transaction' => $idTransaction,
                        'id_menu'        => $d['id'],
                        'price_ori'      => $mp->price_ori,
                        'price'          => $d['price'],
                        'quantity'       => $d['qty'],
                        'amount_ori'     => $amountOri,
                        'amount'         => $d['total'],
                        'created_at'     => now()
                    ];
                }
            }
        }
        if($profitCoop) {
            // DB::table('tr_distributions')->insert([
            //     'id_transaction' => $idTransaction,
            //     'account'        => 'coop',
            //     'type'           => 'K',
            //     'nominal'        => $profitCoop,
            //     'saldo'          => $saldoProfitCoop,
            //     'user'           => 'buyer',
            //     'created_at'     => now()
            // ]);
            // DB::table('tr_distributions')->insert([
            //     'id_transaction' => $idTransaction,
            //     'account'        => 'it',
            //     'type'           => 'K',
            //     'nominal'        => $profitIt,
            //     'saldo'          => $saldoProfitIt,
            //     'user'           => 'buyer',
            //     'created_at'     => now()
            // ]);
            $trDistributionsCoop = [
                'id_transaction' => $idTransaction,
                'account'        => 'coop',
                'type'           => 'K',
                'nominal'        => $profitCoop,
                'saldo'          => $saldoProfitCoop,
                'user'           => 'buyer',
                'created_at'     => now()
            ];
            $trDistributionsIt = [
                'id_transaction' => $idTransaction,
                'account'        => 'it',
                'type'           => 'K',
                'nominal'        => $profitIt,
                'saldo'          => $saldoProfitIt,
                'user'           => 'buyer',
                'created_at'     => now()
            ];
        }

        $saldoNowName = number_format($saldoAfter,0,",",".");

        if($dataBuyer->hp) {
            $resMsg = 'Pesanan Berhasil Terbayar. Total Pembayaran: '.$totalName.', Saldo Sebelumnya: '.$saldoBeforeName.', Saldo Saat Ini: '.$saldoNowName;
            // $wa = DB::table('tm_was')->first();
            // $waMsg = $wa->order;
            // $waMsg = preg_replace("/%kantin%/i", $dataSeller->canteen, $waMsg);
            // $waMsg = preg_replace("/%bayar%/i", $totalName, $waMsg);
            // $waMsg = preg_replace("/%saldo-sebelumnya%/i", $saldoBeforeName, $waMsg);
            // $waMsg = preg_replace("/%saldo%/i", $saldoNowName, $waMsg);

            // DB::table('tr_was')->insert([
            //     'id_buyer'   => $dataBuyer->id,
            //     'id_canteen' => $idCanteen,
            //     'wa'         => $dataBuyer->hp,
            //     'type'       => 'order',
            //     'msg'        => $waMsg,
            //     'created_at' => now(),
            // ]);
        } else {
            $resMsg = '(Info Gagal Terkirim! Silahkan update nomor Whatsapp Anda!) Pesanan Berhasil Terbayar. Total Pembayaran: '.$totalName.', Saldo Sebelumnya: '.$saldoBeforeName.', Saldo Saat Ini: '.$saldoNowName;
        }

        $response = [
            'balancesBuyer' => $balancesBuyer,
            'balancesSeller' => $balancesSeller,
            'balanceDistributions' => $balanceDistributions,
            'idTransaction' => $idTransaction,
            'transactions' => $transactions,
            'transactionItems' => $transactionItems,
            'trDistributionsCoop' => $trDistributionsCoop,
            'trDistributionsIt' => $trDistributionsIt,
        ];
        
        return response()->json([
            'status' => 'success',
            'msg' => $resMsg,
            'respon' => $response
        ]);
    }

    public function refresh_csrf(Request $r)
    {
        if($r->ajax())
        {
            return csrf_token();
        }
    }
}
