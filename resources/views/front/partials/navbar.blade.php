
    <nav>
        <div class="navbar-inner">

            <div class="logo-box">
                <i class="fa-regular fa-compass"></i>
                <div class="logo-text">
                    <div class="logo-top">
                        <span class="logo-aether">Aether</span>
                        <span class="logo-travel">Travel</span>
                    </div>
                    <p class="logo-slogan">EXPLORE THE WORLD</p>
                </div>
            </div>


            <div class="all-header">
                <div class="nav-links">
                    <a href="{{route("home")}}">Ana Səhifə</a>
                    <a href="{{route("about")}}">Haqqımızda</a>
                    <div class="dropdown">
                        <a href="{{route("destinations")}}">Təyinat Yerləri <i class="fa-solid fa-angle-down"></i></a>
                        <div class="dropdown-content">
                            <a href="{{route("localtours")}}">Yerli Turlar</a>
                            <a href="{{route('internationaltours')}}">Xarici Turlar</a>
                        </div>
                    </div>
                   <div class="dropdown">
                       <a href="{{route("packages")}}">Paketlər<i class="fa-solid fa-angle-down"></i></a>
                       <div class="dropdown-content">
                           <a href="{{route("allhotels")}}">Bütün Otellər</a>
{{--                           <a href="">Xarici Otellər</a>--}}
{{--                           <a href="">Macəra Turları</a>--}}
{{--                           <a href="">Lüks Turlar</a>--}}
{{--                           <a href="">Büdcəli Turlar</a>--}}

                       </div>

                   </div>
                    <div class="dropdown">
                        <a href="">Səhifələr<i class="fa-solid fa-angle-down"></i></a>
                        <div class="dropdown-content">
                            <a href="{{route("team")}}"> Komandamız</a>
{{--                            <a href="">Qalereya</a>--}}
                            <a href="{{route("faq")}}">FAQ</a>
{{--                            <a href="">Rezervasiya</a>--}}

                        </div>

                    </div>


                    <a href="{{route("contact")}}">Əlaqə</a>

                </div>

                <div class="nav-actions">
                    <div class="search-box">
                        <input type="text" placeholder="Search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <a href=""><i class="fa-solid fa-user"></i></a>
                </div>

                <div class="lang-dropdown">
                    <a href="">AZ<i class="fa-solid fa-angle-down"></i></a>
                    <div class="lang-content">
                        <a href=""> EN</a>
                        <a href="">RU</a>
                        <a href="">TR</a>
                        <a href="">ES</a>

                    </div>

                </div>

            </div>

        </div>
    </nav>

