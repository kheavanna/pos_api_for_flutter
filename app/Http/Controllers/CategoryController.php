<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
class CategoryController extends Controller
{
    public function index()
    {
        $categorys = Category::paginate(6);
        return view('category.index', compact('categorys'));
    }
    public function create()
    {
        return view('category.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'code'      => 'required|string|max:255',
            'name'      => 'nullable|string',
            'active'    => 'boolean',
        ]);
        category::create($request->all());
        return redirect()->route('category.index')->with('success', 'ប្រភេទបានបង្កើតដោយជោគជ័យ !.');
    }
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('category.edit', compact('category'));
    }

   public function update($request, $id)
    {
        $request->validate([
            'code'          => 'required|string|max:100',
            'name'          => 'required|string|max:255',
            'active'        => 'boolean',
        ], [
            'code.required' => 'The category code is required.',
            'code.max'      => 'The category code cannot exceed 100 characters.',
            'name.required' => 'The category name is required.',
            'name.max'      => 'The category name cannot exceed 255 characters.',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'code'          => $request->code,
            'name'          => $request->name,
            'active'        => $request->active ?? false,
        ]);

        return redirect()->route('category.index')->with('success', "ប្រភេទ '{$request->name}' បានកែបសម្រេចដោយជោគជ័យ !.");
    }
    public function destroy($id)
    {
        $categorys = category::findOrFail($id);
        $categorys->delete();
        return redirect()->route('category.index')->with('success', 'ប្រភេទបានលុបដោយជោគជ័យ !.');
    }

}
