<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use App\Interfaces\CategoryRepositoryInterface;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    private $categoryService;
    private $categoryRepo;
    public function __construct(
        CategoryService $categoryService,
        CategoryRepositoryInterface $categoryRepo
    ) {
        $this->categoryService = $categoryService;
        $this->categoryRepo = $categoryRepo;
    }
    public function index(Request $request)
    {
        $categories = $this->categoryService->getCategoryList($request->search, 15);
        return view('category.index', compact('categories'));
    }
    public function create()
    {
        return view('category.create');
    }
    public function store(StoreCategoryRequest $request)
    {
        $this->categoryService->storeCategory($request->validated());
        return redirect()->route('category.index')->with('success', 'ប្រភេទផលិតផលត្រូវបានបង្កើត!');
    }
    public function edit($id)
    {
        $category = $this->categoryRepo->findById($id);
        return view('category.edit', compact('category'));
    }
    public function update(UpdateCategoryRequest $request, $id)
    {
        $this->categoryService->updateCategory($id, $request->validated());
        return redirect()->route('category.index')->with('success', 'ប្រភេទផលិតផលត្រូវបានកែប្រែ!');
    }

    public function destroy($id)
    {
        $this->categoryService->deleteCategory($id);
        if (request()->ajax()) {
            return response()->json(['status' => 200, 'success' => 'Deleted successfully']);
        }
        return redirect()->route('category.index')->with('success', 'លុបបានជោគជ័យ!');
    }
    public function FunctionName($value='')
    {
        $this->categoryService->getAllCategories();
        return redirect();
    }    public function FunctionNamew($value='')
    {
        $this->categoryService->getAllCategories();
        return redirect();
    }
}
