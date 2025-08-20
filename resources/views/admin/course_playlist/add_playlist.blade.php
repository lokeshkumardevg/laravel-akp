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
              <li class="breadcrumb-item active">Dashboard </li>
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
                <h3 class="card-title">Create New Course Video</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{url('admin/add-playlist/'.$id)}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                <div class="form-group">
                    <label for="exampleInputEmail1">Title</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter Title" name="title" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Description</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter description" name="desc" required>
                  </div>
                   <div class="form-group">
                    <label for="exampleInputEmail1">Image</label>
                    <input type="file" class="form-control" id="exampleInputEmail1" placeholder="Upload Image" name="image" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">Video Link</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Video Link" name="video_link" required>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputPassword1">Lesson No.</label>
                    <input type="number" class="form-control" id="exampleInputPassword1" placeholder="Lesson No." name="lesson_no" required>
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
                  <button type="submit" class="btn btn-primary">Create Course</button>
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