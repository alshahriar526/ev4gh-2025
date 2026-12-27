<div class="swiper-container main-slider">
    <div class="swiper-wrapper">


        <div class="swiper-slide call-for-application-slider">
            <div class="slider-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-12">
                            <div class="content">
                               

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Background -->
            <div class="background d-none d-lg-block"
                style="background-image: url('{{ asset('assets/images/index/slider/new-year-2.jpg') }}');">
            </div>

            <!-- Mobile Image -->
            <div class="mobile-image-wrapper d-block d-lg-none">
                <img src="{{ asset('assets/images/index/slider/new-year-2.jpg') }}" alt="Follow-up Banner"
                    class="mobile-slider-img" />
            </div>
        </div>

        <div class="swiper-slide call-for-application-slider">
            <div class="slider-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-12">
                            <div class="content">
                                <h1 class="slider-heading" style="color:#fff !important">
                                    "𝗔 𝗴𝗲𝗻𝗲𝗿𝗮𝘁𝗶𝗼𝗻 𝘁𝗵𝗮𝘁 𝗴𝗿𝗼𝘄𝘀 𝘂𝗽 𝗯𝗲𝗶𝗻𝗴 𝗵𝗲𝗮𝗿𝗱 𝘄𝗶𝗹𝗹
                                    𝗯𝘂𝗶𝗹𝗱 𝗮 𝗵𝗲𝗮𝗹𝘁𝗵 𝘀𝘆𝘀𝘁𝗲𝗺 𝘁𝗵𝗮𝘁 𝗹𝗶𝘀𝘁𝗲𝗻𝘀. 𝗟𝗲𝘁 𝘂𝘀 𝗶𝗻."
                                </h1>

                                <a target="_blank"
                                    href="https://web.facebook.com/EV4GH/posts/pfbid02GdMXUZb3CCsQ1UESJ8vD1fAGE19ZFw9sqzNftHzPy9MV7hvZDuWY4b2BE3rYTZRLl"
                                    style="background-color: #0a0477;" class="ev26-donors-btn">Read more<span
                                        aria-hidden="true">&rarr;</span></a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Background -->
            <div class="background d-none d-lg-block"
                style="background-image: url('{{ asset('assets/images/index/slider/blog.jpeg') }}');">
            </div>

            <!-- Mobile Image -->
            <div class="mobile-image-wrapper d-block d-lg-none">
                <img src="{{ asset('assets/images/index/slider/SLIDER.JPG') }}" alt="Follow-up Banner"
                    class="mobile-slider-img" />
            </div>
        </div>



        <div class="swiper-slide call-for-application-slider ev26-slide ev26-dslide">

            @php
                $donors = [
                    [
                        'name' => 'Belgian Directorate-General for Development Co-operation (DGD)',
                        'logo' => 'DGD_CBD_logo_EN_RGB.jpg',
                    ],

                    ['name' => 'Institute of Tropical Medicine Antwerp', 'logo' => 'ITM-logo_col_rgb.jpg'],

                    [
                        'name' => 'BRAC James P Grant School of Public Health, BRAC University',
                        'logo' => 'BRACJPGSPH_New-logo.png',
                    ],

                    ['name' => 'Institute of Public Health, Bengaluru', 'logo' => 'IPH-logo-100px.png'],
                    ['name' => 'Liverpool School of Tropical Medicine (LSTM)', 'logo' => 'LSTM Logo.png'],
                    ['name' => 'Lvcthealth', 'logo' => 'LVCT_Health_Logo.webp'],
                    // ['name' => 'World Health Organization (WPRO)', 'logo' => 'WHO WPRO_Logo.jpeg'],
                    ['name' => 'Health Systems Global (HSG)', 'logo' => 'HSG Logo.png'],
                ];

                $thanks = [
                    'ধন্যবাদ', // Bangladesh (Bengali)
                    'धन्यवाद', // India (Hindi)
                    'Merci', // Benin (French)
                    'Medaase', // Ghana (Twi)
                    'Salamat', // Philippines (Filipino)
                    'ကျေးဇူးတင်ပါတယ်', // Myanmar (Burmese)
                    'Gracias', // Bolivia (Spanish)
                    'Danke', // Germany (German)
                    'شكراً', // Egypt (Arabic)
                    'Thank you', // Liberia (English)
                    'Asante', // Kenya (Swahili)
                    'Ndatenda', // Zimbabwe (Shona)
                    'Muchas gracias', // Mexico (Spanish)
                    'Terima kasih', // Indonesia (Indonesian)
                    'Zikomo', // Zambia (Nyanja)
                ];

                // [top %, left %, size, tilt deg, opacity]
                $spots = [
                    [5, 3, 3.2, -8, 0.1],
                    [9, 68, 2.4, 6, 0.09],
                    [3, 38, 1.8, -3, 0.08],
                    [26, 86, 3.6, 10, 0.1],
                    [33, 1, 2.6, -12, 0.09],
                    [50, 90, 2.0, -6, 0.08],
                    [56, 5, 3.4, 7, 0.1],
                    [70, 78, 2.8, -9, 0.09],
                    [79, 20, 2.2, 5, 0.08],
                    [86, 52, 3.8, -4, 0.1],
                    [66, 42, 1.7, 12, 0.07],
                    [19, 22, 2.0, 9, 0.08],
                    [43, 58, 1.6, -10, 0.07],
                    [90, 88, 2.4, 6, 0.09],
                    [38, 76, 2.2, -7, 0.08],
                ];
            @endphp


            <div class="ev26-dbg" aria-hidden="true">

                @foreach ($spots as $k => $s)
                    <span class="ev26-dword ev26-dword--{{ $k % 3 }}"
                        style="top:{{ $s[0] }}%; left:{{ $s[1] }}%; --s:{{ $s[2] }}; --r:{{ $s[3] }}deg; --o:{{ $s[4] }}; --dur:{{ 9 + ($k % 5) * 2 }}s; --dl:-{{ $k * 1.3 }}s">{{ $thanks[$k % count($thanks)] }}</span>
                @endforeach
            </div>

            <div class="ev26-inner">

                <!-- Header (same as the Fellows slide) -->
                <div class="ev26-header">
                    <img src="assets/images/logo/EV4GH-NEW-Logo.png" alt="EV4GH 2026" class="ev26-logo">
                    <div>
                        <h1 class="ev26-title">Thank You to Our EV4GH 2026 <span class="ev26-dgrad">Supporters</span>
                        </h1>
                    </div>
                </div>

                <!-- Short note -->
                <div class="ev26-donors-note">
                    <p>We extend our sincere gratitude to all our donors and partners for their generous support of the
                        Emerging Voices for Global Health (EV4GH) 2026 Venture.</p>
                    <span class="ev26-donors-thanks">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                        Thank you for being part of the EV4GH 2026 journey!
                    </span>
                </div>

                <!-- Donor logos -->
                <div class="ev26-grid-wrap">
                    <div class="ev26-donors-grid">
                        @foreach ($donors as $i => $donor)
                            <div class="ev26-dcard" style="--i: {{ $i }}">
                                <div class="ev26-dlogo">
                                    <img src="{{ asset('assets/images/about/Logos-Donors/' . rawurlencode($donor['logo'])) }}"
                                        alt="{{ $donor['name'] }}" loading="lazy">
                                </div>
                                <span class="ev26-dname">{{ $donor['name'] }}</span>
                            </div>
                        @endforeach
                    </div>
                    <!-- Call to action -->
                    <div class="ev26-donors-cta">
                        {{-- TODO: replace with your real donors page route/URL --}}
                        <a href="{{ url('our-donors-2026') }}" class="ev26-donors-btn">Read full acknowledgement <span
                                aria-hidden="true">&rarr;</span></a>
                    </div>
                </div>



            </div>


        </div>



        <div class="swiper-slide call-for-application-slider">
            <div class="slider-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-12">
                            <div class="content">
                                <h1 class="slider-heading" style="color:#3b2c0b !important">
                                    EV4GH 2026 Distance Learning Phase Kicks Off!
                                </h1>

                                <p style="color:#3b2c0b !important">The EV4GH 2026 journey is underway! Selected
                                    Emerging Voices, Facilitators, and Secretariat members came together for a kick-off
                                    meeting to connect, get to know one another, and embark on a shared journey of
                                    learning and collaboration in global health </p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Background -->
            <div class="background d-none d-lg-block"
                style="background-image: url('{{ asset('assets/images/index/slider/SLIDER.JPG') }}');">
            </div>

            <!-- Mobile Image -->
            <div class="mobile-image-wrapper d-block d-lg-none">
                <img src="{{ asset('assets/images/index/slider/SLIDER.JPG') }}" alt="Follow-up Banner"
                    class="mobile-slider-img" />
            </div>
        </div>


        <div class="swiper-slide call-for-application-slider ev26-slide">
            <div class="ev26-inner">

                <!-- Header -->
                <div class="ev26-header">
                    <img src="assets/images/logo/EV4GH-NEW-Logo.png" alt="EV4GH 2026" class="ev26-logo">
                    <div>
                        {{-- <span class="ev26-eyebrow">Evidence for Global Health · 2026 Cohort</span> --}}
                        <h1 class="ev26-title">Welcome, EV4GH 2026 Fellows</h1>
                        {{-- <hr style="margin:0"> --}}
                    </div>
                </div>


                <!-- Fellows (23) -->
                <div class="ev26-grid-wrap">
                    <div class="ev26-grid">

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_AlenChandyAlexander---Alen-Alexander.jpg"
                                    alt="Alen Chandy Alexander" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Alen Chandy Alexander</span><span
                                    class="ev26-country">India</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_AshikBarua---Ashik-Barua.jpg"
                                    alt="Ashik Barua" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Ashik Barua</span><span
                                    class="ev26-country">Bangladesh</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/Aswathy_photo---Aswathy-Ram.jpg" alt="Aswathy Ram"
                                    loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Aswathy Ram</span><span
                                    class="ev26-country">India</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_Basma.Mohamed.Saleh---Basma-saleh.jpg"
                                    alt="Basma Mohamed Saleh" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Basma Mohamed Saleh</span><span
                                    class="ev26-country">Egypt</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_FabianSchlumberger---Fabian-Schlumberger.jpg"
                                    alt="Fabian Schlumberger" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Fabian Schlumberger</span><span
                                    class="ev26-country">Germany</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/Hashim-Hounkpatin-(2)---Hashim-Hounkpatin.jpg"
                                    alt="Hashim Hounkpatin" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Hashim Hounkpatin</span><span
                                    class="ev26-country">Benin</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_Hein-Thu---Hein-Thu.jpg" alt="Hein Thu"
                                    loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Hein Thu</span><span
                                    class="ev26-country">Myanmar</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_Israel_Herrera_Ramirez---Israel-H.jpg"
                                    alt="Israel Herrera Ramirez" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Israel Herrera Ramirez</span><span
                                    class="ev26-country">Mexico</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_[Jared-Odaro]---Jared-Odaro.jpg"
                                    alt="Jared Odaro" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Jared Odaro</span><span
                                    class="ev26-country">Kenya</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_[-Jemima-Nyamekye-Puni]---Jemima-puni.jpg"
                                    alt="Jemima Nyamekye Puni" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Jemima Nyamekye Puni</span><span
                                    class="ev26-country">Ghana</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_Joyce-O.-Abel---Joyce-Abel.jpg"
                                    alt="Joyce O. Abel" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Joyce O. Abel</span><span
                                    class="ev26-country">Liberia</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_Krizelle-Cleo-Fowler---Krizelle-Fowler.jpg"
                                    alt="Krizelle Cleo Fowler" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Krizelle Cleo Fowler</span><span
                                    class="ev26-country">Philippines</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img src="assets/images/fellows-2026/small---Kusum-Moray.png"
                                    alt="Kusum Moray" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Kusum Moray</span><span
                                    class="ev26-country">India</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_Lamisa_Rahman---Dr.-Lamisa-Rahman.jpg"
                                    alt="Lamisa Rahman" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Lamisa Rahman</span><span
                                    class="ev26-country">Bangladesh</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_M-Tasdik-Hasan---Tasdik-Hasan.jpg"
                                    alt="M Tasdik Hasan" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">M Tasdik Hasan</span><span
                                    class="ev26-country">Bangladesh</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_Maria-Jeriesa-P.-Osorio---Jeriesa-Osorio.jpg"
                                    alt="Maria Jeriesa P. Osorio" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Maria Jeriesa P. Osorio</span><span
                                    class="ev26-country">Philippines</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_Mostafa-SHAKSHAK---Mostafa-Shakshak.jpg"
                                    alt="Mostafa Shakshak" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Mostafa Shakshak</span><span
                                    class="ev26-country">Egypt</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_Neti-Triwinanti---Neti-Triwinanti.jpg"
                                    alt="Neti Triwinanti" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Neti Triwinanti</span><span
                                    class="ev26-country">Indonesia</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_Obaida-Karim---Obaida-karim.jpg"
                                    alt="Obaida Karim" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Obaida Karim</span><span
                                    class="ev26-country">Bangladesh</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/Koiri-Photo-_1---Ranjan-Koiri.jpg"
                                    alt="Ranjan Koiri" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Ranjan Koiri</span><span
                                    class="ev26-country">Bangladesh</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_Rodrigo-Karlop-Arce-Cardozo---Rodrigo-K.-Arce-C..jpg"
                                    alt="Rodrigo Karlop Arce Cardozo" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Rodrigo Karlop Arce Cardozo</span><span
                                    class="ev26-country">Bolivia</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/EV4GH2026_Vanessa-Thulisile-Mukundwa---Vanessa-Thulisile-Mukundwa.jpg"
                                    alt="Vanessa Thulisile Mukundwa" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Vanessa Thulisile Mukundwa</span><span
                                    class="ev26-country">Zimbabwe</span></div>
                        </div>

                        <div class="ev26-card">
                            <div class="ev26-avatar"><img
                                    src="assets/images/fellows-2026/Webby-Phiri---Bio-Picture---Webby-Phiri.png"
                                    alt="Webby Phiri" loading="lazy"></div>
                            <div class="ev26-text"><span class="ev26-name">Webby Phiri</span><span
                                    class="ev26-country">Zambia</span></div>
                        </div>

                    </div>
                </div>

                <!-- Footer logos -->
                <div class="ev26-footer">
                    <img src="assets/images/fellows-2026/bracjpgsph.png" alt="BRAC JPGSPH" class="ev26-partner">
                    <img src="assets/images/fellows-2026/hsg.png" alt="HSG Logo" class="ev26-partner">
                    <img src="assets/images/fellows-2026/hsg2026.webp" alt="HSR 2026" class="ev26-partner">
                </div>

            </div>
        </div>






        <div class="swiper-slide call-for-application-slider">
            <div class="slider-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-12">
                            <div class="content">
                                <h1 class="slider-heading">
                                    <i class="fa-thin fa-bullhorn fa-flip me-2"></i> Eager to meet the EV4GH 2026
                                    Fellows ?
                                </h1>

                                <p style="color:#ffa0a0 !important">Get ready to meet the inspiring Emerging Voices for
                                    Global Health (EV4GH) 2026 Fellows!</p>
                                <p style="color:#ffa0a0 !important">Selected from 1,120+ applications from passionate
                                    changemakers around the world, this remarkable group is about to begin their EV4GH
                                    journey.</p>
                                <p style="color:#ffa0a0 !important" class="slider-description">
                                    <i class="fa-solid fa-calendar-days me-2"></i> Coming up in mid-October
                                </p>

                                <p style="color:#ffa0a0 !important" class="slider-description">

                                    <i class="fa-solid fa-users me-2"></i>Who will be part of the EV4GH 2026 journey?

                                </p>

                                <p style="color:#ffa0a0 !important" class="slider-description">
                                    <i class="fa-regular fa-hourglass fa-spin me-2"></i>The countdown is on.

                                </p>
                                <a target="_blank" class="btn slider-btn issue-btn"
                                    href="https://www.facebook.com/photo/?fbid=1595228072649629&set=a.598099475695832">
                                    Learn more
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Background -->
            <div class="background d-none d-lg-block"
                style="background-image: url('{{ asset('assets/images/index/slider/EV4GH-2026-Fellows.png') }}');">
            </div>

            <!-- Mobile Image -->
            <div class="mobile-image-wrapper d-block d-lg-none">
                <img src="{{ asset('assets/images/index/slider/EV4GH-2026-Fellows.png') }}" alt="Follow-up Banner"
                    class="mobile-slider-img" />
            </div>
        </div>

        <div class="swiper-slide call-for-application-slider">
            <div class="slider-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-12">
                            <div class="content">
                                <h1 class="slider-heading">
                                    Donation Request for Emerging Voices for Global Health
                                </h1>
                                <p class="slider-description">
                                    For 16 years, EV4GH has connected, mentored,
                                    and empowered emerging health leaders around
                                    the world.
                                </p>
                                <a target="_blank" class="btn slider-btn issue-btn"
                                    href="https://bracusa.donorsupport.co/page/EV4GH">
                                    Click to Donate
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Background -->
            <div class="background d-none d-lg-block"
                style="background-image: url('{{ asset('assets/images/index/slider/donation-bannar-22.png') }}');">
            </div>

            <!-- Mobile Image -->
            <div class="mobile-image-wrapper d-block d-lg-none">
                <img src="{{ asset('assets/images/index/slider/donation-bannar-22.png') }}" alt="Donation Banner"
                    class="mobile-slider-img" />
            </div>
        </div>


        <!-- Slide 1: Dr. Beverly Lorraine Ho -->
        <div class="swiper-slide call-for-application-slider">
            <div class="slider-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-12">
                            <div class="content">
                                <h1 class="slider-heading">
                                    Congratulations to Dr. Beverly Lorraine Ho, EV Fellow, 2012 Cohort!
                                </h1>
                                <p class="slider-description">
                                    We are delighted to celebrate the appointment of Dr. Beverly Lorraine Ho, an EV
                                    Fellow from the 2012 cohort, as the newly appointed President and CEO of the
                                    Philippine Health Insurance Corporation (PhilHealth).
                                </p>
                                <a target="_blank" class="btn slider-btn"
                                    href="https://web.facebook.com/EV4GH/posts/pfbid02ReHWqiewfu9M5ew8wcVktwLBEm6jPeApJR73xPU93v7Mny3gkTUALXiJZg2JYoRql">
                                    Learn more
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Background -->
            <div class="background d-none d-lg-block"
                style="background-image: url('{{ asset('assets/images/index/slider/congratulation-dr-ho_ev.jpg') }}');">
            </div>

            <!-- Mobile Image -->
            <div class="mobile-image-wrapper d-block d-lg-none">
                <img src="{{ asset('assets/images/index/slider/congratulation-dr-ho_ev.jpg') }}"
                    alt="Congratulations to Dr. Beverly Lorraine Ho" class="mobile-slider-img" />
            </div>
        </div>

        <!-- Slide 2: EV4GH 2026 Face-to-face venture -->
        <div class="swiper-slide call-for-application-slider slider1">
            <div class="slider-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-12">
                            <div class="content">
                                <span class="badge-tag">New location and dates</span>
                                <h1 class="slider-heading">EV4GH 2026 Face-to-face venture</h1>

                                <div class="meta-details">
                                    <p class="event-date">
                                        <i class="fa-regular fa-calendar-days"></i>
                                        23 November 2026 - 5 December 2026
                                    </p>
                                    <h3 class="event-location">
                                        <i class="fa-solid fa-location-dot"></i>
                                        Cairo, Egypt
                                    </h3>
                                </div>

                                <a target="_blank" class="btn slider-btn btn-learn-more"
                                    href="https://www.facebook.com/EV4GH/posts/pfbid0GzsqkPBkavUAn7ZVx13v517vrBkgArxApDmDKmYdWU58hrnMBYGUSaCcR9iS2pysl">
                                    Learn more
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Background -->
            <div class="background d-none d-lg-block"
                style="background-image: url('{{ asset('assets/images/index/slider/EV4GH-2026.png') }}');">
            </div>

            <!-- Mobile Image -->
            <div class="mobile-image-wrapper d-block d-lg-none">
                <img src="{{ asset('assets/images/index/slider/EV4GH-2026.png') }}"
                    alt="EV4GH 2026 Face-to-face venture" class="mobile-slider-img" />
            </div>
        </div>

        <!-- Slide 3: EV4GH Newsletter -->
        <div class="swiper-slide call-for-application-slider">
            <div class="slider-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-12">
                            <div class="content">
                                <h1 class="slider-heading">
                                    THE EMERGING VOICES FOR GLOBAL HEALTH NEWSLETTER
                                </h1>
                                <p class="slider-description">
                                    <i class="fa-regular fa-envelope fa-beat me-2"></i> Spring 2026
                                </p>
                                <a target="_blank" class="btn slider-btn"
                                    href="{{ asset('assets/pdf/newsletter/2026/EV4GH Newsletter Spring 2026.pdf') }}">
                                    Read Our Latest Newsletter
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Background -->
            <div class="background d-none d-lg-block"
                style="background-image: url('{{ asset('assets/images/index/slider/newsletter-slider.png') }}');">
            </div>

            <!-- Mobile Image -->
            <div class="mobile-image-wrapper d-block d-lg-none">
                <img src="{{ asset('assets/images/index/slider/newsletter-slider.png') }}" alt="EV4GH Newsletter"
                    class="mobile-slider-img" />
            </div>
        </div>

        <!-- Slide 4: 1,120 Reasons to Celebrate -->
        <div class="swiper-slide call-for-application-slider">
            <div class="slider-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-12">
                            <div class="content">
                                <h1 class="slider-heading">
                                    <i class="fa-thin fa-bullhorn fa-flip me-2"></i>1,120 Reasons to Celebrate
                                </h1>
                                <a target="_blank" class="btn slider-btn"
                                    href="https://www.linkedin.com/posts/ev4gh_ev4gh-globalhealth-changemakers-activity-7470794276784955393-iTMz?utm_source=share&utm_medium=member_desktop&rcm=ACoAABiadXcBabyj_Zwri3eaTwzqp8JWxRZjmag">
                                    Learn more
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Background -->
            <div class="background d-none d-lg-block"
                style="background-image: url('{{ asset('assets/images/index/slider/application-received.png') }}');">
            </div>

            <!-- Mobile Image -->
            <div class="mobile-image-wrapper d-block d-lg-none">
                <img src="{{ asset('assets/images/index/slider/application-received.png') }}"
                    alt="1,120 Reasons to Celebrate" class="mobile-slider-img" />
            </div>
        </div>

        <!-- Slide 5: Important Update -->
        <div class="swiper-slide call-for-application-slider">
            <div class="slider-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-12">
                            <div class="content">
                                <h1 class="slider-heading">
                                    <i class="fa-thin fa-triangle-exclamation fa-flip me-2"></i> Important Update
                                </h1>
                                <p class="slider-description">
                                    Due to the current ongoing situation, HSG is relocating the conference venue. EV4GH
                                    will
                                    also take place in a new location and is currently exploring options. The updated
                                    venue
                                    will be announced soon - stay tuned.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Background -->
            <div class="background d-none d-lg-block"
                style="background-image: url('{{ asset('assets/images/index/slider/StatementAnnouncement3.png') }}');">
            </div>

            <!-- Mobile Image -->
            <div class="mobile-image-wrapper d-block d-lg-none">
                <img src="{{ asset('assets/images/index/slider/StatementAnnouncement3.png') }}"
                    alt="Important Update" class="mobile-slider-img" />
            </div>
        </div>

        <!-- Slide 6: Statement & Announcement (Modal Trigger) -->
        <div class="swiper-slide call-for-application-slider">
            <div class="slider-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-12">
                            <div class="content">
                                <h1 class="slider-heading">
                                    Statement & Announcement <br />from EV4GH
                                </h1>
                                <a class="btn slider-btn" data-bs-toggle="modal" data-bs-target="#slider-modal-1">
                                    Learn more
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Background -->
            <div class="background d-none d-lg-block"
                style="background-image: url('{{ asset('assets/images/index/slider/StatementAnnouncement3.png') }}');">
            </div>

            <!-- Mobile Image -->
            <div class="mobile-image-wrapper d-block d-lg-none">
                <img src="{{ asset('assets/images/index/slider/StatementAnnouncement3.png') }}"
                    alt="Statement & Announcement" class="mobile-slider-img" />
            </div>
        </div>

        <!-- Slide 7: Dubai Convenes -->
        <div class="swiper-slide call-for-application-slider">
            <div class="slider-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-12">
                            <div class="content">
                                <h1 class="slider-heading" style="var(--color-default)!important">
                                    EV4GH Board Convenes in Dubai to Shape 2026 Fellowship and HSR Programme
                                </h1>
                                <p class="slider-description"></p>
                                <a target="_blank" class="btn slider-btn"
                                    href="https://www.facebook.com/EV4GH/posts/pfbid02zu49Z7tBiR6vSt69Rs1SLttzy3QLGQTtmhBRyRJ23n9omZMRo11ZVYxh4yqKobeAl">
                                    Learn More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Background -->
            <div class="background d-none d-lg-block"
                style="background-image: url('{{ asset('assets/images/index/slider/2026-Fellowship.jpg') }}');">
            </div>

            <!-- Mobile Image -->
            <div class="mobile-image-wrapper d-block d-lg-none">
                <img src="{{ asset('assets/images/index/slider/2026-Fellowship.jpg') }}"
                    alt="EV4GH Board Convenes in Dubai" class="mobile-slider-img" />
            </div>
        </div>

        <!-- Slide 8: Governance Board Convenes -->
        <div class="swiper-slide call-for-application-slider">
            <div class="slider-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-12">
                            <div class="content">
                                <h1 class="slider-heading">
                                    EV4GH Governance Board Convenes to Shape the 2026 Venture
                                </h1>
                                <p class="slider-description"></p>
                                <a target="_blank" class="btn slider-btn"
                                    href="https://www.facebook.com/EV4GH/posts/pfbid02mf69fxb1RS9dUBH4SvWjsuMYJkPyiTwaUG5gSiK3GcMPzKAi9kr3CgHLzcEmjdt7l">
                                    Learn More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Background -->¬
            <div class="background d-none d-lg-block"
                style="background-image: url('{{ asset('assets/images/index/slider/ev-2026-venture.jpg') }}');">
            </div>

            <!-- Mobile Image -->
            <div class="mobile-image-wrapper d-block d-lg-none">
                <img src="{{ asset('assets/images/index/slider/ev-2026-venture.jpg') }}"
                    alt="EV4GH Governance Board Convenes" class="mobile-slider-img" />
            </div>
        </div>



    </div>
    <!-- Right Side Vertical Pagination -->
    <div class="swiper-pagination"></div>

    <!-- Left Side Navigation Buttons -->
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
</div>

<div class="slider-modal modal fade" id="slider-modal-1" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content p-4">
            <!-- Close Button -->
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3"
                data-bs-dismiss="modal"></button>
            <!-- Header -->
            <div class="slider-modal-header">
                <h2>Statement & Announcement from EV4GH</h2>
                {{--
                <p class="mb-0">Statement from Emerging Voices for Global Health</p>
                --}}
            </div>
            <!-- Body -->
            <div class="slider-modal-body">
                <p>
                    The Emerging Voices for Global Health (EV4GH) expresses its deep concern and solidarity with
                    everyone affected by the ongoing crisis across the Middle East.
                </p>
                <p>
                    As a global community grounded in equity and mutual support, we earnestly hope for a swift
                    stabilization of the situation, with minimal impact on lives, safety, and well-being.
                </p>
                <p>
                    In solidarity with those affected by the ongoing situation in the Middle East, the Emerging Voices
                    for Global Health has extended the application deadline for the 2026 cohort.
                </p>
                <div class="deadline-box mb-2">New Deadline: Monday, 20 April 2026 (11 pm GMT+6)</div>
                <p>
                    This decision reflects our commitment to supporting applicants experiencing instability and to
                    ensuring equitable consideration. We will continue to monitor the situation closely and keep the
                    network informed of any further updates.
                </p>
                <div class="text-center mt-4">
                    <button class="btn btn-announcement" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
