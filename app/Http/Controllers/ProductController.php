<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
       
      return ProductResource::collection( Product::paginate(10));
    }
    public function show($id){
        $product=Product::findOrFail($id);
       return new ProductResource($product);
    }
    public function store(StoreProductRequest $request){
        $validate=$request->validated();
        $product=Product::create($validate);
       return new ProductResource($product);
}
public function update($id,UpdateProductRequest $request){
    
     $validate=$request->validated();
        $product=Product::findOrFail($id);
        $product->update($validate);
      
       return new ProductResource($product); }
         public function destroy($id){
            $product=Product::findOrFail($id);
            $product->delete();
           return response()->json([
    'message' => 'Product deleted successfully'
]);
}
}
