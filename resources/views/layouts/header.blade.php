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
                <li class="{{ Request::is('/') ? 'active' : '' }}"><a href="{{ route('home') }}">Home</a></li>
                <li class="{{ Request::is('gaming') ? 'active' : '' }}"><a href="{{ route('gaming') }}">Gaming</a></li>
                <li class="{{ Request::is('smart-life') ? 'active' : '' }}"><a href="{{ route('smart_life') }}">Smart Life</a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Software <i class="fa-solid fa-caret-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="https://fantechworld.com/pages/download-audio">Software Headset</a></li>
                        <li><a href="https://fantechworld.com/pages/download-keyboard">Software Keyboard</a></li>
                        <li><a href="https://fantechworld.com/pages/download-mice">Software Mouse</a></li>
                        <li><a href="https://fantechworld.com/pages/download-console">Firmware gamepad</a></li>
                    </ul>
                </li>
                <li class="{{ Request::is('promo') ? 'active' : '' }}"><a href="{{ route('promo') }}">Promo</a></li>
                <li class="{{ Request::is('contact') ? 'active' : '' }}"><a href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
            <div class="nav-icons-two">
                <a href="{{ url('/profile') }}"><i class="fa-regular fa-user"></i></a>
                <a href="{{ url('/wishlist') }}"><i class="fa-regular fa-heart"></i></a>
                <a href="{{ url('/cart') }}" class="icons-shopping"><i class="fa-solid fa-cart-shopping"></i></a>
            </div>
        </nav>
    </header>
    <!-- header end -->
