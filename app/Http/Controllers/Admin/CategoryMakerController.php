<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CategoryMaker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CategoryMakerController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index()
    {
        $categories = CategoryMaker::orderByDesc('id')->paginate(10);
        return view('admin.category-maker', compact('categories'));
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type'    => 'required|string|max:255',
            'element' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        $filePath = null;

        if ($request->hasFile('element')) {
            $file = $request->file('element');
            $filename = mt_rand(1000, 99999) . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload'), $filename);
            $filePath = 'upload/' . $filename;
        }

        CategoryMaker::create([
            'text' => $request->type,
            'file' => $filePath,
        ]);

        return redirect()
            ->route('admin.category-maker.index')
            ->with('success', 'Category added successfully.');
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, $id)
    {
        $category = CategoryMaker::findOrFail($id);

        $request->validate([
            'text' => 'required|string|max:255',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        $filePath = $category->file;

        if ($request->hasFile('file')) {
            // Delete old file
            if ($category->file && file_exists(public_path($category->file))) {
                File::delete(public_path($category->file));
            }

            $file = $request->file('file');
            $filename = mt_rand(1000, 99999) . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload'), $filename);
            $filePath = 'upload/' . $filename;
        }

        $category->update([
            'text' => $request->text,
            'file' => $filePath,
        ]);

        return redirect()
            ->route('admin.category-maker.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified category.
     */
    public function destroy($id)
    {
        $category = CategoryMaker::findOrFail($id);

        // Delete associated image file
        if ($category->file && file_exists(public_path($category->file))) {
            File::delete(public_path($category->file));
        }

        $category->delete();

        return redirect()
            ->route('admin.category-maker.index')
            ->with('success', 'Category deleted successfully.');
    }
}
