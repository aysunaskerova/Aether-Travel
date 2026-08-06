<div class="localtours-toursvideo">

    <div class="video-bglocal">
        <iframe
            src="https://www.youtube.com/embed/i4DddOg0FnY?autoplay=1&mute=1&loop=1&playlist=i4DddOg0FnY&controls=0&showinfo=0&rel=0&disablekb=1"
            frameborder="0"
            allow="autoplay">
        </iframe>
    </div>

    <div class="overlay"></div>

    <div class="localcontent">
        <h1>Yerli Turlar</h1>
        <p>Azərbaycanın gizli incilərini kəşf edin</p>
    </div>

</div>

<div class="card-local">

    @foreach($destinations as $destination)
        <div class="localtoursimg">
            <a href="{{ route('tourdetail', $destination->id) }}">
                <img src="{{ asset('storage/'.$destination->image)}}" alt="{{ $destination->region }}">
                <div class="localcountryname">
                    <h1>{{ $destination->region }}</h1>
                </div>
            </a>
        </div>
    @endforeach



</div>
