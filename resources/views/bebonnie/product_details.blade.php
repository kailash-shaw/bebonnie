<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>{{ $productInfo->title }} - {{ env('APP_NAME') }}</title>
    <meta name="keyword" content="{{ $productInfo->meta_keyword }}">
    <meta name="descriptions" content="{{ $productInfo->meta_description }}">

    @include('bebonnie.layouts.headerCss')

</head>

<body>
    @include('bebonnie.layouts.topHeader')

    <section class="main-content product-details">
        <div class="container">
            <div class="row">
                <div class="breadcrumbs">
                    <ul>
                        <li class="item"><a href="#">Home</a></li>
                        <li class="item"><a
                                href="{{ route('product',['catName'=>\Str::slug($productInfo->getCategory->title)]) }}?c={{ encodeC($productInfo->getCategory->id) }}">{{ $productInfo->getCategory->title }}</a>
                        </li>
                        <li class="item"><strong>{{ $productInfo->title }}</strong></li>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-sm-6">
                    <div class="product-image"><img @if ( $productInfo->image!='' )
                        src="{{ asset('public/uploads/products/original') }}/{{ $productInfo->image }}"
                        alt="{{ asset('public/uploads/products/original') }}/{{ $productInfo->image }}"
                        @else
                        src="{{ asset('public/bebonnie') }}/Images/Product-image/product-2.png"
                        alt=""
                        @endif


                        /></div>
                </div>
                <div class="col-lg-6 col-sm-6">
                    <div class="product-details-box">
                        <div class="product-des">
                            <img @if ( $productInfo->company_logo!='' )
                            src="{{ asset('public/uploads/products/original') }}/{{ $productInfo->company_logo }}"
                            alt="{{ asset('public/uploads/products/original') }}/{{ $productInfo->company_logo }}"
                            @else
                            src="{{ asset('public/bebonnie') }}/Images/Product-image/product-2.png"
                            alt=""

                            @endif>

                            <p class="category">{{ $productInfo->company_name }}</p>
                            <h3 class="name">{{ $productInfo->title }}</h3>
                            <h6 class="name">{{ $productInfo->heading }}</h6>
                            <div class="product-rating">
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                            </div>
                            <input type="hidden" name="oldPrice" id="oldPrice" value="{{ $productInfo->price }}">
                            <span class="price" id="price">₹{{ $productInfo->price }}</span>
                            <span class="price" id="price">{{ $productInfo->weight }}</span>

                            {!! $productInfo->short_description !!}
                        </div>
                        <div class="cart-qnt">
                            <form action="{{ route('addToCart') }}" method="post">
                                @csrf
                                <input type="hidden" name="p" value="{{ encodeC($productInfo->id) }}">
                                <div class="number">
                                    <span class="title">Quantity</span>
                                    <span class="minus">-</span>
                                    <input min="1" name="qnt" type="number" value="1" id="qnt" onchange="qntChange()" />
                                    <span class="plus">+</span>
                                </div>
                                <div class="btn-box"><button type="submit" class="cart">Add to cart</button></div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="product-tab">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tabs-1"
                                    role="tab">BENEFITS</a> </li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tabs-2" role="tab">HOW TO
                                    USE</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tabs-3"
                                    role="tab">INGREDIANTS</a></li>
                            <!--<li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tabs-4"
                                    role="tab">SHIPPING</a></li>-->
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active" id="tabs-1" role="tabpanel">
                                <p>{!! $productInfo->description !!}</p>
                            </div>
                            <div class="tab-pane" id="tabs-2" role="tabpanel">
                                <p>{!! $productInfo->how_to_use !!}</p>

                            </div>
                            <div class="tab-pane" id="tabs-3" role="tabpanel">
                                <p>{!! $productInfo->ingredients !!}
                                </p>
                            </div>
                            <!--<div class="tab-pane" id="tabs-4" role="tabpanel">
                                <p>{!! $productInfo->shipping !!}</p>
                            </div>-->
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="related-porduct">
        <div class="container">
            <div class="sec-heading">
                <p>Related Products</p>
                <h3>Featured items you may like</h3>
            </div>
            <div class="row">
                <div class="owl-carousel owl-theme" id="related-slider">

                    @forelse ($featureProducts as $item)
                    <div class="col-sm-3">
                        <div class="item product">
                            <div class="product-img">
                                <a
                                    href="{{ route('productDetail',['prodName'=>\Str::slug($item->title)]) }}?p={{ encodeC($item->id) }}"><img
                                        @if ( $item->image!='' )
                                    src="{{ asset('public/uploads/products/original') }}/{{ $item->image }}"
                                    @else
                                    src="{{ asset('public/bebonnie') }}/Images/Product-image/product-2.png"
                                    @endif

                                    alt=""></a>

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
    </section>


    @include('bebonnie.layouts.footer')


    @include('bebonnie.layouts.footerJs')

    <script>
        function qntChange() {
            var qnt = $( '#qnt' ).val();
            var oldPrice = $( '#oldPrice' ).val();
            var crntPrice = parseFloat( qnt ) * parseFloat( oldPrice );
            $( '#price' ).text( `₹${crntPrice}` );
        }


        $( function () {
            setTimeout( () => {
                $( '[data-toggle="tooltip"]' ).tooltip()
            }, 2000 );
        } )

    </script>

</body>



</html>
