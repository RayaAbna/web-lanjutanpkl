@extends('layouts.main')

@section('content')
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f9fafc;
    }

    .prestasi-section {
        max-width: 1100px;
        margin: 60px auto;
        text-align: center;
        padding: 40px 30px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        animation: fadeIn 0.8s ease;
    }

    .prestasi-section h2 {
        font-size: 2.4rem;
        color: #b30000;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .prestasi-section p.subtitle {
        color: #555;
        font-size: 1.1rem;
        margin-bottom: 40px;
    }

    .prestasi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 30px;
        justify-items: center;
    }

    .prestasi-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        text-align: center;
        transition: all 0.3s ease;
        padding-bottom: 15px;
    }

    .prestasi-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 18px rgba(179, 0, 0, 0.2);
    }

    .prestasi-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .prestasi-card h4 {
        color: #222;
        margin-top: 15px;
        font-size: 1.2rem;
        font-weight: 600;
    }

    .prestasi-card p.category {
        color: #b30000;
        font-weight: 500;
        margin: 5px 0;
    }

    .prestasi-card p.desc {
        color: #666;
        font-size: 0.95rem;
        padding: 0 15px;
        line-height: 1.5;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(30px);}
        to {opacity: 1; transform: translateY(0);}
    }

    @media (max-width: 600px) {
        .prestasi-section {
            padding: 30px 20px;
        }
    }
</style>

<div class="prestasi-section">
    <h2>Prestasi SMK Telkom Purwokerto</h2>
    <p class="subtitle">
        Siswa-siswi SMK Telkom Purwokerto terus menorehkan berbagai prestasi gemilang di bidang akademik, teknologi, dan kreativitas. 
        Inilah beberapa pencapaian terbaik kami.
    </p>
w
    <div class="prestasi-grid">
        <div class="prestasi-card">
           <img src="{{ asset('image/pres1.jpeg') }}" alt="Prestasi 1">
            <h4>Juara 1 Kopetensi Tingkat Siswa Nasional</h4>
            <p class="category">Tingkat Nasional</p>
            <p class="desc">Tim siswa berhasil meraih juara 1 .</p>
        </div>

        <div class="prestasi-card">
            <img src="https://i.ibb.co/GkzjtzV/robotik.jpg" alt="Prestasi 2">
            <h4>Finalis Kompetisi Robotik</h4>
            <p class="category">Tingkat Provinsi</p>
            <p class="desc">Proyek robot pintar buatan siswa SMK Telkom Purwokerto berhasil masuk ke babak final kompetisi robotik Jawa Tengah.</p>
        </div>

        <div class="prestasi-card">
            <img src="https://i.ibb.co/pj4DK3J/aplikasi.jpg" alt="Prestasi 3">
            <h4>Inovasi Aplikasi Mobile</h4>
            <p class="category">Startup Challenge</p>
            <p class="desc">Aplikasi karya siswa jurusan RPL berhasil lolos inkubasi startup tingkat nasional berkat ide kreatif dan manfaat sosialnya.</p>
        </div>

        <div class="prestasi-card">
            <img src="https://i.ibb.co/QPq7g5K/network-team.jpg" alt="Prestasi 4">
            <h4>Juara 2 Network Competition</h4>
            <p class="category">Telkom Schools Cup</p>
            <p class="desc">Tim Network Engineering SMK Telkom Purwokerto meraih posisi kedua dalam ajang kompetisi jaringan tahunan Telkom Schools.</p>
        </div>
    </div>
</div>
@endsection
