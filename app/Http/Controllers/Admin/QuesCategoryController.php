<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuesCategory;

class QuesCategoryController extends Controller
{
    public function index()
    {
        $categories = QuesCategory::orderBy('id', 'desc')->paginate(10);

        return view('admin.question-category', compact('categories'));
    }

    // STORE

    public function store(Request $request)
    {
        $request->validate([
            'qcategory' => 'required'
        ]);

        QuesCategory::create([
            'qcategory' => $request->qcategory
        ]);

        return redirect()->back()->with('success', 'Category Added Successfully');
    }

    // UPDATE

    public function update(Request $request, $id)
    {
        $request->validate([
            'qcategory' => 'required'
        ]);

        $category = QuesCategory::findOrFail($id);

        $category->update([
            'qcategory' => $request->qcategory
        ]);

        return redirect()->back()->with('success', 'Category Updated Successfully');
    }

    // DELETE

    public function destroy($id)
    {
        $category = QuesCategory::findOrFail($id);

        $category->delete();

        return redirect()->back()->with('success', 'Category Deleted Successfully');
    }
}
