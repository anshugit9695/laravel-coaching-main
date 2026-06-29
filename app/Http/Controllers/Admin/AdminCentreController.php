<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Centre;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminCentreController extends Controller
{
    public function centres(Request $request)
    {
        $query = Centre::query();

        // Search Filter
        if ($request->search) {

            $query->where('name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('email', 'LIKE', '%' . $request->search . '%')
                ->orWhere('phone', 'LIKE', '%' . $request->search . '%');
        }

        // Get Centres with Pagination
        $centres = $query->orderBy('id', 'DESC')->paginate(10);

        return view('admin.center-list', compact('centres'));
    }

    public function loginAsCentre($id)
    {
        // Only admin can access
        if (!Auth::guard('admin')->check()) {

            abort(403);
        }

        // Get Centre
        $centre = Centre::findOrFail($id);

        // Logout existing centre session
        Auth::guard('centre')->logout();

        // Login as centre
        Auth::guard('centre')->login($centre);

        // Redirect
        return redirect()->route('centre.dashboard');
    }

    public function index($id)
    {
        $center = Centre::findOrFail($id);

        $elements = DB::table('element')->get();

        $element = [];
        $element2 = [];

        foreach ($elements as $row) {
            if ($row->type == 'file') {
                $element[$row->name] = 'head_office/' . $row->value;

                $element2[$row->name] = $row->value;
            } else {
                $element[$row->name] = $row->value;

                $element2[$row->name] = $row->value;
            }
        }

        return view('admin.center-certificate', compact(
            'center',
            'element',
            'element2'
        ));
    }
    public function jobApplications()
    {
        $jobapplicatins = DB::table('job_applications')->paginate(10);

        return view('admin.job', compact('jobapplicatins'));
    }
    public function enquiryData()
    {
        $enquiries = DB::table('enquiry')->paginate(10);

        return view('admin.enquiry-data', compact('enquiries'));
    }
}
