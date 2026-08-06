<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    public function index(){
        $packages = Package::all();
        return view('admin.package.index', compact('packages'));
    }

    public function create(){
        return view('admin.package.create');
    }

    public function store(Request $request){
        $data = $request->validate([
            'title'            => 'nullable|string|max:255',
            'category'         => 'nullable|string|max:255',
            'location'         => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'currency'         =>'nullable|string|max:10',
            'price_per_person' => 'nullable|numeric',
            'cover_image'      => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'is_active'        => 'nullable|boolean',
        ]);

        if($request->hasFile('cover_image')){
            $data['cover_image'] = $request->file('cover_image')->store('packages', 'public');
        }

        Package::create($data);

        return redirect()->route('admin.package.index')->with('success', 'Package created successfully');
    }

    public function edit($id){
        $package = Package::findOrFail($id);
        return view('admin.package.edit', compact('package'));
    }

    public function update(Request $request, $id){
        $package = Package::findOrFail($id);

        $data = $request->validate([
            'title'            => 'nullable|string|max:255',
            'category'         => 'nullable|string|max:255',
            'location'         => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'currency'         => 'nullable|string|max:10',
            'price_per_person' => 'nullable|numeric',
            'cover_image'      => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'is_active'        => 'nullable|boolean',
        ]);

        if($request->hasFile('cover_image')){
            if($package->cover_image){
                 Storage::disk('public')->delete($package->cover_image);

            }
            $data['cover_image'] = $request->file('cover_image')->store('packages', 'public');
        }

        $package->update($data);

        return redirect()->route('admin.package.index')->with('success', 'Package updated successfully');
    }
    public function destroy($id){
        $package = Package::findOrFail($id);
        if($package->cover_image){
            Storage::disk('public')->delete($package->cover_image);
        }
        $package->delete();
        return redirect()->route('admin.package.index')->with('success', 'Package deleted successfully');
    }
}
