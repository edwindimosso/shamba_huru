<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
  </head>
  <body>
    @include('admin.header')

    @include('admin.sidebar')
    <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

          <center>
          <h1 style="font-size: 40px; font-weight: bold; color:white;">
            Gallery
          </h1>

          <div class= "row">

             @foreach($gallery as $gallery)
             <div class= "col-md-4">

              <img style="height: 200px!important; width: 300px!important;"src="/gallery/{{$gallery->image}}" >

              <a class="btn btn-danger" href="{{url('delete_gallery',$gallery->id)}}">Delete</a>

              </div>

             @endforeach

             </div>
          <form action="{{url('upload_gallery')}}" method="post" enctype ="multipart/form-data">

            @csrf

            <div class="padding: 30px;">

               <label style="color:white; font-weight: bold;">Upload Gallery</label>
               <input type="file" name="image">
           
               <input class="btn btn-primary" type="submit" value="Add Image">
            </div>


          </form>

           </center>

     




          </div>
        </div>
    </div>


        @include('admin.footer')
  </body>
</html>