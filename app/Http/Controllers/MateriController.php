<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MateriController extends Controller
{
    // 1. FUNGSI UNTUK HALAMAN MATERi (AKSARA & SANDHANGAN)
    public function showAksara()
    {
        $aksaraData = [
            ['latin' => 'Ha', 'jawa' => 'ꦲ'], ['latin' => 'Na', 'jawa' => 'ꦤ'], 
            ['latin' => 'Ca', 'jawa' => 'ꦕ'], ['latin' => 'Ra', 'jawa' => 'ꦫ'], 
            ['latin' => 'Ka', 'jawa' => 'ꦦ'], ['latin' => 'Da', 'jawa' => 'ꦢ'], 
            ['latin' => 'Ta', 'jawa' => 'ꦯ'], ['latin' => 'Sa', 'jawa' => 'ꦱ'], 
            ['latin' => 'Wa', 'jawa' => 'ꦮ'], ['latin' => 'La', 'jawa' => 'ꦭ'],
            ['latin' => 'Pa', 'jawa' => 'ꦥ'], ['latin' => 'Dha', 'jawa' => 'ꦝ'], 
            ['latin' => 'Ja', 'jawa' => 'ꦗ'], ['latin' => 'Ya', 'jawa' => 'ꦪ'], 
            ['latin' => 'Nya', 'jawa' => 'ꦚ'], ['latin' => 'Ma', 'jawa' => 'ꦩ'], 
            ['latin' => 'Ga', 'jawa' => 'ꦒ'], ['latin' => 'Ba', 'jawa' => 'ꦧ'], 
            ['latin' => 'Tha', 'jawa' => 'ꦛ'], ['latin' => 'Nga', 'jawa' => 'ꦔ']
        ];

        $sandhanganData = [
            ['nama' => 'Wulu', 'simbol' => 'ꦶ', 'bunyi' => 'i', 'fungsi' => 'Vokal i'],
            ['nama' => 'Suku', 'simbol' => 'ꦸ', 'bunyi' => 'u', 'fungsi' => 'Vokal u'],
            ['nama' => 'Taling', 'simbol' => 'ꦺ', 'bunyi' => 'é', 'fungsi' => 'Vokal é'],
            ['nama' => 'Pepet', 'simbol' => 'ꦼ', 'bunyi' => 'e', 'fungsi' => 'Vokal e'],
            ['nama' => 'Taling Tarung', 'simbol' => 'ꦺꦴ', 'bunyi' => 'o', 'fungsi' => 'Vokal o'],
            ['nama' => 'Wignyan', 'simbol' => 'ꦃ', 'bunyi' => 'h', 'fungsi' => 'Mati h'],
            ['nama' => 'Layar', 'simbol' => 'ꦂ', 'bunyi' => 'r', 'fungsi' => 'Mati r'],
            ['nama' => 'Cecak', 'simbol' => 'ꦄ', 'bunyi' => 'ng', 'fungsi' => 'Mati ng'],
            ['nama' => 'Pangkon', 'simbol' => '꧀', 'bunyi' => '-', 'fungsi' => 'Mematikan vokal']
        ];

        return view('materi', compact('aksaraData', 'sandhanganData'));
    }

    // 2. FUNGSI UNTUK HALAMAN KUIS (TARUH DI BAWAHNYA)
    public function showKuis()
    {
        $soalData = [
            [
                'pertanyaan' => 'Apa bunyi dari aksara Jawa berikut: ꦤ ?',
                'pilihan' => ['Ha', 'Na', 'Ca', 'Ra'],
                'jawaban' => 'Na'
            ],
            [
                'pertanyaan' => 'Simbol sandhangan "Wulu" (ꦶ) digunakan untuk mengubah vokal menjadi bunyi...',
                'pilihan' => ['a', 'i', 'u', 'e'],
                'jawaban' => 'i'
            ],
            [
                'pertanyaan' => 'Apa nama sandhangan yang berfungsi untuk mematikan vokal di akhir kata?',
                'pilihan' => ['Wignyan', 'Layar', 'Cecak', 'Pangkon'],
                'jawaban' => 'Pangkon'
            ],
            [
                'pertanyaan' => 'Manakah simbol yang merupakan aksara "Ka"?',
                'pilihan' => ['ꦲ', 'ꦤ', 'ꦦ', 'ꦫ'],
                'jawaban' => 'ꦦ'
            ]
        ];

        return view('kuis', compact('soalData'));
    }
}