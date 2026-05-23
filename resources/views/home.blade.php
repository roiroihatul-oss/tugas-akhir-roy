@extends('layout.master')
@section('content')

    <header class="hero-section text-center text-lg-start">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h1 class="display-4 fw-bold mb-3">Lestarikan Budaya, Mulai Belajar Aksara Jawa!</h1>
                    <p class="lead mb-4">Platform interaktif dan menyenangkan untuk mempelajari Hanacaraka, Sandhangan, hingga Pasangan dengan mudah.</p>
                    <a href="#menu-belajar" class="btn btn-warning btn-lg fw-semibold px-4 shadow">Mulai Belajar Sekarang</a>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="aksara-font text-warning display-1 bg-white bg-opacity-10 p-4 rounded-4 shadow d-inline-block px-5">
                        ꦲꦯꦕꦪꦏ
                    </div>
                    <p class="mt-2 text-white-50">( Ha - Na - Ca - Ra - Ka )</p>
                </div>
            </div>
        </div>
    </header>

    <section id="menu-belajar" class="container my-5 py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Pilih Menu Pembelajaran</h2>
            <p class="text-muted">Mulai petualangan belajarmu dari materi dasar hingga uji kemampuan lewat kuis</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card card-menu h-100 text-center p-4 bg-white">
                    <div class="card-body">
                        <div class="aksara-font text-primary display-4 mb-3">ꦲ</div>
                        <h4 class="card-title fw-bold">Aksara Carakan</h4>
                        <p class="card-text text-muted">Pelajari 20 aksara dasar (Nglegena) dari Ha sampai Nga lengkap dengan cara bacanya.</p>
                        <a href="{{ url('/materi') }}" class="btn btn-outline-primary rounded-pill px-4 mt-2">Buka Materi</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-menu h-100 text-center p-4 bg-white">
                    <div class="card-body">
                        <div class="aksara-font text-success display-4 mb-3">ꦶ ꦸ ꦺ</div>
                        <h4 class="card-title fw-bold">Sandhangan</h4>
                        <p class="card-text text-muted">Pahami simbol vokal tambahan seperti Wulu (i), Suku (u), Taling (é), dan penanda konsonan lainnya.</p>
                        <a href="{{ url('/materi') }}" class="btn btn-outline-success rounded-pill px-4 mt-2">Buka Materi</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-menu h-100 text-center p-4 bg-white">
                    <div class="card-body">
                        <div class="text-danger display-4 mb-3"><i class="bi bi-trophy">📝</i></div>
                        <h4 class="card-title fw-bold">Kuis Interaktif</h4>
                        <p class="card-text text-muted">Uji kemampuan membaca dan menulismu melalui kuis tebak aksara yang seru.</p>
                        <a href="{{ url('kuis') }}" class="btn btn-outline-danger rounded-pill px-4 mt-2">Mulai Kuis</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

   
@endsection
