@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <!-- Hero Section with Video Background -->
    <section class="hero-section position-relative overflow-hidden">
        <!-- Video Background -->
        <div class="video-background">
            <div class="video-slide active" id="video1">
                <video autoplay muted loop playsinline>
                    <source src="{{ asset('videos/julyjagoron.mp4') }}" type="video/mp4">
                </video>
            </div>
            <div class="video-slide" id="video2">
                <video autoplay muted loop playsinline>
                    <source src="{{ asset('videos/nureramadan.mp4') }}" type="video/mp4">
                </video>
            </div>
            <div class="video-slide" id="video3">
                <video autoplay muted loop playsinline>
                    <source src="{{ asset('videos/marchforgaza.mp4') }}" type="video/mp4">
                </video>
            </div>
        </div>

        <!-- Overlay for better text visibility -->
        <div class="video-overlay"></div>

        <div class="container position-relative" style="z-index: 3; height: 100%;">
            <div class="row justify-content-center align-items-end" style="min-height: calc(100vh - 80px);">
                <div class="col-lg-8 text-center py-5">
                    <h1 class="display-4 fw-bold mb-4 typewriter-title text-white position-relative" style="color: white !important;">
                        <span class="title-text"></span>
                        <span class="animated-underline"></span>
                    </h1>
                    <p class="lead mb-5 typewriter-description text-white" style="font-size: 1.1rem; color: white !important;"></p>

                    <div class="d-flex flex-wrap gap-4 justify-content-center w-100">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5 py-3 fw-bold flex-grow-1 flex-sm-grow-0 shadow-lg">ভর্তি রেজিস্ট্রেশন</a>
                        <a href="https://saimum.org" target="_blank" class="btn btn-outline-light btn-lg px-5 py-3 fw-bold flex-grow-1 flex-sm-grow-0 shadow-lg" style="border: 2px solid white;">আরো জানুন</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Video indicators -->
        <div class="video-indicators">
            <span class="indicator active" data-video="video1"></span>
            <span class="indicator" data-video="video2"></span>
            <span class="indicator" data-video="video3"></span>
        </div>
    </section>

    <!-- Saimum Subjects Section -->
    <section class="py-7 bg-light-subtle">
        <div class="container">
            <div class="row text-center mb-6">
                <div class="col-12">
                    <h2 class="display-5 fw-bold section-title mb-4">বিষয় সমূহ</h2>
                    <p class="lead mx-auto text-muted" style="max-width: 700px;">সাইমুম শিল্পীগোষ্ঠীর বিভিন্ন সাংস্কৃতিক কার্যক্রম ও শিল্প প্রদর্শন</p>
                </div>
            </div>

            <div class="row g-5 mt-5">
                <div class="col-md-3">
                    <div class="card h-100 border-0 p-4 subject-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-primary text-white rounded-circle mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 90px; height: 90px;">
                                <i class="fas fa-book-quran fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-3">কিরাত</h5>
                            <p class="card-text text-muted">ঈদ ও জুমআর দিন কুরআনের সুরা ও আয়াতের মাজলিস ও আলোচনা।</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card h-100 border-0 p-4 subject-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-primary text-white rounded-circle mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 90px; height: 90px;">
                                <i class="fas fa-music fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-3">গান</h5>
                            <p class="card-text text-muted">ইসলামী মূল্যবোধের সংগীত ও গজলের মাধ্যমে ধর্মীয় চেতনা বৃদ্ধি।</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card h-100 border-0 p-4 subject-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-primary text-white rounded-circle mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 90px; height: 90px;">
                                <i class="fas fa-theater-masks fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-3">অভিনয়</h5>
                            <p class="card-text text-muted">সাংস্কৃতিক নাটক ও অনুষ্ঠানের মাধ্যমে সমাজের সচেতনতা বৃদ্ধি।</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card h-100 border-0 p-4 subject-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-primary text-white rounded-circle mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 90px; height: 90px;">
                                <i class="fas fa-microphone-alt fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-3">আবৃত্তি ও উপস্থাপনা</h5>
                            <p class="card-text text-muted">পল্লিকবি জসীম উদ্দিনসহ বিখ্যাত কবিদের রচনা আবৃত্তির মাধ্যমে সাহিত্যের জনপ্রিয়তা বৃদ্ধি।</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Saimum Popular Songs Section -->
    <section class="py-7">
        <div class="container">
            <div class="row text-center mb-6">
                <div class="col-12">
                    <h2 class="display-5 fw-bold section-title mb-4">সাইমুম শিল্পীগোষ্ঠীর জনপ্রিয় গান</h2>
                    <p class="lead mx-auto text-muted" style="max-width: 700px;">YouTube থেকে সংগৃহীত সাইমুম শিল্পীগোষ্ঠীর জনপ্রিয় সংগীত ও আবৃত্তি</p>
                </div>
            </div>

            <div class="row g-4">
                <!-- Song 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card song-card border-0 shadow-sm h-100">
                        <div class="position-relative overflow-hidden rounded-top-4">
                            <img src="https://i.ytimg.com/vi/JQCRjLyx1R0/maxresdefault.jpg" class="card-img-top" alt="সাইমুম শিল্পীগোষ্ঠী গান" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-25 opacity-0 hover-opacity-100 transition-opacity">
                                <a href="https://www.youtube.com/watch?v=JQCRjLyx1R0" target="_blank" class="btn btn-danger rounded-circle p-3">
                                    <i class="fas fa-play fa-xl"></i>
                                </a>
                            </div>
                            <div class="position-absolute bottom-0 start-0 m-3">
                                <span class="badge bg-danger">সাইমুম</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-2">আঁধার শেষে</h5>
                            <p class="card-text text-muted small mb-3">প্রেরণার গান | আব্দুল্লাহ আল নোমান | সাইমুম | দুঃখের আঁধার শেষে</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-eye text-muted me-1"></i>
                                    <span class="text-muted small">100M ভিউ</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-thumbs-up text-muted me-1"></i>
                                    <span class="text-muted small">474K</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Song 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card song-card border-0 shadow-sm h-100">
                        <div class="position-relative overflow-hidden rounded-top-4">
                            <img src="https://i.ytimg.com/vi/_Y_iYQS686o/maxresdefault.jpg" class="card-img-top" alt="সাইমুম শিল্পীগোষ্ঠী গান" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-25 opacity-0 hover-opacity-100 transition-opacity">
                                <a href="https://www.youtube.com/watch?v=_Y_iYQS686o" target="_blank" class="btn btn-danger rounded-circle p-3">
                                    <i class="fas fa-play fa-xl"></i>
                                </a>
                            </div>
                            <div class="position-absolute bottom-0 start-0 m-3">
                                <span class="badge bg-danger">সাইমুম</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-2">বাবার স্মরণে</h5>
                            <p class="card-text text-muted small mb-3">বাবা মানে হাজার বিকেল | Jaima Noor | Saimum 2021</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-eye text-muted me-1"></i>
                                    <span class="text-muted small">1.2M ভিউ</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-thumbs-up text-muted me-1"></i>
                                    <span class="text-muted small">25K</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Song 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card song-card border-0 shadow-sm h-100">
                        <div class="position-relative overflow-hidden rounded-top-4">
                            <img src="https://i.ytimg.com/vi/S26VDKvBrUI/maxresdefault.jpg" class="card-img-top" alt="সাইমুম শিল্পীগোষ্ঠী গান" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-25 opacity-0 hover-opacity-100 transition-opacity">
                                <a href="https://www.youtube.com/watch?v=S26VDKvBrUI" target="_blank" class="btn btn-danger rounded-circle p-3">
                                    <i class="fas fa-play fa-xl"></i>
                                </a>
                            </div>
                            <div class="position-absolute bottom-0 start-0 m-3">
                                <span class="badge bg-danger">সাইমুম</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-2">সালাম দিও</h5>
                            <p class="card-text text-muted small mb-3">রাস্তায় যদি কারো সাথে দেখা হয় | রুফাইদা তারান্নুম</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-eye text-muted me-1"></i>
                                    <span class="text-muted small">4.9M ভিউ</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-thumbs-up text-muted me-1"></i>
                                    <span class="text-muted small">10K</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Song 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card song-card border-0 shadow-sm h-100">
                        <div class="position-relative overflow-hidden rounded-top-4">
                            <img src="https://i.ytimg.com/vi/_7y5ygN83F0/maxresdefault.jpg" class="card-img-top" alt="সাইমুম শিল্পীগোষ্ঠী গান" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-25 opacity-0 hover-opacity-100 transition-opacity">
                                <a href="https://www.youtube.com/watch?v=_7y5ygN83F0" target="_blank" class="btn btn-danger rounded-circle p-3">
                                    <i class="fas fa-play fa-xl"></i>
                                </a>
                            </div>
                            <div class="position-absolute bottom-0 start-0 m-3">
                                <span class="badge bg-danger">সাইমুম কিডস</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-2">নতুন চাঁদের আলো</h5>
                            <p class="card-text text-muted small mb-3">রমজানের নতুন গান | Notun Chader Alo | Ghazal</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-eye text-muted me-1"></i>
                                    <span class="text-muted small">354K ভিউ</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-thumbs-up text-muted me-1"></i>
                                    <span class="text-muted small">1.9K</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Song 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card song-card border-0 shadow-sm h-100">
                        <div class="position-relative overflow-hidden rounded-top-4">
                            <img src="https://i.ytimg.com/vi/48P1Q0Um5sU/maxresdefault.jpg" class="card-img-top" alt="সাইমুম শিল্পীগোষ্ঠী গান" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-25 opacity-0 hover-opacity-100 transition-opacity">
                                <a href="https://www.youtube.com/watch?v=48P1Q0Um5sU" target="_blank" class="btn btn-danger rounded-circle p-3">
                                    <i class="fas fa-play fa-xl"></i>
                                </a>
                            </div>
                            <div class="position-absolute bottom-0 start-0 m-3">
                                <span class="badge bg-danger">সাইমুম কিডস</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-2">রিম ঝিম ঝিম বর্ষা</h5>
                            <p class="card-text text-muted small mb-3">শিশুকণ্ঠে মজার গান | RAINY SONG | SAIMUM KIDS SONG</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-eye text-muted me-1"></i>
                                    <span class="text-muted small">11M ভিউ</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-thumbs-up text-muted me-1"></i>
                                    <span class="text-muted small">24K</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Song 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card song-card border-0 shadow-sm h-100">
                        <div class="position-relative overflow-hidden rounded-top-4">
                            <img src="https://i.ytimg.com/vi/fTkjS8cUQns/maxresdefault.jpg" class="card-img-top" alt="সাইমুম শিল্পীগোষ্ঠী গান" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-25 opacity-0 hover-opacity-100 transition-opacity">
                                <a href="https://www.youtube.com/watch?v=fTkjS8cUQns" target="_blank" class="btn btn-danger rounded-circle p-3">
                                    <i class="fas fa-play fa-xl"></i>
                                </a>
                            </div>
                            <div class="position-absolute bottom-0 start-0 m-3">
                                <span class="badge bg-danger">সাইমুম</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-2">আয় তারুণ্য</h5>
                            <p class="card-text text-muted small mb-3">সময়ের জাগরণী গান | সাইমুম শিল্পীগোষ্ঠী | New Song</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-eye text-muted me-1"></i>
                                    <span class="text-muted small">750K ভিউ</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-thumbs-up text-muted me-1"></i>
                                    <span class="text-muted small">15K</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-6">
                <a href="https://www.youtube.com/@SaimumShilpigosthi" target="_blank" class="btn btn-danger px-5 py-3 rounded-pill fw-bold shadow">
                    <i class="fab fa-youtube me-2"></i>আরও গান দেখুন
                </a>
            </div>
        </div>
    </section>

    <!-- About Saimum Shilpigosthi Section -->
    <section class="py-7" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
        <div class="container">
            <div class="row text-center mb-6">
                <div class="col-12">
                    <h2 class="display-5 fw-bold section-title mb-4" style="color: #2d3748;">সাইমুম শিল্পীগোষ্ঠী সম্পর্কে</h2>
                    <p class="lead mx-auto text-muted" style="max-width: 700px;">১৯৭৮ সাল থেকে বাংলাদেশের সাংস্কৃতিক ঐতিহ্য সংরক্ষণে নিবেদিত</p>
                </div>
            </div>

            <div class="row g-5 align-items-center mb-6">
                <div class="col-lg-6">
                    <div class="position-relative">
                        <div class="rounded-4 overflow-hidden shadow-lg" style="border: 5px solid rgba(255, 117, 31, 0.2);">
                            <img src="/images/saimum-logo.png" alt="Saimum Shilpigosthi" class="img-fluid w-100" style="height: 400px; object-fit: cover;">
                        </div>
                        <div class="position-absolute bottom-0 start-0 m-4">
                            <div class="bg-white text-primary px-3 py-2 rounded-3 shadow" style="font-weight: 600;">
                                <i class="fas fa-calendar-alt me-2"></i>Established 1978
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="ps-lg-4">
                        <h3 class="fw-bold mb-4 position-relative pb-3" style="color: #2d3748;">Our Story<span class="position-absolute bottom-0 start-0 w-25 h-1 rounded" style="background: linear-gradient(90deg, #ff751f 0%, #ff4d00 100%);"></span></h3>
                        <p class="mb-4 text-muted" style="font-size: 1.1rem; line-height: 1.7;">সাইমুম শিল্পীগোষ্ঠী ১৯৭৮ সালে প্রতিষ্ঠিত হয়, বিশিষ্ট সাংস্কৃতিক পৃষ্ঠপোষক মীর কাসেম আলীর তত্ত্বাবধানে কবি মতিউর রহমান মল্লিকের নেতৃত্বে। এটি একটি জাতীয় সাংস্কৃতিক সংগঠন যা বাংলাদেশের শাশ্বত ইসলামী মূল্যবোধের সংস্কৃতি ছড়িয়ে দিতে নিবেদিত।</p>

                        <div class="row g-4 mt-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <div class="icon-wrapper bg-white text-primary rounded-circle d-flex align-items-center justify-content-center me-3 mt-1 shadow-sm" style="width: 50px; height: 50px; flex-shrink: 0; border: 1px solid rgba(0,0,0,0.05);">
                                        <i class="fas fa-bullseye fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-2 fw-bold" style="color: #2d3748;">Our Mission</h5>
                                        <p class="mb-0 text-muted" style="font-size: 0.95rem;">সাংস্কৃতিক ঐতিহ্য সংরক্ষণ ও ছড়িয়ে দেওয়া</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <div class="icon-wrapper bg-white text-primary rounded-circle d-flex align-items-center justify-content-center me-3 mt-1 shadow-sm" style="width: 50px; height: 50px; flex-shrink: 0; border: 1px solid rgba(0,0,0,0.05);">
                                        <i class="fas fa-eye fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-2 fw-bold" style="color: #2d3748;">Our Vision</h5>
                                        <p class="mb-0 text-muted" style="font-size: 0.95rem;">সাংস্কৃতিক মূল্যবোধ ছড়িয়ে দেওয়া</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <div class="icon-wrapper bg-white text-primary rounded-circle d-flex align-items-center justify-content-center me-3 mt-1 shadow-sm" style="width: 50px; height: 50px; flex-shrink: 0; border: 1px solid rgba(0,0,0,0.05);">
                                        <i class="fas fa-award fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-2 fw-bold" style="color: #2d3748;">Achievements</h5>
                                        <p class="mb-0 text-muted" style="font-size: 0.95rem;">৪৭+ বছরের অভিজ্ঞতা</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <div class="icon-wrapper bg-white text-primary rounded-circle d-flex align-items-center justify-content-center me-3 mt-1 shadow-sm" style="width: 50px; height: 50px; flex-shrink: 0; border: 1px solid rgba(0,0,0,0.05);">
                                        <i class="fas fa-heart fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-2 fw-bold" style="color: #2d3748;">Core Values</h5>
                                        <p class="mb-0 text-muted" style="font-size: 0.95rem;">শাশ্বত ইসলামী মূল্যবোধ</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <h3 class="fw-bold mb-4 text-center position-relative pb-3" style="color: #2d3748;">Our Journey<span class="position-absolute bottom-0 start-50 translate-middle-x w-25 h-1 rounded" style="background: linear-gradient(90deg, #ff751f 0%, #ff4d00 100%);"></span></h3>
                    <div class="bg-white rounded-4 p-5 shadow" style="border: 1px solid rgba(0,0,0,0.05);">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="timeline-item">
                                    <h5 class="fw-bold" style="color: #2d3748;">প্রতিষ্ঠান (১৯৭৮)</h5>
                                    <p class="text-muted" style="color: #4a5568;">সাইমুম শিল্পীগোষ্ঠী ১৯৭৮ সালে প্রতিষ্ঠিত হয়, বিশিষ্ট সাংস্কৃতিক পৃষ্ঠপোষক মীর কাসেম আলীর তত্ত্বাবধানে কবি মতিউর রহমান মল্লিকের নেতৃত্বে।</p>
                                </div>

                                <div class="timeline-item">
                                    <h5 class="fw-bold" style="color: #2d3748;">প্রসার (১৯৮০-২০০০)</h5>
                                    <p class="text-muted" style="color: #4a5568;">১৯৮০ থেকে ২০০০ সাল পর্যন্ত সাইমুম শিল্পীগোষ্ঠী সারা দেশে সাংস্কৃতিক কার্যক্রম প্রসার করে এবং বিভিন্ন সাংস্কৃতিক অনুষ্ঠানের আয়োজন করে।</p>
                                </div>

                                <div class="timeline-item">
                                    <h5 class="fw-bold" style="color: #2d3748;">আধুনিকীকরণ (২০০০-২০২০)</h5>
                                    <p class="text-muted" style="color: #4a5568;">২০০০ থেকে ২০২০ সাল পর্যন্ত সাইমুম শিল্পীগোষ্ঠী আধুনিক প্রযুক্তি ব্যবহার করে তাদের কার্যক্রম প্রসার করে এবং অনলাইন প্ল্যাটফর্মে সাংস্কৃতিক শিক্ষা প্রদান করে।</p>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="timeline-item">
                                    <h5 class="fw-bold" style="color: #2d3748;">বর্তমান নেতৃত্ব (২০২৪)</h5>
                                    <p class="text-muted" style="color: #4a5568;">বর্তমানে সাইমুম শিল্পীগোষ্ঠীর পরিচালক জাহিদুল ইসলাম (জুন ২০২৪ – বর্তমান)। সংগঠনটি বিভিন্ন কমিটি ও বিভাগের মাধ্যমে তার কার্যক্রম পরিচালনা করে যা সাংস্কৃতিক ঐতিহ্য সংরক্ষণ ও উন্নয়নে নিবেদিত।</p>
                                </div>

                                <div class="timeline-item">
                                    <h5 class="fw-bold" style="color: #2d3748;">বৈশ্বিক স্বীকৃতি</h5>
                                    <p class="text-muted" style="color: #4a5568;">সাইমুম শিল্পীগোষ্ঠী বাংলাদেশের সাংস্কৃতিক ঐতিহ্য সংরক্ষণ ও উন্নয়নে নিবেদিত। সংগঠনটি বিভিন্ন কমিটি ও বিভাগের মাধ্যমে তার কার্যক্রম পরিচালনা করে যা সাংস্কৃতিক ঐতিহ্য সংরক্ষণ ও উন্নয়নে নিবেদিত।</p>
                                </div>

                                <div class="timeline-item">
                                    <h5 class="fw-bold" style="color: #2d3748;">ভবিষ্যতের পরিকল্পনা</h5>
                                    <p class="text-muted" style="color: #4a5568;">সাইমুম শিল্পীগোষ্ঠী ভবিষ্যতে আরও বেশি সংখ্যক তরুণকে সাংস্কৃতিক শিক্ষা প্রদান করতে চায় এবং বিশ্বব্যাপী বাংলাদেশের সাংস্কৃতিক ঐতিহ্য প্রচার করতে চায়।</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-5">
                <div class="col-md-4">
                    <div class="card about-saimum-card h-100 border-0 shadow" style="border-radius: 20px; overflow: hidden; background: white; border: 1px solid rgba(0,0,0,0.05);">
                        <div class="card-body p-4">
                            <div class="icon-wrapper bg-white text-primary rounded-3 d-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 70px; height: 70px; border: 1px solid rgba(0,0,0,0.05);">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: #2d3748;">Leadership</h4>
                            <p class="mb-4 text-muted" style="line-height: 1.7;">বর্তমানে সাইমুম শিল্পীগোষ্ঠীর পরিচালক জাহিদুল ইসলাম (জুন ২০২৪ – বর্তমান)। সংগঠনটি বিভিন্ন কমিটি ও বিভাগের মাধ্যমে তার কার্যক্রম পরিচালনা করে যা সাংস্কৃতিক ঐতিহ্য সংরক্ষণ ও উন্নয়নে নিবেদিত।</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card about-saimum-card h-100 border-0 shadow" style="border-radius: 20px; overflow: hidden; background: white; border: 1px solid rgba(0,0,0,0.05);">
                        <div class="card-body p-4">
                            <div class="icon-wrapper bg-white text-primary rounded-3 d-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 70px; height: 70px; border: 1px solid rgba(0,0,0,0.05);">
                                <i class="fas fa-tasks fa-2x"></i>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: #2d3748;">Activities</h4>
                            <p class="mb-4 text-muted" style="line-height: 1.7;">সাইমুম শিল্পীগোষ্ঠী বাংলাদেশের সাংস্কৃতিক ঐতিহ্য সংরক্ষণ ও উন্নয়নে নিবেদিত। সংগঠনটি বিভিন্ন কমিটি ও বিভাগের মাধ্যমে তার কার্যক্রম পরিচালনা করে যা সাংস্কৃতিক ঐতিহ্য সংরক্ষণ ও উন্নয়নে নিবেদিত।</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card about-saimum-card h-100 border-0 shadow" style="border-radius: 20px; overflow: hidden; background: white; border: 1px solid rgba(0,0,0,0.05);">
                        <div class="card-body p-4">
                            <div class="icon-wrapper bg-white text-primary rounded-3 d-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 70px; height: 70px; border: 1px solid rgba(0,0,0,0.05);">
                                <i class="fas fa-hand-holding-heart fa-2x"></i>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: #2d3748;">Values</h4>
                            <p class="mb-4 text-muted" style="line-height: 1.7;">বাংলাদেশের মানুষের প্রাণের সংস্কৃতির শাশ্বত ইসলামী মূল্যবোধের সংস্কৃতি | আদর্শবাদী এই সোনালী সংস্কৃতির উচ্চকিত চেতনা ছড়িয়ে দিতেই ১৯৭৮ সালে প্রতিষ্ঠিত হয় একটি জাতীয় সাংস্কৃতিক সংগঠন।</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-6 pt-4">
                <a href="https://saimum.org" target="_blank" class="btn px-5 py-3 rounded-pill fw-bold shadow" style="background: linear-gradient(90deg, #ff751f 0%, #ff4d00 100%); border: none; color: white;">
                    আরও জানুন <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection

@section('styles')
<style>
    .hero-section {
        background: linear-gradient(to top, #000000 0%, #333333 100%);
        position: relative;
        overflow: hidden;
        min-height: calc(100vh - 80px);
        display: flex;
        align-items: center;
        padding: 0;
    }

    .video-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    }

    .video-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 2s ease-in-out;
    }

    .video-slide.active {
        opacity: 1;
    }

    .video-slide video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .video-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 2;
    }

    .typewriter-title {
        color: white;
        margin: 0 0 1rem 0;
        letter-spacing: .05em;
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.8s ease, transform 0.8s ease;
        word-spacing: normal;
        position: relative;
        display: inline-block;
    }

    .title-text {
        display: block;
    }

    .typewriter-description {
        color: white;
        margin: 0 0 2rem 0;
        letter-spacing: .02em;
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.8s ease 0.2s, transform 0.8s ease 0.2s;
        word-spacing: normal;
    }

    .typewriter-title.active,
    .typewriter-description.active {
        opacity: 1;
        transform: translateY(0);
    }

    /* Animated underline for title */
    .animated-underline {
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 3.5px;
        background: #ff751f;
        border-radius: 3px;
        transition: width 0.8s ease, background 0.8s ease;
        box-shadow: 0 0 10px rgba(255, 117, 31, 0.5);
    }

    .typewriter-title.active .animated-underline {
        width: 80%;
    }

    /* Button styles for responsiveness */
    .video-indicators {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 3;
        display: flex;
        gap: 10px;
    }

    .indicator {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .indicator.active {
        background: #ff751f;
    }

    /* Responsive sizing adjustments */
    @media (min-width: 1200px) {
        .hero-section {
            min-height: calc(100vh - 80px);
        }

        .typewriter-title {
            font-size: 2.5rem;
            line-height: 1.2;
        }

        .typewriter-description {
            font-size: 1.2rem;
            line-height: 1.5;
        }
    }

    @media (max-width: 1199.98px) and (min-width: 992px) {
        .hero-section {
            min-height: calc(100vh - 80px);
        }

        .typewriter-title {
            font-size: 2.2rem;
            line-height: 1.2;
        }

        .typewriter-description {
            font-size: 1.1rem;
            line-height: 1.5;
        }
    }

    @media (max-width: 991.98px) and (min-width: 768px) {
        .hero-section {
            min-height: calc(100vh - 70px);
        }

        .typewriter-title {
            font-size: 2rem;
            line-height: 1.3;
        }

        .typewriter-description {
            font-size: 1.1rem;
            line-height: 1.5;
        }

        .video-indicators {
            bottom: 25px;
        }
    }

    @media (max-width: 767.98px) and (min-width: 576px) {
        .hero-section {
            min-height: calc(100vh - 60px);
        }

        .typewriter-title {
            font-size: 1.8rem;
            line-height: 1.3;
        }

        .typewriter-description {
            font-size: 1rem;
            line-height: 1.5;
        }

        .video-indicators {
            bottom: 20px;
        }

        .indicator {
            width: 10px;
            height: 10px;
        }

        /* Button adjustments for medium screens */
        .btn {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }
    }

    @media (max-width: 575.98px) {
        .hero-section {
            min-height: calc(100vh - 50px);
        }

        .typewriter-title {
            font-size: 1.6rem;
            line-height: 1.3;
        }

        .typewriter-description {
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .video-indicators {
            bottom: 15px;
        }

        .indicator {
            width: 8px;
            height: 8px;
        }

        /* Button adjustments for small screens */
        .btn {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }

        .d-flex.flex-wrap.gap-4 {
            flex-direction: column;
            align-items: stretch;
        }

        .flex-grow-1 {
            flex-grow: 1 !important;
        }
    }

    /* Remove conflicting styles */
    .hero-img-wrapper {
        transition: transform 0.5s ease;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }

    /* Ensure hero section text remains white */
    .typewriter-title,
    .typewriter-description {
        color: white !important;
    }

    .typewriter-title span,
    .typewriter-description span {
        color: white !important;
    }

    .subject-card {
        border-radius: 20px;
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: white;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        position: relative;
        overflow: hidden;
    }

    .subject-card:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 0;
        background: linear-gradient(135deg, rgba(255,117,31,0.05) 0%, rgba(255,117,31,0) 100%);
        transition: height 0.5s ease;
        z-index: 0;
    }

    .subject-card:hover:before {
        height: 100%;
    }

    .subject-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
    }

    .song-card {
        border-radius: 20px;
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
    }

    .song-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
    }

    .hover-opacity-100 {
        transition: opacity 0.3s ease;
    }

    .hover-opacity-100:hover {
        opacity: 1 !important;
    }

    .section-title {
        position: relative;
        margin-bottom: 70px;
    }

    .section-title:after {
        content: '';
        position: absolute;
        bottom: -20px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 5px;
        background: linear-gradient(90deg, var(--primary-color) 0%, var(--primary-hover) 100%);
        border-radius: 5px;
    }

    .text-center .section-title:after {
        left: 50%;
        transform: translateX(-50%);
    }

    .py-7 {
        padding-top: 7rem;
        padding-bottom: 7rem;
    }

    .mb-6 {
        margin-bottom: 4rem;
    }

    .mt-6 {
        margin-top: 4rem;
    }

    .floating-elements {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
    }

    .floating-element {
        position: absolute;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(255,117,31,0.1) 0%, rgba(255,117,31,0.05) 100%);
        animation: float 15s infinite ease-in-out;
    }

    .floating-1 {
        width: 150px;
        height: 150px;
        top: 10%;
        left: 5%;
        animation-delay: 0s;
    }

    .floating-2 {
        width: 100px;
        height: 100px;
        top: 60%;
        left: 15%;
        animation-delay: -5s;
    }

    .floating-3 {
        width: 80px;
        height: 80px;
        top: 30%;
        right: 10%;
        animation-delay: -10s;
    }

    @keyframes float {
        0% {
            transform: translate(0, 0) rotate(0deg);
        }
        25% {
            transform: translate(20px, 20px) rotate(5deg);
        }
        50% {
            transform: translate(0, 40px) rotate(0deg);
        }
        75% {
            transform: translate(-20px, 20px) rotate(-5deg);
        }
        100% {
            transform: translate(0, 0) rotate(0deg);
        }
    }

    /* About Saimum Section */
    .about-saimum-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        border-radius: 16px;
        overflow: hidden;
        background: white;
    }

    .about-saimum-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .icon-wrapper {
        transition: transform 0.3s ease;
    }

    .about-saimum-card:hover .icon-wrapper {
        transform: scale(1.1);
    }

    /* Premium styling for better contrast */
    .section-title {
        color: #2d3748 !important;
    }

    .lead {
        color: #4a5568 !important;
    }

    .timeline-item h5 {
        color: #2d3748 !important;
    }

    .timeline-item p {
        color: #4a5568 !important;
    }

    .history-highlight {
        position: relative;
        padding-left: 20px;
    }

    .history-highlight:before {
        content: '';
        position: absolute;
        left: 0;
        top: 8px;
        width: 8px;
        height: 8px;
        background-color: #ff751f;
        border-radius: 50%;
    }

    .timeline-item {
        position: relative;
        padding-left: 30px;
        margin-bottom: 25px;
        padding-top: 5px;
    }

    .timeline-item:before {
        content: '';
        position: absolute;
        left: 0;
        top: 8px;
        width: 16px;
        height: 16px;
        background-color: #ff751f;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 0 0 2px #ff751f;
    }

    .timeline-item:after {
        content: '';
        position: absolute;
        left: 7px;
        top: 28px;
        width: 2px;
        height: calc(100% - 10px);
        background-color: #ff751f;
    }

    .timeline-item:last-child:after {
        display: none;
    }

    .timeline-item h5 {
        color: #2d3748;
        margin-bottom: 10px;
    }

    .timeline-item p {
        margin-bottom: 0;
        color: #718096;
    }

    /* Section title underline animation */
    .section-title {
        position: relative;
        margin-bottom: 70px;
    }

    .section-title:after {
        content: '';
        position: absolute;
        bottom: -20px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 5px;
        background: linear-gradient(90deg, var(--primary-color) 0%, var(--primary-hover) 100%);
        border-radius: 5px;
        transition: width 0.3s ease;
    }

    .text-center .section-title:after {
        left: 50%;
        transform: translateX(-50%);
    }

    /* Hover effect for section titles */
    .section-title:hover:after {
        width: 120px;
    }

    /* Card hover effects */
    .card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border-radius: 20px;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15) !important;
    }

    /* Button enhancements */
    .btn {
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .btn:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 100%);
        transition: width 0.5s ease;
        z-index: -1;
    }

    .btn:hover:before {
        width: 100%;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
        border: none;
        box-shadow: 0 10px 25px rgba(255, 117, 31, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(255, 117, 31, 0.4);
    }

    .btn-outline-light {
        border: 2px solid white;
        color: white;
        background: transparent;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .btn-outline-light:hover {
        background: white;
        color: var(--primary-color);
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    /* Image hover effect */
    .card-img-top {
        transition: transform 0.5s ease;
    }

    .card:hover .card-img-top {
        transform: scale(1.05);
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Video rotation
        const videos = document.querySelectorAll('.video-slide');
        const indicators = document.querySelectorAll('.indicator');
        let currentVideo = 0;
        let textInterval; // Store interval reference for text animation

        // Professional text animation with fade slide up effect
        const titles = [
            "জুলাই জাগরণ কালচারাল ফেস্ট",
            "নূর-ই-রমজান। মাহে রমজানের সাংস্কৃতিক পরিবেশনা",
            "মার্চ ফর গাজা প্রতিবাদী পথনাট্য ও কর্মসূচি"
        ];

        const descriptions = [
            "সাইমুম শিল্পীগোষ্ঠীর আয়োজনে সুবিশাল কালচারাল ফেস্ট। এই উৎসবটি সাধারণত জুলাই গণঅভ্যুত্থানের চেতনা, প্রতিবাদ ও জনজাগরণকে সাংস্কৃতিক আঙ্গিকে তুলে ধরে। আগ্রাসন বিরোধী জাগরণী সঙ্গীত, এবং বিভিন্ন ধরনের বিশেষ শিল্প প্রদর্শনী করা হয়। আয়োজনের মূল লক্ষ্য হলো শিল্পের মাধ্যমে সামাজিক ও রাজনৈতিক সচেতনতা বৃদ্ধি করা।",
            "রমজান কে স্বাগত জানিয়ে সাইমুম শিল্পীগোষ্ঠী কর্তৃক আয়োজিত 'নূরে রামাদান' উৎসব। এটি ঢাকা বিশ্ববিদ্যালয়ের টিএসসিতে আয়োজন করা হয়। এর মূল লক্ষ্য হলো পবিত্র মাহে রমজানকে স্বাগত জানিয়ে গজল, ক্বিরাত ও আলোচনার মাধ্যমে শুদ্ধ ইসলামিক সাংস্কৃতিক বার্তা ও আধ্যাত্মিক উদ্দীপনা সমাজের সর্বস্তরে পৌঁছে দেওয়া।",
            "সাইমুম শিল্পীগোষ্ঠী কর্তৃক 'মার্চ ফর গাঁজা' কর্মসূচিতে সাংস্কৃতিক অংশগ্রহণ। এটি ছিল ফিলিস্তিনের গাজায় গণহত্যার বিরুদ্ধে বৃহত্তর জনসংহতি সমাবেশের একটি অংশ। সাইমুম তাদের প্রতিবাদী পথনাট্য এবং সঙ্গীতের মাধ্যমে মানবিক বিপর্যয়ের বার্তা তুলে ধরেছিল, যা আন্তর্জাতিক সংহতিমূলক আন্দোলনে শিল্পের অবদানকে ফুটিয়ে তোলে।"
        ];

        const titleElement = document.querySelector('.typewriter-title');
        const titleTextElement = document.querySelector('.title-text');
        const descriptionElement = document.querySelector('.typewriter-description');

        // Function to update text content
        function updateTextContent(index) {
            // Remove active class to trigger fade out
            titleElement.classList.remove('active');
            descriptionElement.classList.remove('active');

            // After fade out, change text and fade in
            setTimeout(() => {
                // Ensure we're setting the text correctly without character splitting
                titleTextElement.textContent = titles[index];
                descriptionElement.textContent = descriptions[index];

                // Add active class to trigger fade in
                titleElement.classList.add('active');
                descriptionElement.classList.add('active');
            }, 800);
        }

        // Function to rotate video and text together
        function rotateContent(nextIndex = null) {
            // Remove active class from all videos and indicators
            videos.forEach(video => video.classList.remove('active'));
            indicators.forEach(indicator => indicator.classList.remove('active'));

            // Set current video index
            if (nextIndex !== null) {
                currentVideo = nextIndex;
            } else {
                currentVideo = (currentVideo + 1) % videos.length;
            }

            // Add active class to current video and indicator
            videos[currentVideo].classList.add('active');
            indicators[currentVideo].classList.add('active');

            // Update text content to match current video
            updateTextContent(currentVideo);
        }

        // Rotate content every 10 seconds
        setInterval(() => rotateContent(), 10000);

        // Indicator click events - manual slide change
        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                rotateContent(index);
            });
        });

        // Start initial text display
        titleTextElement.textContent = titles[currentVideo];
        descriptionElement.textContent = descriptions[currentVideo];
        titleElement.classList.add('active');
        descriptionElement.classList.add('active');
    });
</script>
@endsection
