
@extends('layouts.app')

@section('content')
 
    <section class="login-page mt-5 pt-5">
        <div class="container-fluid p-0">
            <div class="row m-0">
                <div class="col-md-7">
                    <div class="img-area mb-4 mb-md-0">
                        <img src="{{url('frontassets/images/banner.png')}}" alt="">
                    </div>
                </div>
                <div class="col-md-5 m-auto">
                    <div class="form-area">
                        <form action="{{url('reset-password/'.$token)}}" method="post">
                            @csrf
                            <div class="row m-0">
                               <fieldset class="loginblock">
                                <label for="" class="d-block mb-2">Password</label>
                                <div class="inputwrap mb-3">
                                    <input type="password" placeholder="Enter your Password" name="password" class="form-control" required>
                                </div>
                               </fieldset>
                               <fieldset class="loginblock">
                                <label for="" class="d-block mb-2">Confirm Password</label>
                                <div class="inputwrap mb-3">
                                    <input type="password" placeholder="Enter your Password" name="cpassword" class="form-control" required>
                                </div>
                               </fieldset>
                               
                               <div class="loginBtn my-4">
                                    <button type="submit" class="login_mainBtn">Submit <i class="fas fa-arrow-right mx-1"></i></button>
                               </div>
                               <!--<div class="text-center">-->
                               <!--<a href="{{url('login')}}">Back To Login</a>-->
                               <!--</div>-->
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection