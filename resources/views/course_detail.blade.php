
@extends('layouts.app')

@section('content')
<style>
  .feature-entry ol {
    padding-left: 20px;
}

.feature-entry ol li {
    line-height: 1.8;
}
  .product_details a {
    padding: 10px 20px;
    background: #f76102;
    color: #fff;
    border-radius: 4px;
    transition:0.5s all ease-in-out;
}
   .product_details a:hover{
   	   color: #000;
  }
  .page_starter{
    padding-top:120px;
  }
  .first-course_video {
    max-width: 600px;
    margin: 20px auto;
    
}
   .first-course_video  iframe{
     border-radius:12px;
     border:4px solid #f76102;
  }
   .buy-now {
    background-color: #f76102;
    border-radius: 10px;
    box-shadow: rgba(50, 50, 93, .1) 0 0 0 1px inset, rgba(50, 50, 93, .1) 0 2px 5px 0, rgba(0, 0, 0, .07) 0 1px 1px 0;
    color: #fff;
    padding: 12px 20px;
}
   
</style>
<main>
		<section class="container mt-4 page_starter">
    <div class="col-md-12 pt-4 text-black d-flex justify-content-center">
        <h2 class=" mb-4 pageTitle position-relative"> <span class="position-relative d-block">{{$course->title}}</span></h2>
    </div>
          <div class="first-course_video">
          		<div class="videowWrapper">
                        <iframe width="100%" height="315" src="https://www.youtube.com/embed/ETLCo9D0WmQ"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                      </div>
          </div> 
          
    <div class="description">
        <div class="feature-entry">
            <h3 class="fw-bold">Topics Covered in our Course :</h3>
            
			{!!$course->topic_covered!!}

<p>{{$course->desc}}</p>    
 
  <h3 class="fw-bold">Terms of Sessions:-</h3>        
         {!!$course->terms_of_sessions!!} 

</div>
      <h5>Scheduled Date:- {{date('d M Y', strtotime($course->scheduled_date))}}</h5>
      <h5>Duration :- {{$course->duration}} </h5>
        <div class="product_details my-4">
            <!-- <a href="{{url('buy-now/'.$course->id)}}" clxass="buy-know">BUY NOW &#8377; <del> {{$course->price}}</del> &nbsp;&nbsp; {{$course->offer_price}}</a> -->
          <!-- <form id="buyNowForm" action="{{ url('buy-now') }}" method="POST"> -->
            <!-- @csrf -->
            <!-- Add your form fields here -->
            <!-- <input type="hidden" name="course_id" value="{{ $course->id }}"> -->
            <!-- <input type="hidden" name="price" value="{{ $course->price }}"> -->
             <input type="hidden" name="status" value="1"> 
            <!-- Add more hidden fields if needed -->

            <a type="button"  href="{{url('buy-now/'.$course->id)}}" class="buy-now" >BUY NOW @ &#8377;  {{ $course->offer_price }}  &#8377; <del> {{$course->price}}</del></a>
        <!-- </form> -->
        <!-- onclick="submitBuyNowForm()" -->
        </div>
    </div>
    @if($order)
    <form id="checkout_form" action="{{ route('payment.success') }}" method="POST" class="d-none">
        @csrf
        <script src="https://checkout.razorpay.com/v1/checkout.js"
                data-key="{{ env('RAZORPAY_KEY') }}"
                data-amount=100
                data-currency="INR"
                data-order_id="{{ $order->id }}"
                
                data-name="Accounting Ki Pathshala"
                data-description="Razorpay payment"
                data-image="url('frontassets/images/logo_template_concept._Economic_finance_investment_sign._Business_symbol._Arrows_recycle_and_infographic_bar-removebg-preview.png')"
                data-theme.color="#ff7529">
        </script>
        <input type="hidden" name="order_id" value="{{ $order->id }}">
    </form>
   @endif
 </section>
</main>


@if($order)
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<Script>

   $(document).ready(function() {
        // Your jQuery code here
        $('#checkout_form').submit();
    });
</script>
@endif
<script>
        function submitBuyNowForm() {
            // Serialize form data
             $('#checkout_form').submit();

            // Specify the URL to submit the form data to
            // var postUrl = '{{ url('buy-now/'.$course->id) }}';

            // Send POST request
            // $.ajax({
            //     type: 'POST',
            //     url: postUrl,
            //     data: formData,
            //     success: function(response){
                    // Handle success response if needed
                //     console.log(response);
                //     window.location.href=response;
                // },
                // error: function(error){
                    // Handle error if needed
            //         console.error(error);
            //     }
            // });
        }
</script>

@endsection