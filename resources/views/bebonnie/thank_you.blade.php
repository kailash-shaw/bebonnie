<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Cart List- {{ env('APP_NAME') }}</title>


    @include('bebonnie.layouts.headerCss')

</head>

<body>
    @include('bebonnie.layouts.topHeader')

    <section class="main-content cart-page">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title sec-heading">
                        <h3>Thank You</h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="cart table-wrapper">
                        <table class="shopping-cart-table">
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col"></th>
                                    <th scope="col"></th>
                                    <th scope="col"></th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td align="center">
                                        <span class="grand-total" id="total">
                                            You have placed your order successfully. Your Order ID is <h6>
                                                {{ $transaction_id }}</h6>
                                        </span>
                                    </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>


                                    <td align="right"></td>

                                </tr>
                            </tbody>
                        </table>

                    </div>
                </div>

            </div>
        </div>
    </section>


    @include('bebonnie.layouts.footer')


    @include('bebonnie.layouts.footerJs')

</body>



</html>
