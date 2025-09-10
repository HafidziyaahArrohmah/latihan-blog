@extends('layouts.main')

@section('hero')
    <div class="hero_area">
        <div class="bg-box">
            <img src="images/hero-bg.jpeg" alt="">
        </div>

        <!-- slider section -->
        <section class="slider_section">
            <div id="customCarousel1" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="container ">
                            <div class="row">
                                <div class="col-md-7 col-lg-6 ">
                                    <div class="detail-box">
                                        <h1>Selamat Datang di Blog</h1>
                                        <p>
                                            Tempat berbagi tulisan seputar tema yang telah disediakan.
                                            Mulai menulis dan temukan inspirasi di sini!
                                        </p>
                                        <div class="btn-box">
                                            <a href="/login" class="btn1">Get Started</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- carousel-item berikutnya --}}
                </div>
            </div>
        </section>
        <!-- end slider section -->
    </div>
@endsection
