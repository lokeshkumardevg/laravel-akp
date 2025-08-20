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
              <li class="breadcrumb-item active">Courses </li>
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
                    <th>Name</th>
                    <th>Email</th>
                    <!-- <th>Bank Name</th> -->
                    <!-- <th>Acc. No.</th> -->
                    <!-- <th>Routing No.</th> -->
                    
                    <th>Phone</th>
                    <!-- <th>Price</th>
                    <th>Validity</th>
                    <th>Status</th> -->
                     <th>Action</th> 
                  </tr>
                  </thead>
                  <tbody>
                    @php
                    $i=1;
                    @endphp

                    @foreach($users as $user)
                  <tr>
                    <td>{{$i++}}</td>
                    <td>{{$user->name}}</td>
                    <td>{{$user->email}}
                    </td>
                    
                    <td>{{$user->phone}}</td>
                    
                    <td>
                        
                        
                        <a href="{{ url('admin/delete-user/' . $user->id) }}" onclick="return confirm('Are you sure you want to delete?')">
                            <i class="fa fa-trash"></i> 
                        </a>
                    </td>
                    
                    
                  </tr>
                  @endforeach
                  </tbody>
                  <tfoot>
                  <tr>
                  <th>S. NO.</th>
                    <th>Name</th>
                    <th>Email</th>
                    <!-- <th>Bank Name</th> -->
                    <!-- <th>Acc. No.</th> -->
                    <!-- <th>Routing No.</th> -->
                    
                    <th>Phone</th>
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