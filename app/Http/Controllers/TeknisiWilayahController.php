<?php

namespace App\Http\Controllers;

use App\Models\TeknisiWilayah;
use App\Models\User;
use App\Models\UsersWilayah;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TeknisiWilayahController extends Controller
{
    protected $users, $wilayah, $teknisi_wilayah;

    public function __construct()
    {
        $this->users = new User();
        $this->teknisi_wilayah = new TeknisiWilayah();
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            if (Auth::user()->role == "admin") {
                $data["teknisi_wilayah"] = $this->teknisi_wilayah
                    ->get();
            } else if (Auth::user()->role == "admincabang") {
                $data["teknisi_wilayah"] = $this->teknisi_wilayah
                    ->where("wilayah_id", Auth::user()->users_wilayah->wilayah->id)
                    ->get();
            }

            DB::commit();

            return view("apps.master.teknisi.index", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/dashboard")->with("error", $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {

            DB::beginTransaction();

            $teknisi_wilayah = $this->users->create([
                "nama" => $request->nama,
                "username" => $request->username,
                "password" => bcrypt("teknisi123"),
                "nomor_hp" => empty($request->nomor_hp) ? null : $request->nomor_hp,
                "alamat" => empty($request->alamat) ? null : $request->alamat,
                "role" => "teknisi",
                "status" => "0",
                "created_by" => Auth::user()->id
            ]);

            $this->teknisi_wilayah->create([
                "users_id" => $teknisi_wilayah["id"],
                "wilayah_id" => $request->wilayah_id,
                "create_by" => Auth::user()->id,
                "status" => "0"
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

            $cek = $this->teknisi_wilayah->where("id", $id)->first();

            $cek_users = $this->users->where("id", $cek->users_id)->first();

            if ($cek_users["status"] == "1") {
                $cek_users->update([
                    "status" => "0"
                ]);
            } else if ($cek_users["status"] == "0") {
                $cek_users->update([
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

    public function persetujuan($id)
    {
        try {

            DB::beginTransaction();

            $data["detail"] = $this->teknisi_wilayah->where("id",$id)->first();

            DB::commit();

            return view("apps.master.teknisi.persetujuan-data", $data);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                "status" => false,
                "message" => $e->getMessage()
            ]);
        }
    }

    public function delete($id)
    {
        try {

            DB::beginTransaction();

            $cek = $this->teknisi_wilayah->where("id", $id)->first();

            $this->users->where("id", $cek->users_id)->delete();

            $cek->delete();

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

            $data["edit"] = $this->teknisi_wilayah->where("id", $id)->first();

            DB::commit();

            return view("apps.master.teknisi.edit", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {

            DB::beginTransaction();

            $cek = $this->teknisi_wilayah->where("id", $id)->first();

            $this->users->where("id", $cek["users_id"])->update([
                "nama" => $request->nama,
                "username" => $request->username,
                "nomor_hp" => empty($request->nomor_hp) ? null : $request->nomor_hp,
                "alamat" => empty($request->alamat) ? null : $request->alamat
            ]);

            $cek->update([
                "wilayah_id" => $request->wilayah_id
            ]);

            DB::commit();

            return back()->with("success", "Data Berhasil di Simpan");

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function approved_data($id)
    {
        try {

            DB::beginTransaction();

            $cek = $this->teknisi_wilayah->where("id", $id)->first();

            $this->users->where("id", $cek["users_id"])->update([
                "status" => 1
            ]);

            $cek->update([
                "approved" => "1",
                "tanggal_approved" => date("Y-m-d H:i:s")
            ]);

            DB::commit();

            return back()->with("success", "Akun Berhasil di Setujui");

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }
}
