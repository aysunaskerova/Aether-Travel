@extends('admin.layouts.app')


@section('content')
    <h2>Paket cədvəli</h2>
    <table class="table">
        <thead>
        <tr>
            <th scope="col">id</th>
            <th scope="col">title</th>
            <th scope="col">category</th>
            <th scope="col">description</th>
            <th scope="col">price_per_person</th>
            <th scope="col">currency</th>
            <th scope="col">Handle</th>
            <th scope="col">cover_image</th>
            <th scope="col">is_active</th>

        </tr>
        </thead>
        <tbody>
    @foreach($packages as $package)
        <tr>
            <td>{{$package->id}}</td>
            <td>{{$package->title}}</td>
            <td>{{$package->category}}</td>
            <td>{{$package->description}}</td>
            <td>{{$package->price_per_person}}</td>
            <td>{{$package->currency}}</td>
            <td>{{$package->is_active}}</td>
            <td><img src="{{asset('storage/'. $package->cover_image)}}" alt="" width="60" height="60"></td>
            <td>
                <div class="d-flex gap-2">
                    <a href="{{route('admin.package.edit', $package->id)}}" class="btn btn-sm btn-warning">EDIT</a>
                    <a href="" class="btn btn-sm" style="background-color: #6f42c1; color: white;">SHOW</a>
                    <form action="{{route('admin.package.delete', $package->id)}}" method="POST">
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

