@extends('admin.layouts.app')


@section('content')
    <h2>Bələdçi əlavə et</h2>
    <div class="container">
        <form action="{{route('admin.guides.store')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="exampleInputEmail1">Name</label>
                <input type="text" name="name" class="form-control"  aria-describedby="emailHelp" >

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Surname</label>
                <input type="text" name="surname" class="form-control"  aria-describedby="emailHelp" >

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Role</label>
                <input type="text" name="role" class="form-control"  aria-describedby="emailHelp" >

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Position</label>
                <input type="text" name="position" class="form-control"  aria-describedby="emailHelp" >

            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Description</label>
                <input type="text" name="description" class="form-control"  aria-describedby="emailHelp" >

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Instagram</label>
                <input type="url" name="instagram" class="form-control"  aria-describedby="emailHelp" >

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Twitter</label>
                <input type="url" name="twitter" class="form-control"  aria-describedby="emailHelp">

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Linkedin</label>
                <input type="url" name="linkedin" class="form-control"  aria-describedby="emailHelp" >

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Facebook</label>
                <input type="url" name="facebook" class="form-control"  aria-describedby="emailHelp" >

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Email</label>
                <input type="email" name="email" class="form-control"  aria-describedby="emailHelp" >

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Address</label>
                <input type="text" name="address" class="form-control"  aria-describedby="emailHelp">

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Experience_years</label>
                <input type="number" name="experience_years" class="form-control"  aria-describedby="emailHelp" >

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Countries_count</label>
                <input type="number" name="countries_count" class="form-control"  aria-describedby="emailHelp" >

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Happy_tourists</label>
                <input type="number" name="happy_tourists" class="form-control"  aria-describedby="emailHelp" >

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Rating</label>
                <input type="number" name="rating"  step="0.1" min="0" max="10" class="form-control"  aria-describedby="emailHelp" >

            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Image</label>
                <input type="file" name="image" class="form-control"  aria-describedby="emailHelp" >

            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>


    </div>
@endsection
