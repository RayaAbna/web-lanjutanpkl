@extends('layouts.main')

@section('content')
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f9f9fb;
    }

    .contact-section {
        max-width: 900px;
        margin: 80px auto;
        background: #ffffff;
        border-radius: 16px;
        padding: 40px 50px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        animation: fadeIn 0.8s ease-in-out;
    }

    .contact-section h2 {
        text-align: center;
        color: #b30000; /* Merah khas Telkom */
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 40px;
        position: relative;
    }

    .contact-section h2::after {
        content: "";
        display: block;
        width: 80px;
        height: 4px;
        background: #b30000;
        margin: 10px auto 0 auto;
        border-radius: 2px;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        background: #fdfdfd;
        padding: 18px 22px;
        border: 1px solid #eee;
        border-radius: 12px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .contact-item:hover {
        background: #fff0f0;
        transform: translateY(-4px);
        box-shadow: 0 4px 10px rgba(255, 0, 0, 0.1);
    }

    .contact-item i {
        font-size: 1.8rem;
        color: #b30000;
        min-width: 40px;
        text-align: center;
    }

    .contact-item strong {
        color: #222;
    }

    .contact-item span {
        color: #555;
        line-height: 1.6;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(20px);}
        to {opacity: 1; transform: translateY(0);}
    }

    @media (max-width: 600px) {
        .contact-section {
            padding: 30px 25px;
        }

        .contact-item {
            flex-direction: column;
            text-align: left;
        }
    }
</style>

<div class="contact-section">
    <h2>Hubungi Kami</h2>

    <div class="contact-item">
        <i class="fa-solid fa-location-dot"></i>
        <div>
            <strong>Alamat:</strong><br>
            <span>Jl. D.I. Panjaitan No.128, Purwokerto, Jawa Tengah</span>
        </div>
    </div>

    <div class="contact-item">
        <i class="fa-solid fa-envelope"></i>
        <div>
            <strong>Email:</strong><br>
            <span>info@smktelkom-pwt.sch.id</span>
        </div>
    </div>

    <div class="contact-item">
        <i class="fa-solid fa-phone"></i>
        <div>
            <strong>Telepon:</strong><br>
            <span>(0281) 632138</span>
        </div>
    </div>
</div>
@endsection
