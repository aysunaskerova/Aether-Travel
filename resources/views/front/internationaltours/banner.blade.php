<section>
    <div class="interantional-toursvideo">

        <div class="video-bg">
            <iframe
                src="https://www.youtube.com/embed/0xhzwDXfLds?autoplay=1&mute=1&loop=1&playlist=0xhzwDXfLds&controls=0&showinfo=0&rel=0&disablekb=1"
                frameborder="0"
                allow="autoplay">
            </iframe>
        </div>

        <div class="overlay"></div>

        <div class="content">
            <h1>Dünya Turları</h1>
            <p>Dünyaya açılan qapınız</p>
        </div>

    </div>


    <div class="alldestinations">

      @foreach($destinations as $destination)
            <div class="destinationimg">
                <a href="{{route('tourdetail', $destination->id)}}">
                    <img src="{{ asset('storage/'.$destination->image)}}" alt="{{ $destination->region }}">
                    <div class="countryname">
                        <h1>{{ $destination->region }}</h1>
                    </div>
                </a>
            </div>
      @endforeach



    </div>
</section>
