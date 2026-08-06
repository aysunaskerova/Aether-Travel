<section>
    <div class="hotel-detail-video">
        <div class="hotel-video-hero">
            <div class="hotel-video"
                 style="background-image:url({{asset('/images/hoteldetail-image/hotel-image2.webp')}})">
                <a href="" class="hotelplay" onclick="openHotelVideo(event)">
                    <i class="fa-solid fa-play"></i>
                </a>
            </div>


            <div id="hotelModal"
                 style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(0,0,0,0.8); z-index:99999;
            align-items:center; justify-content:center;">

                <div style="position:relative; width:80%; max-width:900px;">


                    <button onclick="closeHotelVideo()"
                            style="position:absolute; top:-45px; right:0;
                       background:none; border:none; color:white;
                       font-size:35px; cursor:pointer; z-index:100000;">
                        ✕
                    </button>

                    <iframe id="hotelFrame" width="100%" height="500"
                            src="" allowfullscreen
                            style="display:block; border:none;">
                    </iframe>
                </div>
            </div>

            <div class="hotel-details-text">
                <h2>Otel haqqında</h2>
                <p id="hotelText" class="hotel-text-short">
                    Near Kensington High Street. Make yourself at home in one of the 394 air-conditioned rooms featuring
                    refrigerators and Smart televisions. Your bed comes with down comforters and premium bedding.
                    Complimentary wired and wireless internet access keeps you connected, and cable programming provides
                    entertainment. Bathrooms feature shower/tub combinations with rainfall showerheads and designer
                    toiletries.

                    Pamper yourself with a visit to the spa, which offers massages, body treatments, and facials.
                    Additional features at this hotel include complimentary wireless internet access, concierge
                    services, and babysitting (surcharge).
                    Grab a bite to eat at one of the hotel's 2 restaurants, or stay in and take advantage of the 24-hour
                    room service. Snacks are also available at the coffee shop/cafe. Need to unwind? Take a break with a
                    tasty beverage at one of the 3 bars/lounges. English breakfasts are served on weekdays from 6:30 AM
                    to 10:30 AM and on weekends from 7:00 AM to 10:30 AM for a fee.

                    Featured amenities include complimentary wired internet access, a 24-hour business center, and
                    limo/town car service. A roundtrip airport shuttle is provided for a surcharge (available 24 hours),
                    and self parking (subject to charges) is available onsite.
                </p>
                <a href="#" id="readMoreBtn" onclick="toggleText(event)">Ətraflı oxu</a>
            </div>
        </div>
    </div>
</section>
