<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfilController extends Controller
{
    public function index()
    {
        try {

            DB::beginTransaction();

            DB::commit();

            return view("apps.master.profil.index");
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/logout")->with("error", $e->getMessage());
        }
        return view("apps.master.dashboard");
    }

    public function update()
    {
        try {

            DB::beginTransaction();

            DB::commit();

            return view("apps.master.profil.update");
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/logout")->with("error", $e->getMessage());
        }
        return view("apps.master.dashboard");
    }
}
