<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        $labels = [];
        $pelanggan = [];
        $keluhan = [];

        $year = Carbon::now()->year;

        for ($m = 1; $m <= 12; $m++) {
            $labels[] = Carbon::createFromDate($year, $m, 1)->format('M');

            $userCount = User::whereYear('created_at', $year)
                ->whereMonth('created_at', $m)
                ->count();
            $pelanggan[] = $userCount;

            if (Schema::hasTable('keluhans')) {
                $kcount = DB::table('keluhans')
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $m)
                    ->count();
            } else {
                $kcount = 0;
            }
            $keluhan[] = $kcount;
        }

        return view('petugas.home', [
            'labels' => $labels,
            'pelanggan' => $pelanggan,
            'keluhan' => $keluhan,
        ]);
    }
}
