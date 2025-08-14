<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UbahPasswordController extends Controller
{
    protected $users;

    public function __construct()
    {
        $this->users = new User();
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            DB::commit();

            return view("apps.master.ubah-password.index");
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/logout")->with("error", $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {

            DB::beginTransaction();

            if ($request->confirm_password != $request->password_baru) {
                return back()->with("error", "Konfirmasi Password Tidak Sesuai");
            }

            $this->users->where("id", Auth::user()->id)->update([
                "password" => bcrypt($request->password)
            ]);

            DB::commit();

            return back()->with("success", "Password Berhasil di Simpan");

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function indexAdmin()
    {
        try {

            DB::beginTransaction();

            $data["ubah_password"] = $this->users->where("id", Auth::user()->id)->first();

            DB::commit();

            return view("apps.master.password-baru.index", $data);

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function updateAdmin(Request $request, $id)
    {
        try {

            DB::beginTransaction();

            if ($request->confirm_password != $request->password_baru) {
                return back()->with("error", "Konfirmasi Password Tidak Sesuai");
            }

            $this->users->where("id", $id)->update([
                "password" => bcrypt($request->password_baru)
            ]);

            DB::commit();

            return back()->with("success", "Data Berhasil di Simpan");

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }
}
