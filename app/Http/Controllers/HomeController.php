<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\Payment;


class HomeController extends Controller
{
    public function farm_details($id){
        $room = Room::find($id);
        return view('home.farm_details',compact('room'));


    }
public function add_booking(request $request, $id){


    $request->validate([

        'startDate' => 'required|date',
        'endDate' => 'date|after:startDate',

    ]);


    $data = new Booking;

    $data->room_id = $id;

    $data->name = $request->name;

    $data->email = $request->email;

    $data->phone = $request->phone;


    $data->start_date = $request->startDate;

   
   
    $data->save();
    return redirect()->back()->with('message', 'Booked Succesfully');

    

}

public function contact(request $request){
    $data = new contact;
     
    $data->name = $request->name;
    $data->email = $request->email;
    $data->phone = $request->phone;
    $data->message = $request->message;
    
    $data->save();
    return redirect()->back()->with('message', 'Message sent.');

}  

public function about_us(){

    return view('home.about_us');
}

public function our_rooms(){
      $room = room::all();
    return view('home.our_rooms',compact('room'));
}

public function mygallery(){
    $gallery = gallery::all();
    return view('home.mygallery',compact('gallery'));
}

public function contact_us(){
    $contact = contact::all();
    return view ('home.contact_us',compact('contact'));
}

public function pay(){

    return view ('home.payment');
}

public function add_payment(request $request){



    $data = new Payment;
    

    $data->email = $request->email;
    $data->phone = $request->phone;
    $data->room_title = $request->location;

    $data->cardName = $request->cardName;

    $data->cardNumber = $request->cardNumber;

    $data->expDate = $request->expDate;
    $data->cvv = $request->cvv;

   
    $data->save();
    return redirect()->back();

    

}



 

}
