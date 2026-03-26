<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Interfaces\ProductRepositoryInterface;
use App\Services\ProductService;
use App\Services\CategoryService;
use App\Services\UnitService;
use Illuminate\Http\Request;
use App\Exports\ProductSampleExport;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    private $productRepo;
    private $productService;
    private $categoryService;
    private $unitService;

    public function __construct(
        ProductRepositoryInterface $productRepo,
        ProductService $productService,
        CategoryService $categoryService,
        UnitService $unitService
    ) {
        $this->productRepo      = $productRepo;
        $this->productService   = $productService;
        $this->categoryService  = $categoryService;
        $this->unitService      = $unitService;
    }
    public function index(Request $request)
    {
        $categories = $this->categoryService->getAllCategories();
        $units      = $this->unitService->getAllUnits();
        return view('product.product', compact('categories', 'units'));
    }
    public function list(Request $request)
    {
        $search     = $request->input('search');
        $perPage    = $request->input('perPage', 15);
        $data       = $this->productService->getProductList($search, $perPage);
        return response()->json([
            'status' => 200,
            'data' => $data->items(),
            'pagination' => [
                'total'        => $data->total(),
                'current_page' => $data->currentPage(),
                'last_page'    => $data->lastPage(),
                'from'         => $data->firstItem(),
                'to'           => $data->lastItem(),
            ]
        ]);
    }
    public function create()
    {
        $categories = $this->categoryService->getAllCategories();
        $units      = $this->unitService->getAllUnits();
        return view('product.create', compact('categories', 'units'));
    }
    public function store(createstoresproduct $request)
    {

        $product = $this->productService->handleStoreProduct(
            $request->validated(),
            $request->file('image')
        );
        return response()->json([
            'status'    => 200,
            'success'   => 'ផលិតផលត្រូវបានរក្សាទុកដោយជោគជ័យ!',
            'data'      => $product
        ]);
    }
    public function edit($id)
    {
        $product = $this->productRepo->findById($id);
        if (!$product) {
            return redirect()->route('product.index')->with('error', 'Product not found.');
        }
        $categories = $this->categoryService->getAllCategories();
        $units = $this->unitService->getAllUnits();
        return view('product.edit', compact('product', 'categories', 'units'));
    }
    public function update(Request $request, $id)
    {
        $data = $request->all();
        $image = $request->file('image');
        $this->productService->handleUpdateProduct($id, $data, $image);
        return response()->json([
            'status' => 200,
            'success' => 'ទិន្នន័យផលិតផលត្រូវបានកែប្រែ!',
        ]);
    }
    public function destroy($id)
    {
        $this->productService->deleteProduct($id);

        return response()->json([
            'status' => 200,
            'success' => 'លុបផលិតផលបានជោគជ័យ'
        ]);
    }
    public function importView()
    {
        $categories = $this->categoryService->getAllCategories();
        dd($categories);

        return view('product.import');
    }
    public function downloadSample()
    {
        $categories = $this->categoryService->getAllCategories();

        return Excel::download(new ProductSampleExport, 'product_sample.xlsx');
    }
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            $this->productService->importProducts($request->file('file'));
            
            return response()->json([
                'status' => 200,
                'success' => 'នាំចូលផលិតផលដោយជោគជ័យ!' 
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => 'បញ្ហានាំចូល: ' . $e->getMessage()
            ], 500);
        }
    }
}
