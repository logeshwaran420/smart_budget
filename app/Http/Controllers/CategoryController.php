<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{

    public function index(Request $request)
    {
        $userId = Auth::id();

        $query = Category::where('user_id', $userId);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories = $query->orderBy('name')->paginate(10); // paginate 10 per page

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
        ]);

         $category = new Category();
         $category->user_id = Auth::id();
         $category->name = $request->name;
         $category->type = $request->type;
         $category->save();

    return redirect()->route('categories.index')
        ->with('success','Category created successfully');
    }

    public function update(Request $request)
    {

     $category = Category::findOrFail($request->id);
        
       $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
        ]);

        $category->name = $request->name;
        $category->type = $request->type;
        $category->save();

      return redirect()->route('categories.index')->with('success', 'Category updated successfully.');

    }


    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully!');
    }
}
