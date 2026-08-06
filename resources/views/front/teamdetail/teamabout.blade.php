<section>
    <div class="teamdetail-section">

        <div class="teamdetail-hero">
            <div class="teamdetail-photo-wrap">
                <div class="teamdetail-photo">
                    <img src="{{asset('storage/'.$guide->image)}}" alt="{{$guide->name}}">
                </div>
                <span class="teamdetail-badge">{{$guide->role}}</span>
            </div>

            <div class="teamdetail-hero-text">
                <span class="teamdetail-label">Aether Travel Komandası</span>
                <h1 class="teamdetail-name">{{$guide->name}} <em>{{$guide->surname}}</em></h1>
                <p class="teamdetail-role">{{$guide->position}}</p>
                <p class="teamdetail-bio">{{$guide->description}}</p>
                <div class="teamdetail-socials">
                    <a href="{{$guide->instagram}}"onclick="event.stopPropagation()"><i class="fa-brands fa-instagram"></i></a>
                    <a href="{{$guide->twitter}}" onclick="event.stopPropagation()"><i class="fa-brands fa-twitter"></i></a>
                    <a href="{{$guide->linkedin}}" onclick="event.stopPropagation()"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="{{$guide->facebook}}" onclick="event.stopPropagation()"><i class="fa-brands fa-facebook"></i></a>
                </div>
            </div>
        </div>

        <div class="teamdetail-stats">
            <div class="teamdetail-stat">
                <span class="stat-num">{{$guide->experience_years}}+</span>
                <span class="stat-lbl">İl Təcrübə</span>
            </div>
            <div class="teamdetail-stat">
                <span class="stat-num">{{$guide->countries_count}}+</span>
                <span class="stat-lbl">Ölkə</span>
            </div>
            <div class="teamdetail-stat">
                <span class="stat-num">{{$guide->happy_tourists}}+</span>
                <span class="stat-lbl">Xoşbəxt Turist</span>
            </div>
            <div class="teamdetail-stat">
                <span class="stat-num">{{$guide->rating}}</span>
                <span class="stat-lbl">Reytinq</span>
            </div>
        </div>

        <div class="teamdetail-body">

            <div class="teamdetail-main">

                <div class="teamdetail-block">
                    <h2 class="teamdetail-sec-title">Ekspertlik Sahələri</h2>

                    <div class="skill-item">
                        <div class="skill-header">
                            <span>Tarixi Turlar</span>
                            <span>95%</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-fill" style="width: 95%"></div>
                        </div>
                    </div>

                    <div class="skill-item">
                        <div class="skill-header">
                            <span>Ekzotik Səyahətlər</span>
                            <span>88%</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-fill" style="width: 88%"></div>
                        </div>
                    </div>

                    <div class="skill-item">
                        <div class="skill-header">
                            <span>Dağ Turları</span>
                            <span>80%</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-fill" style="width: 80%"></div>
                        </div>
                    </div>

                    <div class="skill-item">
                        <div class="skill-header">
                            <span>Çimərlik İstirahəti</span>
                            <span>92%</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-fill" style="width: 92%"></div>
                        </div>
                    </div>
                </div>

                <div class="teamdetail-block">
                    <h2 class="teamdetail-sec-title">Keçirdiyi Turlar</h2>

                    <div class="tour-card">
                        <img src="" alt="İstanbul" class="tour-img">
                        <div class="tour-info">
                            <h4>İstanbul Tarixi Turu</h4>
                            <p>7 gün · 2 nəfər minimum</p>
                        </div>
                        <span class="tour-tag">Populyar</span>
                    </div>

                    <div class="tour-card">
                        <img src="" alt="Maldiv" class="tour-img">
                        <div class="tour-info">
                            <h4>Maldiv Adaları</h4>
                            <p>5 gün · Lüks paket</p>
                        </div>
                        <span class="tour-tag">Lüks</span>
                    </div>

                    <div class="tour-card">
                        <img src="" alt="İtaliya" class="tour-img">
                        <div class="tour-info">
                            <h4>İtaliya Kültür Turu</h4>
                            <p>10 gün · Qrup turu</p>
                        </div>
                        <span class="tour-tag">Qrup</span>
                    </div>
                </div>

                <div class="teamdetail-block">
                    <h2 class="teamdetail-sec-title">Müştəri Rəyləri</h2>

                    <div class="review-card">
                        <p class="review-text">"{{$guide->name}} ilə İstanbul turu inanılmaz idi. Hər detalı mükəmməl şəkildə təşkil etdi, biz sadəcə zövq aldıq."</p>
                        <div class="review-author">
                            <span class="review-stars">★★★★★</span>
                            <strong>Aynur Məmmədova</strong> · Bakı, Azərbaycan
                        </div>
                    </div>

                    <div class="review-card">
                        <p class="review-text">"Peşəkar, mehriban və bilgili bələdçi. Maldiv səyahətimizi heç unutmayacağıq!"</p>
                        <div class="review-author">
                            <span class="review-stars">★★★★★</span>
                            <strong>Kamran Həsənov</strong> · Gəncə, Azərbaycan
                        </div>
                    </div>
                </div>

            </div>

            <aside class="teamdetail-sidebar">

                <div class="sidebar-card">
                    <h3>Şəxsi Məlumat</h3>
                    <hr>
                    <div class="info-row">
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <span class="info-lbl">Yer</span>
                            <span class="info-val">{{$guide->address}}</span>
                        </div>
                    </div>
                    <hr>
                    <div class="info-row">
                        <i class="fa-solid fa-briefcase"></i>
                        <div>
                            <span class="info-lbl">Vəzifə</span>
                            <span class="info-val">{{$guide->position}}</span>
                        </div>
                    </div>
                    <hr>
                    <div class="info-row">
                        <i class="fa-solid fa-globe"></i>
                        <div>
                            <span class="info-lbl">Dillər</span>
                            <div class="lang-tags">
                                <span class="lang-tag">Azərbaycan</span>
                                <span class="lang-tag">English</span>
                                <span class="lang-tag">Türk</span>
                                <span class="lang-tag">Rus</span>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="info-row">
                        <i class="fa-solid fa-envelope"></i>
                        <div>
                            <span class="info-lbl">Email</span>
                            <span class="info-val">{{$guide->email}}</span>
                        </div>
                    </div>
                </div>

                <div class="sidebar-cta">
                    <h3>Bu Bələdçi ilə Səyahət Et</h3>
                    <p>{{$guide->name}} ilə birlikdə unudulmaz bir səyahət planla.</p>
                    <a href="{{route('contact')}}">
                        <button class="cta-btn">Əlaqə Saxla <i class="fa-solid fa-angle-right"></i></button>
                    </a>
                </div>

            </aside>

        </div>

    </div>
</section>
