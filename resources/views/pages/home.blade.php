
@extends('template.master')

@section('title', 'Home')

@section('content')

    <!-- section carousel start -->
    <section class="carousel-section">
        <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                    aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                    aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3"
                    aria-label="Slide 4"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="4"
                    aria-label="Slide 5"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="5"
                    aria-label="Slide 6"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="6"
                    aria-label="Slide 7"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('image/img_home_1.png') }}" class="d-block w-100" alt="First slide">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('image/img_home_2.png') }}" class="d-block w-100" alt="Second slide">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('image/img_home_3.png') }}" class="d-block w-100" alt="Second slide">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('image/img_home_4.png') }}" class="d-block w-100" alt="Second slide">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('image/img_home_5.png') }}" class="d-block w-100" alt="Second slide">
                </div>
                <div class="carousel-item">
                    <video class="d-block w-100" autoplay loop muted>
                        <source src="video/keyboard.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="carousel-item">
                    <video class="d-block w-100" autoplay loop muted>
                        <source src="video/game_pad.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>
    <!-- section carousel end -->

    <!-- section category start -->
    <section class="category-section">
        <div id="categoryCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#categoryCarousel" data-bs-slide-to="0"
                    class="active"></button>
                <button type="button" data-bs-target="#categoryCarousel" data-bs-slide-to="1"></button>
            </div>

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="d-flex justify-content-center gap-4 py-4">
                        <div class="text-center">
                            <div class="rounded-circle bg-danger d-flex justify-content-center align-items-center"
                                style="width: 70px; height: 70px;">
                                <a href="" style="width: 30px;"><i
                                        class="fa-solid fa-tower-broadcast"></i></a>
                            </div>
                            <p class="fw-bold mt-2 mb-0">CABLES</p>
                            <small class="text-muted">17 products</small>
                        </div>
                        <div class="text-center">
                            <div class="rounded-circle bg-danger d-flex justify-content-center align-items-center"
                                style="width: 70px; height: 70px;">
                                <a href="" style="width: 30px;"><i class="fa-solid fa-headphones"></i></a>
                            </div>
                            <p class="fw-bold mt-2 mb-0">AUDIO</p>
                            <small class="text-muted">28 products</small>
                        </div>
                        <div class="text-center">
                            <div class="rounded-circle bg-danger d-flex justify-content-center align-items-center"
                                style="width: 70px; height: 70px;">
                                <a href="" style="width: 30px;"><i class="fa-solid fa-rug"></i></a>
                            </div>
                            <p class="fw-bold mt-2 mb-0">MOUSEPAD</p>
                            <small class="text-muted">12 products</small>
                        </div>
                        <div class="text-center">
                            <div class="rounded-circle bg-danger d-flex justify-content-center align-items-center"
                                style="width: 70px; height: 70px;">
                                <a href="" style="width: 30px;"><i class="fa-solid fa-couch"></i></a>
                            </div>
                            <p class="fw-bold mt-2 mb-0">FURNITURE</p>
                            <small class="text-muted">14 products</small>
                        </div>
                        <div class="text-center">
                            <div class="rounded-circle bg-danger d-flex justify-content-center align-items-center"
                                style="width: 70px; height: 70px;">
                                <a href="" style="width: 30px;"><i class="fa-solid fa-gamepad"></i></a>
                            </div>
                            <p class="fw-bold mt-2 mb-0">GEARS</p>
                            <small class="text-muted">20 products</small>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="d-flex justify-content-center gap-4 py-4">
                        <div class="text-center">
                            <div class="rounded-circle bg-danger d-flex justify-content-center align-items-center"
                                style="width: 70px; height: 70px;">
                                <a href="" style="width: 30px;"><i class="fa-regular fa-keyboard"></i></a>
                            </div>
                            <p class="fw-bold mt-2 mb-0">KEYBOARD GAMING</p>
                            <small class="text-muted">22 products</small>
                        </div>
                        <div class="text-center">
                            <div class="rounded-circle bg-danger d-flex justify-content-center align-items-center"
                                style="width: 70px; height: 70px;">
                                <a href="" style="width: 30px;"><i class="fa-solid fa-computer-mouse"></i></a>
                            </div>
                            <p class="fw-bold mt-2 mb-0">MOUSE GAMING</p>
                            <small class="text-muted">22 products</small>
                        </div>
                        <div class="text-center">
                            <div class="rounded-circle bg-danger d-flex justify-content-center align-items-center"
                                style="width: 70px; height: 70px;">
                                <a href="" style="width: 30px;"><i class="fa-solid fa-wifi"></i></a>
                            </div>
                            <p class="fw-bold mt-2 mb-0">SMART LIFE</p>
                            <small class="text-muted">86 products</small>
                        </div>
                        <div class="text-center">
                            <div class="rounded-circle bg-danger d-flex justify-content-center align-items-center"
                                style="width: 70px; height: 70px;">
                                <a href="" style="width: 30px;"><i
                                        class="fa-solid fa-battery-quarter"></i></a>
                            </div>
                            <p class="fw-bold mt-2 mb-0">CHARGER</p>
                            <small class="text-muted">12 products</small>
                        </div>
                        <div class="text-center">
                            <div class="rounded-circle bg-danger d-flex justify-content-center align-items-center"
                                style="width: 70px; height: 70px;">
                                <a href="" style="width: 30px;"><i class="fa-solid fa-gears"></i></a>
                            </div>
                            <p class="fw-bold mt-2 mb-0">PRODUCTIVITY</p>
                            <small class="text-muted">23 products</small>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#categoryCarousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#categoryCarousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle"></span>
            </button>
        </div>
    </section>
    <!-- section category end -->

    <!-- section product terbaru start -->
    <section class="product-section">
        <div class="product-container">
            <h2>Produk Terbaru</h2>
            <!-- Card 1 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product/produk_1.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech EOS PRO II Gamepad HALL EFFECT Wireless Bluetooth Joystick PC Android
                        IOS for Laptop PC WGP15V2</p>
                    <div class="price-section">
                        <span class="discount">-67%</span>
                        <span class="original-price">Rp 1.199.000</span>
                        <div class="current-price">Rp 399.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product/produk_2.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech EOS PRO II S Gamepad HALL EFFECT Mechanical Wireless Bluetooth
                        Joystick PC Android IOS for Laptop PC WGP15V2S</p>
                    <div class="price-section">
                        <span class="discount">-62%</span>
                        <span class="original-price">Rp 1.299.000</span>
                        <div class="current-price">Rp 449.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product/produk_3.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech Cooling Pad RGB NC22 Notebook Cooler with Phone Holder Adjustable Fan
                        Speed up to 14kg 19 inch laptop gaming</p>
                    <div class="price-section">
                        <span class="discount">-62%</span>
                        <span class="original-price">Rp 899.000</span>
                        <div class="current-price">Rp 339.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 4 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product/produk_4.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech CARBON 7.1 HG30 Headset Gaming USB 7.1 Virtual Surround Sound Mic
                        Noise Cancelling, Driver 40 mm, PC Laptop Mac, PS4 PS5, Switch</p>
                    <div class="price-section">
                        <span class="discount">-49%</span>
                        <span class="original-price">Rp 699.000</span>
                        <div class="current-price">Rp 359.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 5 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product/produk_5.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech Notebook Stand NS12 – Portable Laptop Stand Holder, Aluminum Alloy,
                        16-Level Height Adjustable, Anti-Slip Base, Enhanced Ventilation</p>
                    <div class="price-section">
                        <span class="discount">-33%</span>
                        <span class="original-price">Rp 299.000</span>
                        <div class="current-price">Rp 199.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 6 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product/produk_6.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech Notebook Stand NS11 – Portable Laptop Holder, 6-Level Height
                        Adjustable, Aluminum Alloy, Support up to 15.6</p>
                    <div class="price-section">
                        <span class="discount">-50%</span>
                        <span class="original-price">Rp 199.000</span>
                        <div class="current-price">Rp 99.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 7 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product/produk_7.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech TAMAGO II WHG04 Wireless 2.4ghz Bluetooth Multi Platform Headset
                        Headphone</p>
                    <div class="price-section">
                        <span class="discount">-58%</span>
                        <span class="original-price">Rp 799.000</span>
                        <div class="current-price">Rp 339.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 8 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product/produk_8.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech Life Portable Cooler PAC3 – Kipas Mini 13000 RPM, 100 Speed
                        Adjustment, LCD Display, Powerful Airflow</p>
                    <div class="price-section">
                        <span class="discount">-50%</span>
                        <span class="original-price">Rp 499.000</span>
                        <div class="current-price">Rp 249.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
        </div>
    </section>
    <!-- section product terbaru end -->

    <!-- section pilihan terbaik start -->
    <section class="product-section">
        <div class="product-container">
            <h2>Pilihan Terbaik</h2>
            <!-- Card 1 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product_terbaik/produk_1.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech MAXFIT67 Wireless Hotswapable Mechanical Keyboard Gaming</p>
                    <div class="price-section">
                        <div class="current-price">Rp 3.490.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product_terbaik/produk_2.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech Meja Elektrik Adjustable Standing Desk Electric Work Station (110 x 60
                        cm) - WS311</p>
                    <div class="price-section">
                        <span class="discount">-50%</span>
                        <span class="original-price">Rp 3.999.000</span>
                        <div class="current-price">Rp 1.999.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product_terbaik/produk_3.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech Kursi Kerja Kantor OCA258s V2 Premium Office Chair ARM REST 3D Soft
                    </p>
                    <div class="price-section">
                        <span class="discount">-52%</span>
                        <span class="original-price">Rp 2.499.000</span>
                        <div class="current-price">Rp 1.199.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 4 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product_terbaik/produk_4.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech Kursi Kerja Kantor OCA258 Premium Office Chair</p>
                    <div class="price-section">
                        <span class="discount">-50%</span>
                        <span class="original-price">Rp 2.199.000</span>
                        <div class="current-price">Rp 1.099.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 5 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product_terbaik/produk_5.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech MAXFIT70 MK911 Wireless 65% Mechanical Keyboard Gaming</p>
                    <div class="price-section">
                        <span class="discount">-52%</span>
                        <span class="original-price">Rp 2.299.000</span>
                        <div class="current-price">Rp 1.099.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 6 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product_terbaik/produk_6.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech Kursi Kerja Kantor OCB258 Premium Office Chair</p>
                    <div class="price-section">
                        <span class="discount">-50%</span>
                        <span class="original-price">Rp 1.999.000</span>
                        <div class="current-price">Rp 999.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 7 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product_terbaik/produk_7.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Fantech Helios II PRO S 8K 4K XD3 v3 Wireless Mouse Gaming</p>
                    <div class="price-section">
                        <span class="discount">-50%</span>
                        <span class="original-price">Rp 1.999.000</span>
                        <div class="current-price">Rp 999.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 8 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product_terbaik/produk_8.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">BUNDLING MAXFIT6 MK920</p>
                    <div class="price-section">
                        <div class="current-price">Rp 999.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
        </div>
    </section>
    <!-- section pilihan terbaik start -->

    <!-- section collaboration start -->
    <section class="product-section-collab">
        <div class="product-container-collab">
            <h2>Official Collaboration One Piece Fantech</h2>
            <!-- Card 1 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product_collab/produk_1.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Official Collaboration One Piece Fantech - Kaido</p>
                    <div class="price-section">
                        <span class="discount">-70%</span>
                        <span class="original-price">Rp 499.000</span>
                        <div class="current-price">Rp 149.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product_collab/produk_2.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Official Collaboration One Piece Fantech - Monkey D. Luffy</p>
                    <div class="price-section">
                        <div class="current-price">Rp 499.000 - Rp 1.479.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product_collab/produk_3.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Official Collaboration One Piece Fantech - Nico Robin</p>
                    <div class="price-section">
                        <div class="current-price">Rp 499.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 4 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product_collab/produk_4.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Official Collaboration One Piece Fantech - Roronoa Zoro</p>
                    <div class="price-section">
                        <div class="current-price">Rp 499.000 - Rp 1.479.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
            <!-- Card 5 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="{{ asset('image/image_product_collab/produk_5.png') }}"
                    alt="Card image cap">
                <div class="card-body d-flex flex-column">
                    <p class="card-text">Official Collaboration One Piece Fantech - Vinsmoke Sanji</p>
                    <div class="price-section">
                        <div class="current-price">Rp 499.000 - Rp 1.479.000</div>
                    </div>
                    <a href="#" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
        </div>
    </section>
    <!-- section collaboration end -->

@endsection

