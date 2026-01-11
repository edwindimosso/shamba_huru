<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use App\Models\Gallery;
use App\Models\Contact;
use App\Models\Payment;
use App\Models\sensor_status;


class AdminController extends Controller
{
    public function index()
    {
         if(Auth::id()){
            
            $usertype = Auth()->user()->usertype;

            if($usertype =='user'){
              
                $room = room::all();
                $gallery = gallery::all();
                
                return view('home.index',compact('room','gallery'));
            }

            else if($usertype =='admin'){
                return view('Admin.index');
            }

            else{
                return redirect()->back();
            }
         }
    }
    public function home(){

       
        $room = room::all();

        $gallery = gallery::all();

        return view('home.index',compact('room','gallery'));
    }

    public function create_farm(){
        return view('admin.create_farm');
    }
    
    public function add_farm(Request $request){
       $data = new Room();

       $data->room_title = $request->location;

       $data->description = $request->description;

       $data->price	 = $request->price;

       $data->wifi = $request->available;

       $data->moisture_status = $request->moisture_status;

     
       

       $image= $request->image;

       if ($image){
        $imagename = time().'.'.$image->getClientOriginalExtension();
        
        $request->image->move('room', $imagename);

        $data->image = $imagename;


       }

       $data->save();

       return redirect()->back();



    }
    public function view_farm(){
        $data = Room::all();
        return view('admin.view_farm',compact('data'));
    }

    public function delete_room($id){
        $data= room::find($id);

        $data -> delete();
        return redirect()->back();

    }

    public function update_farm($id){
        $data = room::find($id);

        return view('admin.update_farm',compact('data'));


    }

    public function edit_farm(request $request, $id){
        $data = room::find($id);

        $data-> room_title = $request->location;
        $data-> description = $request->description;
        $data-> price = $request->price;
        $data-> wifi = $request->available;
        $data->moisture_status = $request->moisture_status;
        
        

        $image= $request->image;
        if ($image){
            $imagename = time().'.'.$image->getClientOriginalExtension();
            
            $request->image->move('room', $imagename);
    
            $data->image = $imagename;
    
    
           }

        $data->save();
        return redirect()->back();

    }

    public function bookings(){
        $data=booking::all();

        return view('admin.bookings',compact('data'));
    }

   public function delete_booking($id){
        
        $data = Booking::find($id);

        $data->delete();

        return redirect()->back();

    }

    public function approve_book($id){
        $booking = Booking::find($id);

        $booking->status='Approved';

        $booking->save();
        return redirect()->back();
    }

    public function reject_book($id){
        
        $booking = Booking::find($id);

        $booking->status='rejected';
        
        $booking->save();

        return redirect()->back();

    }

    public function view_gallery(){

        $gallery = Gallery::all();
        return view('admin.gallery',compact('gallery'));
    }

    public function upload_gallery(request $request){

        $data = new Gallery;
             
        $image= $request->image;

       if ($image){

        $imagename =time().'.'.$image->getClientOriginalExtension();
        
        $request->image->move('gallery', $imagename);

        $data->image = $imagename;

        $data->save();

        return redirect()->back();
       }

    }

    public function delete_gallery($id){
        $data = gallery::find($id);

        $data -> delete();
        return redirect()->back();
    }

     public function message(){

        $data = Contact::all();
        return view('admin.message',compact('data'));

    }

    public function delete_message($id){

        $data = Contact::find($id);

        $data -> delete();
        return redirect()->back();
    }

    public function view_payments(){
        $data = Payment::all();
        return view ('admin.payment',compact('data'));
    }

    public function delete_pay($id){
        $data = payment::find($id);

        $data ->delete();
        return redirect()->back();
    }

}


