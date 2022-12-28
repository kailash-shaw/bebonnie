<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>404 - {{ env('APP_NAME') }}</title>

    @include('bebonnie.layouts.headerCss')

</head>

<body>
    @include('bebonnie.layouts.topHeader')

    <section class="banner pd-page-bnr">
        <div class="banner-content">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="alert alert-danger text-center">
                            <h2 class="display-3">404</h2>
                            <p class="display-5"> {{ $exception->getMessage() }}</p>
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
