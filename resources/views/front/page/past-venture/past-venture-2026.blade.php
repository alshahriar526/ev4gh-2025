@extends('front.layout.front-master')
@section('styles')
    <!-- Bootstrap 5 CDN -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
    <style>
        /* Make the header taller for event style */
        .breadcrumbs .page-header {
            padding: 140px 0;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .breadcrumbs .page-header h2 {
            font-size: 40px;
            font-weight: 500;
            color: #fff;
            font-family: var(--font-secondary);
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 20px;
            word-spacing: 2px;
        }

        /* Particles background */
        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 1;
        }

        /* Content must stay above particles */
        .header-content {
            position: relative;
            z-index: 2;
        }

        /* .about-text {
                                    padding-right: 50px;
                                    text-align: justify;
                                } */
        .about-text {
            display: flex;
            flex-direction: column;
            border-radius: 18px;
            /* border: 1px solid #eee; */
            transition: .3s;
            height: 100%
        }

        .about-sec-title {
            font-size: 24px;
            color: var(--color-default);
            font-family: 'nerissemibold';
            margin-bottom: 20px;
        }

        h3.about-sec-title-h3 {
            font-size: 20px;
            color: #000;
            font-family: 'nerissemibold';
            margin-bottom: 20px;
            text-align: left;
        }

        .about-text p {
            font-family: var(--text-font);
            font-size: 15px !important;
            font-weight: 300;
            line-height: 20px;
            color: #6a6f78;
        }

        .ev-check-list {
            list-style: none;
            padding-left: 0;
        }

        .ev-check-list li {
            display: flex;
            /* Align icon and text properly */
            align-items: flex-start;
            /* Align icon with the top of the text block */
            font-size: 16px;
            line-height: 26px;
            font-weight: 300;
            color: #6a6f78;
            margin-bottom: 20px;
        }

        .ev-check-list li:last-child {
            margin-bottom: 0px !important;
        }

        .ev-check-list li i,
        .ev-check-list li svg {
            flex-shrink: 0;
            /* Prevent icon from shrinking */
            width: 20px;
            height: 20px;
            margin-right: 10px;
            /* color: #6a6f78; */
            color: var(--color-default);
            margin-top: 3px;
            /* Small adjustment to align with text */
        }

        .call-for-application-hero {}

        .call-for-application-hero h5 {
            font-size: 25px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .call-for-application-hero span {
            font-size: 20px;
            color: #003651;
        }
    </style>
    <style>
        .ev-box {
            background: #eef4f8;
            /* Light muted blue-grey background */
            /* border: 1px solid rgba(0, 0, 0, 0.12); */
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 10px rgb(0 0 0 / 40%);
            /* margin-bottom: 40px; */
        }

        /* Title styles */
        .about-sec-title,
        .about-sec-title-h3 {
            margin-bottom: 18px;
            font-weight: 600;
        }

        /* Main list */
        .ev-check-list {
            list-style: none;
            padding-left: 0;
            margin-left: 0;
        }

        .ev-check-list>li {
            position: relative;
            padding-left: 28px;
            margin-bottom: 14px;
            font-size: 15px;
            line-height: 20px;
        }

        .ev-check-list>li>i {
            position: absolute;
            left: 0;
            top: 3px;
            font-size: 18px;
        }

        /* Nested list icons */
        .ev-icon i {
            color: #3ba4d7;
            font-size: 18px;
            margin-right: 6px;
        }

        /* Sub list */
        .ev-sub-list {
            list-style: none;
            margin-top: 12px;
            padding-left: 20px;
        }

        .ev-sub-list li {
            position: relative;
            padding-left: 22px;
            margin-bottom: 12px;
            font-size: 15px;
            line-height: 20px;
        }

        .ev-sub-list li i {
            position: absolute;
            left: 0;
            top: 3px;
            font-size: 14px;
            color: #3ba4d7;
        }

        /* Add spacing between columns on desktop */
        @media (min-width: 768px) {
            .col-md-6 .ev-box {
                height: 100%;
            }
        }
    </style>
@endsection
@section('content')
    <main id="main">
        <!-- ======= Breadcrumbs ======= -->
        <div class="breadcrumbs position-relative call-for-applicarion">
            <!-- Particle Background -->
            <div id="particles-js"></div>
            <div class="page-header d-flex align-items-center call-for-applicarion-header"
                style="background-color: #e40000;">
                <div class="container position-relative header-content">
                    <div class="row d-flex justify-content-center">
                        <div class="col-lg-8 text-center">
                            <div class="call-for-application-hero">
                                {{-- <h5>Emerging Voices for Global Health (EV4GH) 2026</h5> --}}
                                <h2>Emerging Voices for Global Health 2026</h2>
                                {{-- <span>Linked to the 9th Global Health Symposium on Health Systems Research (HSR 2026)
                                    in</span>
                                <br>
                                <span><i class="fa-thin fa-location-dot fa-beat me-2"></i> Dubai, UAE, November 2026</span> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <nav>
                <div class="container">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li>EV4GH Ventures</li>
                        <li>EV4GH 2024</li>
                    </ol>
                </div>
            </nav>
        </div>
        <section id="our-history-section" class="our-history-section">
            <div class="container p-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="about-text">
                            <h2 class="about-sec-title"></h2>
                            
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </section>
        
    </main>
@endsection
@section('scripts')

@endsection
