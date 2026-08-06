@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h2>Bələdçi cədvəli</h2>
        <table class="table">
            <thead>
            <tr>
                <th scope="col">id</th>
                <th scope="col">name</th>
                <th scope="col">surname</th>
                <th scope="col">role</th>
                <th scope="col">position</th>
                <th scope="col">description</th>
                <th scope="col">instagram</th>
                <th scope="col">twitter</th>
                <th scope="col">linkedin</th>
                <th scope="col">facebook</th>
                <th scope="col">email</th>
                <th scope="col">address</th>
                <th scope="col">experience_years</th>
                <th scope="col">countries_count</th>
                <th scope="col">happy_tourists</th>
                <th scope="col">rating</th>
                <th scope="col">image</th>
                <th scope="col">operations</th>
            </tr>
            </thead>
            <tbody>
            @foreach($guides as $guide)
                <tr>
                    <td>{{$guide->id}}</td>
                    <td>{{$guide->name}}</td>
                    <td>{{$guide->surname}}</td>
                    <td>{{$guide->role}}</td>
                    <td>{{$guide->position}}</td>
                    <td>{{$guide->description}}</td>
                    <td>{{$guide->instagram}}</td>
                    <td>{{$guide->twitter}}</td>
                    <td>{{$guide->linkedin}}</td>
                    <td>{{$guide->facebook}}</td>
                    <td>{{$guide->email}}</td>
                    <td>{{$guide->address}}</td>
                    <td>{{$guide->experience_years}}</td>
                    <td>{{$guide->countries_count}}</td>
                    <td>{{$guide->happy_tourists}}</td>
                    <td>{{$guide->rating}}</td>
                    <td><img src="{{asset('storage/'. $guide->image)}}" alt="" width="60" height="60"></td>

                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{route('admin.guides.edit', $guide->id)}}" class="btn btn-sm btn-warning">EDIT</a>
                            <a href="" class="btn btn-sm" style="background-color: #6f42c1; color: white;">SHOW</a>
                            <form action="{{route('admin.guides.destroy', $guide->id)}}" method="POST">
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
