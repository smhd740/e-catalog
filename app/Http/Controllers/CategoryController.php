<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// use Illuminate\Http\Request;

class CategoryController extends Controller{



public function create(Request $request){
    $request->validate([
            'name' => 'required',
            'slug' => 'required',
        ]);
    $path = '';
    if($request->hasFile('image')){
        $path = $request->file('image')->store('category', 'public');
    }

    $item = Category::create([
        'name' => $request->name,
        'slug' => $request->slug,
        'image' => $path
    ]);

    return back();
}

public function index(Request $request){
    $categories = Category::when($request->search_field, function($query) use ($request){
        return $query->whereAny([
            'name',
            'slug'
        ],
        'Like', '%' . $request->search_field . '%');
    })->paginate(10);

    return view('category.index', compact('categories'));
}

public function delete($id){
    $category = Category::where('id', $id)->first();

    if($category->image){
        Storage::disk('public')->delete($category->image);
    }

    $category->delete();
    return back();
}

public function edit($id){
    $category = Category::where('id', $id)->first();
    return view('category.edit', compact('category'));
}

public function update(Request $request, $id){
    $category = Category::where('id', $id)->first();

    $path = $category->image;
    if($request->hasFile('image')){
        if($category->image){
            Storage::disk('public')->delete($category->image);
        }

        $path = $request->file('image')->store('categories', 'public');
    }

    $category->update([
        'name' => $request->name,
        'slug' => $request->slug,
        'image' => $path
    ]);

    return back();
}

}







    // public function store(){

    // // DB::table('categories')->insert([
    // //     'name' => 'Electronics12',
    // //     'slug' => 'electronics12',
    // //     'image' => 'https://picsum.photos/200/300',
    // // ]);

    // $id=DB::table('categories')->insertGetId([
    //     'name' => 'Electronics123',
    //     'slug' => 'electronics123',
    //     'image' => 'https://picsum.photos/200/300',
    // ]);
    // return "Inserted ID is: ".$id;
    // }



    // public function get(){
    //     $categories=DB::table('categories')
    //     ->where('id',12)
    //     ->value('name');
    //     return $categories;
    // }

    // public function where(){
    //     $categories=DB::table('categories')->where('id',12)->get();
    //     return $categories;

    // }

    // public function wherein(){
    //     $categories=DB::table('categories')->wherein('id',[1,2,3])->get();
    //     return $categories;

    // }

    // public function update($id){
    //     $categories=DB::table('categories')->where('id',$id)->update([
    //         'name' => 'Electronics Updated',
    //     ]);
    //     return "Updated ID is: ".$id;
    // }

    // public function delete($id){
    //     $categories=DB::table('categories')->where('id',$id)->delete();

    //     return "Deleted ID is: ".$id;
    // }





