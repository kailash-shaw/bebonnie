 <section class="section-header">
     <div class="top-header">
         <div class="container">
             <div class="top-sec">
                 <div class="row">
                     <div class="col-sm-6">
                         <div class="top-contact-left">
                             <ul>
                                 <li class="email"><a href="mailto:bebonnie@gmail.com"><i class="fa fa-envelope"
                                             aria-hidden="true"></i>{{ $siteSetting->email1 }}</a></li>
                                 <li class="phone"><a href="tel:{{ $siteSetting->phone1 }}"><i class="fa fa-phone"
                                             aria-hidden="true"></i>{{ $siteSetting->phone1 }}</a></li>
                             </ul>
                         </div>
                     </div>
                     <div class="col-sm-6">
                         <div class="top-contact-right">
                             <ul>
                                 <li class="facebook"><a href="{{ $siteSetting->facebook_link }}">Facebook</a></li>
                                 <li class="twitter"><a href="{{ $siteSetting->twitter_link }}">Twitter</a></li>
                                 <li class="instagram"><a href="{{ $siteSetting->instagram_link }}">Instagram</a></li>
                             </ul>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <div class="main-header">
         <div class="container">
             <div class="header-area">
                 <div class="row">
                     <div class="col-sm-4 col-xl-4">
                         <a href="{{ route('home') }}" class="logo"><img @if ($siteSetting->logo!='')
                             src="{{ asset('public/uploads/siteSetting/original') }}/{{ $siteSetting->logo }}"
                             @else
                             src="{{ asset('public/bebonnie') }}/Images/logo.png"
                             @endif



                             alt=""></a>
                     </div>
                     <div class="col-sm-8 col-xl-8">
                         <div class="sec-search">
                             <div class="search desktop-search">
                                 <form action="{{ route('productSearchList') }}" method="get">
                                     <input type="text" class="form-control" name="c"
                                         placeholder="Search products, categories by keywords" id="autoSearch">
                                     <button class="btn btn-primary"><i class="fa fa-search"></i></button>
                                 </form>
                             </div>


                         </div>
                         <div class="right-content">
                             <div class="search mobile-search slide">
                                 <a href="javascript:void(0);" class="icon-search icon"><img
                                         src="{{ asset('public/bebonnie') }}/Images/icon-search.png" alt=""></a>
                                 <div class="search-box">
                                     <form name action="" method="">
                                         <input type="text" class="form-control"
                                             placeholder="Search products, categories by keywords">
                                         <button class="btn btn-primary"><i class="fa fa-search"></i></button>
                                     </form>
                                 </div>
                             </div>
                             <div class="sec-cart slide">


                                 @if (count($cartList)>0)
                                 <a href="{{ route('cartList') }}" class="cart icon"><img
                                         src="{{ asset('public/bebonnie') }}/Images/Vector (2).png" alt=""><span
                                         class="count">({{ count($cartList) }})</span></a>
                                 @else
                                 <a href="javascript:void(0);" class="cart icon"><img
                                         src="{{ asset('public/bebonnie') }}/Images/Vector (2).png" alt=""><span
                                         class="count">(0)</span></a>
                                 <div class="card-details">
                                     <p>There are currently no items in your bag</p>
                                 </div>

                                 @endif




                             </div>
                             <div class="sec-account slide">
                                 <a href="javascript:void(0);" class="account icon"><img
                                         src="{{ asset('public/bebonnie') }}/Images/Vector (3).png" alt=""></a>
                                 <div class="account-details">
                                     <ul class="login-details">

                                         @if (Auth::check())
                                         <li class="item">
                                             <a href="#"><i class="fa fa-angle-right"></i>Your
                                                 Wishlist</a></li>
                                         <li class="item"><a href="#"><i class="fa fa-angle-right"></i>Your
                                                 Orders</a></li>
                                         <li class="item login">
                                             <a href="{{ route('logout') }}">Logout</a>
                                         </li>

                                         @else

                                         <li class="item login">
                                             <a href="{{ route('login') }}">Login</a>
                                         </li>
                                         <li class="item register">
                                             <a href="#">Register</a>
                                         </li>
                                         @endif




                                     </ul>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="row">
                     <div class="header-menu">
                         <div class="mobile-button">
                             <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                                 aria-label="Toggle navigation" onClick="openNav()"><img
                                     src="{{ asset('public/bebonnie') }}/Images/menu-icon.png" alt=""></button> View
                             Product Categories </div>
                         <div class="collapse navbar-collapse menu" id="navbarNav">
                             <ul class="navbar-nav">

                                 @forelse ($category as $item)
                                 <li class="nav-item">
                                     <a class="nav-link {{ (Session::get('activeMenu')==\Str::slug($item->title))?'active':'' }}"
                                         aria-current="page"
                                         href="{{ route('product',['catName'=>\Str::slug($item->title)]) }}?c={{ encodeC($item->id) }}">{{ $item->title }}
                                     </a>
                                 </li>
                                 @empty
                                 <li class="nav-item"><a class="nav-link active" aria-current="page" href="#">Anti
                                         Flake</a></li>
                                 @endforelse

                             </ul>
                         </div>

                         <div class="mobilemenu" id="mySidenav">
                             <ul class="mobile-menu-links">
                                 <a href="javascript:void(0)" class="closebtn" onClick="closeNav()"><svg
                                         class="responsiveFlyoutMenu_cross" width="24" height="24" viewBox="0 0 24 24">
                                         <path
                                             d="M12.0020447,10.5878311 L18.0040894,4.58578644 L19.4183029,6 L13.4162582,12.0020447 L19.4142136,18 L18,19.4142136 L12.0020447,13.4162582 L6,19.4183029 L4.58578644,18.0040894 L10.5878311,12.0020447 L4.58578644,6 L6,4.58578644 L12.0020447,10.5878311 Z">
                                         </path>
                                     </svg></a>
                                 <li class="nav-item"><a class="nav-link" href="index.html"><svg
                                             class="responsiveFlyoutMenu_homeIcon responsiveFlyoutMenu_homeIconFill responsiveFlyoutMenu_homeIcon-level"
                                             width="24" height="24" viewBox="0 0 24 24">
                                             <path
                                                 d="M17,10 L17,19 L12,19 L12,14 C12,12.8954305 11.1045695,12 10,12 C8.8954305,12 8,12.8954305 8,14 L8,19 L3,19 L3,10 L0,10 L10,0 L20,10 L17,10 Z"
                                                 transform="translate(2 2)"></path>
                                         </svg></a></li>


                                 @forelse ($category as $item)


                                 <li class="nav-item"><a class="nav-link active1" aria-current="page"
                                         href="{{ route('product',['catName'=>\Str::slug($item->title)]) }}?c={{ encodeC($item->id) }}">{{ $item->title }}</a>
                                 </li>
                                 @empty
                                 <li class="nav-item"><a class="nav-link active" aria-current="page" href="#">Anti
                                         Flake</a></li>
                                 @endforelse



                                 {{-- <li class="nav-item"><a class="nav-link" href="#">rganoro</a></li>
                                 <li class="nav-item"><a class="nav-link" href="#">onditioner</a></li>
                                 <li class="nav-item"><a class="nav-link" href="#">Cromosia</a></li>
                                 <li class="nav-item"><a class="nav-link" href="#">tiolate Peroxide</a></li>
                                 <li class="nav-item"><a class="nav-link" href="#">reak Flag</a></li>
                                 <li class="nav-item"><a class="nav-link" href="#">Macademia Puro</a></li>
                                 <li class="nav-item"><a class="nav-link" href="#">artytime</a></li>
                                 <li class="nav-item"><a class="nav-link" href="#">Peloplex</a></li>
                                 <li class="nav-item"><a class="nav-link" href="#">Premio Arganoro</a></li>
                                 <li class="nav-item"><a class="nav-link" href="#">Refreshing</a></li>
                                 <li class="nav-item"><a class="nav-link" href="#">Shampoo</a></li>
                                 <li class="nav-item"><a class="nav-link" href="#">Shield Seal</a></li>
                                 <li class="nav-item"><a class="nav-link" href="#">Silken</a></li>
                                 <li class="nav-item"><a class="nav-link" href="#">Ultimate Rescue</a></li> --}}
                             </ul>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </section>
