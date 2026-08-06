<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
        return view('admin.category.index', compact('categories'));
    }

    public function create(){
        return view('admin.category.create');
    }

    public function store(Request $request){
        $data = $request->validate([
            'category'=>'nullable|string',
            'description'=>'nullable|string',
            'title'=>'nullable|string',
            'location'=>'nullable|string',
            'about'=>'nullable|string',
            'feature_1_title'=>'nullable|string',
            'feature_1_description'=>'nullable|string',
            'feature_2_title'=>'nullable|string',
            'feature_2_description'=>'nullable|string',
            'feature_3_title'=>'nullable|string',
            'feature_3_description'=>'nullable|string',
            'is_active'=>'nullable|boolean',
            'image_1'=>'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'image_2'=>'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'image_3'=>'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        if($request->hasFile('image_1')){
            $data['image_1'] = $request->file('image_1')->store('category', 'public');
        }
        if($request->hasFile('image_2')){
            $data['image_2'] = $request->file('image_2')->store('category', 'public');
        }
        if($request->hasFile('image_3')){
            $data['image_3'] = $request->file('image_3')->store('category', 'public');
        }

        Category::create($data);

        return redirect()->route('admin.category.index')->with('success', 'Category created successfully.');
    }

    public function edit($id){
        $categories = Category::findOrFail($id);
        return view('admin.category.edit', compact('categories'));
    }

    public function update(Request $request, $id){
        $categories = Category::findOrFail($id);

        $data = $request->validate([
            'category'=>'nullable|string',
            'description'=>'nullable|string',
            'title'=>'nullable|string',
            'location'=>'nullable|string',
            'about'=>'nullable|string',
            'feature_1_title'=>'nullable|string',
            'feature_1_description'=>'nullable|string',
            'feature_2_title'=>'nullable|string',
            'feature_2_description'=>'nullable|string',
            'feature_3_title'=>'nullable|string',
            'feature_3_description'=>'nullable|string',
            'is_active'=>'nullable|boolean',
            'image_1'=>'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'image_2'=>'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'image_3'=>'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        if($request->hasFile('image_1')){
            if($categories->image_1){
                Storage::disk('public')->delete($categories->image_1);
            }
            $data['image_1'] = $request->file('image_1')->store('category', 'public');
        }

        if($request->hasFile('image_2')){
            if($categories->image_2){
                Storage::disk('public')->delete($categories->image_2);
            }
            $data['image_2'] = $request->file('image_2')->store('category', 'public');
        }

        if($request->hasFile('image_3')){
            if($categories->image_3){
                Storage::disk('public')->delete($categories->image_3);
            }
            $data['image_3'] = $request->file('image_3')->store('category', 'public');
        }

        $categories->update($data);
        return redirect()->route('admin.category.index')->with('success', 'Category updated successfully.');
    }
    public function destroy($id){
        $categories = Category::findOrFail($id);
        if($categories->image_1){
            Storage::disk('public')->delete($categories->image_1);
        }
        if($categories->image_2){
            Storage::disk('public')->delete($categories->image_2);
        }
        if($categories->image_3){
            Storage::disk('public')->delete($categories->image_3);

        }
        $categories->delete();
        return redirect()->route('admin.category.index')->with('success', 'Category deleted successfully.');
    }

}
