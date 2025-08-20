@extends('layouts.app')

@section('content')
    <style>
        p {
            text-align: justify;
        }

        .feature-image.mentorimages img {
            aspect-ratio: 1 / 1;
            height: 280px;
            width: 100%;
            object-fit: contain;
        }

        .feature-image img {
            height: 360px;
            width: 100%;
            object-fit: cover;
            aspect-ratio: 1 / 1;
        }

        .img_wrapper img {
            border-radius: 10px;
        }

        .product_details .product-detailsBtn {
            padding: 14px 18px;
        }

        .feature-entry h3 {
            background-image: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            background-clip: text;
            text-fill-color: transparent;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            color: #000;
            animation: textclip 5s infinite;
        }

        .banner-btn {
            display: inline-block;
            animation: auto;
            height: auto;
            padding: 12px 15px;
            width: auto;
        }

        #home {
            top: 0px;
            left: 0;
            width: 100%;
            /*background: url('https://www.ucalgary.ca/sites/default/files/styles/ucws_hero_cta_desktop/public/2023-01/21-ADV-188050-EmpoweringU-Digital_Experience5-8000x4500.jpg?itok=p8jErxDb') no-repeat bottom left;*/
            background-size: auto 100%;
        }

        .visit_us_Btn.banner-btn {
            padding: 10px 30px;
            white-space: nowrap;
        }

        .home-testimonial-bottom .col-md-4 {
            padding-right: 25px;
        }

        @keyframes textclip {
            0% {
                background-position: 0 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0 50%;
            }
        }

        @media(max-width:767.99px) {
            #home {
                padding-bottom: 50px;
            }

            .flex-direction-md-column-reverse {
                flex-direction: column-reverse;
                gap: 20px;
            }

            .home-testimonial-bottom .col-md-4 {
                padding: 0;
            }
    </style>
    <!-- banner area -->
    <section id="home" class="position-relative animate__animated animate__fadeIn">
        <!--        <div class="container">-->
        <!--            <div class="row m-0">-->
        <!--                <div class="col-md-4 d-none d-md-block">-->
        <!--                    <div class="banner_right_section animate__animated animate__fadeInLeft">-->
        <!--                        <img src="{{ url('instructor/paras_ca.png') }}" alt="">-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--                <div class="col-12 col-md-4 bannerLeft animate__animated animate__fadeInUp">-->
        <!--                    <div class="left_section">-->
        <!--                        <div class="tilte">-->
        <!--                            <h3 class="my-4 fw-700">ONE STOP SHOP SOLUTION FOR ALL ACCOUNTS FINANCE TAXATION AND INVESTMENT-->
        <!--NEEDS</h3>-->
        <!--                        </div>-->
        <!--                        <div class="banner-content">-->
        <!--                            <p>Unlock practical skills in accounting, finance, and taxation with Accountants Ki Pathshala. Guided by mentors, join insightful webinars, empowering your professional journey.</p>-->
        <!--                        </div>-->
        <!--                        <div class="btn_wrapper">-->
        <!--                            <a href="{{ url('register') }}" class="banner-btn  text-decoration-none">-->
        <!--                                Register Now-->
        <!--                            </a>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--                <div class="col-md-4 d-none d-md-block">-->
        <!--                    <div class="banner_right_section animate__animated animate__fadeInRight">-->
        <!--                        <img src="{{ url('instructor/neha_ca.png') }}" alt="">-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <div>
            <img class="w-100" src="{{ url('/images/front_banner.png') }}" />
        </div>
        <div class="header_social">
            <div class="header-social-link">
                <a href="https://www.facebook.com/share/eEVYfrq6CYJdjr3B/?"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.youtube.com/channel/UC6J_IQgdFyNLg6BgugO4foQ"><i class="fab fa-youtube"></i></a>
                <a href="https://www.instagram.com/accountants_ki_pathshala?igsh=MXduNms4NDFlN3Z1Yg%3D%3D&utm_source=qr"><i
                        class="fab fa-instagram"></i></a>
                <a href=""><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-xing"></i></a>
            </div>
        </div>

    </section>
    <!-- banner End area -->



    <section class="py-5">
        <div class="courses_title text-center">
            <div class="col-md-12 pt-4 mb-4 text-black d-flex justify-content-center">
                <h2 class=" mb-4 pageTitle position-relative"> <span class="position-relative d-block">OUR YOUTUBE
                        PRESENCE</span></h2>
            </div>

        </div>
        <div class="container">
            <div class="row m-0 howITWorks">
                <div class="col-md-6">
                    <h5 class="mb-4 text-center"><b>CA KI STOCK MARKET</b></h5>
                    <div class="videowWrapper">
                        <iframe width="100%" height="315" src="https://www.youtube.com/embed/QMjk19tedxc"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                    </div>
                    <div class="visit_us mt-4 text-center" style="text-align:center">
                        <a href="https://www.youtube.com/channel/UCQm6_g7zmu2SebQCoBJrZpg" target="_blank"
                            class="visit_us_Btn banner-btn  text-decoration-none">Visit Us</a>
                    </div>

                </div>
                <div class="col-md-6">
                    <h5 class="mb-4 mt-4 mt-md-0 text-center"><b>ACCOUNTANTS KI
                            PATHSHALA</b></h5>
                    <div class="videowWrapper animate__animated animate__fadeInTopRight">
                        <iframe width="100%" height="315" src="https://www.youtube.com/embed/ETLCo9D0WmQ"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                    </div>
                    <div class="visit_us mt-4 text-center" style="text-align:center">
                        <a href="https://www.youtube.com/channel/UC6J_IQgdFyNLg6BgugO4foQ" target="_blank"
                            class="visit_us_Btn banner-btn  text-decoration-none">Visit Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section id="courses" class="home-testimonial">
        <div class="col-md-12 pt-4 mb-4 text-black d-flex justify-content-center">
            <h2 class="mb-4 pageTitle position-relative"> <span class="position-relative d-block">Courses We Offer </span>
            </h2> </span></h2>
        </div>
        <div class="container">
            <div class="row d-flex justify-content-center">
                @foreach ($packages as $package)
                    <div class="col-md-4">
                        <div class="service-providers">
                            <div class="img_wrapper">
                                <img src="{{ url('package/' . $package->image) }}" alt="">
                                <img src="{{ url('frontassets/images/logo_template_concept._Economic_finance_investment_sign._Business_symbol._Arrows_recycle_and_infographic_bar-removebg-preview.png') }}"
                                    alt="">

                            </div>
                            <h2 class="mt-4 fs-5">{{ $package->title }}</h2>

                            <div class="product_details mt-3">
                                <a href="{{ url('product-detail/' . $package->id) }}" class="product-detailsBtn">KNOW MORE</a>
                            </div>

                        </div>
                    </div>
                @endforeach


            </div>

    </section>

    <section id="mentors" class="stuck my-5">
        <div class="col-md-12 pt-4 mb-4 text-black d-flex justify-content-center">
            <h2 class="mb-4 pageTitle position-relative"> <span class="position-relative d-block">OUR MENTORS</span></h2>
        </div>
        <div class="container">
            <div class="row m-0 flex-direction-md-column-reverse ">
                <div class="col-md-8 col-sm-8 pull-left">
                    <!-- Feature entry start -->
                    <div class="feature-entry">
                        <h3 class="mb-3">CA PARAS MURADIA</h3>

                        <p>CA Paras Muradia, a distinguished Chartered Accountant with over 12 years of expertise in
                            Financial Planning, Accounts Management, and Taxation Services, embodies excellence in
                            traditional financial roles. His journey reflects a commitment to continuous learning, leading
                            him to develop a keen interest in the Stock Market.

                            Upon a conscientious analysis of market dynamics, CA Muradia uncovered a disheartening
                            prevalence of fraudulent services posing as advisory and educational content. In response, he
                            initiated an effort to counteract misinformation in financial education. CA Paras Muradia's
                            dedicated endeavor created affordable, easy-to-learn content, serving as a beacon of
                            authenticity. Guided by him, the initiative empowers individuals with knowledge and skills to
                            navigate financial markets securely, emphasizing transparency and credibility.

                            As a stalwart advocate for ethical financial education, CA Paras Muradia ensures that
                            individuals, armed with information, can make informed decisions and safeguard against the
                            pitfalls of fraudulent practices.
                        </p>
                        <!-----<ul>
                                       <li>They <b>DO NOT</b> get enough Leads at all</li>
                                       <li>They spend most their time in managing or convincing <b>JUNK LEADS.</b></li>
                                   </ul><br>
                                   <div class="product_details">
                                    <a href="#" class="product-detailsBtn">GET INSTANT ACCESS NOW</a>
                                   </div>  ----->
                    </div>
                    <!-- Feature entry end -->
                </div>
                <div class="col-md-4 col-sm-5 pull-right">
                    <!-- Feature image start -->
                    <div class="feature-image mentorimages">
                        <img src="{{ url('instructor/Paraslatest.png') }}"
                            style="border-radius:0%; border: 1px solid #f7a401;box-shadow: 4px 3px 14px #f7d798;"
                            alt="">
                    </div>
                    <!-- Feature image end -->
                </div>
            </div>
        </div>

        <div class="container mt-5">
            <div class="row">
                <div class="col-md-4 col-sm-5 pull-right">
                    <!-- Feature image start -->
                    <div class="feature-image mentorimages">
                        <img src="{{ url('instructor/CANEHAWAHI.png') }}"
                            style="border-radius:0%; border: 1px solid #f7a401;box-shadow: 4px 3px 14px #f7d798;"
                            alt="">
                    </div>
                    <!-- Feature image end -->
                </div>
                <div class="col-md-8 col-sm-8 pull-left">
                    <!-- Feature entry start -->
                    <div class="feature-entry">
                        <h3 class=" mt-4 mt-md-0 mb-3">CA NEHA WAHI</h3>

                        <p>CA Neha Wahi, a highly accomplished Chartered Accountant, brings over 12 years of expertise in
                            Financial Planning, Accounts Management, and Taxation Services. Her professional journey is
                            marked by a commitment to excellence and a continuous passion for learning. Recognizing the
                            critical need for accessible education in accounts and taxation, CA Neha Wahi is a proactive
                            founder of "Accountants Ki Pathshala." This initiative delivers affordable, easy-to-learn
                            courses, addressing practical challenges in the field. Under her guidance, Accountants Ki
                            Pathshala simplifies complex concepts, enabling practitioners to acquire practical skills. CA
                            Neha Wahi significantly contributes to the professional development of individuals in accounting
                            and finance, shaping the future of financial education. As a founder, she leaves a lasting
                            impact on the practical application of accounting principles, reflecting a dedication to
                            empowering aspiring accountants for success in their careers.
                        </p>
                        <!-----<ul>
                                       <li>They <b>DO NOT</b> get enough Leads at all</li>
                                       <li>They spend most their time in managing or convincing <b>JUNK LEADS.</b></li>
                                   </ul><br>
                                   <div class="product_details">
                                    <a href="#" class="product-detailsBtn">GET INSTANT ACCESS NOW</a>
                                   </div>  ----->
                    </div>
                    <!-- Feature entry end -->
                </div>

            </div>
        </div>
    </section>

    <section id="changed" class="changed my-5">
        <div class="col-md-12 pt-4 mb-4 text-black d-flex justify-content-center">
            <h2 class="mb-4 pageTitle position-relative text-center"> <span class="position-relative d-block">OUR VISION
                    AT ACCOUNTANTS KI PATHSHALA</span></h2>
        </div>
        <div class="container">
            <div class="row m-0">
                <div class="col-md-5 col-sm-5 pull-right">
                    <!-- Feature image start -->
                    <div class="feature-image wow fadeInRight">
                        <img src="{{ url('images/2.png') }}"
                            style="border-radius:0%; border: 1px solid #f7a401;box-shadow: 4px 3px 14px #f7d798;"
                            alt="">
                    </div>
                    <!-- Feature image end -->
                </div>
                <div class="col-md-7 col-sm-7  pull-left">
                    <!-- Feature entry start -->
                    <div class="feature-entry">
                        <h5 class="mb-3 mt-md-0 mt-4">PRACTICAL EDUCATION FOR THE NEW AGE</h5>

                        <p>
                            At Accountants Ki Pathshala, our mission is to provide practical courses in Accounting, Finance,
                            and Taxation tailored for the younger generation. These courses aim to fill the gap left by
                            traditional classroom teachings, offering insights that have often been overlooked. While our
                            courses don't introduce groundbreaking concepts, they are meticulously designed to
                            comprehensively cover all aspects relevant to any industry.

                            Recognizing the indispensable role of accountants in every business organization, our courses
                            are crafted to be the backbone of a company, akin to the tagline "ORGANISATION KA LIC" in the
                            iconic LIC slogan, "Zindagi ke Sath Bhi or Zindagi ke Baad bhi." Just as LIC is synonymous with
                            life insurance, accountants are integral to a company's journey from inception to legacy.

                            In the contemporary landscape, the demand for accountants has surged, with experienced
                            professionals commanding higher pay scales and fostering enduring relationships with
                            organizations. To address this evolving landscape, we have developed a range of courses catering
                            to accountants, focusing on their needs in the realms of Accounts, Finance, and Taxation. Join
                            us at Accountants Ki Pathshala and embark on a journey of practical, forward-looking education.
                        </p>

                    </div>
                    <!-- Feature entry end -->
                </div>

            </div>
        </div>


        <div class="container mt-5">
            <div class="row m-0">

                <div class="col-md-7 col-sm-7  pull-left">
                    <!-- Feature entry start -->
                    <div class="feature-entry">
                        <h5 class="mb-3 ">CA Ki STOCK MARKET: Navigating the New Era of Financial Prudence</h5>

                        <p>
                            The Indian Stock Market is experiencing a surge in interest post-COVID-19, as the new age
                            generation shifts from seeking risk-free returns to embracing diversified portfolios. This
                            transformation has given rise to numerous Fininfluences communities, but amidst the growth,
                            challenges have emerged. Some platforms share irrelevant information, while others mislead
                            traders and investors, resulting in significant financial losses.

                            Recognizing these pitfalls, we observed the proliferation of both registered and unregistered
                            advisory services, along with the sale of so-called "STRATEGY" educational content, all with a
                            common objective to exploit hard-earned money. In response to this scenario, we have
                            meticulously developed multiple courses tailored to individual needs.

                            In our courses, we refrain from selling strategies or running advisory services. Instead, we
                            guide you step by step in your trading journey, offering distinct courses for both traders and
                            investors. Live support is provided at every stage of your investment decisions, facilitated by
                            experts and trusted professionals. All of this is made available at affordable prices, ensuring
                            financial education that empowers without exploitation.
                        </p>

                    </div>
                    <!-- Feature entry end -->
                </div>
                <div class="col-md-5 col-sm-5 pull-right">
                    <!-- Feature image start -->

                    <div class="feature-image wow fadeInRight">
                        <img src="{{ url('images/1.png') }}"
                            style="border-radius:0%; border: 1px solid #f7a401;box-shadow: 4px 3px 14px #f7d798;"
                            alt="">
                    </div>
                    <!-- Feature image end -->
                </div>
            </div>
        </div>
    </section>

    <!-- our organization start -->
    <section id="organization" class="changed my-5">
        <div class="col-md-12 pt-4 mb-4 text-black d-flex justify-content-center">
            <h2 class="mb-4 pageTitle position-relative text-center"> <span class="position-relative d-block">OUR
                    ORGANIZATION</span></h2>
        </div>
        <div class="container">
            <div class="row m-0">

                <div class="col-md-12 col-sm-12  ">
                    <!-- Feature entry start -->
                    <div class="feature-entry">


                        <p>
                            Welcome to Accountants Ki Pathshala, your premier destination for holistic education in
                            accounting, finance, taxation, and investment. More than just an educational platform, we are
                            your one-stop solution for all professional development needs. Our philosophy emphasizes
                            practical learning to bridge the gap between theory and industry demands. Our courses cover the
                            spectrum of accounts, finance, and taxation, equipping individuals for any business scenario.
                            <br><br>
                            Navigating the post-COVID-19 financial landscape is essential, and our CA Ki Stock Market
                            courses provide step-by-step guidance, addressing challenges faced by the new generation. Our
                            experienced mentors, CA Paras Muradia and CA Neha Wahi, bring over 12 years of expertise,
                            shaping Accountants Ki Pathshala into a trusted educational platform.
                            <br><br>
                            Participate in our webinars and workshops for valuable insights into GST, Income Tax, Accounts,
                            Tally, and Trading. These sessions act as previews to our comprehensive courses, offering a
                            glimpse into relevant topics without promotional distractions. Empower your professional journey
                            with practical knowledge at Accountants Ki Pathshala. Explore a world of learning, mentorship,
                            and skill development.

                        </p>

                    </div>
                    <!-- Feature entry end -->
                </div>

            </div>
        </div>
    </section>
    <!-- our organization end -->

    <section id="faq" class="my-4">
        <div class="col-md-12 pt-4 mb-4 text-black d-flex justify-content-center">
            <h2 class="mb-4 pageTitle position-relative"> <span class="position-relative d-block">FREQUENTLY ASKED
                    QUESTIONS </span></h2>
        </div>
        <div class="container">
            <div class="faq-container">
                @foreach ($faqs as $faq)
                    <div class="faqs">

                        <div class="faq-head">
                            <p class="m-0 text-start">{{ $faq->title }}</p>
                        </div>
                        <div class="faq-content allCandidita_details">
                            <p>{{ $faq->desc }}
                            </p>
                        </div>
                    </div>
                @endforeach


            </div>
        </div>
    </section>


    <section id="testimonials" class="home-testimonial">
        <div class="container-fluid">
            <div class="row d-flex justify-content-center testimonial-pos">

                <div class="col-md-12 pt-4 mb-4 text-black d-flex justify-content-center">
                    <h2 class="mb-4 pageTitle position-relative"> <span
                            class="position-relative d-block">TESTIMONIALS</span></h2>
                </div>

            </div>
            <section class="home-testimonial-bottom">
                <div class="container testimonial-inner">
                    <div class="row d-flex justify-content-center  testimonial_innerIn">
                        <div class="col-md-4 style-3">
                            <div class="tour-item ">
                                <div class="tour-desc bg-white">
                                    <div class="tour-text color-grey-3 text-center">&ldquo;Accounting ki Pathsala has been
                                        a game-changer for me! The courses are so well-structured and
                                        insightful. Thanks a ton!&rdquo;</div>
                                    <!---  <div class="d-flex justify-content-center pt-2 pb-2"><img class="tm-people" src="https://images.pexels.com/photos/6625914/pexels-photo-6625914.jpeg" alt=""></div> ---->

                                    <div class="link-name d-flex justify-content-center"> Alisha Sharma</div>
                                    <div class="link-position d-flex justify-content-center">Student</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 style-3">
                            <div class="tour-item ">
                                <div class="tour-desc bg-white">
                                    <div class="tour-text color-grey-3 text-center">&ldquo;Kudos to Accounting ki Pathsala
                                        for their exceptional courses. I've gained practical skills that have
                                        immensely boosted my career.&rdquo;</div>
                                    <div class="link-name d-flex justify-content-center">Raj Singh</div>
                                    <div class="link-position d-flex justify-content-center">Student</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 style-3">
                            <div class="tour-item ">
                                <div class="tour-desc bg-white">
                                    <div class="tour-text color-grey-3 text-center">&ldquo;I can't express how grateful I
                                        am to Accounting ki Pathsala. The courses are a perfect blend of theory
                                        and real-world applications.&rdquo;</div>

                                    <div class="link-name d-flex justify-content-center">Priya Kapoor</div>
                                    <div class="link-position d-flex justify-content-center">Student</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 style-3">
                            <div class="tour-item ">
                                <div class="tour-desc bg-white">
                                    <div class="tour-text color-grey-3 text-center">&ldquo;A special thanks to Accounting
                                        ki Pathsala for helping me navigate the complexities of finance. The
                                        courses are a gem, and I feel more confident in my skills&rdquo;</div>

                                    <div class="link-name d-flex justify-content-center">Priyanka Patel</div>
                                    <div class="link-position d-flex justify-content-center">Student</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
    </section>
@endsection
