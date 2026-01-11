<div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      <nav id="sidebar">
        <!-- Sidebar Header-->
        <div class="sidebar-header d-flex align-items-center">
          <div class="avatar"><img src="Admin/img/eddy.jpg" alt="..." class="img-fluid rounded-circle"></div>
          <div class="title">
            <h1 class="h5">Edwin Dimosso</h1>
            <p>System Admin</p>
          </div>
        </div>
        <!-- Sidebar Navidation Menus--><span class="heading">Main</span>
        <ul class="list-unstyled">

                 
                <li>
                  <a href="{{url('/home')}}"> <i class="icon-home"></i> Home</a>
                </li>
          
                
                <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i class="icon-windows"></i>My Farms</a>
                  <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                    <li><a href="{{url('create_farm')}}">Add Farms</a></li>
                    <li><a href="{{url('view_farm')}}">View Farms</a></li>
                 
                  </ul>
                </li>

                <li>
                  <a href="{{url('bookings')}}"> <i class="icon-home"></i> Bookings </a>
                </li>

                <li>
                  <a href="{{url('view_gallery')}}"> <i class="icon-home"></i> Gallery </a>
                </li>

                

                

                
        </ul>
      </nav>
    