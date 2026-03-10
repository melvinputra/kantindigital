<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stand;
use Illuminate\Http\Request;

class StandController extends Controller
{
    public function index()
    {
        $stands = Stand::withCount(['menus', 'users'])->latest()->paginate(10);
        return view('admin.stands.index', compact('stands'));
    }

    public function create()
    {
        return view('admin.stands.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Stand::create(['name' => $request->name]);

        return redirect()->route('admin.stands.index')
            ->with('success', 'Stand berhasil ditambahkan.');
    }

    public function edit(Stand $stand)
    {
        return view('admin.stands.edit', compact('stand'));
    }

    public function update(Request $request, Stand $stand)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $stand->update(['name' => $request->name]);

        return redirect()->route('admin.stands.index')
            ->with('success', 'Stand berhasil diperbarui.');
    }

    public function destroy(Stand $stand)
    {
        $stand->delete();

        return redirect()->route('admin.stands.index')
            ->with('success', 'Stand berhasil dihapus.');
    }
}
