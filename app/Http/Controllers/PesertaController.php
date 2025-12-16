<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Laravel\Lumen\Routing\Controller as BaseController;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

use App\Models\User;
use App\Models\Settings;
use App\Models\Layanan;
use App\Models\Tagihan;
use App\Models\Langganan;

use Midtrans\Snap;


use Illuminate\Support\Facades\Hash;

class PesertaController extends BaseController
{
    public function get_user(Request $request)
    {
        try {
            $token = $request->cookie('token');

            if (!$token) {
                return null;
            }

            $user = JWTAuth::setToken($token)->authenticate();

            if (!isset($user->role)) {
                return null;
            }
        } catch (\Exception $e) {
            return null;
        }

        return $user;
    }
    public function home(Request $request)
    {
        $user = $this->get_user($request);
        if (!$user) {
            return redirect('/login');
        }

        if ($user->role !== 'peserta') {
            return redirect('/' . $user->role);
        }
        $settings = Settings::find(1);
        $langganan = Langganan::where('user_id', $user->id)->count();
        $tagihan = Tagihan::whereHas('langganan', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with(['langganan.layanan'])->where('status', '!=', 'success')->count();

        return view('layouts.app', [
            'title' => 'Peserta: Dashboard',
            'user' => $user,
            'tagihan' => $tagihan,
            'langganan' => $langganan,
            'settings' => $settings,
            'content' => resource_path('views/peserta/home/index.blade.php')
        ]);
    }
    public function langganan(Request $request)
    {
        $user = $this->get_user($request);
        if (!$user) {
            return redirect('/login');
        }

        if ($user->role !== 'peserta') {
            return redirect('/' . $user->role);
        }

        $mode = $request->input('t', '');
        if ($mode === 'unsubscribe') {
            $id = $request->input('id', null);
            if ($id) {
                $langganan = Langganan::where('layanan_id', $id)->where('user_id', $user->id)->first();
                if ($langganan) {
                    $langganan->delete();
                }
            }
            return redirect('/peserta/langganan');
        } else {
            $settings = Settings::find(1);
            $langganan = Langganan::with([
                'layanan',
                'tagihan'
            ])
                ->where('user_id', $user->id)
                ->get()
                ->toArray();

            foreach($langganan as $index => $lg){
                $tagihan_dibayar = 0;
                foreach($lg['tagihan'] as $jndex => $tg){
                    if($tg['status'] === 'success'){
                        $tagihan_dibayar += $tg['nominal'];
                    }
                }
                $langganan[$index]['tagihan_dibayar'] = $tagihan_dibayar;
                $langganan[$index]['sisah_tagihan'] = $lg['total_tagihan'] - $tagihan_dibayar;
            }

            return view('layouts.app', [
                'title' => 'Peserta: Langganan',
                'user' => $user,
                'settings' => $settings,
                'langganan' => $langganan,
                'content' => resource_path('views/peserta/langganan/index.blade.php')
            ]);
        }
    }
    public function layanan(Request $request)
    {
        $user = $this->get_user($request);
        if (!$user) {
            return redirect('/login');
        }

        if ($user->role !== 'peserta') {
            return redirect('/' . $user->role);
        }

        $mode = $request->input('t', '');

        if ($mode === 'subscribe') {
            $id = $request->input('id', null);
            if ($id) {
                $layanan = Layanan::find($id);
                if (!$layanan) {
                    return response()->json(['error' => 'Layanan tidak ditemukan'], 404);
                }

                if($layanan->status_registration !== 'open'){
                    return response()->json(['error' => 'Layanan sudah ditutup'], 404);
                }

                if($request->isMethod('post')){

                    $data = $request->all();

                    $startDate = Carbon::parse($data['start_date']);

                    $data['status'] = 'pending';
                    $data['user_id'] = $user->id;
                    $data['layanan_id'] = $id;
                    $data['start_date'] = $startDate->format('Y-m-d');
                    $data['end_date'] = $startDate->copy()->addMonths(1);
                    $data['total_tagihan'] = intval($data['duration']) * $layanan->price;

                    // working on images and files
                    if ($request->hasFile('scan_identitas')) {
                        $file = $request->file('scan_identitas');
                        $filename = time() . '_' . $file->getClientOriginalName();
                        if ($file->move(base_path('public/uploads'), $filename)) {
                            $data['scan_identitas'] = $filename;
                        }

                    }

                    if ($request->hasFile('cv')) {
                        $file = $request->file('cv');
                        $filename = time() . '_' . $file->getClientOriginalName();
                        if ($file->move(base_path('public/uploads'), $filename)) {
                            $data['cv'] = $filename;
                        }

                    }

                    if ($request->hasFile('surat_pengantar_magang')) {
                        $file = $request->file('surat_pengantar_magang');
                        $filename = time() . '_' . $file->getClientOriginalName();
                        if ($file->move(base_path('public/uploads'), $filename)) {
                            $data['surat_pengantar_magang'] = $filename;
                        }

                    }

                    if ($request->hasFile('pas_foto')) {
                        $file = $request->file('pas_foto');
                        $filename = time() . '_' . $file->getClientOriginalName();
                        if ($file->move(base_path('public/uploads'), $filename)) {
                            $data['pas_foto'] = $filename;
                        }

                    }

                    $langganan = Langganan::create($data);
                    return redirect('/peserta/layanan');
                }else{
                    $settings = Settings::find(1);
                    return view('layouts.app', [
                        'title' => 'Peserta: Subscribe Layanan',
                        'user' => $user,
                        'settings' => $settings,
                        'layanan' => $layanan,
                        'content' => resource_path('views/peserta/layanan/subscribe.blade.php')
                    ]);
                }
            }
            return redirect('/peserta/layanan');
        } elseif ($mode === 'unsubscribe') {
            $id = $request->input('id', null);
            if ($id) {
                $langganan = Langganan::where('layanan_id', $id)
                    ->where('user_id', $user->id)
                    ->first();
                if ($langganan) {
                    $langganan->delete();
                }
            }
            return redirect('/peserta/layanan');
        } else {
            $settings = Settings::find(1);
            $layanans = Layanan::with('langganan')->get()->map(function ($layanan) use ($user) {
                $isSubscribed = $layanan->langganan->contains(function ($langganan) use ($user) {
                    return $langganan->user_id == $user->id;
                });

                $layananArray = $layanan->toArray();
                $layananArray['subscribed'] = $isSubscribed;

                return $layananArray;
            });
            return view('layouts.app', [
                'title' => 'Peserta: Layanan',
                'user' => $user,
                'settings' => $settings,
                'layanans' => $layanans,
                'content' => resource_path('views/peserta/layanan/index.blade.php')
            ]);
        }
    }
    public function tagihan(Request $request)
    {
        $user = $this->get_user($request);
        if (!$user) {
            return redirect('/login');
        }

        if ($user->role !== 'peserta') {
            return redirect('/' . $user->role);
        }

        $settings = Settings::find(1);

        $mode = $request->input('t', '');
        if ($mode === 'pay') {
            $id = $request->input('id', null);
            if ($id) {
                $tagihan = Tagihan::with(['langganan.layanan', 'langganan.user', 'langganan.tagihan'])->find($id);
                if (optional($tagihan)->status !== 'success') {

                    if($request->isMethod('post')){
                        $data = $request->all();
                        $data['status'] = 'pending';
                        if ($request->hasFile('bukti_pembayaran')) {
                            $file = $request->file('bukti_pembayaran');
                            $filename = time() . '_' . $file->getClientOriginalName();
                            if ($file->move(base_path('public/uploads'), $filename)) {
                                $data['payment_url'] = $filename;
                                $data['payment_reference'] = Str::random(13);
                            }

                        }

                        $tagihan->update($data);
                        return redirect('/peserta/tagihan?t=pay&id='.$data['id']);
                    }
                    $tagihan_dibayar = 0;
                    foreach($tagihan->langganan->tagihan as $index => $tg){
                        if($tg->status === 'success'){
                            $tagihan_dibayar += $tg->nominal;
                        }
                    }
                    $tagihan->langganan->total_dibayar = $tagihan_dibayar;
                    $tagihan->langganan->sisah_tagihan = $tagihan->langganan->total_tagihan - $tagihan_dibayar;
                    return view('layouts.app', [
                        'title' => 'Peserta: Bayar Tagihan',
                        'user' => $user,
                        'settings' => $settings,
                        'tagihan' => $tagihan,
                        'content' => resource_path('views/peserta/tagihan/bayar.blade.php')
                    ]);
                    return redirect($payment['redirect_url']);
                }
            }
            return redirect('/peserta/tagihan');
        } else {
            $tagihan = Tagihan::whereHas('langganan', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->with(['langganan.layanan'])->where('status', '!=', 'success')->get()->toArray();
            foreach ($tagihan as $index => $t) {
                $tagihan[$index]['created_at'] = Carbon::parse($t['created_at'], 'UTC')
                    ->setTimezone('Asia/Jakarta')
                    ->format('Y-m-d H:i:s');
                $tagihan[$index]['updated_at'] = Carbon::parse($t['updated_at'], 'UTC')
                    ->setTimezone('Asia/Jakarta')
                    ->format('Y-m-d H:i:s');
            }
            return view('layouts.app', [
                'title' => 'Peserta: Tagihan',
                'user' => $user,
                'settings' => $settings,
                'tagihan' => $tagihan,
                'content' => resource_path('views/peserta/tagihan/index.blade.php')
            ]);
        }
    }
    public function createPayment($tagihan)
    {
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = env('MIDTRANS_ENV_STATUS') === 'production';
        \Midtrans\Config::$curlOptions = [
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTPHEADER => []
        ];

        $order_id = uniqid();
        $params = [
            'transaction_details' => [
                'order_id' => $order_id,
                'gross_amount' => $tagihan->langganan->layanan->price,
            ],
            'customer_details' => [
                'first_name' => $tagihan->langganan->user->name,
                'email' => $tagihan->langganan->user->email,
            ],
        ];

        $snapTrx = Snap::createTransaction($params);
        return ['token' => $snapTrx->token, 'redirect_url' => $snapTrx->redirect_url, 'order_id' => $order_id];
    }
}
