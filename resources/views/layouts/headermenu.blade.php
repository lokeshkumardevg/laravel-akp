<div class="header_wrapper">
        <header class="header">
           
            <div class="bottom_heaer">
                <div class="container">
                    <div class="bottom_header_inner d-flex justify-content-between align-items-center">
                        <div class="logo_area">
                            <a href="{{url('/')}}" class="text-decoration-none">
                              <img src="{{url('frontassets/images/logo_template_concept._Economic_finance_investment_sign._Business_symbol._Arrows_recycle_and_infographic_bar-removebg-preview.png')}}" alt="logo" loading="lazy">
                            </a>
                        </div>
                  
                       
                        <div class="header_toggle d-block cursor-pointer">
                            <i class="fas fa-bars humbergIcon"></i>
                          
                        </div>
                    </div>
                </div>
            </div>
            
        </header>

    </div>
    <div class="header_nav ">
        
        <nav class="nav position-relative d-block">
            <ul class="navbar-navv  d-flex ">
                <li>
                    <div class="cross_iconWrapper">
                        <i class="fas fa-times"></i>
                    </div>
                </li>
                <li class="nav-item ">
                    <a class="nav-link marg_Header active" aria-current="page" href="{{url('/#home')}}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link marg_Header" href="{{url('/#courses')}}">Courses</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link marg_Header" href="{{url('/#testimonials')}}">Testimonials </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link marg_Header" href="{{url('/#faq')}}">Faq</a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link marg_Header" href="{{url('appointment')}}">Consultency</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link marg_Header" href="{{url('contact-us')}}">Contact Us</a>
                </li>
                <li class="nav-item">
                  	@if(Auth::user())
                  	<a class="nav-link marg_Header" href="{{url('dashboard')}}">My Account</a>
                  	@else
                    <a class="nav-link marg_Header" href="{{url('login')}}">Login</a>
                  	@endif
                </li>
                <!-- <li class="nav-item header_button mt-4 d-md-none">
                    <a class="primary-btn text-decoration-none text-white" href="{{url('login')}}">Login</a>
                </li> -->
            </ul>
        </nav>
    </div>