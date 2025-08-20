@extends('users.layouts.app')

@section('content')
 <style>
   .square {
    padding: 20px;
    background-color: #f8b739;
    margin: 10px;
    border-radius: 15px;
   }
 
</style>
<div class="container">
<div class="row mt-3">
        <div class="col-5 square" style="background-color:#f8b739">
            <h1>{{$course_count}}</h1> Course Purchased
        </div>
        <!--<div class="col-5 square" style="background-color:#3EF209">
             <h1>4</h1> Task Assigned
        </div> -->
  		<div class="col-6">
  
  		</div>
    </div>
 @php
    $user = Auth::user();
@endphp
  <div class="row gutters-sm mt-3">
    <div class="col-md-4 mb-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex flex-column align-items-center text-center">
            <img src="{{url('user_profile/'.$user->profile)}}" alt="" class="rounded-circle" width="100">
            <div class="mt-3">
              <h4>{{$user->name}}</h4>
             <!-- <p class="text-secondary mb-1">{{$user->phone}}</p> -->
              
              <a href="{{url('purchased-courses')}}" class="btn btn-primary">View Courses</a>
              <a href="{{url('edit-profile')}}" class="btn btn-outline-primary">Edit Profile</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-8">
      <div class="card mb-3">
        <div class="card-body">
          <div class="row">
            <div class="col-sm-3">
              <h6 class="mb-0">Full Name</h6>
            </div>
            <div class="col-sm-9 text-secondary">
              {{$user->name}}
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-sm-3">
              <h6 class="mb-0">Email</h6>
            </div>
            <div class="col-sm-9 text-secondary">
              {{$user->email}}
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-sm-3">
              <h6 class="mb-0">Phone</h6>
            </div>
            <div class="col-sm-9 text-secondary">
              {{$user->phone}}
            </div>
          </div>
          <hr>
          
          <hr>
          <!--<div class="row">
            <div class="col-sm-12">
              <a class="btn btn-info " target="__blank" href="https://www.bootdey.com/snippets/view/profile-edit-data-and-skills">Edit</a>
            </div>
          </div> -->
        </div>
      </div>

     </div>
     </div>
     </div> 
</div>
@endsection