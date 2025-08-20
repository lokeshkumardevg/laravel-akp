<style>
  .custom-modal .modal-content {
    border-radius: 15px;
}
  .custom-modal .close{
    	font-size:2rem;
  }
</style>

<footer class="footer" style="background: rgba(247,164,1,0.8);">
        <div class="container">     
            <div class="row m-0">                       
                <div class="col-lg-4 col-sm-4 col-xs-12">
                    <div class="single_footer">
                        <div class="single_footer single_footer_address">
                            <h4>Accountants Ki Pathshala</h4>
                            </div>
                        <div class="address-container mt-3">
                            <div class="company-name">Accountants Ki Pathshala</div>
                            <div class="address-line">KG CH 16/1 Kavi Nagar </div>
                            <div class="address-line">G BLOCK NEAR GURUDWARA </div>
                            <div class="address-line">GHAZIABAD-201002 INDIA</div>
                            <div class="address-line">Phone: +91 96675 20027</div>
                            <div class="address-line">Email:  info@accountantskipathshala.com</div>
                          </div>
                    </div>
                </div><!--- END COL --> 
                <div class="col-md-4 col-sm-4 col-xs-12">
                    <div class="single_footer single_footer_address">
                        <h4>Site Map</h4>
                        <ul>
                            <li><a href="{{url('/#home')}}">Home</a></li>
                            <li><a href="{{url('/#courses')}}">Courses</a></li>
                            <li><a href="{{url('/#stuck')}}">Our mentors </a></li>
                            <li><a href="{{url('/#organization')}}">Our Organization </a></li>
                            <li><a href="{{url('/#faq')}}">Faq</a></li>
                             <li><a href="{{url('/#testimonials')}}">Testimonials </a></li>
                            <li><a href="{{url('/privacy-policy')}}">Privacy Policy</a></li>
                          <!--<li><a href="{{url('login')}}">Login</a></li>-->
                        </ul>
                    </div>
                </div><!--- END COL -->
                <div class="col-md-4 col-sm-4 col-xs-12">
                    <div class="single_footer single_footer_address">
                        <h4>Subscribe</h4>
                        <div class="signup_form">                           
                            <form action="#" class="subscribe">
                                <input type="text" class="subscribe__input" placeholder="Enter Email Address">
                                <button type="button" class="subscribe__btn"><i class="fas fa-paper-plane"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="social_profile">
                        <ul>
                            <li><a href="https://www.facebook.com/share/eEVYfrq6CYJdjr3B/?"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="https://www.youtube.com/channel/UC6J_IQgdFyNLg6BgugO4foQ"><i class="fab fa-youtube"></i></a></li>
                            <li><a href="https://www.instagram.com/accountants_ki_pathshala?igsh=MXduNms4NDFlN3Z1Yg%3D%3D&utm_source=qr"><i class="fab fa-instagram"></i></a></li>
                        </ul>
                    </div>                          
                </div><!--- END COL -->         
            </div><!--- END ROW --> 
            <div class="row">
                <div class="col-lg-12 col-sm-12 col-xs-12">
                    <p class="copyright">Copyright@ <a href="https://accountantskipathshala.com/">accountantskipathshala.com</a> , Designed By KhatuShyam Technologies</p>
                </div><!--- END COL -->                 
            </div><!--- END ROW -->                 
        </div><!--- END CONTAINER -->
    </footer>
	 <div class="custom-modal">
      	<div class="modal fade" id="tenMin" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header text-end">
       
        <button type="button" class="close fs-2 ms-auto" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
         <div class="form-area">
                        <form action="{{url('register')}}" method="post">
                            @csrf
                            <div class="row m-0">
                            <fieldset class="loginblock">
                                <label for="" class="d-block mb-2">Name</label>
                                <div class="inputwrap mb-3">
                                    <input type="text" placeholder="Enter your Name" name="name" class="form-control" required>
                                </div>
                               </fieldset>
                               
                               <fieldset class="loginblock">
                                <label for="" class="d-block mb-2">Email</label>
                                <div class="inputwrap mb-3">
                                    <input type="email" placeholder="Enter your Email" name="email" class="form-control" required>
                                </div>
                               </fieldset>
                               
                               <fieldset class="loginblock">
                                <label for="" class="d-block mb-2">Phone</label>
                                <div class="inputwrap mb-3">
                                    <input type="tel" placeholder="Enter your Phone" name="phone" class="form-control" required>
                                </div>
                               </fieldset>
                               
                               <fieldset class="loginblock">
                                <label for="" class="d-block mb-2">Password</label>
                                <div class="inputwrap mb-3">
                                    <input type="password" placeholder="Enter your Password" name="password" class="form-control" required>
                                </div>
                               </fieldset>
                               <fieldset class="loginblock">
                                <label for="" class="d-block mb-2">Confirm Password</label>
                                <div class="inputwrap mb-3">
                                    <input type="password" placeholder="Confirm Your Password" name="cpassword" class="form-control" required>
                                </div>
                               </fieldset>
                               <div class="loginBtn mt-4">
                                    <button type="submit" class="login_mainBtn">Submit <i class="fas fa-arrow-right mx-1"></i></button>
                               </div>     
                            </div>
                        </form>
                    </div>
      </div>
     
    </div>
  </div>
</div>
      </div>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
   <script src="{{url('frontassets/js/script.js')}}"></script>
<!-- Example using jsDelivr -->
  
	
	<script>

(function(){
	let links =  document.querySelectorAll('.navbar-navv');
var header_nav = document.querySelector('.header_nav');
links.forEach((items)=>{
    items.addEventListener('click',()=>{
        header_nav.classList.remove('active');
    });
});
  

  
  
$('.header_toggle').click(()=>{
  $('.header_nav').addClass('active');
});
$('.cross_iconWrapper').click(()=>{
  $('.header_nav').removeClass('active');
});

})();
      $(".testimonial_innerIn").slick({
   slidesToShow: 3,
   infinite:false,
   slidesToScroll: 1,
   autoplay: true,
    arrows:false,
   autoplaySpeed: 2000,
          responsive: [
      {
        breakpoint: 991,
        settings: {
          slidesToShow: 2,
        }
      },
      {
        breakpoint: 767,
        settings: {
          slidesToShow: 1,
        }
      }
    ],
      dots: true //Boolean
    // arrows: false, Boolean
  });
$(window).scroll(function() {
  var scroll = $(window).scrollTop();
  if (scroll >= 80) {
    $(".header").addClass("fix");
  } else {
    $(".header").removeClass("fix");
  }
});

</script>
    <script>
	
    function displayModal() {
      	 var tenMin = new bootstrap.Modal(document.getElementById('tenMin'));
        tenMin.show();
    }
      
      
      

    function checkAndDisplayModal() {
      const lastPopupTime = localStorage.getItem('lastPopupTime');
      if (!lastPopupTime || (Date.now() - parseInt(lastPopupTime)) >= 600000) {
        displayModal();

        localStorage.setItem('lastPopupTime', Date.now().toString());
      }
    }
      let firstLoad = false;
    document.addEventListener('click', function() {
      if (!firstLoad) {
        firstLoad = true;
        setInterval(checkAndDisplayModal, 600000); // 600,000 milliseconds = 10 minutes
      }
    });
    
    
    $(document).ready(function() {
    $('.faq-container .faqs:nth-child(1) .faq-head')
        .addClass('active')
        .siblings('.faq-content')
        .slideDown();

    $('.faq-head').on('click', function() {
        var $content = $(this).siblings('.faq-content');

        if ($(this).hasClass('active')) {
            $content.slideUp();
        } else {
            $('.faq-content').slideUp();
            $content.slideToggle();
        }

        $(this).toggleClass('active').siblings('.faq-head').removeClass('active');
    });
});

  </script>
  
</body>

</html>