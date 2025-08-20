@extends('users.layouts.app')

@section('content')
 
        <div class="container">
          <div class="row m-0">
            @foreach($courses as $course)
            <div class="col-md-4">
              <article class="courses_wrapper_inner">
                  <div class="article-wrapper">
                    
                      <figure>
                      <img src="{{url('course/'.$course->course->image)}}" alt="" />
                      </figure>
                      <div class="article-body">
                          <h5>{{ $course->course->title }}</h5>
                          <p class="fs-6">
                             {{$course->course->desc}}
                          </p>
                          <!-- <div class="course-prize mb-3">
                             <span class="actual_prize"> <b>₹499</b> </span> <span class="price" style=" text-decoration: line-through; padding-left: 8px;"> ₹ 2999 </span>
                          </div> -->
                          <div class="course-author d-flex  align-items-center gap-2 mb-3">
                                 <img src="{{url('instructor/'.$course->course->instructor->image)}}" alt="{{$course->course->instructor->name}}">
                                 <!-- <img src="https://picsum.photos/id/1011/800/450" alt=""> -->
                                 
                                 <a class="ca-name" href="#">{{$course->course->instructor->name}}</a>
                      </div>
                         <div class="btn-wrapper mt-4 product_details d-flex justify-content-between gap-2">
                             <a href="{{url('/course-playlist/'.$course->course->id)}}" class="watch_now">Watch Video <i class="fas fa-arrow-right" style="margin-left: 5px;"></i></a>
                          
                         </div>
                      </div>
                  </div>
              </article>
             
            </div>
            @endforeach
          </div>
      </div>
@endsection