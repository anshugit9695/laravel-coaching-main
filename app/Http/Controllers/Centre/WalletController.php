<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WalletNew;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Centre;


class WalletController extends Controller
{
    public function index()
    {
        $centerId = Auth::guard('centre')->id();

        $center = Centre::find(Auth::guard('centre')->id());
        $walletBalance = WalletNew::where('uid', $centerId)
            ->where('status', 1)
            ->sum('amount');

        $wallets = WalletNew::where('uid', $centerId)
            ->latest('date')
            ->get();

        $bankDetails = DB::table('series')
            ->where('type', 'pages')
            ->where('slug', 'bank_details')
            ->first();

        return view('centre.wallet', compact(
            'center',
            'walletBalance',
            'wallets',
            'bankDetails'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'transection' => 'required',
            'amount' => 'required|numeric',
            'payment_mode' => 'required',
            'image' => 'nullable|image'
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('wallet', 'public');
        }

        $center = Centre::find(Auth::guard('centre')->id());

        WalletNew::create([
            'uid' => $center->id,
            'image' => $imagePath,
            'transection' => $request->transection,
            'amount' => $request->amount,
            'payment_type' => 1,
            'payment_mode' => $request->payment_mode,
            'status' => 0,
            'date' => now(),
            'cen_type' => $center->subcenter,
            'isadmin' => $center->isadmin,
        ]);

        return back()->with('success', 'Wallet Request Submitted Successfully');
    }

    public function destroy($id)
    {
        $wallet = WalletNew::findOrFail($id);

        if ($wallet->uid != Auth::guard('centre')->id()) {
            abort(403);
        }

        $wallet->delete();

        return back()->with('success', 'Record Deleted Successfully');
    }
}
