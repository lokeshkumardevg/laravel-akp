@extends('users.layouts.app')

@section('content')
 
    <div class="container">
        <div class="row">

        <form action="{{url('edit-profile')}}" method="post" enctype= multipart/form-data>
            @csrf
          	<div class="col-12">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{$user->name}}" placeholder="Enter Name">
                </div>
            </div>
          	<div class="col-12">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{$user->email}}" placeholder="Enter Email">
                </div>
            </div>
          	<div class="col-12">
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="tel" class="form-control" id="phone" name="phone" value="{{$user->phone}}" placeholder="Enter Phone">
                </div>
            </div>
          <div class="col-12">
                <div class="form-group">
                    <label for="profile">Profile</label>
                    <input type="file" class="form-control" id="profile" name="profile" value="{{$user->profile}}" placeholder="Upload Profile Picture">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>

        </div>

    </div>
<!-- </div> -->
@endsection