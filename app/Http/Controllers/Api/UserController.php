<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PurchasedCourse;
use App\Models\Playlist;
use Auth;
use Exception;
class UserController extends Controller
{
    //

    public function purchasedCourse(){
        try{
            $courses = PurchasedCourse::with('course.instructor')->where('user_id',Auth::user()->id)->get();
        
            return response()->json([
                'status' => true,
                'message' => 'Data fetched Successfully',
                'courses' => $courses
            ], 200);
        }
        catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getProfile(){
        try{
            return response()->json([
                'status' => true,
                'message' => 'Data fetched Successfully',
                'user' => Auth::user()
            ], 200);
        }catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getPlaylist(Request $request,$id){
        try{
            $course_check = PurchasedCourse::where('course_id',$id)->where('user_id',Auth::user()->id)->first();
            if(empty($course_check)){
                return response()->json([
                    'status' => false,
                    'message' => 'Please Purchase this Course',
                ], 200);
            }
            
            
            $data['playlists'] = Playlist::where('course_id',$id)->with('course')->get();
        
            if($request->has('video_id')) {
                    $data['play'] = Playlist::where('video_id',$request->video_id)->with('course')->first();
            }else{
                    $data['play'] = $data['playlists'][0] ?? null;
            }
            return response()->json([
                'status' => true,
                'message' => 'Data fetched Successfully',
                'data' => $data
            ], 200);
            
        }catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

}
