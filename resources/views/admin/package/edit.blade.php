@extends('admin.layouts.app')

@section('content')
    <h2>Paketləri dəyiş</h2>
    <form action="{{route('admin.package.update',$package->id)}}" method="POST" enctype="multipart/form-data" >
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{$package->title}}">
        </div>

        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category" class="form-control" value="{{$package->category}}">
        </div>

        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" class="form-control" value="{{$package->location}}">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control">{{$package->description}}</textarea>
        </div>

        <div class="form-group">
            <label>Price Per Person</label>
            <input type="number" name="price_per_person" step="0.01" class="form-control" value="{{$package->price_per_person}}">
        </div>

        <div class="form-group">
            <label>Currency</label>
            <select name="currency" class="form-control">
                <option value="USD" @if($package->currency=='USD')selected @endif>USD</option>
                <option value="EUR" @if($package->currency=='EUR')selected @endif>EUR</option>
                <option value="AZN" @if($package->currency=='AZN')selected @endif>AZN</option>
            </select>
        </div>

        <div class="form-group">
            <label>Cover Image</label>
            <input type="file" name="cover_image" class="form-control">
            @if($package->cover_image)
                <img src="{{asset('storage/'.$package->cover_image)}}" width="100">
            @endif
        </div>

        <div class="form-group">
            <input type="checkbox" name="is_active" value="1" @if($package->is_active)checked @endif>
            <label>Aktiv</label>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

@endsection
