<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function transactions(Request $request)
    {
        // Relations Load
        $query = Transaction::with([
            'studentData',
            'courseData',
            'centreData'
        ]);

        // Date Range Filter
        if ($request->from_date && $request->to_date) {

            $query->whereBetween('date', [
                $request->from_date,
                $request->to_date
            ]);
        }

        // Get Transactions
        $transactions = $query->orderBy('id', 'DESC')
            ->paginate(10);

        // Total Amount
        $totalAmount = $query->sum('amount');

        return view('admin.transaction', compact(
            'transactions',
            'totalAmount'
        ));
    }
}
