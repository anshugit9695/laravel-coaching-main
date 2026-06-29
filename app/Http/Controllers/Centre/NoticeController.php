<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Series;


class NoticeController extends Controller
{
    public function notices(Request $request)
    {
        $query = Series::where('type', 'notice');

        if ($request->filled('search')) {
            $query->where('description2', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        $notices = $query
            ->orderBy('date', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('centre.notice', compact('notices'));
    }
    public function noticeDetail($id)
    {
        $notice = Series::findOrFail($id);

        return view('centre.notice_show', compact('notice'));
    }
}
