<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLupaPassword;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengajuanLupaPasswordController extends Controller
{
    protected $users, $aktifitas_lupa_password;

    public function __construct()
    {
        $this->users = new User();
        $this->aktifitas_lupa_password = new AktivitasLupaPassword();
    }

    public function index_data()
    {
        try {

            DB::beginTransaction();

            $data["pengajuan_password"] = $this->aktifitas_lupa_password->get();

            DB::commit();

            return view("apps.master.pengajuan-password.index", $data);

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/")->with("error", $e->getMessage());
        }
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            DB::commit();

            return view("apps.auth.lupa-password.index");

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/")->with("error", $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {

            DB::beginTransaction();

            $cek = $this->users->where("username", $request->username)->first();

            if (!$cek) {
                return back()->with("error", "Username Tidak Ditemukan");
            }

            $cek_pengajuan_c = $this->aktifitas_lupa_password->where("username", $request->username)
                ->where("status", "0")->first();

            if ($cek_pengajuan_c) {
                return back()->with("error", "Anda Sudah Mengajukan Password");
            }

            $this->aktifitas_lupa_password->create([
                "username" => $request->username,
                "tanggal" => date("Y-m-d H:i:s"),
                "status" => "0"
            ]);

            DB::commit();

            return redirect()->to("/")->with("success", "Pengajuan Ubah Password Berhasil");

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/")->with("error", $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {

            DB::beginTransaction();

            $data["edit"] = $this->aktifitas_lupa_password->where("id", $id)
                ->first();

            DB::commit();

            return view("apps.master.pengajuan-password.edit", $data);

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/")->with("error", $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {

            DB::beginTransaction();

            $cek = $this->aktifitas_lupa_password->where("id", $id)->first();

            if ($request->password_baru != $request->konfirmasi_password) {
                return back()->with("error", "Konfirmasi Password Tidak Sesuai");
            }

            $cek->update([
                "status" => "1",
                "acc_by" => Auth::user()->id,
                "value_password" => $request->password_baru
            ]);

            $this->users->where("username", $cek["username"])->update([
                "password" => bcrypt($request->password_baru)
            ]);

            DB::commit();

            return back()->with("success", "Data Berhasil di Simpan");

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/")->with("error", $e->getMessage());
        }
    }
}
