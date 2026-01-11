<!DOCTYPE html>
<html lang="en">
   <head>
      @include('home.css')

      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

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
    
      <!-- about -->
      @include('home.about')
      <!-- end about -->
     
    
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