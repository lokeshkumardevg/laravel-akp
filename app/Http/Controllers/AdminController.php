<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\FAQ;
use App\Models\Package;
use App\Models\Instructor;
use App\Models\Playlist;
use App\Models\FrontVideo;
use App\Models\User;
use App\Models\PurchasedCourse;
class AdminController extends Controller
{
    //

    public function dashboard(){
        $data['course_count'] = Course::count();
        $data['user_count'] = User::where('user_type','!=','1')->orWhereNull('user_type')->count();
       


        $data['total_sale'] = PurchasedCourse::sum('price');

        return view('admin.dashboard',$data);
    }

    public function ViewCourses(){
        $courses = Course::all();
        return view('admin.courses.allcourses')->with('courses',$courses);   
    }

    public function deleteCourse($id){
        $course = Course::find($id);
        if(!$course){
            return redirect('/admin/courses')->with('error','Course Not Exist');
        }
        
        $course->delete();
        return redirect('/admin/courses')->with('message','Course Deleted Successfully');
    }
    
    public function deletePlaylist($id){
        $playlist = Playlist::find($id);
        if(!$playlist){
            return redirect('/admin/courses')->with('error','Video Not Exist');
        }
        $course_id = $playlist->course_id;
        $playlist->delete();
        return redirect('/admin/view-playlist/'.$course_id)->with('message','Course Deleted Successfully');
    }
    
    public function deleteUser($id){
        $user = User::find($id);
        if(!$user){
            return redirect('/admin/users')->with('error','User Not Exist');
        }
        // $course_id = $playlist->course_id;
        $user->delete();
        return redirect('/admin/users')->with('message','User Deleted Successfully');
    }
    
    public function AddCourse(Request $request){
        if ($request->isMethod('get')) {
            $data['packages'] = Package::all();
            $data['instructors'] =Instructor::all();
            if($request->has('course_id')) {
                $data['course'] = Course::find($request->course_id);
                return view('admin.courses.edit_course',$data); 
            }
            
            
            return view('admin.courses.add_course',$data);
        } elseif ($request->isMethod('post')) {
            $request->validate([
                'title' => 'required',
                'desc' => 'required',
                // 'image' => 'required',
                'validity'=>'required',
                'price'=>'required'
            ]);
			
            //dd($request->all()); 
            if($request->has('id')){
                $course = Course::find($request->id);
            }else{
                $exist = Course::where('title',$request->title)->first();
                if($exist){
                    return redirect('/admin/create-course')->with('error','Course Already Exist');
                }
                $course = new Course();
            }

                 if ($request->hasFile('image')) {
                    $image = $request->file('image');
           
                   // Generate a unique name for the image
                   $imageName = time() . '.' . $image->getClientOriginalExtension();
           
                   // Move the uploaded image to the storage path (public/uploads)
                   $image->move(public_path('course'), $imageName);
                   $course->image = $imageName;
               }
               
            $course->title = $request->title;
            $course->desc= $request->desc;
            $course->validity = $request->validity;
          	$course->duration = $request->duration;
          $course->cat_id = $request->cat_id;
          $course->inst_id = $request->inst_id;
          $course->scheduled_date = $request->scheduled_date;
          	$course->terms_of_sessions = $request->terms_of_sessions;
            $course->topic_covered= $request->topic_covered;
            $course->offer_price = $request->offer_price;
          	$course->intro_video = $request->intro_video;
            $course->price = $request->price;
            $course->save();

            return redirect('/admin/courses')->with('message','Course created successfully');
        
        }
    }

    
    public function AddCourseVideo(Request $request,$id){
        if ($request->isMethod('get')) {
            $data['id'] = $id;
            if($request->has('video_id')) {
                $data['playlist'] = Playlist::find($request->video_id);
                return view('admin.course_playlist.edit_playlist',$data); 
            }
            
            
            return view('admin.course_playlist.add_playlist',$data);
        } elseif ($request->isMethod('post')) {
            $request->validate([
                // 'course_id' => 'required',
                'title' => 'required',
                'desc' => 'required',
                // 'image' => 'required',
                // 'validity'=>'required',
                // 'price'=>'required'
            ]);

            
            if($request->has('id')){
                $playlist = Playlist::find($request->id);
            }else{
                // $exist = Course::where('title',$request->title)->first();
                // if($exist){
                //     return redirect('/admin/create-course')->with('error','Course Already Exist');
                // }
                $playlist = new Playlist();
            }
			
          
          	if ($request->hasFile('image')) {
                    $image = $request->file('image');
           
                   // Generate a unique name for the image
                   $imageName = time() . '.' . $image->getClientOriginalExtension();
           
                   // Move the uploaded image to the storage path (public/uploads)
                   $image->move(public_path('playlist'), $imageName);
                   $playlist->image = $imageName;
               }
          
            $playlist->title = $request->title;
            $playlist->description= $request->desc;
          	$playlist->video_id = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 4) . mt_rand(1000, 9999);
            $playlist->course_id= $id;
            $playlist->lesson_no = $request->lesson_no;
            $playlist->video_link = $request->video_link;
            $playlist->save();

            return redirect('/admin/view-playlist/'.$id)->with('message','Course Video created successfully');
        
        }
    }


    public function ViewCoursePlaylist($id){
      	$data['course_id'] = $id;
        $data['playlists'] = Playlist::where('course_id',$id)->get();
        return view('admin.course_playlist.playlists',$data);
    }

    public function ViewFaqs(){
        $faqs = FAQ::all();
        return view('admin.faqs.allfaqs')->with('faqs',$faqs);   
    }
    public function AddFaq(Request $request){
        if ($request->isMethod('get')) {
            
            if($request->has('faq_id')) {
                $faq = FAQ::find($request->faq_id);
                return view('admin.faqs.edit_faq')->with('faq',$faq); 
            }
            
            
            return view('admin.faqs.add_faq');
        } elseif ($request->isMethod('post')) {
            $request->validate([
                'title' => 'required',
                'desc' => 'required',
                // 'image' => 'required',
                // 'validity'=>'required',
                // 'price'=>'required'
            ]);

            
            if($request->has('id')){
                $faq = FAQ::find($request->id);
            }else{
                $exist = FAQ::where('title',$request->title)->first();
                if($exist){
                    return redirect('/admin/create-faq')->with('error','FAQ Already Exist');
                }
                $faq = new FAQ();
            }

            $faq->title = $request->title;
            $faq->desc= $request->desc;
            $faq->seq = $request->seq;
            $faq->save();

            return redirect('/admin/faqs')->with('message','FAQ created successfully');
        
        }
    }

    public function deleteFAQ($id){
        $faq = FAQ::find($id);

        if(!$faq){
            return redirect('/admin/faqs')->with('error','No FAQ Found');
        }

        $faq->delete();
        return redirect('/admin/faqs')->with('message','FAQ Deleted Successfully');
    }



    public function ViewUsers(){

        $data['users'] = User::where('user_type','!=','1')->orWhereNull('user_type')->get();

        return view('admin.users.users',$data);
    }

    public function ViewPurchasedCourses(){
        $data['courses'] = PurchasedCourse::with(['course','user'])->get();
        return view('admin.courses.purchased_courses',$data);
    }
  
  	public function viewFrontVideo(){
      $data['videos'] = FrontVideo::all();
      return view('admin.front_video.videos',$data);
      
    }
  
  public function editFrontVideo(Request $request, $id){
    if ($request->isMethod('get')) {
            $data['video'] = FrontVideo::find($id);
            
            
            
            return view('admin.front_video.edit_video',$data);
        } elseif ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required',
                'url' => 'required',
                // 'image' => 'required',
                // 'validity'=>'required',
                // 'price'=>'required'
            ]);
   $video = FrontVideo::find($id);
    
    if(!$video){
    	return redirect('/admin/videos')->with('error','No Video Found');
    }
    
    $video->name = $request->name;
    $video->url = $request->url;
    $video->save();
    return redirect('/admin/videos')->with('message','Video Updated Successfully');
  }
  }
    
}
