<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SDM POLRES BANYUMAS</title>
    <link rel="icon" type="image/png" href="{{ asset('img/SDM_POLRI.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('img/SDM_POLRI.png') }}">
    <link rel="dns-prefetch" href="//penerimaan.polri.go.id">
    <link rel="preconnect" href="https://penerimaan.polri.go.id">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<nav class="bg-black bg-opacity-80 py-2 px-4 flex items-center justify-between shadow-lg sticky top-0 z-50">
    <div class="flex items-center space-x-4">
        <a href="/" class="flex items-center space-x-2">
            <img src="{{ asset('img/Lambang_Polri.png') }}" alt="Logo POLRI" class="h-10 w-auto">
            <img src="{{ asset('img/SDM_POLRI.png') }}" alt="SDM POLRI" class="h-10 w-auto">
        </a>
    </div>
    <div class="flex items-center space-x-6">
        <a href="{{ url('/beranda') }}" class="text-white font-bold text-lg hover:text-yellow-400 transition duration-300">Home</a>
        <a href="{{ url('/kegiatan') }}" class="text-white font-bold text-lg hover:text-yellow-400 transition duration-300">Internship</a>
        <a href="{{ url('/tentang') }}" class="text-white font-bold text-lg hover:text-yellow-400 transition duration-300">Tentang</a>
        <a href="#info" class="text-white font-bold text-lg hover:text-yellow-400 transition duration-300">Informasi Pendaftaran</a>
    </div>
</nav>
<div class="min-h-screen bg-gradient-to-br from-yellow-400 via-red-700 to-black font-sans">
    <!-- Hero Section -->
    <div class="relative overflow-hidden h-[60vh] flex items-center justify-center bg-cover bg-center" style="background-image: url('https://polri.go.id/assets/img/hero-polri.jpg');">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="relative z-10 text-center text-white px-4">
            <img src="{{ asset('img/Lambang_Polri.png') }}" alt="Logo POLRI" class="mx-auto mb-4 w-24 animate-bounce">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-4 drop-shadow-lg">BAG SDM POLRESTA BANYUMAS</h1>
            <h3 class="text-lg md:text-2xl font-bold mb-2 drop-shadow">PENERIMAAN POLRI 2025</h3>
            <p class="text-lg md:text-2xl mb-8 max-w-2xl mx-auto italic">"Polri Presisi untuk Negeri, Jadilah pelopor masa depan bangsa bersama Polri"</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="https://penerimaan.polri.go.id/" target="_blank" rel="noopener noreferrer" class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-3 px-8 rounded-full shadow-lg transition duration-300 transform hover:scale-105 animate-pulse">
                    🎯 Daftar Sekarang
                </a>
                <a href="#info" class="border-2 border-white text-white hover:bg-white hover:text-red-700 font-bold py-3 px-8 rounded-full transition duration-300">
                    📋 Info Pendaftaran
                </a>
            </div>
        </div>
    </div>

    <!-- Benefit Section -->
    <section class="py-12 bg-white text-gray-800" id="info">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8">Mengapa Bergabung dengan POLRI?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-yellow-100 rounded-lg p-6 shadow hover:shadow-xl transition duration-300 text-center">
                    <div class="swiper mySwiper w-full h-45 rounded-lg shadow mb-2">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="{{ asset('img/kamtibmas2.jpg') }}" class="w-full h-45 object-cover" alt="Slide 1">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('img/kamtibmas4.jpg') }}" class="w-full h-45 object-cover" alt="Slide 2">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('img/kamtibmas3.jpeg') }}" class="w-full h-45 object-cover" alt="Slide 3">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('img/kamtibmas5.jpg') }}" class="w-full h-45 object-cover" alt="Slide 3">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('img/kamtibmas1.jpg') }}" class="w-full h-45 object-cover" alt="Slide 3">
                            </div>
                        </div>
                        <!-- Navigation buttons -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <!-- Pagination -->
                        <div class="swiper-pagination"></div>
                    </div>
                    <span class="text-4xl mb-2 block"></span>
                    <h3 class="font-bold text-xl mb-2">Melindungi Masyarakat</h3>
                    <p>Karena rasa aman adalah hak setiap warga negara.Polri hadir untuk menjaga, bukan menguasai. Mengayomi dengan hati, bertindak dengan nurani.</p>
                </div>
                <div class="bg-yellow-100 rounded-lg p-6 shadow hover:shadow-xl transition duration-300 text-center">
                    <!-- Swiper -->
                    <div class="swiper mySwiper w-full h-45 rounded-lg shadow mb-2">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="{{ asset('img/pengabdian2.jpg') }}" class="w-full h-45 object-cover" alt="Slide 1">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('img/pengabdian3.jpeg') }}" class="w-full h-45 object-cover" alt="Slide 2">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('img/lalin.jpg') }}" class="w-full h-45 object-cover" alt="Slide 3">
                            </div>
                        </div>
                        <!-- Navigation buttons -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <!-- Pagination -->
                        <div class="swiper-pagination"></div>
                    </div>
                    <span class="text-4xl mb-2 block"></span>
                    <h3 class="font-bold text-xl mb-2">Pengabdian untuk Negeri</h3>
                    <p class="italic">"bukan sekadar profesi—ini adalah panggilan jiwa".</p>
                    <p>Menjadi garda terdepan dalam menjaga keamanan, ketertiban, dan keadilan di masyarakat.</p>
                </div>
                <div class="bg-yellow-100 rounded-lg p-6 shadow hover:shadow-xl transition duration-300 text-center">
                   <div class="swiper mySwiper w-full h-45 rounded-lg shadow mb-2">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="{{ asset('img/fasilitas.jpeg') }}" class="w-full h-45 object-cover" alt="Slide 1">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('img/Polresta-Banyumas.jpg') }}" class="w-full h-45 object-cover" alt="Slide 2">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('img/Ops-Patuh-Candi-2025.jpg') }}" class="w-full h-45 object-cover" alt="Slide 3">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('img/polisi-berkah.jpg') }}" class="w-full h-45 object-cover" alt="Slide 3">
                            </div>
                        </div>
                        <!-- Navigation buttons -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <!-- Pagination -->
                        <div class="swiper-pagination"></div>
                    </div>
                    <span class="text-4xl mb-2 block"></span>
                    <h3 class="font-bold text-xl mb-2">Pengayom Masyarakat</h3>
                    <p>Mengayomi dengan hati, bertindak dengan nurani</p>
                    <p>Menjadi pengayom masyarakat yang bergerak dengan panggilan hati.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimoni Section -->
    <section class="py-12 bg-gradient-to-r from-red-700 to-yellow-500 text-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8">Kata Mereka yang Sudah Bergabung</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-black bg-opacity-30 rounded-lg p-6 shadow-lg">
                     <img src="{{ asset('img/dimas_sdm.jpg') }}" alt="Fasilitas" class="w-full h-45 object-cover rounded-lg mb-2 shadow">
                    <p class="italic mb-4">"Saya dulu siswa SMA, kini bangga menjadi anggota POLRI. Banyak pengalaman dan pelatihan yang membentuk karakter saya! Polri juga ikut serta mendukung hobi saya!"</p>
                    <div class="font-bold">Bripda Dimas</div>
                    <div class="font">Lulusan SMA 1 Purwokerto 2021</div>
                    <div class="font">Prestasi : Porprov Taekwondo 2019.</div>
                    <div class="font-bold">SPN Polda Jateng 2023</div>
                </div>
                    <div class="bg-black bg-opacity-30 rounded-lg p-6 shadow-lg">
                        <img src="{{ asset('img/Screenshot 2025-08-04 102827.png') }}" alt="Fasilitas" class="w-full h-45 object-cover rounded-lg mb-2 shadow">
                        <p class="italic mb-4">"Saya dulu siswa SMA, kini bangga menjadi anggota POLRI. Banyak pengalaman dan pelatihan yang membentuk karakter saya! Polri juga ikut serta mendukung hobi saya!"</p>
                        <div class="font-bold">Bripda Frisca</div>
                        <div class="font">Lulusan SMA 1 Purwokerto 2021</div>
                        <div class="font">Prestasi : Porprov Taekwondo 2019.</div>
                        <div class="font-bold">SPN Polda Jateng 2023</div>
                    </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="py-12 bg-white text-center" id="daftar">
        <h2 class="text-3xl font-bold mb-4">Siap Menjadi Bagian dari POLRI?</h2>
        <p class="mb-8 text-lg">Pendaftaran dibuka untuk siswa/siswi SMA/SMK sederajat. Raih masa depan cerah bersama POLRI!</p>
        <a href="#" class="bg-red-700 hover:bg-yellow-400 hover:text-black text-white font-bold py-4 px-12 rounded-full text-xl shadow-lg transition duration-300 animate-bounce">Daftar Sekarang</a>
    </section>

    <!-- Footer -->
    <footer class="py-6 bg-black text-white text-center text-sm opacity-80">
        &copy; 2025 SDM POLRESTA BANYUMAS. Prasetyo Angga Permana.
    </footer>
</div>
</body>
</html>
