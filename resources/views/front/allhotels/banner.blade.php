<section>
    <div class="allhotles" style="background-image: url({{asset('images/hotels-image/hotelsbanner-image1.jpg')}})">
        <div class="hotel-search">
            <div class="hotel-search-item">
                <label>Şəhər və Otel Adı:</label>
                <select>
                    <option value="">Təyinat yerini və ya otel adını daxil edin</option>
                </select>
            </div>
            <div class="hotel-search-item">
                <label>Giriş qeydiyyatı:</label>
                <input type="date" placeholder="Mm/Dd/Yy">
            </div>
            <div class="hotel-search-item">
                <label>Çıxış qeydiyyatı:</label>
                <input type="date" placeholder="Mm/Dd/Yy">
            </div>
            <div class="hotel-search-item">
                <label>Böyük:</label>
                <select>
                    <option>Tək nəfərlik otaq</option>
                    <option>İki nəfərlik otaq</option>
                    <option>Üç nəfərlik otaq</option>
                </select>
            </div>
            <button class="hotel-search-btn">Axtarış</button>
        </div>
    </div>

    <div class="hotel-hero">


        <div class="hotel-card">
            <div class="allhotels-card">
                <div class="hotel-slider">
                    <div class="hotel-slide active" style="background-image: url({{asset('/images/hotels-image/hotel-image1.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image2.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image3.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image4.jpg')}})"></div>
                    <div class="hotel-price-badge">
                        <span class="price-amount">₼365</span>
                        <span class="price-label">Bir nəfər üçün qiymət</span>
                    </div>
                    <a class="prev"><i class="fa-solid fa-chevron-left"></i></a>
                    <a class="next"><i class="fa-solid fa-chevron-right"></i></a>
                </div>
                <div class="hotel-info">
                    <div class="hotel-info-header">
                        <div class="hotel-title-stars">
                            <h2>Royal Garden Hotel</h2>
                            <span class="icon-color">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </span>
                        </div>
                        <div class="hotel-rating-box">
                            <span class="rating-label">Çox yaxşı</span>
                            <span class="rating-score">9</span>
                            <div class="rating-reviews"><i class="fa-regular fa-comment"></i> 40</div>
                        </div>
                    </div>
                    <p><i class="fa-solid fa-map-location"></i> Mərkəzdən 0.2 km məsafədə</p>
                    <p><i class="fa-solid fa-bed"></i> Yalnız Otaq</p>
                    <h4><i class="fa-solid fa-bed"></i> Classic Double (King Bed)</h4>
                    <a href="{{route('hoteldetails')}}">
                        <button class="hotel-btn">Otaqlara Baxın</button>
                    </a>
                </div>
            </div>
        </div>


        <div class="hotel-card">
            <div class="allhotels-card">
                <div class="hotel-slider">
                    <div class="hotel-slide active" style="background-image: url({{asset('/images/hotels-image/hotel-image1.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image2.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image3.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image4.jpg')}})"></div>
                    <div class="hotel-price-badge">
                        <span class="price-amount">₼365</span>
                        <span class="price-label">Bir nəfər üçün qiymət</span>
                    </div>
                    <a class="prev"><i class="fa-solid fa-chevron-left"></i></a>
                    <a class="next"><i class="fa-solid fa-chevron-right"></i></a>
                </div>
                <div class="hotel-info">
                    <div class="hotel-info-header">
                        <div class="hotel-title-stars">
                            <h2>Royal Garden Hotel</h2>
                            <span class="icon-color">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </span>
                        </div>
                        <div class="hotel-rating-box">
                            <span class="rating-label">Çox yaxşı</span>
                            <span class="rating-score">9</span>
                            <div class="rating-reviews"><i class="fa-regular fa-comment"></i> 40</div>
                        </div>
                    </div>
                    <p><i class="fa-solid fa-map-location"></i> Mərkəzdən 0.2 km məsafədə</p>
                    <p><i class="fa-solid fa-bed"></i> Yalnız Otaq</p>
                    <h4><i class="fa-solid fa-bed"></i> Classic Double (King Bed)</h4>
                    <a href="">
                        <button class="hotel-btn">Otaqlara Baxın</button>
                    </a>
                </div>
            </div>
        </div>


        <div class="hotel-card">
            <div class="allhotels-card">
                <div class="hotel-slider">
                    <div class="hotel-slide active" style="background-image: url({{asset('/images/hotels-image/hotel-image1.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image2.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image3.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image4.jpg')}})"></div>
                    <div class="hotel-price-badge">
                        <span class="price-amount">₼365</span>
                        <span class="price-label">Bir nəfər üçün qiymət</span>
                    </div>
                    <a class="prev"><i class="fa-solid fa-chevron-left"></i></a>
                    <a class="next"><i class="fa-solid fa-chevron-right"></i></a>
                </div>
                <div class="hotel-info">
                    <div class="hotel-info-header">
                        <div class="hotel-title-stars">
                            <h2>Royal Garden Hotel</h2>
                            <span class="icon-color">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </span>
                        </div>
                        <div class="hotel-rating-box">
                            <span class="rating-label">Çox yaxşı</span>
                            <span class="rating-score">9</span>
                            <div class="rating-reviews"><i class="fa-regular fa-comment"></i> 40</div>
                        </div>
                    </div>
                    <p><i class="fa-solid fa-map-location"></i> Mərkəzdən 0.2 km məsafədə</p>
                    <p><i class="fa-solid fa-bed"></i> Yalnız Otaq</p>
                    <h4><i class="fa-solid fa-bed"></i> Classic Double (King Bed)</h4>
                    <a href="">
                        <button class="hotel-btn">Otaqlara Baxın</button>
                    </a>
                </div>
            </div>
        </div>


        <div class="hotel-card">
            <div class="allhotels-card">
                <div class="hotel-slider">
                    <div class="hotel-slide active" style="background-image: url({{asset('/images/hotels-image/hotel-image1.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image2.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image3.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image4.jpg')}})"></div>
                    <div class="hotel-price-badge">
                        <span class="price-amount">₼365</span>
                        <span class="price-label">Bir nəfər üçün qiymət</span>
                    </div>
                    <a class="prev"><i class="fa-solid fa-chevron-left"></i></a>
                    <a class="next"><i class="fa-solid fa-chevron-right"></i></a>
                </div>
                <div class="hotel-info">
                    <div class="hotel-info-header">
                        <div class="hotel-title-stars">
                            <h2>Royal Garden Hotel</h2>
                            <span class="icon-color">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </span>
                        </div>
                        <div class="hotel-rating-box">
                            <span class="rating-label">Çox yaxşı</span>
                            <span class="rating-score">9</span>
                            <div class="rating-reviews"><i class="fa-regular fa-comment"></i> 40</div>
                        </div>
                    </div>
                    <p><i class="fa-solid fa-map-location"></i> Mərkəzdən 0.2 km məsafədə</p>
                    <p><i class="fa-solid fa-bed"></i> Yalnız Otaq</p>
                    <h4><i class="fa-solid fa-bed"></i> Classic Double (King Bed)</h4>
                    <a href="">
                        <button class="hotel-btn">Otaqlara Baxın</button>
                    </a>
                </div>
            </div>
        </div>


        <div class="hotel-card">
            <div class="allhotels-card">
                <div class="hotel-slider">
                    <div class="hotel-slide active" style="background-image: url({{asset('/images/hotels-image/hotel-image1.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image2.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image3.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image4.jpg')}})"></div>
                    <div class="hotel-price-badge">
                        <span class="price-amount">₼365</span>
                        <span class="price-label">Bir nəfər üçün qiymət</span>
                    </div>
                    <a class="prev"><i class="fa-solid fa-chevron-left"></i></a>
                    <a class="next"><i class="fa-solid fa-chevron-right"></i></a>
                </div>
                <div class="hotel-info">
                    <div class="hotel-info-header">
                        <div class="hotel-title-stars">
                            <h2>Royal Garden Hotel</h2>
                            <span class="icon-color">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </span>
                        </div>
                        <div class="hotel-rating-box">
                            <span class="rating-label">Çox yaxşı</span>
                            <span class="rating-score">9</span>
                            <div class="rating-reviews"><i class="fa-regular fa-comment"></i> 40</div>
                        </div>
                    </div>
                    <p><i class="fa-solid fa-map-location"></i> Mərkəzdən 0.2 km məsafədə</p>
                    <p><i class="fa-solid fa-bed"></i> Yalnız Otaq</p>
                    <h4><i class="fa-solid fa-bed"></i> Classic Double (King Bed)</h4>
                    <a href="">
                        <button class="hotel-btn">Otaqlara Baxın</button>
                    </a>
                </div>
            </div>
        </div>


        <div class="hotel-card">
            <div class="allhotels-card">
                <div class="hotel-slider">
                    <div class="hotel-slide active" style="background-image: url({{asset('/images/hotels-image/hotel-image1.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image2.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image3.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image4.jpg')}})"></div>
                    <div class="hotel-price-badge">
                        <span class="price-amount">₼365</span>
                        <span class="price-label">Bir nəfər üçün qiymət</span>
                    </div>
                    <a class="prev"><i class="fa-solid fa-chevron-left"></i></a>
                    <a class="next"><i class="fa-solid fa-chevron-right"></i></a>
                </div>
                <div class="hotel-info">
                    <div class="hotel-info-header">
                        <div class="hotel-title-stars">
                            <h2>Royal Garden Hotel</h2>
                            <span class="icon-color">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </span>
                        </div>
                        <div class="hotel-rating-box">
                            <span class="rating-label">Çox yaxşı</span>
                            <span class="rating-score">9</span>
                            <div class="rating-reviews"><i class="fa-regular fa-comment"></i> 40</div>
                        </div>
                    </div>
                    <p><i class="fa-solid fa-map-location"></i> Mərkəzdən 0.2 km məsafədə</p>
                    <p><i class="fa-solid fa-bed"></i> Yalnız Otaq</p>
                    <h4><i class="fa-solid fa-bed"></i> Classic Double (King Bed)</h4>
                    <a href="">
                        <button class="hotel-btn">Otaqlara Baxın</button>
                    </a>
                </div>
            </div>
        </div>

        <div class="hotel-card">
            <div class="allhotels-card">
                <div class="hotel-slider">
                    <div class="hotel-slide active" style="background-image: url({{asset('/images/hotels-image/hotel-image1.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image2.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image3.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image4.jpg')}})"></div>
                    <div class="hotel-price-badge">
                        <span class="price-amount">₼365</span>
                        <span class="price-label">Bir nəfər üçün qiymət</span>
                    </div>
                    <a class="prev"><i class="fa-solid fa-chevron-left"></i></a>
                    <a class="next"><i class="fa-solid fa-chevron-right"></i></a>
                </div>
                <div class="hotel-info">
                    <div class="hotel-info-header">
                        <div class="hotel-title-stars">
                            <h2>Royal Garden Hotel</h2>
                            <span class="icon-color">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </span>
                        </div>
                        <div class="hotel-rating-box">
                            <span class="rating-label">Çox yaxşı</span>
                            <span class="rating-score">9</span>
                            <div class="rating-reviews"><i class="fa-regular fa-comment"></i> 40</div>
                        </div>
                    </div>
                    <p><i class="fa-solid fa-map-location"></i> Mərkəzdən 0.2 km məsafədə</p>
                    <p><i class="fa-solid fa-bed"></i> Yalnız Otaq</p>
                    <h4><i class="fa-solid fa-bed"></i> Classic Double (King Bed)</h4>
                    <a href="">
                        <button class="hotel-btn">Otaqlara Baxın</button>
                    </a>
                </div>
            </div>
        </div>

        <div class="hotel-card">
            <div class="allhotels-card">
                <div class="hotel-slider">
                    <div class="hotel-slide active" style="background-image: url({{asset('/images/hotels-image/hotel-image1.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image2.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image3.jpg')}})"></div>
                    <div class="hotel-slide" style="background-image: url({{asset('/images/hotels-image/hotel-image4.jpg')}})"></div>
                    <div class="hotel-price-badge">
                        <span class="price-amount">₼365</span>
                        <span class="price-label">Bir nəfər üçün qiymət</span>
                    </div>
                    <a class="prev"><i class="fa-solid fa-chevron-left"></i></a>
                    <a class="next"><i class="fa-solid fa-chevron-right"></i></a>
                </div>
                <div class="hotel-info">
                    <div class="hotel-info-header">
                        <div class="hotel-title-stars">
                            <h2>Royal Garden Hotel</h2>
                            <span class="icon-color">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </span>
                        </div>
                        <div class="hotel-rating-box">
                            <span class="rating-label">Çox yaxşı</span>
                            <span class="rating-score">9</span>
                            <div class="rating-reviews"><i class="fa-regular fa-comment"></i> 40</div>
                        </div>
                    </div>
                    <p><i class="fa-solid fa-map-location"></i> Mərkəzdən 0.2 km məsafədə</p>
                    <p><i class="fa-solid fa-bed"></i> Yalnız Otaq</p>
                    <h4><i class="fa-solid fa-bed"></i> Classic Double (King Bed)</h4>
                    <a href="">
                        <button class="hotel-btn">Otaqlara Baxın</button>
                    </a>
                </div>
            </div>
        </div>

    </div>

    <div class="hotel-pagination">
        <a href="#">&laquo;</a>
        <a href="#">1</a>
        <a href="#">2</a>
        <a href="#">3</a>
        <a href="#">4</a>
        <a href="#">5</a>
        <a href="#">&raquo;</a>
    </div>

</section>
