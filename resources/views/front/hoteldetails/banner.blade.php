<section>

    <div class="hotel-wrapper">

        <div class="hotel-details">

            <b> <a href="">London</a></b>

        </div>
        <div class="hoteldetail-card">
            <div class="details-header"><h1>
                    Royal Garden Hotel

                </h1>
            </div>

            <div class="hotealdetails-icon">

                <i class="fa-solid fa-star c-hotel-status__star "></i>
                <i class="fa-solid fa-star c-hotel-status__star "></i>
                <i class="fa-solid fa-star c-hotel-status__star "></i>
                <i class="fa-solid fa-star c-hotel-status__star "></i>
                <i class="fa-solid fa-star c-hotel-status__star "></i>

            </div>

        </div>

        <div class="hotel-details-address">
            <a href="#">
                <i class="fa-solid fa-location-dot"></i>
                2-24 Kensington High Street, London W8 4PT
                <b>, 0,2 km Mərkəz</b>
            </a>
        </div>


        <div class="hoteldetails-map">
            <h2>hello</h2>
        </div>

        <div class="details-header-info">
            <div class="details-hotel-comment">
                <span>8.9</span>
            </div>
            <div>
                <span class="rating-details-label">Çox yaxşı</span>
                <div class="rating-details-reviews"><i class="fa-regular fa-comment"></i> 11023
                    <a href="">Xallara baxin</a>
            </div>

            </div>
        </div>
        <div class="hotel-details-search">
            <div class="hotel-details-lable">
                <label>Giriş </label>
                <input type="date" placeholder="Mm/Dd/Yy">
            </div>
            <div class="hotel-details-lable">
                <label>Çıxış </label>
                <input type="date" placeholder="Mm/Dd/Yy">
            </div>
            <div class="hotel-details-lable">
                <label>Qonaqları seçin:</label>
                <div class="guests-dropdown">
                    <div class="guests-selector" onclick="toggleGuestsPanel()">
                        <i class="fa-solid fa-bed"></i>
                        <span id="guests-summary">1 Otaq, 2 Böyük</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>

                    <div class="guests-panel" id="guests-panel">
                        <div class="room-section">
                            <p><i class="fa-solid fa-bed"></i> <b>Otaq 1</b></p>

                            <div class="counter-row">
                                <div>
                                    <span>Böyük</span>
                                    <small>18+ yaş</small>
                                </div>
                                <div class="counter">
                                    <button onclick="change('adults', -1)">−</button>
                                    <span id="adults">2</span>
                                    <button onclick="change('adults', 1)">+</button>
                                </div>
                            </div>

                            <div class="counter-row">
                                <div>
                                    <span>Uşaq</span>
                                    <small>0 - 17 yaş</small>
                                </div>
                                <div class="counter">
                                    <button onclick="change('children', -1)">−</button>
                                    <span id="children">0</span>
                                    <button onclick="change('children', 1)">+</button>
                                </div>
                            </div>
                        </div>

                        <p class="add-room">+ Otaq əlavə edin</p>
                        <button class="accept-btn" onclick="toggleGuestsPanel()">Qəbul edin</button>
                    </div>
                </div>
            </div>
            <div class="hotel-details-lable">
                <label>Vətəndaşlıq</label>
                <select class="citizenship-select">
                    <option value="az" selected>Azərbaycan</option>
                    <option value="al">Albaniya</option>
                    <option value="de">Almaniya</option>
                    <option value="us">Amerika Birləşmiş Ştatları</option>
                    <option value="tr">Türkiyə</option>
                    <option value="ru">Rusiya</option>
                    <option value="gb">Böyük Britaniya</option>
                    <option value="fr">Beliçka</option>
                    <option value="fr">Baham adaları</option>
                    <option value="fr">Braziliya</option>
                    <option value="fr">Norveç</option>


                </select>
            </div>
            <div class="hotel-details-btn"><button><a href="">Davam edin</a></button></div>
        </div>

    </div>



    </div>
</section>
