<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UsersWilayah;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UsersWilayahController extends Controller
{
    protected $users_wilayah, $users, $wilayah;

    public function __construct()
    {
        $this->users = new User();
        $this->wilayah = new Wilayah();
        $this->users_wilayah = new UsersWilayah();
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            $data["users"] = $this->users->where("status", "1")->get();
            $data["wilayah"] = $this->wilayah->where("status", "1")->get();
            $data["users_wilayah"] = $this->users_wilayah->get();

            DB::commit();

            return view("apps.master.admin-wilayah.index", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/dashboard")->with("error", $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {

            DB::beginTransaction();

            $this->users_wilayah->create([
                "users_id" => $request->users_id,
                "wilayah_id" => $request->wilayah_id,
                "create_by" => Auth::user()->id,
                "status" => "1"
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

            $cek = $this->users_wilayah->where("id", $id)->first();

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

            $this->admin_pusat->where("id", $id)->delete();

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

            $data["users"] = $this->users->where("status", "1")->get();
            $data["wilayah"] = $this->wilayah->where("status", "1")->get();
            $data["edit"] = $this->users_wilayah->where("id", $id)->first();

            DB::commit();

            return view("apps.master.admin-wilayah.edit", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {

            DB::beginTransaction();

            // $this->users_wilayah->where("id", $id)->update([
            //     "users_id" => $request->users_id,
            //     "wilayah_id" => $request->wilayah_id
            // ]);

            DB::commit();

            return back()->with("success", "Data Berhasil di Simpan");

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }
}
