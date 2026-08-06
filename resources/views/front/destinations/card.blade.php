<section>
    <div class="destinationimage" style="background-image: url({{asset('/images/destination-image/des-image.jpg')}})">
        <div class="destination-overlay"></div>
        <h1>Hara Getmək İstəyirsiniz?</h1>
        <div class="destination-home">
            <a href="{{route('home')}}">Ana Səhifə</a>
            <i class="fa-solid fa-angle-right"></i>
            <span>Əlaqə</span>
        </div>
    </div>

    <div class="destination">
        <div class="leftdestination">
            @foreach($destinations as $destination)
                @php
                    $months = [
                        '01' => 'Yanvar', '02' => 'Fevral', '03' => 'Mart',
                        '04' => 'Aprel', '05' => 'May', '06' => 'İyun',
                        '07' => 'İyul', '08' => 'Avqust', '09' => 'Sentyabr',
                        '10' => 'Oktyabr', '11' => 'Noyabr', '12' => 'Dekabr'
                    ];
                    $day = \Carbon\Carbon::parse($destination->date)->format('d');
                    $month = $months[\Carbon\Carbon::parse($destination->date)->format('m')];
                @endphp
                <div class="left-img">
                    <img src="{{asset('storage/'.$destination->image)}}" alt="">
                    <div class="card-body">
                        <h2>{{$destination->title}}</h2>
                        <span>{{$day}} {{$month}} — {{$destination->duration_days}} gün</span>
                        <p>{{$destination->description}}</p>
                        <div class="card-footer">
                            <h4>{{(int)$destination->price}} AZN</h4>
                            <a href="{{route('tourdetail', $destination->id)}}">
                                <button>Ətraflı</button>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="rightdestination">
            <h1>Turlar</h1>
            <div class="right-text">
                <h3>Seçdiyiniz kateqoriyaya uyğun turları sağda görə bilərsiniz.</h3>
                <a href="{{route('localtours')}}"><button>Yerli turlar</button></a>
                <a href="{{route('internationaltours')}}"><button>Xarici turlar</button></a>
                <hr>
                <p>Kömək lazımdır?</p>
                <span>+994 12 555 45 67</span>
            </div>
        </div>
    </div>
</section>
