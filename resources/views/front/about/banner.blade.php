<section>
    <div class="about-hero">
        <h1><em>Aether Travel Haqqında</em></h1>
        <h3>Səyahətin Daha Gözəl Yolu</h3>

    </div>
    <div class="aboutus">

        <div class="about-text-content">
            <div class="about-text">
                <p class="about"><em>Haqqımızda</em></p>
                <h1>Tətilləriniz Üçün <em>Peşəkar Planlaşdırıcılar</em></h1>

                <p class="about-desc">
                    Aether Travel olaraq, hər səyahəti diqtəliliklə planlaşdırırıq.
                    Rahatlıq, çeviklik və üstün xidmət bizim əsas prinsiplərimizdir.
                </p>

                <p class="about-call">
                    Mütəxəssislərimizlə əlaqə saxlayın:
                    <i class="fa-solid fa-phone"></i><a href="">+994 12 555 45 67</a>
                </p>
                <a><i class="fa-solid fa-check"></i> Bütün yerlər və fəaliyyətlər diqqətlə seçilir</a>
                <br>
                <a><i class="fa-solid fa-check"></i> Mükafat qazanmış agentlik</a>
                <br>
                <a><i class="fa-solid fa-check"></i> 80,000+ müştərinin etibarı</a>
                <br>
               <a href="{{route('contact')}}"> <button>Daha Ətraflı</button></a>

            </div>

            <div class="all-about-image">
                <img class="img-1" src="{{asset('/images/about-image/about-image.jpg')}}" alt="">
                <img class="img-2" src="{{asset('/images/about-image/about-image2.jpg')}}" alt="">
                <img class="img-3" src="{{asset('/images/about-image/about-image3.jpg')}}">
                <img class="img-4" src="{{asset('/images/about-image/about-image4.jpg')}}">
            </div>
        </div>
    </div>


    <div class="about-service">

        <div class="about-serviceimg">
            <img src="{{asset('/images/about-image/about-image6.jpg')}}" alt="">
        </div>

        <div>
            <h1>Mükəmməl Tətil Sizi Gözləyir</h1>
            <p>Biz səyahətçilər üçün ən yaxşı təcrübələri bir araya gətiririk.
                Rahat otellər, maraqlı turlar və büdcənizə uyğun paketlər ilə istədiyiniz hər yerə apara bilərik.

                İstər çimərlik istirahəti, istər dağ macərası,
                istərsə də tarixi bir şəhər turu olsun – sizin üçün ən uyğun variantı təklif edirik.
                Hər səyahət unudulmaz xatirələr deməkdir və biz bu xatirələrin ən gözəl olması üçün çalışırıq.
            </p>
        </div>
    </div>

    <div class="allservices-right">

        <div>
            <h1>Xidmətimiz Haqqında</h1>
            <p>Biz səyahəti sadəcə A nöqtəsindən B nöqtəsinə getmək kimi görmürük.
                Səyahət yeni mədəniyyətlər kəşf etmək, unudulmaz xatirələr
                yaratmaq və həyatın ən gözəl anlarını yaşamaqdır.
            </p>
            <span>Fərdi yanaşma – Hər müştərimiz üçün xüsusi marşrut hazırlayırıq</span>

            <span><i class="fa-solid fa-check" style="font-size: 20px ;color:#b89021"> </i> 24/7 dəstək – Səyahətiniz boyunca hər an yanınızdayıq</span>

            <span><i class="fa-solid fa-check" style="font-size: 20px ;color:#b89021"></i>Ən yaxşı qiymətlər – Büdcənizə uyğun ən keyfiyyətli xidmət</span>

            <span><i class="fa-solid fa-check" style="font-size: 20px ;color:#b89021"></i>Təhlükəsizlik – Tam sığorta və etibarlı partnyorlar</span>

        </div>
        <div class="about-serviceimg">
            <img src="{{asset('/images/about-image/about-image7.jpg')}}" alt="">
        </div>

    </div>

    <div class="allabout-guide">
        <h1><em>Əla Bələdçilərimizlə Tanış Olun</em></h1>
        <div class="about-guide">

            @foreach($guides as $guid)
                <div class="tour-guideimg" style="cursor: pointer;" onclick="window.location='{{route('teamdetail', $guid->id)}}'">
                    <div class="guide-img">
                        <img src="{{asset('storage/'.$guid->image)}}">
                    </div>
                    <h3>{{$guid->name}} {{$guid->surname}}</h3>
                    <p>{{$guid->role}}</p>
                    <div>
                        <a href="{{$guid->instagram}}" onclick="event.stopPropagation()"><i class="fa-brands fa-instagram"></i></a>
                        <a href="{{$guid->twitter}}" onclick="event.stopPropagation()"><i class="fa-brands fa-twitter"></i></a>
                        <a href="{{$guid->linkedin}}" onclick="event.stopPropagation()"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="{{$guid->facebook}}" onclick="event.stopPropagation()"><i class="fa-brands fa-facebook-f"></i></a>
                    </div>
                </div>
            @endforeach




        </div>


    </div>

</section>
