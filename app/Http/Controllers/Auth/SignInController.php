<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AktifitasAkun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SignInController extends Controller
{
    protected $aktifitas_akun;

    public function __construct()
    {
        $this->aktifitas_akun = new AktifitasAkun();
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
                "username" => $request->username,
                "password" => $request->password
            ];

            if (Auth::guard()->attempt($credentials)) {

                $this->aktifitas_akun->create([
                    "users_id" => Auth::user()->id,
                    "tanggal_waktu" => date("Y-m-d H:i:s")
                ]);

                return redirect()->to("/apps/master/dashboard")->with("success", "Selamat Datang! Anda Login Sebagai ");
            } else {
                return back()->with("error", "Login Gagal");
            }

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function logout()
    {
        try {

            DB::beginTransaction();

            Auth::logout();

            DB::commit();

            return redirect()->to("/apps/auth/sign-in")->with("success", "Berhasil Logout");

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }
}
