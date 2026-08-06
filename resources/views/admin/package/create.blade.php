@extends('admin.layouts.app')

@section('content')
    <h2>Paket əlavə et</h2>
    <form action="{{route('admin.package.store')}}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control">
        </div>

        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category" class="form-control">
        </div>

        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" class="form-control">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="form-group">
            <label>Price Per Person</label>
            <input type="number" name="price_per_person" step="0.01" class="form-control">
        </div>

        <div class="form-group">
            <label>Currency</label>
            <select name="currency" class="form-control">
                <option value="USD">USD</option>
                <option value="EUR">EUR</option>
                <option value="AZN">AZN</option>
            </select>
        </div>

        <div class="form-group">
            <label>Cover Image</label>
            <input type="file" name="cover_image" class="form-control">
        </div>

        <div class="form-group">
            <input type="checkbox" name="is_active" value="1" checked>
            <label>Aktiv</label>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

@endsection
