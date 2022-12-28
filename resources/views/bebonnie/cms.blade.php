<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>{{ $cms->title }} - {{ env('APP_NAME') }}</title>
    <meta name="keyword" content="{{ $cms->meta_keyword }}">
    <meta name="descriptions" content="{{ $cms->meta_description }}">
    @include('bebonnie.layouts.headerCss')

</head>

<body>
    @include('bebonnie.layouts.topHeader')

    <section class="banner pd-page-bnr">
        <div class="banner-content">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="banr-img">
                            <img alt="{{ asset('public/uploads/cms/original') }}/{{ $cms->image }}" @if($cms->image!='')
                            src="{{ asset('public/uploads/cms/original') }}/{{ $cms->image }}"
                            @else
                            src="{{ asset('public/bebonnie') }}/Images/Product-page-banner.png"
                            @endif
                            />
                            <div class="banner-text">
                                {{-- <span>{{ $cms->title }}</span> --}}
                                <p>{{ $cms->title }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="main-content product-details">
        <div class="container">
            <div class="row">
                <div class="breadcrumbs">
                    <ul>
                        <li class="item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="item"><strong>{{ $cms->title }}</strong></li>
                    </ul>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="product-tab">

                        <div class="tab-content">
                            <div class="tab-pane active" id="tabs-1" role="tabpanel">
                                <p>{!! $cms->description !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>


    @include('bebonnie.layouts.footer')


    @include('bebonnie.layouts.footerJs')


</body>



</html>
