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
                        <h3>Cart</h3>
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
                                    <th scope="col">Product</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>


                                {{-- {{ dd($cartList) }} --}}
                                @php
                                $total=0;
                                @endphp

                                @forelse ($cartList as $item)
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('deleteCart',['cartId'=>encodeC($item->id)]) }}"
                                            class="btn btn-danger btn-sm">
                                            <img src="{{ asset('public/bebonnie') }}/Images/delete-icon.png" alt="" />
                                        </a>
                                    </td>
                                    <td>
                                        <span class="product-img">
                                            <a
                                                href="{{ route('productDetail',['prodName'=>\Str::slug($item->title)]) }}?p={{ encodeC($item->id) }}">
                                                <img @if ( $item->image!='' )
                                                src="{{ asset('public/uploads/products/original') }}/{{ $item->image }}"
                                                alt="{{ asset('public/uploads/products/original') }}/{{ $item->image }}"
                                                @else
                                                src="{{ asset('public/bebonnie') }}/Images/Product-image/product_no_image.jpg"
                                                alt=""
                                                @endif />

                                            </a>
                                        </span>
                                        <h6 class="product-name"><a
                                                href="{{ route('productDetail',['prodName'=>\Str::slug($item->title)]) }}?p={{ encodeC($item->id) }}">{{ $item->getProductList->title }}</a>
                                        </h6>
                                    </td>
                                    <input type="hidden" name="oldPrice{{ $item->id }}" id="oldPrice{{ $item->id }}"
                                        value="{{$item->getProductList->price}}">
                                    <td align="center" id="oldPrice{{ $item->id }}">₹{{ $item->getProductList->price }}
                                    </td>
                                    <td align="center" class="qty">
                                        <div class="number">
                                            <span class="minus">-</span>
                                            <input type="text" value="{{ $item->qnt }}" id="qnt{{ $item->id }}"
                                                onchange="qntChange('{{ $item->id }}')">
                                            <span class="plus">+</span>
                                        </div>
                                    </td>
                                    <td align="center" id="subTotal{{ $item->id }}">
                                        ₹{{ $item->qnt*$item->getProductList->price }}
                                    </td>
                                </tr>
                                @php
                                $total+=$item->qnt*$item->getProductList->price;
                                @endphp
                                @empty
                                <td colspan="6">
                                    <h6 class="product-name text-center"> Your cart is empty.</h6>
                                </td>

                                @endforelse

                                @if (count($cartList)>0)
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>


                                    <td align="right"><span class="total-title">Cart Total<small>
                                                <p class="text-bold">Cash on
                                                    Delivery</p>
                                            </small></span></td>
                                    <td align="center"><span class="grand-total" id="total">₹{{ $total }}</span></td>
                                </tr>

                                @endif
                            </tbody>
                        </table>
                        @if (count($cartList)>0)
                        <div class="button-box-content">
                            <div class="coupon-code-box">
                                <form name="" action="">
                                    <input type="text" class="coupon-code" placeholder="Coupon Code">
                                    <button class="code-cta">Apply COUPON</button>
                                </form>
                                <a href="#" class="available-coupons">Check Available Coupons</a>
                            </div>
                            <div class="checkout-button-box">
                                <button class="update">Update Cart</button>

                                <button class="checkout" id="checkout" onclick="checkout()">Proceed to
                                    Checkout</button>

                            </div>
                        </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </section>


    @include('bebonnie.layouts.footer')


    @include('bebonnie.layouts.footerJs')

    <script>
        function checkout() {
            window.location.href = '{{ route("order") }}'
        }

        function qntChange( id ) {
            var qnt = $( '#qnt' + id ).val();
            var oldPrice = $( '#oldPrice' + id ).val();
            var crntPrice = parseFloat( qnt ) * parseFloat( oldPrice );

            console.log( 'qnt', qnt, 'oldPrice', oldPrice, 'crntPrice', crntPrice );
            $( '#subTotal' + id ).text( `₹${crntPrice}` );

            const csrf_token = $( 'meta[name="csrf-token"]' ).attr( 'content' );
            $.ajax( {
                type: 'get',
                url: '{{ route("updateCart") }}',
                data: {
                    'cartId': id,
                    'qnt': qnt
                },
                cache: false,
                headers: {
                    'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
                },
                success: ( data ) => {
                    if ( data.status ) {
                        $( '#total' ).text( `₹${data.total}` );
                    }
                }
            } )
        }


        $( function () {
            //
        } )

    </script>

</body>



</html>
