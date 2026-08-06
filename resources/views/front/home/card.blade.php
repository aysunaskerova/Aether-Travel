<section>

    <div class="why-us">
        <div class="why-us-container">
            <h1>Aether Travel ilə Fərqli Ol!</h1>
            <p>Hamı eyni yerlərə gedir — sən fərqli ol. Aether Travel ilə gizli körfəzlər, zirvədən şəhər mənzərələri, gecə bazarları və unudulmaz macəralar sənin üçün hazırdır. Biz turistləri deyil, səyyahları sevənlər üçünük.</p>
        </div>
    </div>

    <div class="card">

        <div class="destination-card">
            <div class="card-slider">
                <div class="slide active" style="background-image: url('{{asset('/images/card-image/bahamas-image1.jpg')}}')"></div>
                <div class="slide" style="background-image: url('{{asset('/images/card-image/bahamas-image2.jpg')}}')"></div>
                <div class="slide" style="background-image: url('{{asset('/images/card-image/bahamas-image3.jpg')}}')"></div>
                <a class="prev" href="#"><i class="fa-solid fa-chevron-left"></i></a>
                <a class="next" href="#"><i class="fa-solid fa-chevron-right"></i></a>
            </div>
            <div class="card-info">
                <span class="category">SAHİL TURİZMİ</span>
                <h2>Bahamalar</h2>
                <p>Gözəl çimərliklər və mavi okean mənzərələri.</p>
                <a href="{{route('tourdetail', 1)}}">
                    <button class="explore-btn">Explore Now <i class="fa-solid fa-chevron-right"></i></button>
                </a>
            </div>
        </div>

        <div class="greece-card">
            <div class="card-slider">
                <div class="slide active" style="background-image: url('{{asset('/images/card-image/greece-image1.jpg')}}')"></div>
                <div class="slide" style="background-image: url('{{asset('/images/card-image/greece-image2.jpg')}}')"></div>
                <div class="slide" style="background-image: url('{{asset('/images/card-image/greece-image3.jpg')}}')"></div>
                <a class="prev" href="#"><i class="fa-solid fa-chevron-left"></i></a>
                <a class="next" href="#"><i class="fa-solid fa-chevron-right"></i></a>
            </div>
            <div class="card-info">
                <span class="category">TARİXİ & MƏDƏNİ</span>
                <h2>Yunanistan</h2>
                <p>Gözəl çimərliklər və mavi okean mənzərələri.</p>
                <a href="{{route('tourdetail', 2)}}">
                    <button class="explore-btn">Explore Now <i class="fa-solid fa-chevron-right"></i></button>
                </a>
            </div>
        </div>

        <div class="london-card">
            <div class="card-slider">
                <div class="slide active" style="background-image: url('{{asset('/images/card-image/london-image1.jpg')}}')"></div>
                <div class="slide" style="background-image: url('{{asset('/images/card-image/london-image2.jpg')}}')"></div>
                <div class="slide" style="background-image: url('{{asset('/images/card-image/london-image3.jpg')}}')"></div>
                <a class="prev" href="#"><i class="fa-solid fa-chevron-left"></i></a>
                <a class="next" href="#"><i class="fa-solid fa-chevron-right"></i></a>
            </div>
            <div class="card-info">
                <span class="category">ŞƏHƏRİ KƏŞFİ</span>
                <h2>London</h2>
                <p>Gözəl çimərliklər və mavi okean mənzərələri.</p>
                <a href="{{route('tourdetail', 3)}}">
                    <button class="explore-btn">Explore Now <i class="fa-solid fa-chevron-right"></i></button>
                </a>
            </div>
        </div>

    </div>

    <div class="video">
        <div class="video-img" style="background-image: url('{{asset('/images/card-image/ballon-image7.jpg')}}')">
            <h1>Hüdudları Aş — Əyləncəyə Hazır Ol</h1>
            <p>Dünyanın ən gözəl guşələrini kəşfet — hər addımda yeni bir macəra sənin üçün gözləyir</p>
            <a href="" class="play" onclick="openVideo(event)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                    <path d="M64 320C64 178.6 178.6 64 320 64C461.4 64 576 178.6 576 320C576 461.4 461.4 576 320 576C178.6 576 64 461.4 64 320zM252.3 211.1C244.7 215.3 240 223.4 240 232L240 408C240 416.7 244.7 424.7 252.3 428.9C259.9 433.1 269.1 433 276.6 428.4L420.6 340.4C427.7 336 432.1 328.3 432.1 319.9C432.1 311.5 427.7 303.8 420.6 299.4L276.6 211.4C269.2 206.9 259.9 206.7 252.3 210.9z"/>
                </svg>
            </a>
        </div>
    </div>

    <div id="videoModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:9999; align-items:center; justify-content:center;">
        <div style="position:relative; width:80%; max-width:900px;">
            <iframe id="videoFrame" width="100%" height="500" src="" allowfullscreen></iframe>
            <button onclick="closeVideo()" style="position:absolute; top:-40px; right:0; background:none; border:none; color:white; font-size:30px; cursor:pointer;">✕</button>
        </div>
    </div>

</section>
