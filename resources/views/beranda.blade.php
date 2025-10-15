@extends('layouts.main')

@section('content')

<!-- HERO SECTION -->
<section class="hero flex flex-col lg:flex-row items-center justify-between bg-gradient-to-b from-white to-gray-100 px-6 lg:px-20 py-20">
    <div class="hero-inner animate-fadeUp max-w-xl">
        <h1 class="hero-title text-4xl md:text-5xl font-bold mb-4 leading-snug">
            <span class="accent">Leading</span> in 
            <span class="accent">Achievement</span> and 
            <span class="accent">Attitude.</span>
        </h1>
        <p class="hero-sub text-gray-700 text-lg md:text-xl mb-4 animate-delay-1">
            SMK Telkom Purwokerto merupakan sekolah kejuruan terbaik di Banyumas
        </p>
        <p class="hero-quote italic text-gray-500 animate-delay-2">
            “Think Success — Sukses adalah bisa dan bermanfaat bagi orang lain.”
        </p>
    </div>

    <div class="hero-image animate-fadeUp">
        <img src="{{ asset('image/siswa.png') }}" alt="Siswa SMK Telkom" class="hero-img">
    </div>
</section>

<!-- SAMBUTAN KEPALA SEKOLAH -->
<section class="sambutan-section">
    <div class="container">
        <div class="sambutan-header">
            <h2 class="sambutan-title">Sambutan Kepala Sekolah</h2>
            <p class="sambutan-subtitle">SMK Telkom Purwokerto</p>
            <div class="sambutan-line"></div>
        </div>

        <div class="sambutan-content">
            <div class="sambutan-text">
                <p>Assalamu’alaikum warahmatullahi wabarakatuh.</p>
                <p>
                    Selamat datang di SMK Telkom Purwokerto, sekolah berbasis teknologi informasi yang berkomitmen melahirkan generasi unggul, kreatif, dan berkarakter.
                    Kami percaya bahwa pendidikan yang baik bukan hanya menghasilkan tenaga kerja terampil, tetapi juga pribadi yang berintegritas.
                </p>
                <p class="sambutan-nama">— Tata sambada,S.T, M.B.A</p>
            </div>
            <div class="sambutan-foto">
                <img src="{{ asset('image/kepala-smk.jpeg') }}" alt="Kepala Sekolah SMK Telkom Purwokerto">
            </div>
        </div>
    </div>
</section>

<<section class="join-section">
  <div class="join-content">
      <h2>Bergabung Bersama <span>SMK Telkom Purwokerto</span></h2>
      <p>Wujudkan masa depan digitalmu bersama kami — Sekolah yang memimpin dalam prestasi, disiplin, dan inovasi teknologi.</p>
      <a href="{{ url('/hubungi') }}">Hubungi Kami</a>
  </div>
</section>
</section>

<style>
/* =====================================================
   HERO SECTION
===================================================== */
.hero-img {
    width: 600px;
    height: auto;
    border-radius: 1.2rem;
    filter: drop-shadow(0 15px 25px rgba(0,0,0,0.15));
    transition: transform 0.3s ease;
}
.hero-img:hover {
    transform: scale(1.05);
}
.accent { color: #b91c1c !important; }

/* Animations */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fadeUp { animation: fadeUp 1s ease-out forwards; }
.animate-delay-1 { animation: fadeUp 1.2s ease-out forwards; animation-delay: 0.3s; opacity: 0; }
.animate-delay-2 { animation: fadeUp 1.2s ease-out forwards; animation-delay: 0.6s; opacity: 0; }

/* =====================================================
   SAMBUTAN KEPALA SEKOLAH
===================================================== */
.sambutan-section {
  padding: 100px 0 80px;
  background-color: #fff;
}

.sambutan-header {
  text-align: center;
  margin-bottom: 50px;
}

.sambutan-title {
  font-size: 36px;
  font-weight: 700;
  color: #1f2937;
}

.sambutan-subtitle {
  font-size: 18px;
  color: #6b7280;
  margin-top: 6px;
}

.sambutan-line {
  width: 80px;
  height: 3px;
  background-color: #b91c1c;
  margin: 18px auto 0;
  border-radius: 4px;
}

.sambutan-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 50px;
  flex-wrap: wrap;
}

.sambutan-text {
  flex: 1 1 55%;
  font-size: 16px;
  line-height: 1.8;
  color: #374151;
}

.sambutan-text p {
  margin-bottom: 16px;
}

.sambutan-nama {
  margin-top: 16px;
  font-weight: 600;
  color: #111827;
}

.sambutan-foto {
  flex: 1 1 35%;
  display: flex;
  justify-content: center;
}

.sambutan-foto img {
  width: 100%;
  max-width: 320px;
  height: auto;
  object-fit: cover;
  border-radius: 8px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
}

/* Responsif */
@media (max-width: 768px) {
  .sambutan-content {
    flex-direction: column-reverse;
    text-align: center;
  }

  .sambutan-foto img {
    max-width: 220px;
    margin-bottom: 24px;
  }

  .sambutan-text {
    flex: 1 1 100%;
  }
}

/* =====================================================
   SECTION TITLE GARIS MERAH
===================================================== */
.section-title {
    position: relative;
    display: inline-block;
}
.section-title::after {
    content: '';
    display: block;
    width: 80px;
    height: 4px;
    background-color: #b91c1c;
    margin: 8px auto 0;
    border-radius: 2px;
}
</style>
@endsection
