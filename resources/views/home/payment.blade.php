<!DOCTYPE html>
<html lang="en">
   <head>
      @include('home.css')

      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

      <style>
     



.container{
  
  justify-content: center;
  align-items: center;
  
  min-height: 100vh;
}

.container form{
  margin:auto;
  padding:20px;
  width:900px;
  background: #fff;
  box-shadow: 0 5px 10px rgba(0,0,0,.1);
}

.container form .row{
  display: flex;
  flex-wrap: wrap;
  gap:15px;
}

.container form .row .col{
  flex:1 1 250px;
}

.container form .row .col .title{
  font-size: 20px;
  color:#333;
  padding-bottom: 5px;
  text-transform: uppercase;
}

.container form .row .col .inputBox{
  margin:15px 0;
}

.container form .row .col .inputBox span{
  margin-bottom: 10px;
  display: block;
}

.container form .row .col .inputBox input{
  width: 70%;
  border:1px solid #ccc;
  border-radius:50px;
  padding:10px 15px;
  font-size: 15px;
  text-transform: none;
  text-align:center;
}

.container form .row .col .inputBox input:focus{
  border:1px solid #000;
}

.container form .row .col .flex{
  display: flex;
  gap:15px;
}

.container form .row .col .flex .inputBox{
  margin-top: 5px;
}

.container form .row .col .inputBox img{
  height: 34px;
  margin-top: 5px;
  text-align:center;
  filter: drop-shadow(0 0 1px #000);
}


.container form .submit-btn{
  width: 30%;
  text-align:center;
 
  font-size: 17px;
  background: #27ae60;
  color:black;
  margin-top: 5px;
  cursor: pointer;
  border-radius:50px;
}

.container form .submit-btn:hover{
  background: #2ecc71;
}
.pay{
  background-color:black;
  color:black;
  padding-top:30px;
  font-weight:bold;

}.submit-btn{
  text-align:center;
  padding:9px;
}
.title{
  text-align:center;
  font-weight:bold;
  color:black;
}
span{
  
}
    </style>

   </head>
   <!-- body -->
   <body class="main-layout">
      <!-- loader  -->
      <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#"/></div>
      </div>
      <!-- end loader -->
      <!-- header -->
      <header>
     @include('home.header')            
      </header>
      <div class="pay">
     <div class="container">

    <form action="{{url('add_payment')}}" method="Post" enctype="multipart/form-data">
      @csrf
    <div class="row">

    <div class="col">
      

            <h3 class="title">ENTER YOUR CRIDENTIALS</h3>

            <div style="text-align:center" class="inputBox">
                <span>Please use</span>
                <img src="images/card_img.png" alt="">
            </div>

            <div class="inputBox">
                <span>Enter Your Email</span>
                <input type="text" name="email" placeholder="eddydimosso@gmail.com"
                @if(Auth::id())
                     value= "{{Auth::user()->email}}"
                     @endif>
                
            </div>

            <div class="inputBox">
                <span>Enter Your Phone</span>
                <input type="number" name="phone" placeholder="0755394477"
                @if(Auth::id())
                     value= "{{Auth::user()->phone}}"
                     @endif>
               
            </div>

            <div class="inputBox">
                <span>Enter Your Name</span>
                <input type="text" name="cardName" placeholder="Edwin Dimosso"
                @if(Auth::id())
                     value= "{{Auth::user()->name}}"
                     @endif>
                
            </div>
            <div class="inputBox">
                <span>Enter Card Number</span>
                <input type="number" name="cardNumber" placeholder="013433268975">
            </div>
            <div class="inputBox">
                <span>Card Exp Date</span>
                <input type="text" name="expDate" placeholder="5/25">
            </div>

            <div class="flex">
                <div class="inputBox">
                    <span>CVV</span>
                    <input type="number" name="cvv" placeholder="456">
                </div>

                <div class="flex">
                <div class="inputBox">
                    <span>Room Type</span>
                    <input type="text" name="room_title" placeholder="premium, regular, delux">
                </div>

                
               
            </div>

            <div style="padding-left:20px;padding:50px">
              <input style="border-radius:50px" type= "submit" value ="Confirm Payment" class="btn btn-success" >
            </div>

        </div>
        </div>
    </form>

</div>    




    </div>
  
      <!--  footer -->
      @include('home.footer')     
      
      <script type="text/javascript">
           $(window).scroll(function() {
            sessionStorage.scrollTop = $(this).scrollTop();
           });

           $(document).ready(function(){
            if (sessionStorage.scrollTop != "undefined"){
               $(window).scrollTop(sessionStorage,scrollTop);
            }
           });
      </script>
   </body>
</html>