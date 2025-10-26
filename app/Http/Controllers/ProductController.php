<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $products = Product::with('category')->get();
        // $products = Product::all();
        // return response()->json([
        //     'message' => 'success',
        //     'data' => $products
        // ]);
        return ProductResource::collection($products);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // create
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {

        // return $request;
        //* multiple file upload

        $images = [];
        if ($request->file('images')) {
            foreach ($request->file('images') as $file) {
                $newFileName = "Product_" . uniqid() . "." . $file->extension();
                // $newFileName = $file->getClientOriginalName() . uniqid() . "." . $file->extension();
                $file->storeAs('public/productImages', $newFileName);
                $images[] = $newFileName;
            }
        }

        $product = new Product();
        $product->category_id = $request->category_id;
        $product->name = $request->name;
        $product->quantity = $request->quantity;
        $product->price = $request->price;
        $product->description = $request->description;
        $product->images = json_encode($images);

        //* single file upload

        // if ($request->image) {
        //     $uploadedImage = $request->image;
        //     $newFileName = 'product_' . uniqid() . '.' . $uploadedImage->extension();
        //     $uploadedImage->storeAs('public/productImages', $newFileName);
        //     $product->image = $newFileName;
        // }


        $product->save();
        return response()->json([
            'message' => 'Product created successfully'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->name = $request->name;
        $product->quantity = $request->quantity;
        $product->price = $request->price;
        $product->description = $request->description;

        $images = [];
        if ($request->file('images')) {
            foreach ($request->file('images') as $file) {
                $newFileName = 'product_' . uniqid() . '.' . $file->extension();
                $file->saveAs('public/productImages', $newFileName);
                $images[] = $newFileName;
            }
            $product->images = json_encode($images);
        };

        $product->update();
        return response()->json([
            'message' => $product->name . ' updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product) {
            $images = json_decode($product->images);
            if ($images) {
                foreach ($images as $image) {
                    Storage::delete('public/productImages/' . $image);
                }
            }
            $product->delete();
        }
        return response()->json([
            'message' => $product->name . ' deleted successfully'
        ]);
    }
}
