<?php

namespace App\Http\Controllers;

use App\Exports\NotifikasiExport;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class RiwayatNotifikasiController extends Controller
{
    protected $notifikasi;

    public function __construct()
    {
        $this->notifikasi = new Notifikasi();
    }

    public function index()
    {
        try {

            DB::beginTransaction();

            $data["riwayat_notifikasi"] = $this->notifikasi
                ->where("wilayah_id", Auth::user()->teknisi_wilayah->wilayah->id)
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
                    ->where("wilayah_id", Auth::user()->users_wilayah->wilayah->id)->get();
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
}
