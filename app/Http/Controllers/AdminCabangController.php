<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminCabangController extends Controller
{
    protected $admin_cabang;

    public function __construct()
    {
        $this->admin_cabang = new User();
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            $data["admin_cabang"] = $this->admin_cabang->where("role", "admincabang")->get();

            DB::commit();

            return view("apps.master.admin-cabang.index", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/dashboard")->with("error", $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {

            DB::beginTransaction();

            $this->admin_cabang->create([
                "nama" => $request->nama,
                "username" => $request->username,
                "password" => bcrypt("admincabang123"),
                "nomor_hp" => empty($request->nomor_hp) ? null : $request->nomor_hp,
                "alamat" => empty($request->alamat) ? null : $request->alamat,
                "role" => "admincabang",
                "created_by" => Auth::user()->id
            ]);

            DB::commit();

            return back()->with("success", "Data Berhasil di Tambahkan");
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function change_status($id)
    {
        try {

            DB::beginTransaction();

            $cek = $this->admin_cabang->where("id", $id)->first();

            if ($cek["status"] == "1") {
                $cek->update([
                    "status" => "0"
                ]);
            } else if ($cek["status"] == "0") {
                $cek->update([
                    "status" => "1"
                ]);
            }

            DB::commit();

            return back()->with("success", "Status Berhasil di Ubah");
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {

            DB::beginTransaction();

            $this->admin_cabang->where("id", $id)->delete();

            DB::commit();

            return back()->with("success", "Data Berhasil di Hapus");
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {

            DB::beginTransaction();

            $data["edit"] = $this->admin_cabang->where("id", $id)->first();

            DB::commit();

            return view("apps.master.admin-cabang.edit", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {

            DB::beginTransaction();

            $this->admin_cabang->where("id", $id)->update([
                "nama" => $request->nama,
                "username" => $request->username,
                "nomor_hp" => empty($request->nomor_hp) ? null : $request->nomor_hp,
                "alamat" => empty($request->alamat) ? null : $request->alamat
            ]);

            DB::commit();

            return back()->with("success", "Data Berhasil di Simpan");

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }
}
