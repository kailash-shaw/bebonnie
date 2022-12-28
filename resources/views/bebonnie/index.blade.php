<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title> Home - {{ env('APP_NAME') }}</title>
    @include('bebonnie.layouts.headerCss')

</head>

<body>
    @include('bebonnie.layouts.topHeader')
    <section class="banner">
        <div class="banner-content">
            <div class="container">
                <div class="row">
                    @if ( count($banners)!=0)
                    <div class="col-sm-4">
                        <div class="content-left">
                            <ul>
                                <li class="hair-img"><img class="" @if ($banners[0]['image']!='' )
                                        src="{{ asset('public/uploads/banner/original') }}/{{ $banners[0]['image'] }}"
                                        alt="{{ asset('public/uploads/banner/original') }}/{{ $banners[0]['image'] }}"
                                        @else
                                        src="{{ asset('public/bebonnie/Images/Product-image') }}/product_no_image.jpg"
                                        @endif>
                                </li>
                                <li class="sub-title">{!! $banners[0]['heading'] !!}</li>
                                <li class="title">{!! $banners[0]['title'] !!}</li>
                                <li class="button">
                                    <a href="{{ $banners[0]['url'] }}">READ MORE</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    @endif
                    @if ( count($banners)>0)
                    <div class="col-sm-8">
                        <div class="right-banner" style="background-image:
                            url({{ asset('public/uploads/banner/original') }}/{{ $banners[1]['image'] }});">
                            <ul>
                                <li class="sub-title">{!! $banners[1]['heading'] !!}</li>
                                <li class="title">{!! $banners[1]['title'] !!}</li>
                                <li class="paragraph">{!! $banners[1]['description'] !!}
                                </li>
                                <li class="button"><a href="{{ $banners[1]['url'] }}">READ MORE</a></li>
                            </ul>
                        </div>
                    </div>

                    @endif
                </div>

                <div class="row">
                    @if ( count($banners)>1)
                    <div class="col-sm-4">
                        <div class="banner-thumble bnr-1" style="background-image:
                            url({{ asset('public/uploads/banner/original') }}/{{ $banners[2]['image'] }});">
                            <ul>
                                <li class="sub-title">{!! $banners[2]['heading'] !!}</li>
                                <li class="title">{!! $banners[2]['title'] !!}</li>
                                <li class="button"><a href="{{ $banners[2]['url'] }}">READ MORE</a></li>
                            </ul>
                        </div>
                    </div>
                    @endif

                    @if ( count($banners)>2)
                    <div class="col-sm-4">
                        <div class="banner-thumble bnr-2" style="background-image:
                            url({{ asset('public/uploads/banner/original') }}/{{ $banners[3]['image'] }});">
                            <ul>
                                <li class="sub-title">{!! $banners[3]['heading'] !!}</li>
                                <li class="title">{!! $banners[3]['title'] !!}</li>
                                <li class="button"><a href="{{ $banners[3]['url'] }}">READ MORE</a></li>
                            </ul>
                        </div>
                    </div>
                    @endif
                    @if ( count($banners)>3)
                    <div class="col-sm-4">
                        <div class="banner-thumble bnr-2" style="background-image:
                            url({{ asset('public/uploads/banner/original') }}/{{ $banners[4]['image'] }});">
                            <ul>
                                <li class="sub-title">{!! $banners[4]['heading'] !!}</li>
                                <li class="title">{!! $banners[4]['title'] !!}</li>
                                <li class="button"><a href="{{ $banners[4]['url'] }}">READ MORE</a></li>
                            </ul>
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>





        <div class="mobile-banner">
            <div class="container">
                <div class="row">
                    <div class="owl-carousel owl-theme" id="banner">
                        @if ( count($banners)!=0)
                        <div class="item-banner">
                            <div class="mobile-bnr-content banner-1">
                                <ul>
                                    <li class="hair-img">
                                        <img @if ($banners[0]['image']!='' )
                                            src="{{ asset('public/uploads/banner/original') }}/{{ $banners[0]['image'] }}"
                                            alt="{{ asset('public/uploads/banner/original') }}/{{ $banners[0]['image'] }}"
                                            @else
                                            src="{{ asset('public/bebonnie/Images/Product-image') }}/product_no_image.jpg"
                                            @endif></li>
                                    <li class="sub-title">{!! $banners[0]['heading'] !!}</li>
                                    <li class="title">{!! $banners[0]['title'] !!}</li>
                                    <li class="button"><a href="{{ $banners[0]['url'] }}">READ MORE</a></li>
                                </ul>
                            </div>
                        </div>
                        @endif
                        @if ( count($banners)>0)
                        <div class="item-banner">
                            <div class="mobile-bnr-content banner-2" style="background-image:
                                url({{ asset('public/uploads/banner/original') }}/{{ $banners[1]['image'] }});">
                                <ul>
                                    <li class="sub-title">{!! $banners[1]['heading'] !!}</li>
                                    <li class="title">{!! $banners[1]['title'] !!}</li>
                                    <li class="paragraph">{!! $banners[1]['description'] !!}</li>
                                    <li class="button"><a href="{{ $banners[1]['url'] }}">READ MORE</a></li>
                                </ul>
                            </div>
                        </div>
                        @endif


                        @if ( count($banners)>1)
                        <div class="item-banner">
                            <div class="mobile-bnr-content banner-3" style="background-image:
                                url({{ asset('public/uploads/banner/original') }}/{{ $banners[2]['image'] }});">
                                <ul>
                                    <li class="sub-title">{!! $banners[2]['heading'] !!}</li>
                                    <li class="title">{!! $banners[2]['title'] !!}</li>
                                    <li class="button"><a href="{{ $banners[2]['url'] }}">READ MORE</a></li>
                                </ul>
                            </div>
                        </div>
                        @endif

                        @if ( count($banners)>2)
                        <div class="item-banner">
                            <div class="mobile-bnr-content banner-4" style="background-image:
                                url({{ asset('public/uploads/banner/original') }}/{{ $banners[3]['image'] }});">
                                <ul>
                                    <li class="sub-title">{!! $banners[3]['heading'] !!}</li>
                                    <li class="title">{!! $banners[3]['title'] !!}</li>
                                    <li class="button"><a href="{{ $banners[3]['url'] }}">READ MORE</a></li>
                                </ul>
                            </div>
                        </div>
                        @endif

                        @if ( count($banners)>3)
                        <div class="item-banner">
                            <div class="mobile-bnr-content banner-5" style="background-image:
                                url({{ asset('public/uploads/banner/original') }}/{{ $banners[4]['image'] }});">
                                <ul>
                                    <li class="sub-title">{!! $banners[4]['heading'] !!}</li>
                                    <li class="title">{!! $banners[4]['title'] !!}</li>
                                    <li class="button"><a href="{{ $banners[4]['url'] }}">READ MORE</a></li>
                                </ul>
                            </div>
                        </div>
                        @endif


                    </div>
                </div>
            </div>
        </div>

    </section>

    <!--<section class="our-client">
        <div class="container">
            <div class="row">
                <div class="owl-carousel owl-theme" id="clients">

                    @forelse ($banners as $item)
                    <div class="item-clients"><img @if ( $item->image!='')
                        src="{{ asset('public/uploads/banner/original') }}/{{ $item->image }}"
                        @else
                        src="{{ asset('public/bebonnie') }}/Images/Rectangle 1.png"
                        @endif
                        alt="{{ asset('public/uploads/banner/original') }}/{{ $item->image }}">
                    </div>
                    @empty
                    <div class="item-clients"><img src="{{ asset('public/bebonnie') }}/Images/Rectangle 1.png" alt="">
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>-->

    <section class="sec-product">
        <div class="body-product">
            <div class="container">
                <div class="row">
                    <div class="owl-carousel owl-theme" id="product-slider">

                        @forelse ($featureProducts as $item)
                        <div class="col-sm-3">
                            <div class="item product">
                                <div class="product-img">
                                    <a
                                        href="{{ route('productDetail',['prodName'=>\Str::slug($item->title)]) }}?p={{ encodeC($item->id) }}"><img
                                            @if ( $item->image!='' )
                                        src="{{ asset('public/uploads/products/original') }}/{{ $item->image }}"
                                        @else
                                        src="{{ asset('public/bebonnie') }}/Images/Product-image/product_no_image.jpg"
                                        @endif

                                        alt="" heigth="341" width="341"></a>

                                </div>
                                <div class="detils">
                                    <p class="category">{{ $item->heading }}</p>
                                    <h6 class="name"><a
                                            href="{{ route('productDetail',['prodName'=>\Str::slug($item->title)]) }}?p={{ encodeC($item->id) }}">{{ $item->title }}</a>
                                    </h6>
                                    <span class="price">₹{{ $item->price }}</span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-sm-3">
                            <div class="item product">

                                <div class="detils">

                                    <h6 class="name">NA</h6>
                                </div>
                            </div>
                        </div>
                        @endforelse

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="body-mid-content">
        <div class="content-mid">
            <div class="container">
                <div class="row">
                    <div class="col-sm-7">
                        <div class="sec-content">
                            <ul>
                                <li class="sub-title">BEAUTY</li>
                                <li class="title">Let your skin dazzle with beauty</li>
                                <li class="paragraph">Be Bonnie skin products help you get the freshness and the dazzle
                                    that sets you apart in the daily walks of beauty. With the lustre of gold you will
                                    stand bold with the aura of confidence.</li>
                                <li class="button"><a
                                        href="{{ url('products/conditioner') }}?c=MHJFMkozT0UwQ3Btdm5jWUdhaTlFdz09">view
                                        products</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <div class="sec-img"><img src="{{ asset('public/bebonnie') }}/Images/mid-img.png" alt=""></div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    @foreach ($categoryList as $catItem)
    <!--<section class="category-product-grid">
        <div class="container">
            <div class="sec-heading">
                <p>{{ $catItem->heading }}</p>
                <h3>{{ $catItem->title }}</h3>
            </div>
            <div class="row">
                <div class="owl-carousel owl-theme" id="conditioner">


                    @forelse ($catItem->getProductList as $item)
                    <div class="col-sm-3">
                        <div class="item product">
                            <div class="product-img">
                                <a
                                    href="{{ route('productDetail',['prodName'=>\Str::slug($item->title)]) }}?p={{ encodeC($item->id) }}"><img
                                        @if ( $item->image!='' )
                                    src="{{ asset('public/uploads/products/original') }}/{{ $item->image }}"
                                    @else
                                    src="{{ asset('public/bebonnie') }}/Images/Product-image/product_no_image.jpg"
                                    @endif

                                    alt="" heigth="341" width="341"></a>

                            </div>
                            <div class="detils">
                                <p class="category">{{ $item->heading }}</p>
                                <h6 class="name"><a
                                        href="{{ route('productDetail',['prodName'=>\Str::slug($item->title)]) }}?p={{ encodeC($item->id) }}">{{ $item->title }}</a>
                                </h6>
                                <span class="price">₹{{ $item->price }}</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-sm-3">
                        <div class="item product">

                            <div class="detils">

                                <h6 class="name">NA</h6>
                            </div>
                        </div>
                    </div>
                    @endforelse




                    {{-- <div class="col-sm-3">
                        <div class="item product">
                            <div class="product-img"><a href="#"><img
                                        src="{{ asset('public/bebonnie') }}/Images/Product-image/conditioner-pro-1.png"
                    alt=""></a><span class="tag sale">Sale</span></div>
                <div class="detils">
                    <p class="category">Conditioner</p>
                    <h6 class="name"><a href="#">Silken</a></h6>
                    <span class="price">₹1500.00</span>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="item product">
                <div class="product-img"><a href="#"><img
                            src="{{ asset('public/bebonnie') }}/Images/Product-image/conditioner-pro-2.png" alt=""></a>
                </div>
                <div class="detils">
                    <p class="category">Hair Oil</p>
                    <h6 class="name"><a href="#">Arganoro Conditioner</a></h6>
                    <span class="price">₹1500.00</span>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="item product">
                <div class="product-img"><a href="#"><img
                            src="{{ asset('public/bebonnie') }}/Images/Product-image/conditioner-pro-3.png" alt=""></a>
                    <span class="tag sold">Sold</span></div>
                <div class="detils">
                    <p class="category">Hair Colour</p>
                    <h6 class="name"><a href="#">Cromosia Hair Colour</a></h6>
                    <span class="price">₹1500.00</span>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="item product">
                <div class="product-img"><a href="#"><img
                            src="{{ asset('public/bebonnie') }}/Images/Product-image/conditioner-pro-4.png" alt=""></a>
                </div>
                <div class="detils">
                    <p class="category">Hair Shampoo</p>
                    <h6 class="name"><a href="#">Macademia Puro Shampoo</a></h6>
                    <span class="price">₹1500.00</span>
                </div>
            </div>
        </div> --}}


        </div>
        </div>
        </div>
    </section>-->
    @endforeach



    {{-- <!--<section class="category-product-grid treatment">
        <div class="container">
            <div class="sec-heading">
                <p>Premio Arganoro</p>
                <h3>Premio Arganoro Hair Treatment</h3>
            </div>
            <div class="row">
                <div class="owl-carousel owl-theme" id="treatment-slider">
                    <div class="col-sm-3">
                        <div class="item product">
                            <div class="product-img"><a href="#"><img
                                        src="{{ asset('public/bebonnie') }}/Images/Product-image/conditioner-pro-1.png"
    alt=""></a><span class="tag sale">Sale</span></div>
    <div class="detils">
        <p class="category">Conditioner</p>
        <h6 class="name"><a href="#">Silken</a></h6>
        <span class="price">₹1500.00</span>
    </div>
    </div>
    </div>
    <div class="col-sm-3">
        <div class="item product">
            <div class="product-img"><a href="#"><img
                        src="{{ asset('public/bebonnie') }}/Images/Product-image/conditioner-pro-1.png" alt=""></a>
            </div>
            <div class="detils">
                <p class="category">Hair Oil</p>
                <h6 class="name"><a href="#">Arganoro Conditioner</a></h6>
                <span class="price">₹1500.00</span>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="item product">
            <div class="product-img"><a href="#"><img
                        src="{{ asset('public/bebonnie') }}/Images/Product-image/conditioner-pro-3.png" alt=""></a><span
                    class="tag sold">Sold</span></div>
            <div class="detils">
                <p class="category">Hair Colour</p>
                <h6 class="name"><a href="#">Cromosia Hair Colour</a></h6>
                <span class="price">₹1500.00</span>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="item product">
            <div class="product-img"><a href="#"><img
                        src="{{ asset('public/bebonnie') }}/Images/Product-image/product-9.png" alt=""></a></div>
            <div class="detils">
                <p class="category">Hair Shampoo</p>
                <h6 class="name"><a href="#">Macademia Puro Shampoo</a></h6>
                <span class="price">₹1500.00</span>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
    </section>--> --}}

    @include('bebonnie.layouts.footer')


    @include('bebonnie.layouts.footerJs')


</body>

</html>
