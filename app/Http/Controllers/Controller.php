<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Laravel\Lumen\Routing\Controller as BaseController;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\User;

use App\Models\Settings;
use Illuminate\Support\Facades\Hash;
use Midtrans\Notification;
use App\Models\Tagihan;
use App\Models\Langganan;

class Controller extends BaseController
{
    public function get_user(Request $request){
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

        if($user && isset($user->role)){
            $role =  $user->role;
            if($role === 'admin'){
                return redirect('/admin');
            }else if($role === 'peserta'){
                return redirect('/peserta');
            }
        }

        // auto redirect to login page
        return redirect('/login');
    }
    public function profile(Request $request){
        $user = $this->get_user($request);

        if(!$user){
            return redirect('/login');
        }
        
        $id = $user->id;

        if($request->isMethod('post')){
            $data = $request->all();

            if(!empty($data['new_password'])){
                $data['password'] = Hash::make($data['new_password']);
            }
            // creating the billboard data
            $user = User::find($id);
            if($user){
                $user->update($data);
            }
            return redirect('/profile');
        }else{
            $akun = User::find($id);
            $settings = Settings::find(1);
            return view('layouts.app', [
                'title'=>'Edit Akun',
                'user'=>$user,
                'akun'=>$akun,
                'settings'=>$settings,
                'content'=>resource_path('views/profile.blade.php')
            ]);
        }
    }
    public function handleNotification(Request $request)
    {
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = env('MIDTRANS_ENV_STATUS') === 'production';
        \Midtrans\Config::$curlOptions = [
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,CURLOPT_HTTPHEADER => []
        ];

        $notif = new Notification();

        $transaction = $notif->transaction_status;
        $paymentType = $notif->payment_type;
        $orderId = $notif->order_id;
        $fraudStatus = $notif->fraud_status;

        $tagihan = Tagihan::where('payment_reference', $orderId)->first();

        if (!$tagihan) {
            return response()->json(['message' => 'Callback handled']);
        }

        if ($transaction == 'capture') {
            if ($paymentType == 'credit_card') {
                if ($fraudStatus == 'challenge') {
                    $tagihan->status = 'pending';
                } else {
                    $tagihan->status = 'success';
                }
            }
        } elseif ($transaction == 'settlement') {
            $tagihan->status = 'success';
        } elseif ($transaction == 'pending') {
            $tagihan->status = 'pending';
        } elseif (in_array($transaction, ['deny', 'expire', 'cancel'])) {
            $tagihan->status = 'canceled';
        }

        $tagihan->save();

        if($tagihan->status === 'success'){
            $langganan = Langganan::with('layanan')->find($tagihan->langganan_id);
            if ($langganan) {
                $startDate = Carbon::parse($langganan->end_date);
                $endDate = match ($langganan->layanan->type) {
                    'daily' => $startDate->copy()->addDay(),
                    'weekly' => $startDate->copy()->addWeek(),
                    'monthly' => $startDate->copy()->addMonth(),
                    'yearly' => $startDate->copy()->addYear(),
                    default => $startDate
                };
                $langganan->update([
                    'status' => 'active',
                    'end_date' => $endDate->format('Y-m-d')
                ]);
            }
        }


        return response()->json(['message' => 'Callback handled']);

    }

    public function cek_tagihan(){
        $now = Carbon::now()->startOfDay();
        $expiredLangganan = Langganan::where('status', 'active')
            ->whereDate('end_date', '<=', $now)
            ->get();

        echo "Proses Dimulai.<br><br>";

        foreach ($expiredLangganan as $langganan) {
            echo "Memproses langganan ID {$langganan->id}<br>";

            Tagihan::create([
                'langganan_id' => $langganan->id,
                'status' => 'pending'
            ]);

            $langganan->update(['status' => 'nonactive']);

            echo "Tagihan dibuat dan status langganan di-nonaktifkan<br><br>";
        }

        echo "Proses Selesai.<br><br>";
    }
}
