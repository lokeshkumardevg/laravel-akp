<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchasedCourse;
use App\Models\Playlist;
use App\Models\User;
use Auth;
class UserController extends Controller
{
    //


    public function dashboard(){
      $data['course_count'] = PurchasedCourse::where('user_id',Auth::user()->id)->count();
        return view('users.dashboard',$data);
    }


    public function viewCourses(Request $request){

        $data['courses'] = PurchasedCourse::with('course.instructor')->where('user_id',Auth::user()->id)->get();
       
        return view('users.courses.courses',$data);
    }

    public function coursePlaylist(Request $request,$id){

        $course_check = PurchasedCourse::where('course_id',$id)->where('user_id',Auth::user()->id)->first();
        if(empty($course_check)){
            return redirect('/dashboard')->with('error','Please Purchase this Course');
        }
      	
		
        $data['playlists'] = Playlist::where('course_id',$id)->with('course')->get();
      
      	if($request->has('video_id')) {
                $data['play'] = Playlist::where('video_id',$request->video_id)->with('course')->first();
         }else{
        		$data['play'] = $data['playlists'][0] ?? null;
        }
        return view('users.courses.playlist',$data);
    }

    public function changePassword(Request $request){

    }

    public function viewProfile(){
    
    }
	
  	public function editProfile(Request $request){
    
    	if ($request->isMethod('get')) {
      		$data['user'] = User::find(Auth::user()->id);
            return view('users.edit_profile',$data);
        }
        else if ($request->isMethod('post')) {
        $request->validate([
            'name' => 'required',
            'email' => 'required'
        ]);

        $user = User::find(Auth::user()->id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        if ($request->hasFile('profile')) {
          $image = $request->file('profile');

          // Generate a unique name for the image
          $imageName = time() . '.' . $image->getClientOriginalExtension();
		  $uploadPath = public_path('user_profile');

          // Create the folder if it doesn't exist
          if (!is_dir($uploadPath)) {
              mkdir($uploadPath, 0777, true);
          }
          // Move the uploaded image to the storage path (public/uploads)
          $image->move($uploadPath, $imageName);
          $user->profile = $imageName;
        }
        $user->save();
        return redirect('edit-profile')->with('message','Profile updated Successfully');
        }
    }

}
