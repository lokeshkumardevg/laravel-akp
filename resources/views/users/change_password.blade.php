@extends('users.layouts.app')

@section('content')
 
    <div class="container">
        <div class="row">

        <form action="{{url('change-password')}}" method="post">
            @csrf
            <div class="col-12">
                <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" class="form-control" id="exampleInputPassword1" name="password" placeholder="Password">
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label for="exampleInputPassword1">Confirm Password</label>
                    <input type="password" class="form-control" id="exampleInputPassword1" name="cpassword" placeholder="Confirm Password">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>

        </div>

    </div>
<!-- </div> -->
@endsection