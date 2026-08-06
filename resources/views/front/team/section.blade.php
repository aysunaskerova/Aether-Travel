<section>

    <div class="team" style="background-image: url({{asset('/images/team-image/team-image.jpg')}})">
        <div class="team-overlay"></div>
        <h1>Komanda Üzvləri</h1>

        <div class="team-breadcrumb">
            <a href="{{route('home')}}">Ana Səhifə</a>
            <i class="fa-solid fa-angle-right"></i>
            <span>Komanda üzvü</span>
        </div>


    </div>
    <div>

        <div class="team-member">
            <div class="about-team-member">
                @foreach($guides as $guide)
                    <div class="members" style="cursor: pointer;"
                         onclick="window.location='{{route('teamdetail', $guide->id)}}'">
                        <div class="team-member-image">
                            <img src="{{asset('storage/'.$guide->image)}}">
                        </div>

                        <h3>{{$guide->name}} {{$guide->surname}}</h3>
                        <p>{{$guide->role}}</p>
                        <div style="display:flex; justify-content:center; gap:15px;">
                            <a href="{{$guide->instagram}}" onclick="event.stopPropagation()"><i
                                    class="fa-brands fa-instagram"></i></a>
                            <a href="{{$guide->twitter}}" onclick="event.stopPropagation()"><i
                                    class="fa-brands fa-twitter"></i></a>
                            <a href="{{$guide->linkedin}}" onclick="event.stopPropagation()"><i
                                    class="fa-brands fa-linkedin-in"></i></a>
                            <a href="{{$guide->facebook}}" onclick="event.stopPropagation()"><i
                                    class="fa-brands fa-facebook-f"></i></a>
                        </div>
                    </div>
                @endforeach


            </div>


        </div>


    </div>


</section>
