<?php

namespace App\Http\Controllers;

use App\Events\NotifikasiEvent;
use App\Exports\NotifikasiExport;
use App\Models\MiniPC;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class RiwayatNotifikasiController extends Controller
{
    protected $notifikasi, $mini_pc;

    public function __construct()
    {
        $this->notifikasi = new Notifikasi();
        $this->mini_pc = new MiniPC();
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            $data["riwayat_notifikasi"] = $this->notifikasi
                ->where("wilayah_id", Auth::user()->teknisi_wilayah->wilayah->id)
                ->orderBy('tanggal_notifikasi', "DESC")
                ->get();

            DB::commit();

            return view("apps.master.monitoring.riwayat-notifikasi.index", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/dashboard")->with("error", $e->getMessage());
        }
    }

    public function new_table($id)
    {
        $item = $this->notifikasi::findOrFail($id);
        $html = view('apps.master.riwayat-notifikasi.new-table', [
            'item' => $item,
            'nomer' => 1
        ])->render();

        return response()->json(['html' => $html]);
    }

    public function postData(Request $request)
    {
        try {

            DB::beginTransaction();

            $message = "";
            $cek = $this->mini_pc->where("id", $request->mini_pc_id)->first();

            if ($cek["is_kendala"] == "0") {
                $this->mini_pc->where("id", $request->mini_pc_id)->update([
                    "is_kendala" => "2"
                ]);

                $data = $this->notifikasi->create([
                    'mini_pc_id' => $request->mini_pc_id,
                    'wilayah_id' => $request->wilayah_id,
                    'tipe' => "kendala",
                    'suhu' => $request->suhu,
                    "memori" => $request->memori,
                    "hardisk" => $request->cpu,
                    "tanggal_notifikasi" => date("Y-m-d H:i:s"),
                ]);

                $message = "Data Berhasil di Simpan";

                event(new NotifikasiEvent($data));
            } else {
                $data = [];
                $message = "Tidak Ada Perubahan";
            }

            DB::commit();

            return response()->json([
                'message' => $message,
                'data' => $data
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                "message" => $e->getMessage(),
                "data" => []
            ]);
        }
    }

    public function new_table_detail($id)
    {
        $item = $this->notifikasi::findOrFail($id);
        $html = view('apps.master.monitoring.mini-pc.row-data', [
            'item' => $item
        ])->render();

        return response()->json(['html' => $html]);
    }

    public function index_data()
    {
        try {

            DB::beginTransaction();

            if (Auth::user()->role == "admin") {
                $data["riwayat_notifikasi"] = $this->notifikasi->get();
            } else {
                $data["riwayat_notifikasi"] = $this->notifikasi
                    ->where("wilayah_id", Auth::user()->users_wilayah->wilayah->id)
                    ->get();
            }

            DB::commit();

            return view("apps.master.riwayat-notifikasi.index", $data);
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/dashboard")->with("error", $e->getMessage());
        }
    }

    public function export()
    {
        return Excel::download(new NotifikasiExport, "Data_Riwayat_Notifikasi.xlsx");
    }

    public function get_notifikasi($id)
    {
        $item = Notifikasi::findOrFail($id);
        $html = view('apps.master.monitoring.riwayat-notifikasi.notifikasi-single', compact('item'))->render();

        return response()->json(['html' => $html]);
    }
}
