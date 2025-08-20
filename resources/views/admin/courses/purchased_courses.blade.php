@extends('admin.layouts.app')

@section('content')



  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Courses</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Purchased Courses </li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
           

            <div class="card">
              <div class="card-header">
                <h3 class="card-title"></h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>S. NO.</th>
                    <th>User Name</th>
                    <th>User Email</th>   
                    <th>Course Title</th>
                    <th>Price</th>
                    <th>Purchased Date</th>
                    <th>Valid till</th>
                  </tr>
                  </thead>
                  <tbody>
                    @php
                    $i=1;
                    @endphp

                    @foreach($courses as $course)
                  <tr>
                    <td>{{$i++}}</td>
                    <td>{{optional($course->user)->name}}</td>
                    <td>{{optional($course->user)->email}}
                    </td>
                    
                    <td>{{optional($course->course)->title}}</td>
                    <td>{{$course->price}}</td>
                    <td>{{$course->purchased_date}}</td>
                    <td>{{$course->expiry_date}}</td>
                    
                   
                    
                    
                    
                    
                  </tr>
                  @endforeach
                  </tbody>
                  <tfoot>
                  <tr>
                  <th>S. NO.</th>
                    <th>User Name</th>
                    <th>User Email</th>   
                    <th>Course Title</th>
                    
                    <th>Price</th>
                    <th>Purchased Date</th>
                    <th>Valid till</th>
                  </tr>
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

 
@endsection