<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fantech Official | Gaming Store Fantech ID</title>
    <link rel="icon" href="{{ asset('image/logo.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">
</head>

<body>

    <!-- header start -->
    <header>
        <div class="container-navbar">
            <div class="logo">
                <img src="{{ asset('image/logo_navbar.png') }}" alt="Fantech Logo">
            </div>
            <div class="search-bar">
                <form action="">
                    <input type="text" placeholder="Search for products">
                    <button type="submit"><i class="fa fa-search"></i></button>
                </form>
            </div>
            <div class="nav-icons">
                <div class="nav-item">
                    <img src="{{ asset('image/chat_call.png') }}" alt="Call Center">
                    <div class="text-group">
                        <p>Call Center</p>
                        <a
                            href="https://wa.me/+6281119094439?text=Hallo%20saya%20ingin%20bertanya%20">+6281119094439</a>
                    </div>
                </div>
                <div class="nav-item">
                    <img src="{{ asset('image/internet.png') }}" alt="Location">
                    <div class="text-group">
                        <p>Indonesia</p>
                        <a href="#">Free Shipping</a>
                    </div>
                </div>
            </div>
        </div>
        <nav class="navbar-two">
            <ul class="nav-links">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('gaming') }}">Gaming</a>
                </li>
                <li><a href="{{ route('smart_life') }}">Smart
                        Life</a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Software <i class="fa-solid fa-caret-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="https://fantechworld.com/pages/download-audio">Software Headset</a></li>
                        <li><a href="https://fantechworld.com/pages/download-keyboard">Software Keyboard</a></li>
                        <li><a href="https://fantechworld.com/pages/download-mice">Software Mouse</a></li>
                        <li><a href="https://fantechworld.com/pages/download-console">Firmware gamepad</a></li>
                    </ul>
                </li>
                <li><a href="{{ route('promo') }}">Promo</a></li>
                <li><a href="{{ route('contact') }}">Contact
                        Us</a>
                </li>
            </ul>
            <div class="nav-icons-two">
                <a href="{{ url('/profile') }}"><i class="fa-regular fa-user"></i></a>
                <a href="{{ url('/wishlist') }}"><i class="fa-regular fa-heart"></i></a>
                <a href="{{ url('/cart') }}" class="icons-shopping"><i class="fa-solid fa-cart-shopping"></i></a>
            </div>
        </nav>
    </header>
    <!-- header end -->

    @yield('content')

     <!-- Footer start -->
    <footer class="text-center text-lg-start bg-body-tertiary text-muted">
        <!-- Section: Links  -->
        <section class="py-4">
            <div class="container text-center text-md-start">
                <div class="row mt-3">
                    <!-- Column 1: Logo & Social Media -->
                    <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4">
                        <h6 class="text-uppercase fw-bold mb-4">
                            <img src="{{ asset('image/logo_navbar.png') }}" alt="Fantech Logo" class="logo-footer">
                        </h6>
                        <p class="mb-3">
                            Question?<br>
                            <a href="https://wa.me/+6281119094439?text=Hallo%20saya%20ingin%20bertanya%20"
                                class="text-decoration-none">
                                <b>081119094439</b>
                            </a>
                        </p>
                        <p class="mb-2">Follow us</p>
                        <div class="social-icons">
                            <a href="https://www.facebook.com/fantechindonesia" class="text-reset me-4">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.instagram.com/fantech.id/" class="text-reset me-4">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://www.youtube.com/@fantechindonesia" class="text-reset me-4">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="https://www.tiktok.com/@fantech.id?lang=en" class="text-reset me-4">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Column 2: Our Store -->
                    <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mb-4">
                        <h6 class="text-uppercase fw-bold mb-4">Our Store</h6>
                        <p>Fantech Indonesia Sedayu Square Blok J No. 27 Jl. Lingkar Luar Barat Cengkareng - Jakarta
                            Barat 11730</p>
                    </div>

                    <!-- Column 3: Dealer Welcome -->
                    <div class="col-md-3 col-lg-2 col-xl-3 mx-auto mb-4">
                        <h6 class="text-uppercase fw-bold mb-4">Dealer Welcome</h6>
                        <p class="mb-2">CV. GOLDEN TECHNOLOGY INDO</p>
                        <p class="mb-3">Sedayu Square Blok J no. 26 Jl. Lingkar Luar Barat Cengkareng - Jakarta Barat
                            11730</p>
                        <p class="mb-3">
                            <a href="sales@goldentech.id">sales@goldentech.id</a><br>
                            <a href="marketingfantech@gmail.com">marketingfantech@gmail.com</a>
                        </p>
                        <p class="mb-0">
                            Text for more in<br>
                            Sales 1: <a
                                href="https://wa.me/+6285283333267?text=Saya%20Tertarik%20Dengan%20Produk%20Andahttps://wa.me/+6285283333267?text=Saya%20Tertarik%20Dengan%20Produk%20Anda">+62
                                852-8333-3267</a><br>
                            Sales 2: <a
                                href="https://wa.me/+6281119032720?text=Saya%20Tertarik%20Dengan%20Produk%20Anda">+62
                                811-1903-2720</a>
                        </p>
                    </div>

                    <!-- Column 4: Company -->
                    <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
                        <h6 class="text-uppercase fw-bold mb-4">Company</h6>
                        <p><a href="https://fantech.id/about-us/" class="text-decoration-none text-muted">About Us</a>
                        </p>
                        <p><a href="https://fantech.id/contact-us"
                                class="text-decoration-none text-muted">Contacts</a></p>
                        <p><a href="https://fantech.id/sertifikat-postel/"
                                class="text-decoration-none text-muted">E-Postal</a></p>
                        <p><a href="https://fantech.id/blog" class="text-decoration-none text-muted">Blog</a></p>
                        <p><a href="https://fantech.id/syarat-ketentuan/"
                                class="text-decoration-none text-muted">Syarat dan Ketentuan</a></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Copyright -->
        <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05);">
            <p>Copyright &copy; <span id="year"></span> Fantech. All rights reserved.</p>
            <p>Created by <a href="https://www.instagram.com/frdddd._/?hl=en-gb" class="text-reset fw-bold">Farid</a>
            </p>
        </div>
    </footer>
    <!-- Footer end -->



    <!-- script js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const myCarousel = new bootstrap.Carousel(document.getElementById('carouselExampleIndicators'), {
            interval: 3000,
            wrap: true,
            ride: true
        });
    </script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <script>
        document.getElementById("year").textContent = new Date().getFullYear();
    </script>
    <!-- script js end -->
</body>

</html>
