<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\ListProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Exception;
use Illuminate\Support\Facades\Auth;
use App\Enums\HttpStatus;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; 

class ProductController extends Controller
{
     public function store(StoreProductRequest $request)
    {
        DB::beginTransaction();

        try {
            // 1️⃣ Create Product
            $product = Product::create([
                'product_name' => $request->product_name,
                'description'  => $request->description,
                'details'      => $request->details,
                'created_by'   => auth()->id(),
            ]);

            // 2️⃣ Handle product image
            if ($request->hasFile('image')) {
                $image     = $request->file('image');
                $ext       = $image->getClientOriginalExtension();
                $imageName = 'product_' . $product->id . '.' . $ext;

                $image->move(public_path('uploads/product'), $imageName);

                $product->update(['image' => $imageName]);
            }

            // 3️⃣ Handle brands with images
            foreach ($request->brands as $index => $brandData) {
                $brandImageName = null;

                // Check if brand image exists
                if ($request->hasFile("brands.$index.image")) {
                    $brandImage    = $request->file("brands.$index.image");
                    $ext           = $brandImage->getClientOriginalExtension();
                    $brandImageName = 'product_'.$product->id.'_brand_'.$index.'.'.$ext;

                    $brandImage->move(public_path('uploads/brand'), $brandImageName);
                }

                $product->brands()->create([
                    'name'  => $brandData['name'],
                    'price' => $brandData['price'],
                    'image' => $brandImageName,
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Product created successfully',
                'data'    => new ProductResource($product->load('brands'))
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Product creation failed', ['error' => $e->getMessage()]);

            return response()->json([
                'status'  => false,
                'message' => 'Product creation failed',
                'error'   => $e->getMessage()
            ], 500);
        }
    }





    public function index(ListProductRequest $request)
    {
        try {
            $search  = $request->search;
            $perPage = $request->per_page ?? 10;

            $query = Product::query();

            // 🔍 Search by name or description
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // 📄 Pagination
            $products = $query->orderBy('id', 'desc')
                              ->paginate($perPage);

            return response()->json([
                'status'  => true,
                'message' => 'Product list fetched successfully',
                'data'    => ProductResource::collection($products),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'per_page'     => $products->perPage(),
                    'total'        => $products->total(),
                    'last_page'    => $products->lastPage(),
                ],
            ], HttpStatus::OK->value);

        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch product list',
                'error'   => $e->getMessage(),
            ], HttpStatus::INTERNAL_SERVER_ERROR->value);
        }
    }



   

public function viewPdf($id)
{
    try {
        $product = Product::with('brands')->findOrFail($id);

        $pdf = Pdf::loadView('pdf.product', compact('product'));

        return $pdf->stream('product_'.$product->id.'.pdf'); // stream to browser
        // OR: return $pdf->download('product_'.$product->id.'.pdf'); // download
    } catch (\Exception $e) {
        \Log::error('PDF generation failed', ['error' => $e->getMessage()]);
        return response()->json([
            'status' => false,
            'message' => 'Failed to generate PDF',
            'error' => $e->getMessage()
        ], 500);
    }
}




   public function destroy(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $product = Product::with('brands')->find($id);

            if (!$product) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Product not found'
                ], 404);
            }

            // 1️⃣ Delete product image
            if ($product->image && file_exists(public_path('uploads/product/' . $product->image))) {
                unlink(public_path('uploads/product/' . $product->image));
            }

            // 2️⃣ Delete all associated brand images
            foreach ($product->brands as $brand) {
                if ($brand->image && file_exists(public_path('uploads/brand/' . $brand->image))) {
                    unlink(public_path('uploads/brand/' . $brand->image));
                }
            }

            // 3️⃣ Delete product (brands will auto-delete if foreign key with cascade exists)
            $product->delete();

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Product and associated brands deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Product delete failed', ['error' => $e->getMessage()]);

            return response()->json([
                'status'  => false,
                'message' => 'Product delete failed',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

}
