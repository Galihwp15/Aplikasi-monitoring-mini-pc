<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AktifitasAkun;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SignInController extends Controller
{
    protected $aktifitas_akun, $users;

    public function __construct()
    {
        $this->aktifitas_akun = new AktifitasAkun();
        $this->users = new User();
    }

    public function login()
    {
        return view("apps.auth.sign-in.index");
    }

    public function postLogin(Request $request)
    {
        try {

            DB::beginTransaction();

            $credentials = [
                'username' => $request->username,
                'password' => $request->password,
            ];

            $cek = $this->users->where("username", $request->username)->first();

            if ($cek["status"] == "0") {
                return back()->with("error", "Akun Anda Belum Aktif");
            }

            if (Auth::guard()->attempt($credentials)) {

                $this->aktifitas_akun->create([
                    'users_id' => Auth::id(),
                    'tanggal_waktu' => now(),
                    "role" => Auth::user()->role
                ]);

                DB::commit();

                return redirect()
                    ->to('/apps/master/dashboard')
                    ->with('success', 'Selamat Datang! Anda Login Sebagai ' . Auth::user()->username);
            } else {
                DB::rollBack();
                return back()->with('error', 'Login Gagal');
            }
        } catch (\Exception $e) {
            DB::rollBack(); // jika ada error, rollback juga
            return back()->with('error', $e->getMessage());
        }
    }

    public function logout()
    {
        try {

            DB::beginTransaction();

            User::where("id", Auth::user()->id)->update([
                "device_token" => null
            ]);

            Auth::logout();

            DB::commit();

            return redirect()->to("/apps/auth/sign-in")->with("success", "Berhasil Logout");
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }
}
