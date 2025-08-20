
@extends('layouts.app')

@section('content')
<style>
  .package_page{
   padding-top:100px; 
  }
  .course-prize h5 {
    font-size: 16px;
}
  button.buy-now {
    background-color: #f76102;
    border-radius: 10px;
    box-shadow: rgba(50, 50, 93, .1) 0 0 0 1px inset, rgba(50, 50, 93, .1) 0 2px 5px 0, rgba(0, 0, 0, .07) 0 1px 1px 0;
    color: #fff;
    padding: 12px 20px;
}
</style>
<main class="package_page">
 <section class=" mt-4">
    
    <div class="container">
        <div class="col-md-12 pt-4 mb-4 text-black d-flex justify-content-center">
            <h2 class=" mb-4 pageTitle position-relative"> <span class="position-relative d-block">{{$package->title}}</span></h2>
        </div>
        <div class="description mb-4">
            <p>{{$package->desc}}</p>
            
        </div>
    </div>
    
    

    <div class="priceliting-page" id="courses">
       
        
        <div class="container">
            <h3 class=" mb-5 pageTitle position-relative">Pricing List</h3>
            <div class="row m-0 courses_wrapper">
            @foreach($courses as $course) 
            <div class="col-md-4 ">
                 <article class="courses_wrapper_inner">
                     <div class="article-wrapper">
                         <figure>
                             <img src="{{url('course/'.$course->image)}}" alt="" />
                              <img src="{{url('images/banner1.jpg')}}" alt="" />
                         </figure>
                         <div class="article-body">
                             <h5>{{$course->title}}</h5>
                             <p class="fs-6">
                                {{$course->desc}}
                             </p>
                             <div class="course-prize mb-3">
                                <h5>Scheduled Date:- {{date('d M Y', strtotime($course->scheduled_date))}}</h5>
      							<h5>Duration :- {{$course->duration}} </h5>
                                <span class="actual_prize"> <b>₹ {{$course->offer_price}}</b> </span> <span class="price" style=" text-decoration: line-through; padding-left: 8px;">  {{$course->price}} </span>
                             </div>
                             <div class="course-author d-flex  align-items-center gap-2 mb-3">
                                 <img src="{{url('instructor/'.$course->instructor->image)}}" alt="{{$course->instructor->name}}">
                                <img src="https://picsum.photos/id/1011/800/450" alt="">
                                 
                                 <a class="ca-name" href="#">{{$course->instructor->name}}</a>
                         </div>
                            <div class="btn-wrapper mt-4 product_details d-flex justify-content-between gap-2">
                                <!-- <a href="#" class="buy-know">Buy now</a> -->
                                <a href="{{url('course-detail/'.$course->id)}}" class="product-detailsBtn">Know more</a>
                            </div>
                         </div>
                     </div>
                 </article>
                
             </div>
             @endforeach
             
            </div>
           
 
            </div>
    </div>
 </section>
</main>
    

   

  @endsection