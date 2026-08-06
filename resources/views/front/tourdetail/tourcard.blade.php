<section>
    <div class="tourcard">

        <div class="tourcard-banner" style="">
            <div class="tourcard-banner-overlay">
                <span class="tourcard-banner-label">{{$destination->title}}</span>
                <h1 class="tourcard-banner-title">{{$destination->region}}</h1>
            </div>
        </div>

        <div class="tourcard-cards">
            <div class="tourcard-card">
                <div class="tourcard-card-img">
                    <img src="{{asset('storage/'.$destination->highlight_1_img)}}" alt="Xan Sarayı">
                </div>
                <h4>{{$destination->highlight_1}}</h4>
                <p>{{$destination->highlight_1_desc}}</p>
            </div>
            <div class="tourcard-card">
                <div class="tourcard-card-img">
                    <img src="{{asset('storage/'.$destination->highlight_2_img)}}" alt="Dağ Mənzərəsi">
                </div>
                <h4>{{$destination->highlight_2}}</h4>
                <p>{{$destination->highlight_2_desc}}</p>
            </div>
            <div class="tourcard-card">
                <div class="tourcard-card-img">
                    <img src="{{asset('storage/'.$destination->highlight_3_img)}}" alt="Milli Mətbəx">
                </div>
                <h4>{{$destination->highlight_3}}</h4>
                <p>{{$destination->highlight_3_desc}}</p>
            </div>
        </div>

        <div class="tourcard-bottom">
            <div class="tourcard-info">
                <h3>Haqqında</h3>
                <p>{{$destination->description}}</p>
            </div>
            <div class="tourcard-packages">
                <h3>Mövcud Paketlər</h3>
                <div class="tourcard-pkg-row">
                    <span>Standart ·{{ $destination->standard_days }} gün</span>
                    <strong>${{ $destination->price_standard }}</strong>
                </div>
                <div class="tourcard-pkg-row">
                    <span>Ailə · {{ $destination->family_days }} gün</span>
                    <strong>${{ $destination->price_family }}</strong>
                </div>
                <div class="tourcard-pkg-row">
                    <span>Biznes · {{ $destination->business_days }} gün</span>
                    <strong>${{ $destination->price_business}}</strong>
                </div>
                <a href="{{route('packagesdetail')}}">
                    <button class="tourcard-btn">Rezerv Et <i class="fa-solid fa-angle-right"></i></button>
                </a>
            </div>
        </div>

    </div>
</section>
