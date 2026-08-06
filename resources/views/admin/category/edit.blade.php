@extends('admin.layouts.app')

@section('content')
    <h2>Kateqoriya əlavə et</h2>
    <form action="{{route('admin.category.update', $categories->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{$categories->title}}">
        </div>

        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category" class="form-control" value="{{$categories->category}}">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control">{{$categories->description}}</textarea>
        </div>

        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" class="form-control" value="{{$categories->location}}">
        </div>

        <div class="form-group">
            <label>About</label>
            <textarea name="about" class="form-control">{{$categories->about}}</textarea>
        </div>

        <div class="form-group">
            <label>Feature 1 Title</label>
            <input type="text" name="feature_1_title" class="form-control" value="{{$categories->feature_1_title}}">
        </div>
        <div class="form-group">
            <label>Feature 1 Description</label>
            <textarea name="feature_1_description" class="form-control">{{$categories->feature_1_description}}</textarea>
        </div>

        <div class="form-group">
            <label>Feature 2 Title</label>
            <input type="text" name="feature_2_title" class="form-control" value="{{$categories->feature_2_title}}">
        </div>
        <div class="form-group">
            <label>Feature 2 Description</label>
            <textarea name="feature_2_description" class="form-control">{{$categories->feature_2_description}}</textarea>
        </div>

        <div class="form-group">
            <label>Feature 3 Title</label>
            <input type="text" name="feature_3_title" class="form-control" value="{{$categories->feature_3_title}}">
        </div>
        <div class="form-group">
            <label>Feature 3 Description</label>
            <textarea name="feature_3_description" class="form-control">{{$categories->feature_3_description}}</textarea>
        </div>

        <div class="form-group">
            <label>image_1</label>
            <input type="file" name="image_1" class="form-control">
        </div>
        <div class="form-group">
            <label>image_2</label>
            <input type="file" name="image_2" class="form-control">
        </div>
        <div class="form-group">
            <label>image_3</label>
            <input type="file" name="image_3" class="form-control">
        </div>

        <div class="form-group">
            <input type="checkbox" name="is_active" value="1" @if($categories->is_active)checked @endif>
            <label>Aktiv</label>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

@endsection
