@extends('template.master')

@section('title', 'Home')

@section('content')

    <!-- section category start -->
    <section class="category-section">
        <div id="categoryCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#categoryCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#categoryCarousel" data-bs-slide-to="1"></button>
            </div>

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="d-flex justify-content-center gap-4 py-4">
                        <div class="text-center">
                            <div class="rounded-circle bg-danger d-flex justify-content-center align-items-center"
                                style="width: 70px; height: 70px;">
                                <a href="" style="width: 30px;"><i class="fa-solid fa-tower-broadcast"></i></a>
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
            <h2>Gaming</h2>
            <!-- Card 1 -->
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="image/image_product/produk_1.png" alt="Card image cap">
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
                <img class="card-img-top" src="image/image_product/produk_2.png" alt="Card image cap">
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
                <img class="card-img-top" src="image/image_product/produk_3.png" alt="Card image cap">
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
                <img class="card-img-top" src="image/image_product/produk_4.png" alt="Card image cap">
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
                <img class="card-img-top" src="image/image_product_terbaik/produk_5.png" alt="Card image cap">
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
                <img class="card-img-top" src="image/image_product_terbaik/produk_7.png" alt="Card image cap">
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
                <img class="card-img-top" src="image/image_product/produk_7.png" alt="Card image cap">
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
                <img class="card-img-top" src="image/image_product_terbaik/produk_8.png" alt="Card image cap">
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

@endsection
