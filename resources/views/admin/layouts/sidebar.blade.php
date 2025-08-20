<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="{{url('frontassets/images/logo_template_concept._Economic_finance_investment_sign._Business_symbol._Arrows_recycle_and_infographic_bar-removebg-preview.png')}}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Admin</span>
    </a>
   
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <!-- <img src="{{url('dist/img/user2-160x160.jpg')}}" class="img-circle elevation-2" alt="User Image"> -->
        </div>
        <div class="info">
          <!-- <a href="#" class="d-block">{ucfirst(Auth::user()->name)}</a> -->
        </div>
      </div>

     

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

              
    
    <li class="nav-item">
                <a href="{{url('admin/dashboard')}}" class="nav-link {{ request()->is('admin/dashboard') ? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Dashboard</p>
                </a>
              </li>
          <li class="nav-item {{ request()->is('admin/courses') ? 'menu-open':''}}">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                All Courses
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('admin/courses')}}" class="nav-link {{ request()->is('admin/courses') ? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Courses</p>
                </a>
              </li>
             </ul>
          </li>
          

          <li class="nav-item {{ request()->is('admin/faqs') ? 'menu-open':''}}">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                All FAQs
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('admin/faqs')}}" class="nav-link {{ request()->is('admin/faqs') ? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>FAQs</p>
                </a>
              </li>
             </ul>
          </li>

          <li class="nav-item {{ (request()->is('admin/create-user') || request()->is('admin/sales') || request()->is('admin/technical'))  ? 'menu-open':''}}">
            <a href="#" class="nav-link">
              <!-- <i class="nav-icon fas fa-tachometer-alt"></i> -->
              <i class="nav-icon fa fa-users" aria-hidden="true"></i>
              <p>
                User Section
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('admin/users')}}" class="nav-link {{ request()->is('admin/create-user') ? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>View Users</p>
                </a>
              </li>
              
            </ul>
          </li>
          <!-- settings  -->
         
                <!-- Task route  -->
                <li class="nav-item {{ request()->is('admin/view-tasks') ? 'menu-open':''}}">
                <a href="#" class="nav-link">
                <!-- <i class="nav-icon fas fa-tachometer-alt"></i> -->
                <!-- <i class="fa fa-cog" aria-hidden="true"></i> -->
                <i class="fa fa-tasks" aria-hidden="true"></i>
                <p>
                    Purchased Courses
                    <i class="right fas fa-angle-left"></i>
                </p>
                </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('admin/view-purchased-courses')}}" class="nav-link {{ request()->is('admin/view-tasks') ? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>View Purchased courses</p>
                </a>
              </li>
              
             </ul>
         </li>
         <!-- Lead route  -->
         
         <!-- settings  -->
         <li class="nav-item ">
            <a href="#" class="nav-link">
              <!-- <i class="nav-icon fas fa-tachometer-alt"></i> -->
              <i class="fa fa-cog" aria-hidden="true"></i>
              <p>
                Settings
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('admin/videos')}}" class="nav-link {{ request()->is('admin/videos') ? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Edit Front Video</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('admin/change-password')}}" class="nav-link {{ request()->is('admin/change-password') ? 'active':''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Change Password</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('admin/logout')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Logout</p>
                </a>
              </li>
             </ul>
         </li>
         
    <!-- //sales panel start  -->
        
        
       

         <!-- technical  -->
        

          <!-- <li class="nav-header">EXAMPLES</li> -->
         
        
       
          
          
          <!-- <li class="nav-header">MULTI LEVEL EXAMPLE</li> -->
         
          <!-- <li class="nav-header">LABELS</li> -->
          
          
          
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>