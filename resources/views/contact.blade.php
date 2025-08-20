
@extends('layouts.app')

@section('content')
<section id="contact">
        <div class="container">
            <div class="col-md-12 pt-4 mb-4 text-black d-flex justify-content-center">
                <h2 class="my-5  position-relative">Contact Us</h2>
            </div>
            <div class="contact-form">
                  
                        <div class="row m-0">
                                <div class="col-md-6">
                                    <div class="contact-img d-none d-md-block">
                                        <img src="" alt="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <form action=""> 
                                            <label for="" class="d-block mb-2" >Name<sup>*</sup></label>
                                            <div class="inputwrap mb-3">
                                                <input type="text" placeholder="Enter Name" class="form-control">
                                            </div>
                                            <label for="" class="d-block mb-2" >Email<sup>*</sup></label>
                                            <div class="inputwrap mb-3">
                                                <input type="text" placeholder="Enter email" class="form-control">
                                            </div>
                                            <label for="" class="d-block mb-3" >Leave a comment<sup>*</sup></label>
                                            <textarea name="" id="" cols="5" rows="5" class="w-100"></textarea>
                                            <div class="submitBtn_wrapper my-4">
                                                <button type="submit" class="btn btn-primary w-25" style="background-color: #f76102;"> Submit</button>
                                            </div>
                                    </form>
                                </div>    
                        </div>
                    
            </div>
            
        </div>
    </section>

@endsection