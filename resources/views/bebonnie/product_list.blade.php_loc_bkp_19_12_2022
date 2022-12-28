<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>{{ $categoryInfo->title }} - {{ env('APP_NAME') }}</title>
    <meta name="keyword" content="{{ $categoryInfo->meta_keyword }}">
    <meta name="descriptions" content="{{ $categoryInfo->meta_description }}">
    @include('bebonnie.layouts.headerCss')

</head>

<body>
    @include('bebonnie.layouts.topHeader')

    <section class="banner pd-page-bnr">
        <div class="banner-content">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="topcatbar">
                            <h1>{{ $categoryInfo->title }}</h1>
                        </div>
                        <!--<div class="banr-img">
                            <img alt="{{ asset('public/uploads/category/original') }}/{{ $categoryInfo->image }}"
                                @if($categoryInfo->image!='')
                            src="{{ asset('public/uploads/category/original') }}/{{ $categoryInfo->image }}"
                            @else
                            src="{{ asset('public/bebonnie') }}/Images/Product-page-banner.png"
                            @endif
                            />
                            <div class="banner-text">

                                <span>{{ $categoryInfo->heading }}</span>
                                <p>{{ $categoryInfo->title }}</p>
                            </div>
                        </div>-->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="main-content product-page">
        <div class="container">
            <div class="row">
                <div class="col-sm-3">
                    <div class="sidebar sidebar-main">
                        <div class="block-box">
                            <div class="block-title">Filter by price</div>
                            <div class="block-content">
                                <ul>
                                    @foreach ($categoryList as $item)
                                    <li class="item">
                                        <a class="{{ (Session::get('activeMenu')==\Str::slug($item->title))?'active':'' }}"
                                            href="{{ route('product',['catName'=>\Str::slug($item->title)]) }}?c={{ encodeC($item->id) }}">
                                            {{ $item->title }}
                                            <span class="clount">({{ count($item->getProductList) }})</span>
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                                <button class="apply-filter">Apply Filter</button>
                            </div>
                        </div>

                        <div class="block-box">
                            <div class="block-title">Filter by price</div>
                            <div class="block-content">
                                <fieldset class="filter-price">

                                    <div class="price-field">
                                        <input class="price_range" type="range" min="0" max="{{ $min_price }}"
                                            value="{{ $min_price }}" id="lower">
                                        <input class="price_range" type="range" min="{{ $min_price }}"
                                            max="{{ $max_price }}" value="{{ $max_price }}" id="upper">
                                    </div>
                                    <div class="price-wrap">
                                        <span class="price-title">Price:</span>
                                        <div class="price-wrap-1">
                                            <input id="one">
                                            <label for="one">₹{{ $min_price }}</label>
                                        </div>
                                        <div class="price-wrap_line">-</div>
                                        <div class="price-wrap-2">
                                            <input id="two">
                                            <label for="two">₹{{ $max_price }}</label>
                                        </div>
                                    </div>
                                </fieldset>

                                <button class="apply-filter">Apply Filter</button>
                            </div>
                        </div>


                    </div>
                </div>
                <div class="col-sm-9">
                    <div class="column main">
                        <div class="collection-toolbar">
                            <div class="showing-count">Showing all {{ count($productList) }} results</div>
                            <div class="featured">
                                <select class="single-select">
                                    <option value="">Select Sorting</option>
                                    <option value="featured">Sort by featured</option>
                                    <option value="name_asc">Sort by name ascending </option>
                                    <option value="name_desc">Sort by Name descending </option>
                                    <option value="price_asc">Sort by price high to low</option>
                                    <option value="price_desc">Sort by price low to high</option>

                                </select>
                            </div>
                        </div>
                        <div class="products products-grid">
                            <div class="row">

                                @forelse ($productList as $item)
                                <div class="col-xl-4 col-lg-4 col-sm-6">
                                    <div class="item product">
                                        <div class="product-img">
                                            <a
                                                href="{{ route('productDetail',['prodName'=>\Str::slug($item->title)]) }}?p={{ encodeC($item->id) }}"><img
                                                    @if ( $item->image!='' )
                                                src="{{ asset('public/uploads/products/original') }}/{{ $item->image }}"
                                                @else
                                                src="{{ asset('public/bebonnie') }}/Images/Product-image/product-2.png"
                                                @endif
                                                heigth="341" width="341"
                                                alt="" ></a></div>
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
                                <div class="col-xl-4 col-lg-4 col-sm-6">

                                    <div class="detils">
                                        <p class="category">NA</p>

                                    </div>
                                </div>

                                @endforelse

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>


    @include('bebonnie.layouts.footer')


    @include('bebonnie.layouts.footerJs')

    <script>
        $( function () {
            var url = '{{ Request::url() }}?';

            const params = new Proxy( new URLSearchParams( window.location.search ), {
                get: ( searchParams, prop ) => searchParams.get( prop ),
            } );

            let c = params.c;
            var sort = '';
            if ( params.sort ) {
                sort = params.sort;
                $( "select" ).val( sort ).change();
            }

            var price_range_min = '';
            var price_range_max = '';

            if ( params.price_range_min ) {
                price_range_min = params.price_range_min;
                $( "#lower" ).val( price_range_min );
                $( "#one" ).val( price_range_min );
            }
            if ( params.price_range_max ) {
                price_range_max = params.price_range_max;
                $( "#upper" ).val( price_range_max );
                $( "#two" ).val( price_range_max );
            }


            $( 'select' ).change( function () {
                var optionSelected = $( this ).find( "option:selected" );
                var valueSelected = optionSelected.val();
                if ( valueSelected ) {
                    sort = valueSelected;
                    if ( price_range_min && price_range_max ) {
                        window.location.href =
                            `${url}c=${c}&sort=${sort}&price_range_min=${price_range_min}&price_range_max=${price_range_max}`;
                    } else {
                        window.location.href = `${url}c=${c}&sort=${sort}`;
                    }

                } else {
                    if ( price_range_min && price_range_max ) {
                        window.location.href =
                            `${url}c=${c}&price_range_min=${price_range_min}&price_range_max=${price_range_max}`;
                    } else {
                        window.location.href = `${url}c=${c}&sort=${sort}`;
                    }

                }
            } );


            $( '.price_range' ).change( function () {
                var price_range_min = $( '#lower' ).val();
                var price_range_max = $( '#upper' ).val();

                if ( price_range_min && price_range_max ) {
                    if ( params.sort ) {
                        sort = params.sort;
                        window.location.href =
                            `${url}c=${c}&sort=${sort}&price_range_min=${price_range_min}&price_range_max=${price_range_max}`;
                    } else {
                        window.location.href =
                            `${url}c=${c}&price_range_min=${price_range_min}&price_range_max=${price_range_max}`;
                    }
                } else {
                    if ( params.sort ) {
                        sort = params.sort;
                        window.location.href =
                            `${url}c=${c}&sort=${sort}`;
                    } else {
                        window.location.href =
                            `${url}c=${c}&price_range_min=${price_range_min}&price_range_max=${price_range_max}`;
                    }
                }

            } );


        } );

        function reload() {

        }

    </script>

</body>



</html>
