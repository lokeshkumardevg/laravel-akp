@extends('admin.layouts.app')

@section('content')



  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Edit Course </li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-12">
        <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Edit Course</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{url('admin/create-course')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                <div class="form-group">
                        <label for="exampleFormControlSelect1">Select Category</label>
                        <select class="form-control" id="exampleFormControlSelect1" name="cat_id">
                            @foreach($packages as $package)
                              <option value="{{$package->id}}" {{ ($course->cat_id == $package->id) ? 'selected' : '' }}>{{$package->title}}</option>
                            @endforeach
                        </select>
                   </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Title</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" value="{{$course->title}}" placeholder="Enter Title" name="title" required>
                  </div>
                  <input type="hidden" value="{{$course->id}}" name="id"/>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Description</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter email" value="{{$course->desc}}" name="desc" required>
                  </div>
                  <div class="form-group">
                        <label for="exampleFormControlSelect1">Select Instructor</label>
                        <select class="form-control" id="exampleFormControlSelect1" name="inst_id">
                            @foreach($instructors as $inst)
                              <option value="{{$inst->id}}" {{ ($course->cat_id == $inst->id) ? 'selected' : '' }}>{{$inst->name}}</option>
                            @endforeach
                        </select>
                   </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">Topis Covered</label>
                    <textarea class="summernote" name="topic_covered" required> {{$course->topic_covered}}
              </textarea >
                  </div>
                  
                  <div class="form-group">
                    <label for="exampleInputPassword1">Terms of Sessions</label>
                    <textarea class="summernote" name="terms_of_sessions" required> {{$course->terms_of_sessions}}
              </textarea>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Image</label>
                    <input type="file" class="form-control" id="exampleInputEmail1" placeholder="Upload Image" name="image" >
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">Validity (in months)</label>
                    <input type="number" class="form-control" id="exampleInputPassword1" placeholder="Validity" name="validity" value="{{$course->validity}}" required>
                  </div>
                    <div class="form-group">
                    <label for="exampleInputPassword1">Duration </label>
                    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Duration" name="duration" value="{{$course->duration}}" required>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputPassword1">Price (in INR)</label>
                    <input type="price" class="form-control" id="exampleInputPassword1" placeholder="Price" name="price" value="{{$course->price}}" required>
                  </div>
                    <div class="form-group">
                    <label for="exampleInputPassword1">Offer Price (in INR)</label>
                    <input type="number" class="form-control" id="exampleInputPassword1" placeholder="Offer Price" name="offer_price" value="{{$course->offer_price}}" required>
                  </div>
                  
                  <div class="form-group">
                    <label for="exampleInputPassword1">Intro Video Link</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Intro Video Link" name="intro_video" value="{{$course->intro_video}}" required>
                  </div>
                    
                    <div class="form-group">
                    <label for="exampleInputPassword1">Scheduled Date</label>
                    <input type="date" class="form-control" id="exampleInputPassword1" placeholder="Select Scheduled Date" name="scheduled_date" value="{{$course->scheduled_date}}" required>
                  </div>
                  <!-- <label for="exampleInputPassword1"></label> -->
                  <!-- <div class="form-group">
                        <label for="exampleFormControlSelect1">Select User Type</label>
                        <select class="form-control" id="exampleFormControlSelect1" name="user_type">
                            <option value="2">Sales</option>
                            <option value="3">Technical</option>
                        </select>
                   </div> -->
                  <!-- <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="exampleCheck1">
                    <label class="form-check-label" for="exampleCheck1">Check me out</label>
                  </div> -->
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Edit Course</button>
                </div>
              </form>
            </div>
            <!-- /.card -->
          <!-- ./col -->
        </div>
</div>
        <!-- /.row -->
        <!-- Main row -->
      
        <!-- /.row (main row) -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->


@endsection