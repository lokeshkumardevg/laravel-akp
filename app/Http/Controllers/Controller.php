<?php

namespace App\Http\Controllers;
use Illuminate\Support\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Course;
use App\Models\FAQ;
use App\Models\PaymentDetail;
use App\Models\Package;
use App\Models\FrontVideo;
// use Request;
use Illuminate\Http\Request;
use Auth;
use Razorpay\Api\Api;
use App\Models\PurchasedCourse;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function index(){
      	$data['video'] = FrontVideo::all();
        $data['packages'] = Package::where('status',1)->orderBy('seq','ASC')->get();
        $data['faqs'] = FAQ::orderBy('seq','ASC')->get();
        return view('index',$data);
    }

    public function contact(){
		return view('contact');
    }

    public function packageDetail(Request $request,$id){
        $data['courses'] = Course::where('cat_id',$id)->with('instructor')->get();
        $data['package'] = Package::find($id);
        return view('package_detail',$data);

    }

    public function courseDetail(Request $request,$id){
        // echo "aaya"; die;
        $data['course'] = Course::find($id);
        $data['order'] = null;
        // $data['package'] = Package::find($id);
        return view('course_detail',$data);
    }


    
    public function buyNowDeprecated(Request $request,$id){
        if(1==1 || Auth::user()){
            $course =Course::find($id);
            if(!$course){
                return redirect('/')->with('error','No Course Found');
            }
          $working_key='5859A4A0CCBA6439CCFB19CB713F025C';//Shared by CCAVENUES
            $access_code='AVHI22KJ67BJ11IHJB';//Shared by CCAVENUES
            $merchant_data='';
          
          	$payment_details['tid'] = strtotime('now');
        $payment_details['merchant_id'] = 2941398;
        $payment_details['order_id'] = '9988';
        $payment_details['amount'] = 200;
        $payment_details['currency'] = 'INR';
        $payment_details['redirect_url'] = url('/response');
        $payment_details['cancel_url'] = url('/response');
        $payment_details['language'] = 'EN';
        $payment_details['billing_name'] = 'Dheeraj Kumar';
        $payment_details['billing_address'] = 'Deoghar';
        $payment_details['billing_city'] = 'Deoghar';
        $payment_details['billing_state'] = 'Jharkhand';
        $payment_details['billing_zip'] = '815357';
        $payment_details['billing_country'] = 'India';
        $payment_details['billing_tel'] = 7494026303;
        $payment_details['billing_email'] = 'singh.dheeraj6303@gmail.com';
          $payment_details['merchant_param1'] = 'Dheeraj Kumar';
        
        $payment_details['integration_type'] = "iframe_normal";
          foreach ($payment_details as $key => $value){
            $merchant_data.=$key.'='.$value.'&';
        }
          $data1['encrypted_data']=$this->encrypt($merchant_data,$working_key);

        $data1['production_url']='https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction&encRequest='.$data1['encrypted_data'].'&access_code='.$access_code;
        // print_r($data1['production_url']); die;
        echo $data1['production_url']; die;
            
        }else{
            return redirect('register')->with('message','Please Login !');
        }
        // echo "aaya"; die;
        // $data['course'] = Course::find($id);
        // $data['package'] = Package::find($id);
        // return view('course_detail',$data);
    }
  
    public function viewPaymentPage(){
        return view('payment');
    }


    public function buyNow($id){
        // $data['course'] = Course::find($id);
        // $data['package'] = Package::find($id);
       if(Auth::user()){
        $data['course'] = Course::find($id);
        if(!$data['course']){
            return redirect('/')->with('error','No Course Found');
        }

        $p_course = PurchasedCourse::where('course_id',$id)->where('user_id',Auth::user()->id)->first();

        if(!empty($p_course)){
            return redirect('purchased-courses')->with('message','Course Already Purchased');
        }

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        $price = (int) (round($data['course']->offer_price * 1.18, 2) * 100);


        // var_dump($price); die;
        // Create a Razorpay order
        $data['order'] = $api->order->create([
            'amount' => $price , // Amount in paise (e.g., 100 rupees = 10000 paise)
            'currency' => 'INR',
            'payment_capture' => 1, // Auto capture
        ]);
        $payment = new PaymentDetail();
        $payment->order_id = $data['order']->id;
        $payment->course_id = $data['course']->id;
        $payment->user_id = Auth::user()->id;
        $payment->save();
        return view('course_detail',$data);
        // Return the Razorpay order ID to your frontend
        // return view('payment', ['order' => $order]);
       }else{
            return redirect('register?redirect_uri='.url('buy-now/'.$id))->with('message','Please Login !');
        }
    }

 public function handlePaymentSuccess(Request $request)
    {
        // dd($request->all());
        // Verify the payment using the Razorpay API
        
        // dd($payment);
        if(isset($request->razorpay_payment_id) && $request->razorpay_payment_id != ''){
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $response = $api->payment->fetch($request->razorpay_payment_id);

            // $response = $payment->capture(array('amount'=>$payment->amount));

            $payment = PaymentDetail::where('order_id',$response['order_id'])->first();
            $payment->payment_id = $response['id'];
            // $payment->course_id = $response['notes']['course_id'];
            
            $payment->amount = $response['amount']/100;
            $payment->currency = $response['currency'];
            $payment->payment_status = $response['status'];
            $payment->payment_method = 'RazorPay';
            $payment->save();

            $p_course = new PurchasedCourse();
            $p_course->user_id = Auth::user()->id;
            $p_course->course_id = $payment->course_id;
            $course = Course::find($payment->course_id);
            $p_course->purchased_date = Carbon::now();
            $p_course->price = $course->price;
            $p_course->expiry_date = Carbon::now()->addMonths($course->validity);
            $p_course->save();
            return redirect('purchased-courses')->with('message','Course Purchased successfully');
        }else{
            // return redirect('/cancel');
        }
        // Handle the payment success logic here

        // return view('payment.success', ['payment' => $payment]);
    }
    
   /*
    * @param1 : Plain String
    * @param2 : Working key provided by CCAvenue
    * @return : Decrypted String
    */
    function encrypt($plainText,$key)
    {
        $key = $this->hextobin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $openMode = openssl_encrypt($plainText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        $encryptedText = bin2hex($openMode);
        return $encryptedText;
    }

    private  function hextobin($hexString) 
    { 
       $length = strlen($hexString); 
       $binString="";   
       $count=0; 
       while($count<$length) 
       {       
           $subString =substr($hexString,$count,2);           
           $packedString = pack("H*",$subString); 
           if ($count==0)
           {
               $binString=$packedString;
           } 
           
           else 
           {
               $binString.=$packedString;
           } 
           
           $count+=2; 
       } 
           return $binString; 
     }
  	/*
    * @param1 : Encrypted String
    * @param2 : Working key provided by CCAvenue
    * @return : Plain String
    */
    private function decrypt($encryptedText,$key)
    {
        $key = hextobin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $encryptedText = hextobin($encryptedText);
        $decryptedText = openssl_decrypt($encryptedText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        return $decryptedText;
    }
  	public function response(Request $request){
      
          $workingKey='5859A4A0CCBA6439CCFB19CB713F025C';		//Working Key should be provided here.
      $encResponse=$request->encResp;			//This is the response sent by the CCAvenue Server
      $rcvdString=$this->decrypt($encResponse,$workingKey);		//Crypto Decryption used as per the specified working key.
      $order_status="";
      $decryptValues=explode('&', $rcvdString);
      $dataSize=sizeof($decryptValues);
      $payment_detail = new PaymentDetail();
      $payment_detail->user_id = Auth::user()->id;
      $payment_detail->response = $rcvdString;
      $payment_detail->save();
	dd($decryptValues);
      for($i = 0; $i < $dataSize; $i++) 
      {
          $information=explode('=',$decryptValues[$i]);
          if($i==3)	$order_status=$information[1];
      }

      if($order_status==="Success")
      {
        $p_course = new PurchasedCourse();
        $p_course->user_id = Auth::user()->id;
        $p_course->course_id = $id;
        $p_course->purchased_date = Carbon::now();
        $p_course->price = $course->price;
        $p_course->expiry_date = Carbon::now()->addMonths($course->validity);
        $p_course->save();
        return redirect('purchased-courses')->with('message','Course Purchased successfully');
          echo "<br>Thank you for shopping with us. Your credit card has been charged and your transaction is successful. We will be shipping your order to you soon.";

      }
      else if($order_status==="Aborted")
      {
          echo "<br>Thank you for shopping with us.We will keep you posted regarding the status of your order through e-mail";

      }
      else if($order_status==="Failure")
      {
          echo "<br>Thank you for shopping with us.However,the transaction has been declined.";
      }
      else
      {
          echo "<br>Security Error. Illegal access detected";

      }
    }
  
}
