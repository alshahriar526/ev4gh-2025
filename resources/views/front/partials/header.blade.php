<div class="top_header_banner">
    <!-- START TOPBAR (Contact Info + Social Media) -->
<section class="topbar-section">
    <div class="container-fluid container-xl">
        <div class="row align-items-center">
            
            <!-- Contact Details -->
            <div class="col-lg-8 col-md-9 col-12">
                <div class="top-contact-wrapper d-flex flex-wrap align-items-center">
                    <!-- Phone (Top-Right on Mobile) -->
                    <div class="single-top-contact order-2 order-sm-1">
                        <i class="bi bi-telephone-fill"></i>
                        <a href="tel:+880248812213">+880-2-48812213-18</a>
                    </div>
                    <!-- Email (Top-Left on Mobile) -->
                    <div class="single-top-contact order-1 order-sm-2">
                        <i class="bi bi-envelope-fill"></i>
                        <a href="mailto:ev_secretariat@bracu.ac.bd">ev_secretariat@bracu.ac.bd</a>
                    </div>
                </div>
            </div>

            <!-- Mobile Divider Line (Hidden on Desktop) -->
            <div class="mobile-topbar-divider d-block d-sm-none"></div>

            <!-- Social Profile Links -->
            <div class="col-lg-4 col-md-3 col-12 text-md-end text-center">
                <div class="top_social_profile">
                    <ul class="list-inline m-0">
                        <li class="list-inline-item">
                            <a target="_blank" href="https://www.linkedin.com/company/ev4gh" aria-label="LinkedIn">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a target="_blank" href="https://www.facebook.com/EV4GH/" aria-label="Facebook">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a target="_blank" href="https://www.youtube.com/@ev4ghsecretariat298" aria-label="Youtube">
                                <i class="fa-brands fa-youtube"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>
    <!-- END TOPBAR -->

    <!-- START NAVBAR (Logo + Dynamic Menu + Donation Button) -->
    <header id="header" class="header site-navigation">
        <div class="container-fluid container-xl d-flex align-items-center justify-content-between h-100">

            <!-- Site Logo -->
            <a href="{{ url('/') }}" class="logo d-flex align-items-center">
                <img src="{{ asset('assets/images/logo/EV4GH-NEW-Logo.png') }}" alt="EV4GH Logo">
            </a>

            <!-- Navigation Links -->
            <nav id="navbar" class="navbar">
                <ul>
                    {{-- Home --}}
                    <li>
                        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
                    </li>

                    {{-- About Dropdown --}}
                    <li class="dropdown">
                        <a href="#"
                            class="{{ request()->is('about*') || request()->routeIs('gb_members.*') || request()->routeIs('our-funders-and-partners') ? 'active' : '' }}">
                            <span>About</span> <i class="bi bi-chevron-down dropdown-indicator"></i>
                        </a>
                        <ul>
                            <li><a href="{{ url('/about') }}" class="{{ request()->is('about') ? 'active' : '' }}">Our
                                    History</a></li>
                            <li><a href="{{ route('gb_members.index') }}"
                                    class="{{ request()->routeIs('gb_members.*') ? 'active' : '' }}">Governance Board
                                    Members</a></li>
                            <li><a href="{{ route('our-funders-and-partners') }}"
                                    class="{{ request()->routeIs('our-funders-and-partners') ? 'active' : '' }}">Our
                                    Funders & Partners</a></li>

                            <li><a href="{{ route('our-donors-2026') }}"
                                    class="{{ request()->routeIs('our-donors-2026') ? 'active' : '' }}">Our Donors 2026</a></li>
                        </ul>
                    </li>

                    {{-- 10th Anniversary Dropdown --}}
                    <li class="dropdown">
                        <a href="#" class="{{ request()->is('testimonial*') ? 'active' : '' }}">
                            <span>10th Anniversary</span> <i class="bi bi-chevron-down dropdown-indicator"></i>
                        </a>
                        <ul>
                            <li><a href="{{ url('/testimonial') }}"
                                    class="{{ request()->is('testimonial') ? 'active' : '' }}">Testimonials</a></li>
                            <li><a target="_blank" rel="noopener"
                                    href="{{ asset('assets/pdf/ev-10th-anniversary/EV-2020-magazine.pdf') }}">EV
                                    Digital Magazine</a></li>
                            <li><a target="_blank" rel="noopener"
                                    href="{{ asset('assets/pdf/ev-10th-anniversary/EV4GH-Evaluation-Exec-Summary.pdf') }}">Executive
                                    Summary</a></li>
                            <li><a target="_blank" rel="noopener"
                                    href="{{ asset('assets/pdf/ev-10th-anniversary/EV4GH-Evaluation-Report-FINAL_optimize.pdf') }}">Full
                                    Evaluation Report</a></li>
                        </ul>
                    </li>

                    {{-- Call for Applications 2026 --}}
                    <li>
                        <a href="{{ route('call-for-applications-2026') }}"
                            class="{{ request()->routeIs('call-for-applications-2026') ? 'active' : '' }}">
                            <span>Call for Applications 2026</span>
                        </a>
                    </li>

                    {{-- EV4GH Ventures Dropdown --}}
                    <li class="dropdown">
                        <a href="#" class="{{ request()->routeIs('past-venture.*') ? 'active' : '' }}">
                            <span>EV4GH Ventures</span> <i class="bi bi-chevron-down dropdown-indicator"></i>
                        </a>
                        <ul>


                             <li><a href="{{ route('past-venture.2026') }}"
                                    class="{{ request()->routeIs('past-venture.2026') ? 'active' : '' }}">EV4GH
                                    2026</a></li>

                                     <li><a href="{{ route('past-venture.2024') }}"
                                    class="{{ request()->routeIs('past-venture.2024') ? 'active' : '' }}">EV4GH
                                    2024</a></li>


                            <li><a href="{{ route('past-venture.2022') }}"
                                    class="{{ request()->routeIs('past-venture.2022') ? 'active' : '' }}">EV4GH
                                    2022</a></li>
                            <li><a href="{{ route('past-venture.2018') }}"
                                    class="{{ request()->routeIs('past-venture.2018') ? 'active' : '' }}">EV4GH
                                    2018</a></li>
                            <li><a target="_blank" rel="noopener" href="https://old.ev4gh.net/programme/">EV4GH 2016</a>
                            </li>
                            <li><a target="_blank" rel="noopener"
                                    href="https://old.ev4gh.net/past-editions/2014-2/">EV4GH 2014</a></li>
                            <li><a target="_blank" rel="noopener"
                                    href="https://old.ev4gh.net/past-editions/2013-2/">EV4GH 2013</a></li>
                            <li><a target="_blank" rel="noopener"
                                    href="https://old.ev4gh.net/past-editions/2012-2/">EV4GH 2012</a></li>
                            <li><a target="_blank" rel="noopener"
                                    href="https://old.ev4gh.net/past-editions/2010-2/">EV4GH 2010</a></li>
                        </ul>
                    </li>

                    {{-- Newsletters --}}
                    <li>
                        <a href="{{ route('newsletter') }}"
                            class="{{ request()->routeIs('newsletter') ? 'active' : '' }}">
                            <span>Newsletters</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Donation Action Button & Mobile Toggle -->
            <div class="header-action-btn d-flex align-items-center">
                @if (\App\Models\NewYearCard::campaignActive())
                    {{-- New Year photo card (shown only during the campaign, see config/services.php "nycard") --}}
                    <a href="{{ route('index') }}#new-year-card" class="btn-nycard" data-evny-open
                        title="Make your New Year card" aria-label="Make your New Year card">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2l2.2 6.3L21 10l-5.2 3.9L17.6 21 12 17.2 6.4 21l1.8-7.1L3 10l6.8-1.7z" />
                        </svg>
                        <span>New Year Card</span>
                    </a>
                    <style>
                        .btn-nycard {
                            display: inline-flex;
                            align-items: center;
                            gap: 8px;
                            margin-right: 12px;
                            padding: 10px 20px;
                            font-size: 15px;
                            font-weight: 700;
                            line-height: 1.2;
                            white-space: nowrap;
                            color: #3a0a0c;
                            text-decoration: none;
                            background: linear-gradient(90deg, #ffe6a8, #ffc857);
                            border-radius: 8px;
                            box-shadow: 0 6px 16px rgba(229, 154, 47, .35);
                            transition: transform .2s ease, box-shadow .2s ease;
                        }

                        .btn-nycard:hover,
                        .btn-nycard:focus-visible {
                            color: #3a0a0c;
                            transform: translateY(-2px);
                            box-shadow: 0 10px 22px rgba(229, 154, 47, .45);
                        }

                        .btn-nycard svg {
                            width: 18px;
                            height: 18px;
                            fill: #a62527;
                            flex: 0 0 auto;
                        }

                        /* the menu is full below 1400px: show the star only (the label stays for screen readers) */
                        @media (max-width: 1399.98px) {
                            .btn-nycard {
                                justify-content: center;
                                width: 44px;
                                height: 44px;
                                margin-right: 10px;
                                padding: 0;
                                border-radius: 50%;
                            }

                            .btn-nycard span {
                                position: absolute;
                                width: 1px;
                                height: 1px;
                                overflow: hidden;
                                clip: rect(0 0 0 0);
                                white-space: nowrap;
                            }

                            .btn-nycard svg {
                                width: 20px;
                                height: 20px;
                            }
                        }

                        /* make room for the star between 1200px and 1399px so the logo keeps its size */
                        @media (min-width: 1200px) and (max-width: 1399.98px) {
                            #header .logo {
                                flex-shrink: 0;
                            }

                            #header .navbar ul {
                                gap: 6px;
                            }

                            #header .navbar a,
                            #header .navbar a:focus {
                                padding-left: 12px;
                                padding-right: 12px;
                            }
                        }

                        @media (max-width: 575.98px) {
                            .btn-nycard {
                                width: 38px;
                                height: 38px;
                                margin-right: 8px;
                            }
                        }
                    </style>
                @endif
                <a href="#XUEXSECN" style="display: none"></a>
                <button type="button" class="mobile-nav-toggle" id="mobile-nav-toggle"
                    aria-label="Toggle navigation">
                    <i class="bi bi-list"></i>
                </button>
            </div>
    </header>
    <!-- END NAVBAR -->
</div>
