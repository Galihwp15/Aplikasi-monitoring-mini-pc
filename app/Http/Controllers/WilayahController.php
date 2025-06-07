<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WilayahController extends Controller
{
    protected $wilayah;

    public function __construct()
    {
        $this->wilayah = new Wilayah();
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            $data["wilayah"] = $this->wilayah->get();

            DB::commit();

            return view("apps.master.wilayah.index", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/dashboard")->with("error", $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {

            DB::beginTransaction();

            $this->wilayah->create([
                "golongan" => $request->golongan,
                "daerah" => $request->daerah,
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

            $cek = $this->wilayah->where("id", $id)->first();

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

            $this->wilayah->where("id", $id)->delete();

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

            $data["edit"] = $this->wilayah->where("id", $id)->first();

            DB::commit();

            return view("apps.master.wilayah.edit", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {

            DB::beginTransaction();

            $this->wilayah->where("id", $id)->update([
                "golongan" => $request->golongan,
                "daerah" => $request->daerah
            ]);

            DB::commit();

            return back()->with("success", "Data Berhasil di Simpan");

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with("error", $e->getMessage());
        }
    }
}
