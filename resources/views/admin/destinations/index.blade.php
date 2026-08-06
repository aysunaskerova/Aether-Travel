@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h2>Tur cədvəli</h2>
        <table class="table">
            <thead>
            <tr>
                <th scope="col">id</th>
                <th scope="col">title</th>
                <th scope="col">region</th>
                <th scope="col">date</th>
                <th scope="col">duration_days</th>
                <th scope="col">price</th>
                <th scope="col">description</th>
                <th scope="col">highlight_1</th>
                <th scope="col">highlight_1_desc</th>
                <th scope="col">highlight_2</th>
                <th scope="col">highlight_2_desc</th>
                <th scope="col">highlight_3</th>
                <th scope="col">highlight_3_desc</th>
                <th scope="col">price_standard</th>
                <th scope="col">standard_days</th>
                <th scope="col">price_family</th>
                <th scope="col">family_days</th>
                <th scope="col">price_business</th>
                <th scope="col">business_days</th>
                <th scope="col">highlight_1_img</th>
                <th scope="col">highlight_2_img</th>
                <th scope="col">highlight_3_img</th>
                <th scope="col">image</th>
                <th scope="col">operations</th>
            </tr>
            </thead>
            <tbody>
            @foreach($destinations as $destination)
                <tr>
                    <td>{{$destination->id}}</td>
                    <td>{{$destination->title}}</td>
                    <td>{{$destination->region}}</td>
                    <td>{{$destination->date}}</td>
                    <td>{{$destination->duration_days}}</td>
                    <td>{{$destination->price}}</td>
                    <td>{{$destination->description}}</td>
                    <td>{{$destination->highlight_1}}</td>
                    <td>{{$destination->highlight_1_desc}}</td>
                    <td>{{$destination->highlight_2}}</td>
                    <td>{{$destination->highlight_2_desc}}</td>
                    <td>{{$destination->highlight_3}}</td>
                    <td>{{$destination->highlight_3_desc}}</td>
                    <td>{{$destination->price_standard}}</td>
                    <td>{{$destination->standard_days}}</td>
                    <td>{{$destination->price_family}}</td>
                    <td>{{$destination->family_days}}</td>
                    <td>{{$destination->price_business}}</td>
                    <td>{{$destination->business_days}}</td>
                    <td><img src="{{asset('storage/'. $destination->highlight_1_img)}}" alt="" width="60" height="60"></td>
                    <td><img src="{{asset('storage/'. $destination->highlight_2_img)}}" alt="" width="60" height="60"></td>
                    <td><img src="{{asset('storage/'. $destination->highlight_3_img)}}" alt="" width="60" height="60"></td>
                    <td><img src="{{asset('storage/'. $destination->image)}}" alt="" width="60" height="60"></td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{route('admin.destination.edit', $destination->id)}}" class="btn btn-sm btn-warning">EDIT</a>
                            <a href="" class="btn btn-sm" style="background-color: #6f42c1; color: white;">SHOW</a>
                            <form action="{{route('admin.destination.destroy', $destination->id)}}" method="POST">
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
    </div>
@endsection
