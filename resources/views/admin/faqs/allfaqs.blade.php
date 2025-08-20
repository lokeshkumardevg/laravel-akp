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
            <h1 class="m-0">FAQs</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">FAQs </li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
<div class="add_new text-end">
      <a href="{{url('create-faq')}}" class="addNew_btn btn btn-primary">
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
                    
                    
                    <th>Sequence</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @php
                    $i=1;
                    @endphp

                    @foreach($faqs as $faq)
                  <tr>
                    <td>{{$i++}}</td>
                    <td>{{$faq->title}}</td>
                    <td>{{$faq->desc}}
                    </td>
                    
                    
                    
                   
                    <td>{{($faq->seq)}}</td>
                    
                    <td>
                        <a href="{{url('admin/edit-faq?faq_id='.$faq->id)}}"> Edit </a> |
                        <a href="{{url('admin/delete-faq/'.$faq->id)}}"> Delete </a>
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
                    
                    
                    <th>Sequence</th>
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