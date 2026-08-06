@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h2>Turları dəyiş</h2>
        <form action="{{route('admin.destination.update', $destination->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>title</label>
                <input type="text" name="title" value="{{$destination->title}}" class="form-control">
            </div>
            <div class="form-group">
                <label>region</label>
                <input type="text" name="region" value="{{$destination->region}}" class="form-control">
            </div>
            <div class="form-group">
                <label>date</label>
                <input type="date" name="date" value="{{$destination->date}}" class="form-control">
            </div>
            <div class="form-group">
                <label>duration_days</label>
                <input type="number" name="duration_days" value="{{$destination->duration_days}}" class="form-control">
            </div>
            <div class="form-group">
                <label>price</label>
                <input type="number" name="price" step="0.01" value="{{$destination->price}}" class="form-control">
            </div>
            <div class="form-group">
                <label>description</label>
                <input type="text" name="description" value="{{$destination->description}}" class="form-control">
            </div>
            <div class="form-group">
                <label>highlight_1</label>
                <input type="text" name="highlight_1" value="{{$destination->highlight_1}}" class="form-control">
            </div>
            <div class="form-group">
                <label>highlight_1_desc</label>
                <input type="text" name="highlight_1_desc" value="{{$destination->highlight_1_desc}}" class="form-control">
            </div>
            <div class="form-group">
                <label>highlight_1_img</label>
                <input type="file" name="highlight_1_img" class="form-control">
            </div>
            <div class="form-group">
                <label>highlight_2</label>
                <input type="text" name="highlight_2" value="{{$destination->highlight_2}}" class="form-control">
            </div>
            <div class="form-group">
                <label>highlight_2_desc</label>
                <input type="text" name="highlight_2_desc" value="{{$destination->highlight_2_desc}}" class="form-control">
            </div>
            <div class="form-group">
                <label>highlight_2_img</label>
                <input type="file" name="highlight_2_img" class="form-control">
            </div>
            <div class="form-group">
                <label>highlight_3</label>
                <input type="text" name="highlight_3" value="{{$destination->highlight_3}}" class="form-control">
            </div>
            <div class="form-group">
                <label>highlight_3_desc</label>
                <input type="text" name="highlight_3_desc" value="{{$destination->highlight_3_desc}}" class="form-control">
            </div>
            <div class="form-group">
                <label>highlight_3_img</label>
                <input type="file" name="highlight_3_img" class="form-control">
            </div>
            <div class="form-group">
                <label>price_standard</label>
                <input type="number" name="price_standard" value="{{$destination->price_standard}}" class="form-control">
            </div>
            <div class="form-group">
                <label>standard_days</label>
                <input type="number" name="standard_days" value="{{$destination->standard_days}}" class="form-control">
            </div>
            <div class="form-group">
                <label>price_family</label>
                <input type="number" name="price_family" value="{{$destination->price_family}}" class="form-control">
            </div>
            <div class="form-group">
                <label>family_days</label>
                <input type="number" name="family_days" value="{{$destination->family_days}}" class="form-control">
            </div>
            <div class="form-group">
                <label>price_business</label>
                <input type="number" name="price_business" value="{{$destination->price_business}}" class="form-control">
            </div>
            <div class="form-group">
                <label>business_days</label>
                <input type="number" name="business_days" value="{{$destination->business_days}}" class="form-control">
            </div>
            <div class="form-group">
                <label>image</label>
                <input type="file" name="image" class="form-control">
            </div>
            <div class="form-group">
                <label>Tur növü</label>
                <select name="type" class="form-control">
                    <option value="local" {{ $destination->type == 'local' ? 'selected' : '' }}>Yerli</option>
                    <option value="international" {{ $destination->type == 'international' ? 'selected' : '' }}>Xarici</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
@endsection
