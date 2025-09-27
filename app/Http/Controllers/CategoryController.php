<?php

namespace App\Http\Controllers;

//import model category
use App\Models\Category;

//import return type View
use Illuminate\View\View;

//import return type redirectResponse
use Illuminate\Http\Request;

//import Http Request
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        //get all categories
        $categories = Category::latest()->paginate(10);

        //render view with categories
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //validate form
        $request->validate([
            'name'          => 'required|min:3',
            'description'   => 'nullable'
        ]);

        //create category
        Category::create([
            'name'          => $request->name,
            'description'   => $request->description,
        ]);

        //redirect to index
        return redirect()->route('categories.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        //get category by ID
        $category = Category::findOrFail($id);

        //render view with category
        return view('categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        //get category by ID
        $category = Category::findOrFail($id);

        //render view with category
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //validate form
        $request->validate([
            'name'          => 'required|min:3',
            'description'   => 'nullable'
        ]);

        //get category by ID
        $category = Category::findOrFail($id);

        //update category
        $category->update([
            'name'          => $request->name,
            'description'   => $request->description,
        ]);

        //redirect to index
        return redirect()->route('categories.index')->with(['success' => 'Data Berhasil Diubah!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): RedirectResponse
    {
        //get category by ID
        $category = Category::findOrFail($id);

        //delete category
        $category->delete();

        //redirect to index
        return redirect()->route('categories.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}
