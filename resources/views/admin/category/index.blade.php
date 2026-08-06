@extends('admin.layouts.app')


@section('content')
    <h2>Kateqoriya cədvəli</h2>
    <table class="table">
        <thead>
        <tr>
            <th scope="col">id</th>
            <th scope="col">title</th>
            <th scope="col">category</th>
            <th scope="col">description</th>
            <th scope="col">location</th>
            <th scope="col">about</th>
            <th scope="col">feature_1_title</th>
            <th scope="col">feature_1_description</th>
            <th scope="col">feature_2_title</th>
            <th scope="col">feature_2_description</th>
            <th scope="col">feature_3_title</th>
            <th scope="col">feature_3_description</th>
            <th scope="col">image_1</th>
            <th scope="col">image_2</th>
            <th scope="col">image_3</th>
            <th scope="col">is_active</th>

        </tr>
        </thead>
        <tbody>
        @foreach($categories as $category)
            <tr>
                <td>{{$category->id}}</td>
                <td>{{$category->title}}</td>
                <td>{{$category->category}}</td>
                <td>{{$category->description}}</td>
                <td>{{$category->location}}</td>
                <td>{{$category->about}}</td>
                <td>{{$category->feature_1_title}}</td>
                <td>{{$category->feature_1_description}}</td>
                <td>{{$category->feature_2_title}}</td>
                <td>{{$category->feature_2_description}}</td>
                <td>{{$category->feature_3_title}}</td>
                <td>{{$category->feature_3_description}}</td>
                <td><img src="{{asset('storage/'. $category->image_1)}}" alt="" width="60" height="60"></td>
                <td><img src="{{asset('storage/'. $category->image_2)}}" alt="" width="60" height="60"></td>
                <td><img src="{{asset('storage/'. $category->image_3)}}" alt="" width="60" height="60"></td>
                <td>{{$category->is_active}}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{route('admin.category.edit', $category->id)}}" class="btn btn-sm btn-warning">EDIT</a>
                        <a href="" class="btn btn-sm" style="background-color: #6f42c1; color: white;">SHOW</a>
                        <form action="{{route('admin.category.delete', $category->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-dark" onclick="return confirm('Are you sure you want to delete?')">
                                DELETE
                            </button>
                        </form>
                    </div>

                </td>
            </tr>
        @endforeach

        </tbody>
    </table>
@endsection
