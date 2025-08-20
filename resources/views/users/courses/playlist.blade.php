@extends('users.layouts.app')

@section('content')
<style>
  .Videowrapper .wrapper img{
      width: 80px;
    height: 50px;
    object-fit:cover;
  }
  .wrapper h5{
    margin-left:30px;
  }
</style>
            <div class="container p-0">
                <div class="row m-0">
                    <div class="col-md-8">
                        <div class="videoplayer_wrapper">
                            <div id="video-discription">
                                <iframe src="{{$play->video_link}}"
                                    title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen></iframe>
                              <script src="https://player.vimeo.com/api/player.js"></script>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mt-4 mt-md-0">
                        <div id="v-list" class="video-li">

                            <div class="playlisttitle-right">
                                <h3 class="mb-0"> Our Playlist</h3>
                            </div>

                            <div class="playlist">
                                @foreach($playlists as $playlist)
                                <div class="Videowrapper">


                                    <div class="row my-2 p-1 mx-0  align-items-center">
                                        
                                        <div class="col-2 wrapper p-0">
                                            <img src="{{url('playlist/'.$playlist->image)}}" alt="img">
                                        </div>
                                        <div class="col-9 wrapper">
                                            <a href="{{url('course-playlist/'.$playlist->course->id.'?video_id='.$playlist->video_id)}}" class="active">
                                                <h5>{{ $playlist->title}}</h5>
                                            </a>
                                        </div>

                                    </div>

                                </div>

                                @endforeach
                                 
                            </div>

                        </div>
                    </div>
                </div>
                <div class="discription_tabs">
                    <div class="col-md-8">
                        <div class="innerContainer">
                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-links active" id="pills-home-tab" data-toggle="pill"
                                        data-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                                        aria-selected="true">About</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-links " id="pills-profile-tab" data-toggle="pill"
                                        data-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile"
                                        aria-selected="false">Details</button>
                                </li>

                            </ul>
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                        aria-labelledby="pills-home-tab">
                                        <div class="tab-content_inner  py-4">
                                            <h2 class="fw-bold mt-2">About this course</h2>
                                            <p class="text-justify ">
                                                {{$play->description}}
                                            </p>
                                            
                                            
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                                        aria-labelledby="pills-profile-tab">
                                        <div class="tab-content_inner py-4  ">
                                            <h3>Topics Covered in this Course</h3>
                                            {!!$playlist->course->topic_covered!!}
                                        </div>
                                    </div>

                                </div>
                        </div>
                    </div>
                </div>
            </div>

			<script>
				document.addEventListener('contextmenu', event => event.preventDefault());
              
              	/** TO DISABLE SCREEN CAPTURE **/
                document.addEventListener('keyup', (e) => {
                    if (e.key == 'PrintScreen') {
                        navigator.clipboard.writeText('');
                        alert('Screenshots disabled!');
                    }
                });

                /** TO DISABLE PRINTS WHIT CTRL+P **/
                document.addEventListener('keydown', (e) => {
                    if (e.ctrlKey && e.key == 'p') {
                        alert('This section is not allowed to print or export to PDF');
                        e.cancelBubble = true;
                        e.preventDefault();
                        e.stopImmediatePropagation();
                    }
                });
			</script>                   

        @endsection