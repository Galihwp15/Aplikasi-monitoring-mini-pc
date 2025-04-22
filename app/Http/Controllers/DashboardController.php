<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        try {

            DB::beginTransaction();

            DB::commit();

            if (Auth::user()->role == "admin") {
                return view("apps.master.dashboard");
            } else if (Auth::user()->role == "teknisi") {
                return view("apps.master.dashboard-teknisi");
            }
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->to("/apps/master/logout")->with("error", $e->getMessage());
        }
        return view("apps.master.dashboard");
    }
}
