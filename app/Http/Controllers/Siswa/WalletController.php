<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $transactions = Transaction::where('user_id', $user->id)
            ->with('relatedUser')
            ->latest()
            ->paginate(10);

        return view('siswa.wallet.index', compact('user', 'transactions'));
    }

    public function topup(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000|max:1000000',
        ]);

        $user = auth()->user();
        $amount = $request->amount;

        Transaction::create([
            'user_id' => $user->id,
            'type' => 'topup',
            'amount' => $amount,
            'method' => 'system',
            'status' => 'pending',
        ]);

        return back()->with('success', 'Permintaan top up Rp ' . number_format($amount, 0, ',', '.') . ' berhasil dikirim. Menunggu persetujuan admin.');
    }

}
