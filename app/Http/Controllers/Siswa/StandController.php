<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Stand;

class StandController extends Controller
{
    public function index()
    {
        $stands = Stand::withCount(['menus' => function ($q) {
            $q->where('status', 'available');
        }])->get();

        return view('siswa.stands.index', compact('stands'));
    }

    public function show(Stand $stand)
    {
        $menus = $stand->menus()->paginate(12);
        return view('siswa.stands.show', compact('stand', 'menus'));
    }
}
