   <section class="footer">
       <div class="container">
           <div class="row">
               <div class="col-sm-2">
                   <div class="collapsible mobile-collapsible">
                       <h5 class="title block-title heading">Quick Links</h5>
                       <div class="ftr-block-content">
                           <ul class="link">
                               <li class="item"><a href="{{ url('about') }}">About</a></li>
                               <li class="item"><a href="{{ url('about-us') }}">About us</a></li>
                               <li class="item"><a href="{{ url('services') }}">Services</a></li>
                               <li class="item"><a href="{{ url('contact-us') }}">Contact</a></li>
                               <li class="item"><a href="{{ url('career') }}">Career</a></li>
                           </ul>
                       </div>
                   </div>
               </div>

               <div class="col-sm-2">
                   <div class="collapsible mobile-collapsible">
                       <h5 class="title block-title heading">Products</h5>
                       <div class="ftr-block-content">
                           <ul class="link">
                               @foreach ($category as $key=>$item)
                               @if ($key<=4) <li class="item"><a
                                       href="{{ route('product',['catName'=>\Str::slug($item->title)]) }}?c={{ encodeC($item->id) }}">{{ $item->title }}</a>
                                   </li>
                                   @endif
                                   @endforeach

                           </ul>
                       </div>
                   </div>
               </div>
               <div class="col-sm-2">
                   <div class="collapsible mobile-collapsible">
                       <h5 class="title block-title heading">Products</h5>
                       <div class="ftr-block-content">
                           <ul class="link">
                               @foreach ($category as $key=>$item)
                               @if ($key>4 && $key<=9) <li class="item"><a
                                       href="{{ route('product',['catName'=>\Str::slug($item->title)]) }}?c={{ encodeC($item->id) }}">{{ $item->title }}</a>
                                   </li>
                                   @endif
                                   @endforeach

                           </ul>
                       </div>
                   </div>
               </div>
               <div class="col-sm-2">
                   <div class="collapsible mobile-collapsible">
                       <h5 class="title block-title heading">Products</h5>
                       <div class="ftr-block-content">
                           <ul class="link">
                               @foreach ($category as $key=>$item)
                               @if ($key>9 && $key<=14) <li class="item"><a
                                       href="{{ route('product',['catName'=>\Str::slug($item->title)]) }}?c={{ encodeC($item->id) }}">{{ $item->title }}</a>
                                   </li>
                                   @endif
                                   @endforeach

                           </ul>
                       </div>
                   </div>
               </div>
               <div class="col-sm-2">
                   <div class="collapsible mobile-collapsible">
                       <h5 class="title block-title heading">Important</h5>
                       <div class="ftr-block-content">
                           <ul class="link">
                               <li class="item"><a href="{{ url('privacy-policy') }}">Privacy Policy</a></li>
                               <li class="item"><a href="{{ url('terms-conditions') }}">Terms & Conditions</a></li>
                               <li class="item"><a href="{{ url('return-policy') }}">Return Policy</a></li>
                               <li class="item"><a href="{{ url('faq') }}">Faq</a></li>
                           </ul>
                       </div>
                   </div>
               </div>
               <div class="col-sm-2">
                   <div class="collapsible mobile-collapsible">
                       <h5 class="title block-title heading">Contact us</h5>
                       <div class="ftr-block-content">
                           <ul class="link">
                               <li class="item"><a href="#">Call: {{ $siteSetting->phone1 }} /
                                       {{ $siteSetting->phone2 }}</a></li>
                               <li class="item"><a href="#">Email: {{ $siteSetting->email1 }}</a></li>
                           </ul>
                       </div>
                   </div>
               </div>

           </div>
       </div>
       <p class="copyright">© {{ date('Y') }} {{ $siteSetting->site_name }}.Powered by Bebonnie Products.</p>
   </section>
   <a id="backto-top" class="show"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>
