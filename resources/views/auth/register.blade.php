
@extends('layouts.app')

@section('content')
 
    <section class="login-page mt-3" >
        <div class="container-fluid p-0">
            <div class="row m-0">
                <div class="col-md-7">
                    <div class="img-area">
                        <img src="{{url('frontassets/images/banner.png')}}" alt="">
                    </div>
                </div>
                <div class="col-md-5 m-auto">
                    <div class="form-area">
                        <form action="{{url('register')}}" method="post">
                            @csrf
                            <div class="row m-0">
                            <fieldset class="loginblock">
                                <label for="" class="d-block mb-2">Name</label>
                                <div class="inputwrap mb-3">
                                    <input type="hidden" name="redirect_uri" value="{{ request()->query('redirect_uri') }}">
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
    </section>
@endsection