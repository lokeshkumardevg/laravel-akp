<nav id="sidebar">
      <div class="p-4 pt-5">
        <a href="#" class="img logo rounded-circle mb-2" style="background-image: url('{{ (Auth::user()->profile ? url('user_profile/'.Auth::user()->profile) : url('assets/images/logo.jpg')) }}');"></a>
        <h6 class="text-center">Hello, {{Auth::user()->name}}</h6>
        <ul class="list-unstyled components mb-5">
          <li>
            <a href="{{url('dashboard')}}">Dashboard</a>
          </li>
          <li>
            <a href="{{url('purchased-courses')}}">Purchased Courses</a>
          </li>
          <li>
            <a href="{{url('edit-profile')}}">Edit Profile</a>
          </li>
          <li>
            <a href="{{url('change-password')}}">Change Password</a>
          </li>
          <li>
            <a href="{{url('logout')}}">Logout</a>
          </li>
        </ul>
        <div class="footer">
          <p>
            Copyright &copy;
            <script>document.write(new Date().getFullYear());</script> All rights reserved 
          </p>
        </div>
      </div>
    </nav>