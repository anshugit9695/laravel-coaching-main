<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expance;

class ExpanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Expance::where('uid', 0);

        // ✅ Date filter
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
        }

        $expances = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        // ✅ Total amount
        $total_amount = $query->sum('amount');

        return view('admin.expense', compact('expances', 'total_amount'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'     => 'required|date',
            'amount'   => 'required|numeric',
            'category' => 'required',
        ]);

        $data = [
            'date'         => $request->date,
            'category'     => $request->category,
            'description'  => $request->entry_by,
            'amount'       => $request->amount,
            'paid_to'      => $request->paid_to,
            'source'       => $request->source,
            'payment_mode' => $request->payment_mode,
            'remarks'      => $request->remarks,
            'uid'          => 0,
        ];

        // ✅ File Upload
        if ($request->hasFile('receipt')) {
            $path = $request->file('receipt')->store('uploads', 'public');
            $data['receipt'] = 'storage/' . $path;
        }

        Expance::create($data);

        return redirect()->back()->with('success', 'Expense added successfully');
    }

    // 👉 Delete
    public function destroy($id)
    {
        $expance = Expance::findOrFail($id);

        // Optional: delete file
        if ($expance->receipt && file_exists(public_path($expance->receipt))) {
            unlink(public_path($expance->receipt));
        }

        $expance->delete();

        return redirect()->back()->with('success', 'Deleted successfully');
    }

    // 👉 Edit Page
    public function edit($id)
    {
        $expance = Expance::findOrFail($id);
        return view('admin.expance.edit', compact('expance'));
    }

    // 👉 Update
    public function update(Request $request, $id)
    {
        $expance = Expance::findOrFail($id);

        $request->validate([
            'date'     => 'required|date',
            'amount'   => 'required|numeric',
            'category' => 'required',
        ]);

        $data = [
            'date'         => $request->date,
            'category'     => $request->category,
            'description'  => $request->entry_by,
            'amount'       => $request->amount,
            'paid_to'      => $request->paid_to,
            'source'       => $request->source,
            'payment_mode' => $request->payment_mode,
            'remarks'      => $request->remarks,
        ];

        // ✅ Update file
        if ($request->hasFile('receipt')) {
            if ($expance->receipt && file_exists(public_path($expance->receipt))) {
                unlink(public_path($expance->receipt));
            }

            $path = $request->file('receipt')->store('uploads', 'public');
            $data['receipt'] = 'storage/' . $path;
        }

        $expance->update($data);

        return redirect()->route('admin.expance')->with('success', 'Updated successfully');
    }
}
