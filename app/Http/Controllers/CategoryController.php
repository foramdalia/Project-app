<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $data=Category::latest()->paginate(3);
        return view("category.index",compact("data"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view("category.create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate(
            [
                "category_name"=>'required | unique:category',
                "category_pic"=>'required'
            ]
            );

        //pic upload
        $imgName="cat".time().".".$request->category_pic->extension();
        $request->category_pic->move(public_path('img'),$imgName);
        $imgpath="/img/".$imgName;
        //insert
        $table=new Category();
        $table->category_name=$request->category_name;
        $table->category_pic=$imgpath;
        $table->save();

        return redirect("/category");
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
        //open edit form
        return view("category.edit",compact('category'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {
        //
        $request->validate([
            "category_name"=>'required'
        ]);

        $table=Category::find($category->_id);
        $table->category_name=$request->category_name;

        if(isset($request->category_pic)){
            $imgName="cat".time().".".$request->category_pic->extension();
        $request->category_pic->move(public_path('img'),$imgName);
        $imgpath="/img/".$imgName;
        $table->category_pic=$imgpath;
        }
        $table->save();
        return redirect("/category")->withSuccess('Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        //
        $category->delete();
        return redirect("/category")->withSuccess('Deleted');
    }
}
