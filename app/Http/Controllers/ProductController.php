<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Unit;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Products::paginate(15);
        return view('product.product', compact('products'));
    }

    public function list(Request $request)
    {
        $query = Products::query()->with(['category', 'unit']);
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%$search%")
                  ->orWhere('desc', 'like', "%$search%")
                  ->orWhere('price', 'like', "%$search%")
                  ->orWhere('qty', 'like', "%$search%")
                  ->orWhere('category_id', 'like', "%$search%");
        }
        $paginator = $query->paginate(15);
        return response()->json([
            'status' => 200,
            'data'   => $paginator->items(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ],
        ]);
    }

    public function create()
    {
        $categories = Category::where('active', true)->get();
        $units = Unit::where('active', true)->get();
        return view('product.create', compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        Log::info('Store request data: ', $request->all());
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'unit_id'     => 'required|exists:unit,id',
            'desc'        => 'required|string',
            'price'       => 'required|numeric|min:0',
            'qty'         => 'required|integer|min:0',
            'active'      => 'required|boolean',
            'image_upload'=> 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($validator->fails()) {
            Log::error('Validation failed: ', $validator->errors()->toArray());
            return response()->json([
                'status'    => 422,
                'message'   => 'Validation failed',
                'errors'    => $validator->errors()->toArray(),
            ], 422);
        }
        $imagePath = $request->input('image_upload');
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        } elseif (!$imagePath) {
            $imagePath = null;
        }
        try {
            $product = Products::create([
                'name'        => $request->input('name'),
                'category_id' => $request->input('category_id'),
                'unit_id'     => $request->input('unit_id'),
                'desc'        => $request->input('desc'),
                'price'       => $request->input('price'),
                'qty'         => $request->input('qty'),
                'active'      => $request->input('active'),
                'image'       => $imagePath,
            ]);

            return response()->json([
                'status'      => 200,
                'success'     => 'ផលិតផលបន្ថែមទទួលបានជោគជ័យ !',
                'data'        => $product,
            ]);
        } catch (\Exception $e) {
            Log::error('Database error: ' . $e->getMessage());
            return response()->json([
                'status'  => 500,
                'message' => 'Failed to create product: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function edit(Request $request)
    {
        $product = Products::with(['category', 'unit'])->find($request->id);
        if ($product) {
            $categories = Category::where('active', true)->get();
            $units = Unit::where('active', true)->get();
            return view('product.edit', compact('product', 'categories', 'units'));
        }
        return response()->json([
            'status' => 404,
            'message' => 'Product not found',
        ], 404);
    }

    public function update(Request $request, $id)
    {
        Log::info('Update request data: ', $request->all());

        $product = Products::find($id);
        if (!$product) {
            return response()->json([
                'status' => 404,
                'message' => 'Product not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'unit_id'       => 'required|exists:unit,id',
            'desc'          => 'required|string',
            'price'         => 'required|numeric|min:0',
            'qty'           => 'required|integer|min:0',
            'active'        => 'required|boolean',
            'image_upload'  => 'nullable|string',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'remove_image'  => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            Log::error('Validation failed: ', $validator->errors()->toArray());
            return response()->json([
                'status'    => 422,
                'message'   => 'Validation failed',
                'errors'    => $validator->errors()->toArray(),
            ], 422);
        }

        $imagePath = $product->image;
        if ($request->input('remove_image') && $imagePath) {
            Storage::disk('public')->delete($imagePath);
            $imagePath = null;
        }
        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        } elseif ($request->input('image_upload')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->input('image_upload');
        }

        $product->update([
            'name'          => $request->name,
            'category_id'   => $request->category_id,
            'unit_id'       => $request->unit_id,
            'desc'          => $request->desc,
            'price'         => $request->price,
            'qty'           => $request->qty,
            'active'        => $request->active,
            'image'         => $imagePath,
        ]);

        return response()->json([
            'status' => 200,
            'success' => 'ផលិតផលកែប្រែបានទទួលជោគជ័យ !',
            'data' => $product,
        ]);
    }
    public function destroy(Request $request)
    {
        $product = Products::find($request->id);
        if ($product) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $product->delete();
            return response()->json([
                'status'    => 200,
                'success'   => 'ផលិតផលលុបដោយជោគជ័យ !',
            ]);
        }
        return response()->json([
            'status'    => 404,
            'message'   => 'Product not found',
        ], 404);
    }

    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'    => 422,
                'message'   => 'Validation failed',
                'errors'    => $validator->errors(),
            ], 422);
        }

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            return response()->json([
                'status'    => 200,
                'message'   => 'បានទទួលជោគជ័យ !',
                'image'     => $imagePath,
            ]);
        }

        return response()->json([
            'status'    => 400,
            'message'   => 'No image provided',
        ], 400);
    }

    public function data(Request $request)
    {
        $product = Products::with(['category', 'unit'])->find($request->id);
        if ($product) {
            return response()->json([
                'status'    => 200,
                'success'   => 'ផលិតផលទទួលបានជោគជ័យ !',
                'data'      => $product,
            ]);
        }
        return response()->json([
            'status'    => 404,
            'message'   => 'Product not found',
        ], 404);
    }

    public function cancel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'    => 422,
                'message'   => 'Validation failed',
                'errors'    => $validator->errors(),
            ], 422);
        }

        $imagePath = $request->image;
        if (Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
            return response()->json([
                'status'    => 200,
                'success'   => 'រូបភាពបានលុបដោយជោគជ័យ !',
            ]);
        }

        return response()->json([
            'status'    => 400,
            'message'   => 'រូបភាពមិនឃើញ',
        ], 400);
    }
}
