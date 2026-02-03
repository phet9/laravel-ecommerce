<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cart</title>
    <link rel="shortcut icon" href="/frontend/images/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="/frontend/images/apple-touch-icon.png">
    <link rel="stylesheet" href="/frontend/css/bootstrap.min.css">
    <link rel="stylesheet" href="/frontend/css/style.css">
    <link rel="stylesheet" href="/frontend/css/responsive.css">
    <link rel="stylesheet" href="/frontend/css/custom.css">
</head>
<body>
    @php
        $cartCount = collect($cart['items'])->sum('quantity');
        $subtotal = $cart['total'] ?? 0;
        $discount = 0;
        $coupon = 0;
        $tax = 0;
        $shipping = 0;
        $grandTotal = $subtotal - $discount - $coupon + $tax + $shipping;
    @endphp

    <div class="main-top">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                    <div class="text-slid-box">
                        <div id="offer-box" class="carouselTicker">
                            <ul class="offer-box">
                                <li>
                                    <i class="fab fa-opencart"></i> Off 10%! Shop Now Man
                                </li>
                                <li>
                                    <i class="fab fa-opencart"></i> 50% - 80% off on Fashion
                                </li>
                                <li>
                                    <i class="fab fa-opencart"></i> 20% off Entire Purchase Promo code: offT20
                                </li>
                                <li>
                                    <i class="fab fa-opencart"></i> Off 50%! Shop Now
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                    <div class="right-phone-box">
                        <p>Call US :- <a href="#"> +11 900 800 100</a></p>
                    </div>
                    <div class="our-link">
                        <ul>
                            <li><a href="#">My Account</a></li>
                            <li><a href="#">Our location</a></li>
                            <li><a href="{{ route('register') }}">Register</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <header class="main-header">
        <nav class="navbar navbar-expand-lg navbar-light brand-center bg-light navbar-default bootsnav">
            <div class="container">
                <div class="navbar-header">
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-menu" aria-controls="navbars-rs-food" aria-expanded="false" aria-label="Toggle navigation">
                        <i class="fa fa-bars"></i>
                    </button>
                    <a class="navbar-brand" href="{{ route('home') }}"><img src="/frontend/images/logo.png" class="logo" alt=""></a>
                </div>

                <div class="collapse navbar-collapse" id="navbar-menu">
                    <ul class="nav navbar-nav ml-auto" data-in="fadeInDown" data-out="fadeOutUp">
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="/frontend/about.html">About Us</a></li>
                        <li class="dropdown megamenu-fw">
                            <a href="#" class="nav-link dropdown-toggle arrow" data-toggle="dropdown">Product</a>
                            <ul class="dropdown-menu megamenu-content" role="menu">
                                <li>
                                    <div class="row">
                                        <div class="col-menu col-md-3">
                                            <h6 class="title">Accessories</h6>
                                            <div class="content">
                                                <ul class="menu-col">
                                                    <li><a href="{{ route('home') }}">Computer Cases & Accessories</a></li>
                                                    <li><a href="{{ route('home') }}">Motherboards</a></li>
                                                    <li><a href="{{ route('home') }}">Sound Cards</a></li>
                                                    <li><a href="{{ route('home') }}">Heatsinks & Cooling</a></li>
                                                    <li><a href="{{ route('home') }}">Processors</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-menu col-md-3">
                                            <h6 class="title">Tablets & Mobiles</h6>
                                            <div class="content">
                                                <ul class="menu-col">
                                                    <li><a href="{{ route('home') }}">Computer Cases & Accessories</a></li>
                                                    <li><a href="{{ route('home') }}">Motherboards</a></li>
                                                    <li><a href="{{ route('home') }}">Sound Cards</a></li>
                                                    <li><a href="{{ route('home') }}">Heatsinks & Cooling</a></li>
                                                    <li><a href="{{ route('home') }}">Processors</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-menu col-md-3">
                                            <h6 class="title">TV & Audio</h6>
                                            <div class="content">
                                                <ul class="menu-col">
                                                    <li><a href="{{ route('home') }}">Computer Cases & Accessories</a></li>
                                                    <li><a href="{{ route('home') }}">Motherboards</a></li>
                                                    <li><a href="{{ route('home') }}">Sound Cards</a></li>
                                                    <li><a href="{{ route('home') }}">Heatsinks & Cooling</a></li>
                                                    <li><a href="{{ route('home') }}">Processors</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-menu col-md-3">
                                            <h6 class="title">Computers</h6>
                                            <div class="content">
                                                <ul class="menu-col">
                                                    <li><a href="{{ route('home') }}">Computer Cases & Accessories</a></li>
                                                    <li><a href="{{ route('home') }}">Motherboards</a></li>
                                                    <li><a href="{{ route('home') }}">Sound Cards</a></li>
                                                    <li><a href="{{ route('home') }}">Heatsinks & Cooling</a></li>
                                                    <li><a href="{{ route('home') }}">Processors</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </li>
                        <li class="dropdown active">
                            <a href="#" class="nav-link dropdown-toggle arrow" data-toggle="dropdown">SHOP</a>
                            <ul class="dropdown-menu">
                                <li><a href="{{ route('cart.index') }}">Cart</a></li>
                                <li><a href="{{ route('checkout.index') }}">Checkout</a></li>
                                <li><a href="/frontend/my-account.html">My Account</a></li>
                                <li><a href="/frontend/wishlist.html">Wishlist</a></li>
                                <li><a href="{{ route('home') }}">Shop Detail</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    </ul>
                </div>

                <div class="attr-nav">
                    <ul>
                        <li class="search"><a href="#"><i class="fa fa-search"></i></a></li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-shopping-bag"></i>
                                <span class="badge">{{ $cartCount }}</span>
                            </a>
                            <ul class="dropdown-menu cart-list">
                                @if ($cartCount === 0)
                                    <li class="total">
                                        <span class="float-right"><strong>Total</strong>: $ 0.00</span>
                                        <a href="{{ route('cart.index') }}" class="btn btn-default hvr-bounce-to-bottom btn-cart">VIEW CART</a>
                                    </li>
                                @else
                                    @foreach (collect($cart['items'])->take(3) as $item)
                                        <li>
                                            <a href="{{ route('shop.show', $item['product_id']) }}" class="photo">
                                                <img src="{{ $item['image'] ?: '/frontend/images/logo.png' }}" class="cart-thumb" alt="{{ $item['name'] }}" />
                                            </a>
                                            <h6><a href="{{ route('shop.show', $item['product_id']) }}">{{ $item['name'] }}</a></h6>
                                            <p>{{ $item['quantity'] }}x - <span class="price">${{ number_format($item['price'], 2) }}</span></p>
                                        </li>
                                    @endforeach
                                    <li class="total">
                                        <span class="float-right"><strong>Total</strong>: $ {{ number_format($cart['total'], 2) }}</span>
                                        <a href="{{ route('cart.index') }}" class="btn btn-default hvr-bounce-to-bottom btn-cart">VIEW CART</a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="top-search">
        <div class="container">
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control" placeholder="Search">
                <span class="input-group-addon close-search"><i class="fa fa-times"></i></span>
            </div>
        </div>
    </div>

    <div class="all-title-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>Cart</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Shop</a></li>
                        <li class="breadcrumb-item active">Cart</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="cart-box-main">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if (count($cart['items']) === 0)
                <div class="row">
                    <div class="col-lg-12">
                        <div class="alert alert-info">Your cart is empty.</div>
                        <a href="{{ route('home') }}" class="btn hvr-bounce-to-bottom">Continue Shopping</a>
                    </div>
                </div>
            @else
                <div class="row">
                    <div class="col-lg-12">
                        <div class="table-main table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Images</th>
                                        <th>Product Name</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th>Remove</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cart['items'] as $item)
                                        <tr>
                                            <td class="thumbnail-img">
                                                <a href="{{ route('shop.show', $item['product_id']) }}">
                                                    <img class="img-thumbnail img-fluid" src="{{ $item['image'] ?: '/frontend/images/logo.png' }}" alt="{{ $item['name'] }}" />
                                                </a>
                                            </td>
                                            <td class="name-pr">
                                                <a href="{{ route('shop.show', $item['product_id']) }}">{{ $item['name'] }}</a>
                                            </td>
                                            <td class="price-pr">
                                                <p>$ {{ number_format($item['price'], 2) }}</p>
                                            </td>
                                            <td class="quantity-box">
                                                <input type="number" size="4" value="{{ $item['quantity'] }}" min="0" step="1" class="c-input-text qty text" name="quantities[{{ $item['product_id'] }}]" form="cart-update">
                                            </td>
                                            <td class="total-pr">
                                                <p>$ {{ number_format($item['subtotal'], 2) }}</p>
                                            </td>
                                            <td class="remove-pr">
                                                <form method="post" action="{{ route('cart.remove', $item['product_id']) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-link p-0"><i class="fas fa-times"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <form id="cart-update" method="post" action="{{ route('cart.update') }}">
                    @csrf
                </form>

                <div class="row my-5">
                    <div class="col-lg-6 col-sm-6">
                        <div class="coupon-box">
                            <div class="input-group input-group-sm">
                                <input class="form-control" placeholder="Enter your coupon code" aria-label="Coupon code" type="text">
                                <div class="input-group-append">
                                    <button class="btn btn-theme" type="button">Apply Coupon</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6">
                        <div class="update-box">
                            <button type="submit" form="cart-update">Update Cart</button>
                        </div>
                    </div>
                </div>

                <div class="row my-5">
                    <div class="col-lg-8 col-sm-12"></div>
                    <div class="col-lg-4 col-sm-12">
                        <div class="order-box">
                            <h3>Order summary</h3>
                            <div class="d-flex">
                                <h4>Sub Total</h4>
                                <div class="ml-auto font-weight-bold"> $ {{ number_format($subtotal, 2) }} </div>
                            </div>
                            <div class="d-flex">
                                <h4>Discount</h4>
                                <div class="ml-auto font-weight-bold"> $ {{ number_format($discount, 2) }} </div>
                            </div>
                            <hr class="my-1">
                            <div class="d-flex">
                                <h4>Coupon Discount</h4>
                                <div class="ml-auto font-weight-bold"> $ {{ number_format($coupon, 2) }} </div>
                            </div>
                            <div class="d-flex">
                                <h4>Tax</h4>
                                <div class="ml-auto font-weight-bold"> $ {{ number_format($tax, 2) }} </div>
                            </div>
                            <div class="d-flex">
                                <h4>Shipping Cost</h4>
                                <div class="ml-auto font-weight-bold"> {{ $shipping > 0 ? '$ ' . number_format($shipping, 2) : 'Free' }} </div>
                            </div>
                            <hr>
                            <div class="d-flex gr-total">
                                <h5>Grand Total</h5>
                                <div class="ml-auto h5"> $ {{ number_format($grandTotal, 2) }} </div>
                            </div>
                            <hr>
                        </div>
                    </div>
                    <div class="col-12 d-flex shopping-box">
                        <a href="{{ route('checkout.index') }}" class="ml-auto btn hvr-bounce-to-bottom">Checkout</a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="info-box">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-sm-6 col-lg-3">
                    <div class="media service-block">
                        <div class="service-block-icon"> <i class="fas fa-truck"></i> </div>
                        <div class="media-body">
                            <h6>FREE SHIPPING &amp; RETURN</h6>
                            <div class="service-block-desc">Get free shipping for all orders $99 or more</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="media service-block">
                        <div class="service-block-icon"> <i class="fas fa-sync-alt"></i> </div>
                        <div class="media-body">
                            <h6>MONEY BACK GUARANTEE</h6>
                            <div class="service-block-desc">Get the item you ordered, or your money back</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="media service-block">
                        <div class="service-block-icon"> <i class="fas fa-shield-alt"></i> </div>
                        <div class="media-body">
                            <h6>100% SECURE PAYMENT</h6>
                            <div class="service-block-desc">Your transaction are secure with SSL Encryption</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="media service-block">
                        <div class="service-block-icon"> <i class="fas fa-phone"></i> </div>
                        <div class="media-body">
                            <h6>ONLINE SUPPORT 24/7</h6>
                            <div class="service-block-desc">Chat with experts or have us call you right away</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-main">
            <div class="container">
                <div class="row">
                    <aside class="col-lg-3 col-sm-6 white">
                        <h5 class="title">Customer Services</h5>
                        <ul class="list-unstyled">
                            <li> <a href="#">Help center</a></li>
                            <li> <a href="#">Money refund</a></li>
                            <li> <a href="#">Terms and Policy</a></li>
                            <li> <a href="#">Open dispute</a></li>
                        </ul>
                    </aside>
                    <aside class="col-lg-3 col-sm-6 white">
                        <h5 class="title">My Account</h5>
                        <ul class="list-unstyled">
                            <li> <a href="{{ route('login') }}"> User Login </a></li>
                            <li> <a href="{{ route('register') }}"> User register </a></li>
                            <li> <a href="#"> Account Setting </a></li>
                            <li> <a href="#"> My Orders </a></li>
                            <li> <a href="#"> My Wishlist </a></li>
                        </ul>
                    </aside>
                    <aside class="col-lg-3 col-sm-6 white">
                        <h5 class="title">About</h5>
                        <ul class="list-unstyled">
                            <li> <a href="#"> Our history </a></li>
                            <li> <a href="#"> How to buy </a></li>
                            <li> <a href="#"> Delivery and payment </a></li>
                            <li> <a href="#"> Advertice </a></li>
                            <li> <a href="#"> Partnership </a></li>
                        </ul>
                    </aside>
                    <aside class="col-lg-3 col-sm-6">
                        <article class="white">
                            <h5 class="title">Contacts</h5>
                            <p>
                                <strong>Phone: </strong> +8834 56789 <br>
                                <strong>Fax:</strong> +8834 56789
                            </p>
                            <div class="btn-group white">
                                <a class="btn btn-facebook" title="Facebook" target="_blank" href="#"><i class="fab fa-facebook-f  fa-fw"></i></a>
                                <a class="btn btn-instagram" title="Instagram" target="_blank" href="#"><i class="fab fa-instagram  fa-fw"></i></a>
                                <a class="btn btn-youtube" title="Youtube" target="_blank" href="#"><i class="fab fa-youtube  fa-fw"></i></a>
                                <a class="btn btn-twitter" title="Twitter" target="_blank" href="#"><i class="fab fa-twitter  fa-fw"></i></a>
                            </div>
                        </article>
                    </aside>
                </div>
            </div>
        </div>
    </footer>

    <div class="footer-copyright">
        <p class="footer-company">All Rights Reserved. &copy; 2018 <a href="#">IGTU Electronics</a> Design By :
            <a href="https://html.design/">html design</a></p>
    </div>

    <a href="#" id="back-to-top" title="Back to top" style="display: none;"><i class="fas fa-angle-double-up"></i></a>

    <script src="/frontend/js/jquery-3.2.1.min.js"></script>
    <script src="/frontend/js/popper.min.js"></script>
    <script src="/frontend/js/bootstrap.min.js"></script>
    <script src="/frontend/js/jquery.superslides.min.js"></script>
    <script src="/frontend/js/bootstrap-select.js"></script>
    <script src="/frontend/js/inewsticker.js"></script>
    <script src="/frontend/js/bootsnav.js"></script>
    <script src="/frontend/js/images-loded.min.js"></script>
    <script src="/frontend/js/isotope.min.js"></script>
    <script src="/frontend/js/owl.carousel.min.js"></script>
    <script src="/frontend/js/baguetteBox.min.js"></script>
    <script src="/frontend/js/form-validator.min.js"></script>
    <script src="/frontend/js/contact-form-script.js"></script>
    <script src="/frontend/js/custom.js"></script>
</body>
</html>

