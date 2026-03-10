<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TopupController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::where('type', 'topup')
            ->with('user')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'pending');
        }

        $topups = $query->paginate(15)->withQueryString();

        $pendingCount = Transaction::where('type', 'topup')->where('status', 'pending')->count();

        return view('admin.topups.index', compact('topups', 'pendingCount'));
    }

    public function approve(Transaction $transaction)
    {
        if ($transaction->type !== 'topup' || $transaction->status !== 'pending') {
            return back()->with('error', 'Transaksi tidak valid atau sudah diproses.');
        }

        $transaction->update(['status' => 'success']);
        $transaction->user->increment('balance', $transaction->amount);

        return back()->with('success', 'Top up Rp ' . number_format($transaction->amount, 0, ',', '.') . ' untuk ' . $transaction->user->name . ' berhasil disetujui.');
    }

    public function reject(Transaction $transaction)
    {
        if ($transaction->type !== 'topup' || $transaction->status !== 'pending') {
            return back()->with('error', 'Transaksi tidak valid atau sudah diproses.');
        }

        $transaction->update(['status' => 'failed']);

        return back()->with('success', 'Top up untuk ' . $transaction->user->name . ' ditolak.');
    }
}
