<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data=Product::paginate(3);
        return view('product.index',compact('data'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $categories=Category::get();
        return view('product.create',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // $request->validate(
        //     [
        //         "product_name"=>"required",
        //         "product_desc"=>"required",
        //         "product_price"=>"required | min:1",
        //         "product_discount"=>"required | min:0",
        //         "product_pic"=>"required",
        //         "category"=>"required",
        //         "dimension"=>"required",
        //         "weight"=>"required",
        //         "color"=>"required",
                
        //     ]
        //     );

            $imgName="product_".time().".".$request->product_pic->extension();
            $request->product_pic->move(public_path('img'),$imgName);
            $imgPath="/img/".$imgName;

            $table=new Product();
            $table->product_name = $request->product_name;
            $table->product_desc = $request->product_desc;
            $table->product_price = $request->product_price;
            $table->product_discount = $request->product_discount;
            $table->category = $request->category;
            $table->dimension = $request->dimension;
            $table->weight = $request->weight;
            $table->color = $request->color;

            $table->product_pic=$imgPath;

            $table->save();
            return redirect("product")->withsuccess("inserted Success");
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
        return view('product.show',compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
        $categories=Category::get();
        return view('product.edit',compact('product','categories'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
        $table=Product::find($product->_id);

        if(isset($request->product_pic)){

        $imgName="product_".time().".".$request->product_pic->extension();
        $request->product_pic->move(public_path('img'),$imgName);
        $imgPath="/img/".$imgName;

        $table->product_pic=$imgPath;
        }

        $table->product_name = $request->product_name;
        $table->product_desc = $request->product_desc;
        $table->product_price = $request->product_price;
        $table->product_discount = $request->product_discount;
        $table->category = $request->category;
        $table->dimension = $request->dimension;
        $table->weight = $request->weight;
        $table->color = $request->color;

       

        $table->save();
        return redirect("product")->withsuccess("Updated Success");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
        $product->delete();
        return redirect("product")->withSuccess("Deleted Successfully!!!");
    }
}