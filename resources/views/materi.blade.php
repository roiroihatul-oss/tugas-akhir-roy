@extends('layout.master')
@section('content')
  <body class="bg-light py-5">

    <div class="container">
        <!-- Navigasi Slide -->
        <ul class="nav nav-pills mb-4 justify-content-center bg-white p-2 rounded shadow-sm">
            <li class="nav-item">
                <button class="nav-link active" onclick="switchSlide('nglegena', this)">Aksara Nglegena</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" onclick="switchSlide('sandhangan', this)">Sandhangan</button>
            </li>
        </ul>

        <!-- Konten Pembungkus Slide -->
        <div class="tab-content">
            <!-- SLIDE 1: AKSARA NGLEGENA -->
            <div class="tab-pane active" id="slide-nglegena">
                <div class="row g-4">
                    
                    {{-- Perulangan Otomatis Data dari Controller --}}
                    @foreach($aksaraData as $item)
                        <div class="col-6 col-md-3 col-lg-2">
                            <div class="aksara-card p-4 text-center shadow-sm border">
                                
                                <div class="aksara-jawa mb-2" style="font-size: 3rem; color: #e74c3c; min-height: 75px; display: flex; align-items: center; justify-content: center;">
                                    {{ $item['jawa'] }}
                                </div>
                                
                                <div class="aksara-latin border-top pt-2 text-uppercase">
                                    {{ $item['latin'] }}
                                </div>
                                
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>

            <!-- SLIDE 2: SANDHANGAN -->
            <div class="tab-pane" id="slide-sandhangan">
    <div class="row g-4">
        
        {{-- Lakukan perulangan untuk data Sandhangan --}}
        @foreach($sandhanganData as $sd)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="aksara-card p-4 text-center shadow-sm border">
                    <div class="aksara-jawa mb-2" style="font-size: 3rem; color: #e74c3c; min-height: 75px; display: flex; align-items: center; justify-content: center;">
                        {{ $sd['simbol'] }}
                    </div>
                    
                    <h5 class="fw-bold text-dark border-top pt-3 mb-1">
                        {{ $sd['nama'] }}
                    </h5>
                    
                    <div class="mt-2">
                        <span class="badge bg-secondary px-2 py-1 mb-1" style="font-size: 0.75rem;">
                            Bunyi: {{ $sd['bunyi'] }}
                        </span>
                        <small class="text-muted d-block mt-1">
                            {{ $sd['fungsi'] }}
                        </small>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</div>

    <!-- Logika UI Tab Switcher -->
    <script>
        function switchSlide(slideId, btnElement) {
            document.querySelectorAll('.tab-pane').forEach(slide => {
                slide.classList.remove('active');
            });
            document.querySelectorAll('.nav-link').forEach(btn => {
                btn.classList.remove('active');
            });

            document.getElementById('slide-' + slideId).classList.add('active');
            btnElement.classList.add('active');
        }
    </script>
</body>
</html>
        
@endsection