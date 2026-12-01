<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\View\View;

class LogAktivitasController extends Controller
{
    public function index(): View
    {
        return view('admin.log.index', [
            'logs' => LogAktivitas::with('user')
                ->orderByDesc('waktu')
                ->orderByDesc('id')
                ->paginate(30),
        ]);
    }
}
