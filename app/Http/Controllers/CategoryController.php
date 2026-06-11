<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index() {
        $categories = Category::orderBy('id', 'desc')->get();
        return view('categories.list', compact('categories'));
    }

    public function create() {
        return view('categories.create');
    }

    public function store() {
        Category::create([
            'name' => request()->name,
            'dec' => request()->dec,
            'active' => request()->active
        ]);

        return redirect('/categories');
    }

    public function edit($id)
    {
        $category = Category::find($id);
        return view('categories.edit', compact('category'));
    }
    
    public function update($id) {
        $category = Category::find($id);
        $category->update(
            [
                'name' => request()->name,
                'dec' => request()->dec,
                'active' => request()->active
            ]
        );

        return redirect('/categories');
    }

    public function destroy($id) {
        $category = Category::find($id);
        $category->delete();
        return redirect('/categories');
    }
}
