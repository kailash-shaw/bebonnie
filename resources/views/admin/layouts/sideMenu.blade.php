 <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
     <li class=" nav-item {{ mainMenuActive('admin/dashboard') }}"><a href="{{ route('admin.dashboard') }}"><i
                 class="feather icon-home"></i><span class="menu-title" data-i18n="Dashboard">Dashboard</span></a>
     </li>

     <li class=" navigation-header"><span>Product Management</span>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/category') }}">
         <a href="{{ route('admin.category.index') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Category Management</span>
         </a>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/product') }}">
         <a href="{{ route('admin.product.index') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Product Management</span>
         </a>
     </li>



     <li class=" navigation-header"><span>Apps Management</span>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/cms') }}">
         <a href="{{ route('admin.cms.index') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">CMS Management</span>
         </a>
     </li>

     <li class=" nav-item {{ mainMenuActive('admin/service') }}">
         <a href="{{ route('admin.service.index') }}">
             <i class="feather icon-life-buoy"></i>
             <span class="menu-title">Service List </span>
         </a>
     </li>
     {{-- <li class=" nav-item {{ mainMenuActive('admin/testimonial') }}">
     <a href="{{ route('admin.testimonial.index') }}">
         <i class="feather icon-life-buoy"></i>
         <span class="menu-title">Testimonial List</span>
     </a>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/board-of-director') }}">
         <a href="{{ route('admin.board-of-director.index') }}"><i class="feather icon-life-buoy"></i>
             <span class="menu-title">BOD List </span>
         </a>
     </li> --}}
     <li class=" nav-item {{ mainMenuActive('admin/user-feedback') }}">
         <a href="{{ route('admin.user-feedback.index') }}">
             <i class="feather icon-life-buoy"></i>
             <span class="menu-title">User Feedback</span>
         </a>
     </li>

     <li class=" nav-item {{ mainMenuActive('admin/banner') }}">
         <a href="{{ route('admin.banner.index') }}">
             <i class="feather icon-life-buoy"></i>
             <span class="menu-title">Banner List</span>
         </a>
     </li>
     {{-- <li class=" navigation-header"><span>NewsLetter Management</span>
     </li>

     <li class=" nav-item {{ mainMenuActive('admin/news-letters-user-list/') }}">
     <a href="{{ route('admin.newsLetterUserList') }}">
         <i class="feather icon-mail"></i>
         <span class="menu-title">Newsletter User List</span>
     </a>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/news-letter') }}">
         <a href="{{ route('admin.news-letter.index') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Newsletter List</span>
         </a>
     </li> --}}

     <li class=" navigation-header"><span>Profile Management</span>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/update-profile') }}">
         <a href="{{ route('admin.updateProfile') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Edit Profile</span>
         </a>
     </li>
     <li class=" nav-item {{ mainMenuActive('admin/change-password') }}">
         <a href="{{ route('admin.changePassword') }}">
             <i class="feather icon-mail"></i>
             <span class="menu-title">Change Password</span>
         </a>
     </li>

     <li class=" nav-item {{ mainMenuActive('admin/site-setting') }}">
         <a href="{{ route('admin.site-setting.edit',encodeC(1)) }}">
             <i class="feather icon-life-buoy"></i>
             <span class="menu-title">Site Setting</span>
         </a>
     </li>

 </ul>
