<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Laravel\Lumen\Routing\Controller as BaseController;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\Settings;
use App\Models\Layanan;
use App\Models\Tagihan;
use App\Models\Langganan;


use Illuminate\Support\Facades\Hash;

class AdminController extends BaseController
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

        if ($user->role !== 'admin') {
            return redirect('/' . $user->role);
        }

        $layanan = Layanan::count();
        $peserta = User::where('role', 'peserta')->where('status', 'active')->count();
        $langganan = Langganan::where('status', 'active')->count();
        $tagihan = Tagihan::where('status', 'pending')->count();
        $settings = Settings::find(1);

        return view('layouts.app', [
            'title' => 'Admin: Dashboard',
            'user' => $user,
            'layanan' => $layanan,
            'peserta' => $peserta,
            'langganan' => $langganan,
            'tagihan' => $tagihan,
            'settings' => $settings,
            'content' => resource_path('views/admin/home/index.blade.php')
        ]);
    }
    public function users(Request $request)
    {
        $user = $this->get_user($request);
        if (!$user) {
            return redirect('/login');
        }

        if ($user->role !== 'admin') {
            return redirect('/' . $user->role);
        }

        $mode = $request->input('t', '');

        if ($mode === 'add') {
            if ($request->isMethod('post')) {
                $data = $request->all();
                $data['password'] = Hash::make($data['username']);
                $user = User::create($data);
                return redirect('/admin/users');
            } else {
                $settings = Settings::find(1);
                return view('layouts.app', [
                    'title' => 'Admin: Akun Baru',
                    'user' => $user,
                    'settings' => $settings,
                    'content' => resource_path('views/admin/master-akun/add.blade.php')
                ]);
            }
        } elseif ($mode === 'edit') {
            $id = $request->input('id', null);
            $akun = User::find($id);
            if ($id) {
                if ($request->isMethod('post')) {
                    $data = $request->all();

                    if (!empty($data['new_password'])) {
                        $data['password'] = $data['password'] = Hash::make($data['new_password']);
                    }
                    $user = User::find($id);
                    if ($user) {
                        $user->update($data);
                    }
                    return redirect('/admin/users?t=edit&id=' . $id);
                } else {
                    $settings = Settings::find(1);
                    return view('layouts.app', [
                        'title' => 'Admin: Edit Akun',
                        'user' => $user,
                        'akun' => $akun,
                        'settings' => $settings,
                        'content' => resource_path('views/admin/master-akun/edit.blade.php')
                    ]);
                }
            }
            return redirect('/admin/users');
        } elseif ($mode === 'delete') {
            $id = $request->input('id', null);
            if ($id) {
                $user = User::find($id);
                if ($user) {
                    $user->delete();
                }
            }
            return redirect('/admin/users');
        } elseif ($mode === 'detail-langganan') {
            $id = $request->input('id', null);
            $settings = Settings::find(1);
            $akun = User::find($id);
            $langganan = Langganan::with(['layanan'])->where('user_id', $akun->id)->get()->toArray();
            foreach ($langganan as $index => $t) {
                $langganan[$index]['created_at'] = Carbon::parse($t['created_at'], 'UTC')
                    ->setTimezone('Asia/Jakarta')
                    ->format('Y-m-d H:i:s');
            }

            return view('layouts.app', [
                'title' => 'Admin: Tagihan',
                'user' => $user,
                'settings' => $settings,
                'langganan' => $langganan,
                'akun' => $akun,
                'content' => resource_path('views/admin/master-akun/daftar-langganan.blade.php')
            ]);
        } else {
            $settings = Settings::find(1);
            $users = User::all();
            return view('layouts.app', [
                'title' => 'Admin: Master Akun',
                'user' => $user,
                'settings' => $settings,
                'users' => $users,
                'content' => resource_path('views/admin/master-akun/index.blade.php')
            ]);
        }
    }
    public function settings(Request $request)
    {
        $user = $this->get_user($request);
        if (!$user) {
            return redirect('/login');
        }

        if ($user->role !== 'admin') {
            return redirect('/' . $user->role);
        }
        if ($request->isMethod('post')) {
            $data = $request->all();
            $settings = Settings::find(1);
            if ($settings) {
                if ($request->hasFile('web_icon')) {
                    $file = $request->file('web_icon');
                    $filename = time() . '_' . $file->getClientOriginalName();
                    if (!empty($settings->web_icon)) {
                        $oldFile = base_path('public/uploads/' . $settings->web_icon);
                        if (file_exists($oldFile)) {
                            unlink($oldFile);
                        }
                    }
                    if ($file->move(base_path('public/uploads'), $filename)) {
                        $data['web_icon'] = $filename;
                    }
                }
                $settings->update($data);
                return redirect('/admin/settings');
            }
            echo json_encode(['status' => false, 'message' => 'Error! the data settings is not found!']);
        } else {
            $settings = Settings::find(1);
            return view('layouts.app', [
                'title' => 'Admin: Pengaturan Web',
                'user' => $user,
                'settings' => $settings,
                'content' => resource_path('views/admin/settings/index.blade.php')
            ]);
        }
    }
    public function layanan(Request $request)
    {
        $user = $this->get_user($request);
        if (!$user) {
            return redirect('/login');
        }

        if ($user->role !== 'admin') {
            return redirect('/' . $user->role);
        }

        $mode = $request->input('t', '');

        if ($mode === 'add') {
            if ($request->isMethod('post')) {
                $data = $request->all();

                if($data['duration'] === ''){
                    $data['duration'] = null;
                }
                $data['price'] = (int) $data['price']; //+5000
                $layanan = Layanan::create($data);
                return redirect('/admin/layanan');
            } else {
                $settings = Settings::find(1);
                return view('layouts.app', [
                    'title' => 'Admin: Layanan Baru',
                    'user' => $user,
                    'settings' => $settings,
                    'content' => resource_path('views/admin/master-layanan/add.blade.php')
                ]);
            }
        } elseif ($mode === 'edit') {
            $id = $request->input('id', null);
            if ($id) {
                if ($request->isMethod('post')) {
                    $data = $request->all();
                    if($data['duration'] === ''){
                        $data['duration'] = null;
                    }
                    $data['price'] = (int) $data['price']; //+5000
                    $layanan = Layanan::find($id);
                    if ($layanan) {
                        $layanan->update($data);
                    }
                    Session::flash('success', 'Data berhasil diupdate!');
                    return redirect('/admin/layanan');
                } else {
                    $settings = Settings::find(1);
                    $layanan = Layanan::find($id);
                    return view('layouts.app', [
                        'title' => 'Admin: Edit Akun',
                        'user' => $user,
                        'layanan' => $layanan,
                        'settings' => $settings,
                        'content' => resource_path('views/admin/master-layanan/edit.blade.php')
                    ]);
                }
            }
            return redirect('/admin/layanan');
        } elseif ($mode === 'delete') {
            $id = $request->input('id', null);
            if ($id) {
                $layanan = Layanan::find($id);
                if ($layanan) {
                    $layanan->delete();
                }
            }
            return redirect('/admin/layanan');
        } else {
            $settings = Settings::find(1);
            $layanan = Layanan::all();
            return view('layouts.app', [
                'title' => 'Admin: Master Layanan',
                'user' => $user,
                'settings' => $settings,
                'layanan' => $layanan,
                'content' => resource_path('views/admin/master-layanan/index.blade.php')
            ]);
        }
    }
    public function tagihan(Request $request)
    {
        $user = $this->get_user($request);
        if (!$user) {
            return redirect('/login');
        }

        if ($user->role !== 'admin') {
            return redirect('/' . $user->role);
        }

        $mode = $request->input('t', '');
        if ($mode === 'detail') {
            $id = $request->input('id', null);
            if ($id) {
                if ($request->isMethod('post')) {
                    $data = $request->all();
                    $tagihan = Tagihan::find($id);
                    if ($tagihan) {
                        $tagihan->update(['status' => $data['status']]);
                        $langganan = Langganan::with('tagihan')->find($tagihan->langganan_id);
                        if ($langganan) {
                            if ($data['status'] === 'success') {
                                // cek apakah peserta melunasinya atau tidak
                                $tagihan_dibayar = 0;
                                foreach($langganan->tagihan as $index => $tg){
                                    if($tg->status === 'success'){
                                        $tagihan_dibayar += $tg->nominal;
                                    }
                                }
                                $data_to_update = [
                                    'status' => 'active'
                                ];
                                if($langganan->total_tagihan - $tagihan_dibayar <= 0){
                                    // gunakan start_date asli
                                    $startDate = Carbon::parse($langganan->start_date);

                                    // duration = jumlah bulan (misal 12 = 1 tahun)
                                    $endDate = $startDate->copy()->addMonths($langganan->duration);

                                    $langganan->update([
                                        'status' => 'active',
                                        'end_date' => $endDate->format('Y-m-d'),
                                    ]);
                                }else{
                                    $now_date = Carbon::now();
                                    $startDate = Carbon::parse($langganan->end_date);
                                    if($now_date >= $startDate){
                                        $data_to_update['end_date'] = match ($langganan->layanan->type) {
                                            'daily' => $startDate->copy()->addDay(),
                                            'weekly' => $startDate->copy()->addWeek(),
                                            'monthly' => $startDate->copy()->addMonth(),
                                            'yearly' => $startDate->copy()->addYear(),
                                            default => $startDate
                                        };
                                    }
                                }
                                $langganan->update($data_to_update);
                            }else{
                                $langganan->update([
                                    'status' => 'nonactive',
                                ]);
                            }
                        }
                    }
                    return redirect('/admin/tagihan?t=detail&id=' . $id);
                } else {
                    $settings = Settings::find(1);
                    $tagihan = Tagihan::with(['langganan.layanan', 'langganan.user', 'langganan.tagihan'])->find($id)->toArray();
                    $tagihan['created_at'] = Carbon::parse($tagihan['created_at'], 'UTC')
                        ->setTimezone('Asia/Jakarta')
                        ->format('Y-m-d H:i:s');
                    $tagihan['updated_at'] = Carbon::parse($tagihan['updated_at'], 'UTC')
                        ->setTimezone('Asia/Jakarta')
                        ->format('Y-m-d H:i:s');
                    $tagihan_dibayar = 0;
                    foreach($tagihan['langganan']['tagihan'] as $index => $tg){
                        if($tg['status'] === 'success'){
                            $tagihan_dibayar += $tg['nominal'];
                        }
                    }
                    $tagihan['langganan']['total_dibayar'] = $tagihan_dibayar;
                    $tagihan['langganan']['sisah_tagihan'] = $tagihan['langganan']['total_tagihan'] - $tagihan_dibayar;

                    // return response()->json($tagihan);

                    return view('layouts.app', [
                        'title' => 'Admin: Detail Tagihan',
                        'user' => $user,
                        'settings' => $settings,
                        'tagihan' => $tagihan,
                        'content' => resource_path('views/admin/tagihan/edit.blade.php')
                    ]);
                }
            }
            return redirect('/peserta/tagihan');
        } else {
            $settings = Settings::find(1);
            $tagihan = Tagihan::with(['langganan.layanan', 'langganan.user'])->orderBy('created_at', 'desc')->get()->toArray();
            foreach ($tagihan as $index => $t) {
                $tagihan[$index]['created_at'] = Carbon::parse($t['created_at'], 'UTC')
                    ->setTimezone('Asia/Jakarta')
                    ->format('Y-m-d H:i:s');
                $tagihan[$index]['updated_at'] = Carbon::parse($t['updated_at'], 'UTC')
                    ->setTimezone('Asia/Jakarta')
                    ->format('Y-m-d H:i:s');
            }
            return view('layouts.app', [
                'title' => 'Admin: Tagihan',
                'user' => $user,
                'settings' => $settings,
                'tagihan' => $tagihan,
                'content' => resource_path('views/admin/tagihan/index.blade.php')
            ]);
        }
    }

    public function registrasi(Request $request){
        $user = $this->get_user($request);
        if (!$user) {
            return redirect('/login');
        }

        if ($user->role !== 'admin') {
            return redirect('/' . $user->role);
        }

        $mode = $request->input('t', '');

        if ($mode === 'edit') {
            $id = $request->input('id', null);
            if ($id) {
                if ($request->isMethod('post')) {
                    $data = $request->all();

                    $langganan = Langganan::find($id);
                    if($langganan){
                        $status = $data['status'];
                        if($data['status'] === 'approved'){
                            $status = 'nonactive';
                            // create tagihan
                            Tagihan::create([
                                'langganan_id' => $langganan->id,
                                'status' => 'pending'
                            ]);
                        }

                        $langganan->update(['status'=>$status]);
                    }

                    return redirect('/admin/registrasi');
                } else {
                    $settings = Settings::find(1);
                    $langganan = Langganan::with(['user','layanan'])->find($id);

                    // return response()->json($langganan);

                    return view('layouts.app', [
                        'title' => 'Admin: Detail Registrasi',
                        'user' => $user,
                        'langganan' => $langganan,
                        'settings' => $settings,
                        'content' => resource_path('views/admin/data-registrasi/edit.blade.php')
                    ]);
                }
            }
            return redirect('/admin/layanan');
        } else {
            $settings = Settings::find(1);
            $langganan = Langganan::with(['user','layanan'])->orderBy('created_at','desc')->get()->toArray();
            return view('layouts.app', [
                'title' => 'Admin: Data registrasi',
                'user' => $user,
                'settings' => $settings,
                'langganan' => $langganan,
                'content' => resource_path('views/admin/data-registrasi/index.blade.php')
            ]);
        }
    }
}
