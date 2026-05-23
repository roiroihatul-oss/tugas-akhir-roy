@extends('layout.master')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <div class="quiz-card p-4 text-center">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="score-badge">Skor: <span id="skor">0</span></span>
                    <button class="btn btn-sm btn-outline-danger" onclick="resetGame()">Reset</button>
                </div>

                <h4 class="fw-bold">Tebak Aksara Ini:</h4>
                
                <div class="aksara-display shadow-inner" id="target-aksara">
                    </div>

                <div class="row g-3" id="options-container">
                    </div>

                <div id="feedback" class="mt-4 fw-bold fs-5"></div>
            </div>

            <div class="text-center mt-4">
                <a href="index.html" class="text-decoration-none text-muted">
                    <a href="/" class="btn btn-secondary">Kembali ke Home</a>
                </a>
            </div>
        </div>
    </div>
</div>
<script>
    // Database Aksara (Sama dengan materi agar konsisten)
    const aksaraData = [
        { latin: "Ha", jawa: "ꦲ" }, { latin: "Na", jawa: "ꦤ" }, { latin: "Ca", jawa: "ꦕ" }, { latin: "Ra", jawa: "ꦫ" }, { latin: "Ka", jawa: "ꦦ" },
        { latin: "Da", jawa: "ꦢ" }, { latin: "Ta", jawa: "ꦯ" }, { latin: "Sa", jawa: "ꦱ" }, { latin: "Wa", jawa: "ꦮ" }, { latin: "La", jawa: "ꦭ" },
        { latin: "Pa", jawa: "ꦥ" }, { latin: "Dha", jawa: "ꦝ" }, { latin: "Ja", jawa: "ꦗ" }, { latin: "Ya", jawa: "ꦪ" }, { latin: "Nya", jawa: "ꦚ" },
        { latin: "Ma", jawa: "ꦩ" }, { latin: "Ga", jawa: "ꦒ" }, { latin: "Ba", jawa: "ꦧ" }, { latin: "Tha", jawa: "ꦛ" }, { latin: "Nga", jawa: "ꦔ" }
    ];

    let currentScore = 0;
    let correctAnswer = "";

    function generateQuestion() {
        // Bersihkan feedback
        document.getElementById('feedback').innerText = "";
        
        // Pilih 1 aksara benar secara acak
        const randomIndex = Math.floor(Math.random() * aksaraData.length);
        const target = aksaraData[randomIndex];
        correctAnswer = target.latin;

        // Tampilkan aksara
        document.getElementById('target-aksara').innerText = target.jawa;

        // Buat pilihan jawaban (1 benar, 3 salah)
        let options = [target.latin];
        while (options.length < 4) {
            let randomWrong = aksaraData[Math.floor(Math.random() * aksaraData.length)].latin;
            if (!options.includes(randomWrong)) {
                options.push(randomWrong);
            }
        }

        // Acak urutan tombol pilihan
        options.sort(() => Math.random() - 0.5);

        // Tampilkan tombol
        const container = document.getElementById('options-container');
        container.innerHTML = "";
        options.forEach(opt => {
            container.innerHTML += `
                <div class="col-6">
                    <button class="btn btn-option w-100" onclick="checkAnswer('${opt}')">${opt}</button>
                </div>
            `;
        });
    }

    function checkAnswer(selected) {
        const feedback = document.getElementById('feedback');
        if (selected === correctAnswer) {
            currentScore += 10;
            feedback.innerHTML = "<span class='text-success'>✅ Tepat Sekali!</span>";
            document.getElementById('skor').innerText = currentScore;
            
            // Tunggu sebentar lalu ganti soal
            setTimeout(generateQuestion, 1200);
        } else {
            feedback.innerHTML = "<span class='text-danger'>❌ Ops, Salah! Coba lagi.</span>";
        }
    }

    function resetGame() {
        currentScore = 0;
        document.getElementById('skor').innerText = "0";
        generateQuestion();
    }

    // Mulai kuis pertama kali
    generateQuestion();
</script>

</body>
</html>
@endsection