<section>
    <div class="packages" style="background-image: url({{asset('/images/packages-image/packagesimg.jpg')}})">
        <div class="packages-overlay"></div>
        <h1>Çox şəhərli səyahətlərini və ekskursialarını planla. Bütün Xidmətlər bir arada.
            Unudulmaz təəssüratlardan həzz alın!</h1>
    </div>

    <div class="packageslist">



@foreach( $packages as $package)
            <div class="packageslistimg">
                <div class="imgpackages">
                    <img src="{{asset('storage/'.$package->cover_image)}}" alt="">
                    <div class="badge">{{$package->category}}</div>
                </div>
                <div class="card-body">
                    <p class="location">📍 {{$package->location}}</p>
                    <h2 class="card-title">{{$package->title}}</h2>
                    <p class="card-desc">{{$package->description}}</p>
                    <hr>
                    <div class="card-footer">
                        <div>
                            <span>1 nəfər</span>
                            <h3>{{$package->price_per_person}}</h3>

                        </div>
                        <button class="packages-button"><a href="{{route('packagesdetail')}}">Baxın</a></button>
                    </div>
                </div>
            </div>

        @endforeach



    </div>


    </div>

    <div class="packages-pagination">

        <a href="#">&laquo;</a>
        <a href="#">1</a>
        <a href="#">2</a>
        <a href="#">3</a>
        <a href="#">4</a>
        <a href="#">5</a>
        <a href="#">&raquo;</a>

    </div>
</section>


