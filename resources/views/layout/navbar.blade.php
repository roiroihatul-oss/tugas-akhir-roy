<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="#">ꦱꦶꦤꦿꦵꦄꦗꦮ <span class="text-white fs-6 fw-normal">(Sinau Aksara)</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-collapse-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-item nav-link active fw-semibold" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-item nav-link active fw-semibold" href="{{ url('materi') }}">Materi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-item nav-link active fw-semibold" href="{{ url('kuis') }}">Kuis</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-item nav-link active fw-semibold" href="{{ route('login') }}">Login Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>