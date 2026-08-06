<?php

namespace App\Http\Controllers\Admin;

use App\Models\Destination;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class DestinationController
{
    public function index()
    {
        $destinations = Destination::all();
        return view('admin.destinations.index', compact('destinations'));
    }

    public function create()
    {
        return view('admin.destinations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'duration_days' => 'nullable|integer',
            'date' => 'nullable|string|max:255',
            'price' => 'nullable|numeric',
            'highlight_1' => 'nullable|string|max:255',
            'highlight_1_desc' => 'nullable|string|max:255',
            'highlight_1_img' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'highlight_2' => 'nullable|string|max:255',
            'highlight_2_desc' => 'nullable|string|max:255',
            'highlight_2_img' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'highlight_3' => 'nullable|string|max:255',
            'highlight_3_desc' => 'nullable|string|max:255',
            'highlight_3_img' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'price_standard' => 'nullable|numeric',
            'price_family' => 'nullable|numeric',
            'price_business' => 'nullable|numeric',
            'standard_days' => 'nullable|integer',
            'family_days' => 'nullable|integer',
            'business_days' => 'nullable|integer',
            'type' => 'nullable|in:local,international',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('destinations', 'public');
        }
        if ($request->hasFile('highlight_1_img')) {
            $data['highlight_1_img'] = $request->file('highlight_1_img')->store('destinations', 'public');
        }
        if ($request->hasFile('highlight_2_img')) {
            $data['highlight_2_img'] = $request->file('highlight_2_img')->store('destinations', 'public');
        }
        if ($request->hasFile('highlight_3_img')) {
            $data['highlight_3_img'] = $request->file('highlight_3_img')->store('destinations', 'public');
        }

        Destination::create($data);
        return redirect()->route('admin.destination.index')->with('success', 'Destination created successfully.');
    }

    public function show()
    {
    }

    public function edit($id)
    {
        $destination = Destination::findOrFail($id);
        return view('admin.destinations.edit', compact('destination'));
    }

    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'duration_days' => 'nullable|integer',
            'date' => 'nullable|string|max:255',
            'price' => 'nullable|numeric',
            'highlight_1' => 'nullable|string|max:255',
            'highlight_1_desc' => 'nullable|string|max:255',
            'highlight_1_img' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'highlight_2' => 'nullable|string|max:255',
            'highlight_2_desc' => 'nullable|string|max:255',
            'highlight_2_img' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'highlight_3' => 'nullable|string|max:255',
            'highlight_3_desc' => 'nullable|string|max:255',
            'highlight_3_img' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'price_standard' => 'nullable|numeric',
            'price_family' => 'nullable|numeric',
            'price_business' => 'nullable|numeric',
            'standard_days' => 'nullable|integer',
            'family_days' => 'nullable|integer',
            'business_days' => 'nullable|integer',
            'type' => 'nullable|in:local,international',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('image')) {
            if ($destination->image) {
                Storage::disk('public')->delete($destination->image);
            }
            $data['image'] = $request->file('image')->store('destinations', 'public');
        }
        if ($request->hasFile('highlight_1_img')) {
            if ($destination->highlight_1_img) {
                Storage::disk('public')->delete($destination->highlight_1_img);
            }
            $data['highlight_1_img'] = $request->file('highlight_1_img')->store('destinations', 'public');
        }
        if ($request->hasFile('highlight_2_img')) {
            if ($destination->highlight_2_img) {
                Storage::disk('public')->delete($destination->highlight_2_img);
            }
            $data['highlight_2_img'] = $request->file('highlight_2_img')->store('destinations', 'public');
        }
        if ($request->hasFile('highlight_3_img')) {
            if ($destination->highlight_3_img) {
                Storage::disk('public')->delete($destination->highlight_3_img);
            }
            $data['highlight_3_img'] = $request->file('highlight_3_img')->store('destinations', 'public');
        }

        $destination->update($data);
        return redirect()->route('admin.destination.index')->with('success', 'Destination updated successfully.');
    }

    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);
        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }
        if ($destination->highlight_1_img) {
            Storage::disk('public')->delete($destination->highlight_1_img);
        }
        if ($destination->highlight_2_img) {
            Storage::disk('public')->delete($destination->highlight_2_img);
        }
        if ($destination->highlight_3_img) {
            Storage::disk('public')->delete($destination->highlight_3_img);
        }
        $destination->delete();
        return redirect()->route('admin.destination.index')->with('success', 'Destination deleted successfully.');
    }

}
