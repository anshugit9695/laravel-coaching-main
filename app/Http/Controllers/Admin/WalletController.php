<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WalletNew;


class WalletController extends Controller
{

    public function pendingTransactions()
    {
        $transactions = WalletNew::where('payment_type', 1)
            ->where('status', 0)
            ->where('isadmin', 'admin')
            ->with('center')
            ->get();

        return view('admin.pending_transactions', compact('transactions'));
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'status' => 'required'
        ]);

        $wallet = WalletNew::findOrFail($request->id);

        $wallet->status = $request->status;
        $wallet->save();

        return redirect()->back()
            ->with('success', 'Status Updated Successfully');
    }
    public function acceptedTransactions()
    {
        $transactions = WalletNew::with('center')
            ->where('status', 1)
            ->where('payment_type', 1)
            ->where('isadmin', 'admin')
            ->latest('id')
            ->get();

        return view('admin.wallet_approved', compact('transactions'));
    }
    public function rejectedTransactions()
    {
        $transactions = WalletNew::with('center')
            ->where('status', 2)
            ->where('payment_type', 1)
            ->latest('id')
            ->get();

        return view('admin.wallet_rejected', compact('transactions'));
    }

    public function walletHistory(Request $request)
    {
        $query = WalletNew::with([
            'student:stu_id,name',
            'course:id,course_name',
            'center:id,center'
        ])
            ->where('payment_type', 2)
            ->where('isadmin', 'admin');

        if ($request->filled('from') && $request->filled('to')) {

            $query->whereDate('date', '>=', $request->from)
                ->whereDate('date', '<=', $request->to);
        }

        $wallets = $query->latest('date')->get();

        $grandTotal = $wallets->sum(function ($wallet) {
            return (float) $wallet->amount;
        });

        return view('admin.wallet_history', compact(
            'wallets',
            'grandTotal'
        ));
    }
}
