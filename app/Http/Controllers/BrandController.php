<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{

public function create(Request $request){


    $path='';
    if($request->hasFile('image')){
        $path=$request->file('image')->store('brands','public');
    }

    $item=Brand::create([
        'name'=>$request->name,
        'slug'=>$request->slug,
        'image'=>$path

    ]);

    // $item = new Brand();
    // $item->name=$request->name;
    // $item->slug=$request->slug;
    // $item->image=$path;
    // $item->save();

    // $request->session()->flush('success', 'Brand created successfully.');
    // $request->session()->put('success', 'Brand created successfully.');

    return back()->with('success','Brand created successfully.');
}

public function index(Request $request){
    $brands = Brand::when($request->search_field,function($query) use ($request){
        return $query->whereAny([
            'name',
            'slug'
        ],
        'Like','%'.$request->search_field.'%');
    })->paginate(10);
    return view('brands.index',compact('brands'));
}

public function delete($id){
    $brand=Brand::Where('id',$id)->first();


    if($brand->image){
        Storage::disk('public')->delete($brand->image);
    }

    $brand->delete();
    return back();
}

public function edit($id){
    $brand=Brand::Where('id',$id)->first();
    return view('brands.edit',compact('brand'));
}

public function update(Request $request,$id){
    $brand=Brand::Where('id',$id)->first();

    $path = $brand->image;
    if($request->hasFile('image')){

        if($brand->image){
            Storage::disk('public')->delete($brand->image);
        }

        $path = $request->file('image')->store('brands', 'public');
    }

    $brand->update([
        'name'=>$request->name,
        'slug'=>$request->slug,
        'image'=>$path
    ]);
    return back();
}















//     public function add(){
//     //     $item= new Brand();
//     //     $item->name='mhd1';
//     //     $item->slug='mhd1';
//     //     $item->image='mhd.jpg';
//     // $item->save();
//     // return "Brand added";

// //     Brand::insert([
// //     [
// //         'name'=>'mhd4',
// //         'slug'=>'mhd4',
// //         'image'=>'mhd4.jpg'
// //     ],

// //     [
// //         'name'=>'mhd5',
// //         'slug'=>'mhd5',
// //         'image'=>'mhd5.jpg'
// //     ]
// // ]);
// //     return "Brand added";

//         $items=Brand::firstOrCreate([
//         'name'=>'mhd4',
//         'slug'=>'mhd4',
//         'image'=>'mhd4.jpg'
//         ]);
//         return $items;

//     }
//     public function getData($id){
//         $item=Brand::findOrFail($id);

//         return $item;

//     }

//     public function updateData($id){
//         // $item=Brand::findOrFail($id);
//         // $item->name='updated_name';
//         // $item->update();
//         // return $item;

//         $item=Brand::where('id',$id)->update([
//             'name'=>'updated_name2',
//             'slug'=>'updated_name2',
//             'image'=>'updated_name2.jpg'
//         ]);
//         return $item;

// }

// public function deleteData($id){
//     // $item=Brand::findOrFail($id);
//     // $item->delete();

//     $item=Brand::where('id',$id)->delete();
//     return $item;
// }


// public function update2(){
// $items=Brand::updateOrCreate([
//         'name'=>'mhd4New1',
//         'slug'=>'mhd4New1',
//         'image'=>'mhd4.jpg'
//         ]);
//         return $items;
// }

// public function delete2($id){
//     //يحذف بشكل كامل
//     // $item=Brand::where('id',$id)->forceDelete();

//     $item=Brand::where('id',$id)->delete();
//     return $item;
// }


// public function getData2(){
//     // $item=Brand::all();

//     //بجيب بس يلي محذوف عند deleted at
//     // $item=Brand::onlyTrashed()->get();

//     //بجيب كلشي مع يلي محذوف عند deleted at
//     // $item=Brand::withTrashed()->get();

//     $item=Brand::withTrashed()->find(53);
//     return $item;
// }
}
