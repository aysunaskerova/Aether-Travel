<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Guide;
use Illuminate\Support\Facades\Storage;

class GuideController
{
    public function index(){
        $guides = Guide::all();
        return view ('admin.guides.index', compact('guides'));
    }
    public function create(){
        return view ('admin.guides.create');
    }
    public function store (Request $request){
        $data =$request->validate([
            'name'        => 'nullable|string|max:255',
            'surname'     => 'nullable|string|max:255',
            'role'        => 'nullable|string|max:255',
            'position'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'instagram'   => 'nullable|string',
            'twitter'     => 'nullable|string',
            'linkedin'    => 'nullable|string',
            'facebook'     => 'nullable|string',
            'email'       => 'nullable|email|max:255',
            'address'     => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer',
            'countries_count'  => 'nullable|integer',
            'happy_tourists'   => 'nullable|integer',
            'rating'           => 'nullable|numeric',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',



        ]);
        if($request->hasFile('image')){
            $data['image']=$request->file('image')->store('guides','public');
        }
        Guide::create($data);
        return redirect()->route('admin.guides.index')->with('success', 'Guide created successfully');
    }
    public  function show(){

    }
    public function edit($id){
        $guide= Guide::findOrFail($id);
        return view ('admin.guides.edit', compact('guide'));
    }
    public function update(Request $request, $id){
        $guide = Guide::findOrFail($id);
        $data =$request->validate([
            'name'        => 'nullable|string|max:255',
            'surname'     => 'nullable|string|max:255',
            'role'        => 'nullable|string|max:255',
            'position'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'instagram'   => 'nullable|string',
            'twitter'     => 'nullable|string',
            'linkedin'    => 'nullable|string',
            'facebook'     => 'nullable|string',
            'email'       => 'nullable|email|max:255',
            'address'     => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer',
            'countries_count'  => 'nullable|integer',
            'happy_tourists'   => 'nullable|integer',
            'rating'           => 'nullable|numeric',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
        if($request->hasFile('image')){
            Storage::disk('public')->delete($guide->image);
            $data['image']=$request->file('image')->store('guides','public');
        }
        $guide->update($data);
        return redirect()->route('admin.guides.index');
    }
    public function destroy($id){
        $guide = Guide::findOrFail($id);
        if($guide->image){
            Storage::disk('public')->delete($guide->image);

        }
        $guide->delete();
        return redirect()->route('admin.guides.index');
    }

}
