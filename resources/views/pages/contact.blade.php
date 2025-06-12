@extends('template.master')

@section('title', 'Home')

@section('content')


    <section class="contact-section">
        <!-- Bagian Info Kontak -->
        <div class="contact-container">
            <div class="contact-card">
                <p class="subtitle">Pusat Penjualan Produk</p>
                <h1>Pertanyaan<br>Penjualan dan Produk</h1>
                <p class="description">Untuk melakukan pembelian produk-produk Fantech, Anda bisa langsung kunjungi Fantech Experience Store yang merupakan pusat penjualan dengan persediaan produk terlengkap. Fantech Experience Store mampu memberikan pengalaman berbelanja yang menyenangkan dengan merasakan secara langsung produk-produk Fantech yang akan Anda beli.</p>
                <img src="image/1.png" alt="konter">
            </div>

            <div class="contact-card">
                <p class="subtitle">Kunjungi Fantech Experience Store</p>
                <h1>Alamat<br>Fantech Experience Store</h1>
                <div class="address-info">
                    <p>Fantech Indonesia</p>
                    <p>Sedayu Square Blok J No. 27-28</p>
                    <p>Jl. Lingkar Luar Barat Cengkareng - Jakarta Barat 11730</p>
                </div>
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1983.518943424469!2d106.72882!3d-6.125604!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f58e35daf36d%3A0x37a86525570fa434!2sFantech%20Store%20Indonesia!5e0!3m2!1sen!2sus!4v1749216683957!5m2!1sen!2sus" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

        <!-- Bagian Reseller & Support -->
        <div class="contact-container">
            <div class="contact-card">
                <p class="subtitle">Produk Reseller</p>
                <h1>Ajukan Pertanyaan Untuk<br>Menjadi Reseller</h1>
                <p class="description">Ingin menjadi reseller Fantech Indonesia? Anda bisa langsung hubungi nomor di bawah ini untuk mengajukan pertanyaan-pertanyaan terkait pembelian produk Fantech untuk reseller.</p>
                <div class="contact-numbers">
                    <p>Sales Indri: <a href="https://wa.me/+6285283333267">085283333267</a></p>
                    <p>Sales Ajeng: <a href="https://wa.me/+6281119032720">081119032720</a></p>
                </div>
            </div>

            <div class="contact-card">
                <p class="subtitle">Pusat Dukungan</p>
                <h1>Dukungan<br>Produk dan Layanan</h1>
                <p class="description"><b>Fantech Indonesia</b> merupakan sebuah brand peripheral gaming lokal yang mengedepankan kepuasan Anda dengan menghadirkan produk-produk berkualitas unggul.</p>
            </div>
        </div>

        <!-- Bagian Garansi & Kerjasama -->
        <div class="contact-container">
            <div class="contact-card">
                <p class="subtitle">Klaim Garansi</p>
                <h1>Cara Klaim Garansi</h1>
                <p class="description">Untuk melakukan klaim garansi, Anda bisa langsung hubungi Customer Service kami di nomor ini <a href="https://wa.me/+6281119094439">081119094439</a></p>
            </div>

            <div class="contact-card">
                <p class="subtitle">Kerja Sama</p>
                <h1>Permintaan Kerja Sama</h1>
                <p class="description">Ingin melakukan kerja sama dengan Fantech Indonesia? Hubungi kami melalui email <a href="mailto:marketingfantech@gmail.com">marketingfantech@gmail.com</a></p>
            </div>
        </div>
    </section>



@endsection
