@extends('admin.layouts.app')

@section('content')

<style>
  .add_new.text-end {
    text-align: right;
    margin-right: 15px;
    margin-bottom: 15px;
}
</style>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Course Playlist</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Playlists </li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
<div class="add_new text-end">
      <a href="{{url('admin/add-playlist/'.$course_id)}}" class="addNew_btn btn btn-primary">
      	Add New + 
      </a>
    </div>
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
                    <th>Title</th>
                    <th>Desc</th>
                    <!-- <th>Bank Name</th> -->
                    <!-- <th>Acc. No.</th> -->
                    <!-- <th>Routing No.</th> -->
                    
                    <th>Video Link</th>
                    <th>Lesson no.</th>
                    
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @php
                    $i=1;
                    @endphp

                    @foreach($playlists as $list)
                  <tr>
                    <td>{{$i++}}</td>
                    <td>{{$list->title}}</td>
                    <td>{{$list->description}}
                    </td>
                    
                    <td>{{$list->video_link}}</td>
                    <td>{{$list->lesson_no}}</td>
                    
                    
                   
                    <td>{{($list->status)}}</td>
                    
                    <td>
                        <a href="{{url('admin/edit-playlist/'.$list->course_id.'?video_id='.$list->id)}}"> Edit </a> |
                        <a href="{{url('admin/view-playlist/'.$list->id)}}"> View Playlist </a> |
                        <a href="{{ url('admin/delete-playlist/' . $list->id) }}" onclick="return confirm('Are you sure you want to delete?')">
                            <i class="fa fa-trash"></i> 
                        </a>
                    </td>
                    
                  </tr>
                  @endforeach
                  </tbody>
                  <tfoot>
                  <tr>
                  <th>S. NO.</th>
                    <th>Title</th>
                    <th>Desc</th>
                    <!-- <th>Bank Name</th> -->
                    <!-- <th>Acc. No.</th> -->
                    <!-- <th>Routing No.</th> -->
                    
                    <th>Video Link</th>
                    <th>Lesson no.</th>
                    
                    <th>Status</th>
                    <th>Action</th>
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