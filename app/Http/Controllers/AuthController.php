<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Cookie as SymfonyCookie;

use Tymon\JWTAuth\Facades\JWTAuth;

use Symfony\Component\HttpFoundation\RedirectResponse;

use App\Models\Settings;

class AuthController extends Controller
{
    public function get_user(Request $request)
    {
        try {
            $token = $request->cookie('token');

            if (!$token) {
                return response()->json(['message' => 'Token not found'], 400);
            }

            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                return null;
            }
        } catch (\Exception $e) {
            return null;
        }

        return $user;
    }

    // public function show_login(Request $request){
    //     $user = $this->get_user($request);
    //     if($user && isset($user->role)){
    //         $role =  $user->role;
    //         if($role === 'admin'){
    //             return redirect('/admin');
    //         }else if($role === 'staf'){
    //             return redirect('/staf');
    //         }
    //         return redirect('/dosen');
    //     }
    //     $settings =  Settings::find(1);
    // 	return view('auth.login', ['settings'=>$settings]);
    // }

    public function show_login(Request $request)
    {
        $user = $this->get_user($request);

        if ($user && isset($user->role)) {
            if ($user->role === 'admin') {
                return redirect('/admin');
            }

            // Jika bukan admin, bisa arahkan ke halaman default login atau error
            return redirect('/'); // atau halaman umum
        }

        $settings = Settings::find(1);
        return view('auth.login', ['settings' => $settings]);
    }

    public function show_register(Request $request)
    {
        $user = $this->get_user($request);

        if ($user && isset($user->role)) {
            if ($user->role === 'admin') {
                return redirect('/admin');
            }

            // Jika bukan admin, bisa arahkan ke halaman default login atau error
            return redirect('/'); // atau halaman umum
        }

        $settings = Settings::find(1);
        return view('auth.register', ['settings' => $settings]);
    }


    public function login(Request $request)
    {
        $this->validate($request, [
            'username' => 'required',
            'password' => 'required'
        ]);

        $credentials = $request->only(['username', 'password']);
        $credentials['status'] = 'active';

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['message' => 'Login Gagal, Username, Password salah. Atau akun anda sedang tidak aktif'], 401);
        }

        return $this->respondWithToken($token);
    }

    public function register(Request $request)
    {
        $this->validate($request, [
            'username' => 'required',
            'password' => 'required'
        ]);

        $data = $request->all();

        // checking the valid username
        $is_valid = User::where('username', $data['username'])->count() === 0;

        if (!$is_valid) {
            return response()->json([
                'message' => 'Username sudah tidak tersedia'
            ]);
        }
        User::create([
            'name' => $data['username'],
            'username' => $data['username'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => 'peserta'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran akun berhasil silahkan login ke akun anda!'
        ]);
    }

    public function me()
    {
        return response()->json(Auth::user());
    }

    public function logout()
    {
        $cookie = new SymfonyCookie('token', '', time() - 3600, '/', null, true, true, false, 'Lax');
        return redirect('/')->withCookie($cookie);
    }

    protected function respondWithToken($token)
    {
        $cookie = new SymfonyCookie(
            'token',      // Nama cookie
            $token,       // Nilai token
            Carbon::now()->addMinutes(60), // Expired time (1 jam)
            '/',          // Path
            null,         // Domain
            true,         // Secure (harus HTTPS)
            true,         // HttpOnly (tidak bisa diakses oleh JavaScript)
            false,        // Raw
            'Lax'      // SameSite policy
        );

        return response()->json([
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::factory()->getTTL() * 60,
            'user' => Auth::user()
        ])->withCookie($cookie);
    }
}
