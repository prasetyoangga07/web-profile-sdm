<!DOCTYPE html>
<html lang="id">
<head>                  
    <meta charset="UTF-8">
    <title>Tentang - BAG SDM POLRESTA BANYUMAS</title>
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
        <a href="{{ url('/kegiatan') }}#kegiatan" class="text-white font-bold text-lg hover:text-yellow-400 transition duration-300">Internship</a>
        <a href="{{ url('/tentang') }}" class="text-white font-bold text-lg hover:text-yellow-400 transition duration-300">Tentang</a>
        <a href="{{ url('/beranda') }}#info" class="text-white font-bold text-lg hover:text-yellow-400 transition duration-300">Informasi Pendaftaran</a>
    </div>
</nav>

<div class="min-h-screen bg-gradient-to-br from-yellow-400 via-red-700 to-black font-sans">
    <!-- Hero Section -->
    <div class="relative overflow-hidden h-[60vh] flex items-center justify-center bg-cover bg-center" style="background-image: url('https://polri.go.id/assets/img/hero-polri.jpg');">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="relative z-10 text-center text-white px-4">
            <img src="{{ asset('img/SDM_POLRI.png') }}" alt="Logo POLRI" class="mx-auto mb-4 w-24 animate-bounce">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-4 drop-shadow-lg">TENTANG KAMI</h1>
            <h3 class="text-lg md:text-2xl font-bold mb-2 drop-shadow">BAG SDM POLRESTA BANYUMAS</h3>
            <p class="text-lg md:text-2xl mb-8 max-w-2xl mx-auto italic">"Mengelola Sumber Daya Manusia POLRI dengan Profesional dan Berintegritas"</p>
        </div>
    </div>

    <!-- Tentang Section -->
    <section class="py-12 text-gray-800">
    <div class="card">
        <!-- Struktur Organisasi Section -->
        <div class="mt-8">
            <h3 class="text-3xl font-bold text-center mb-12 text-white">STRUKTUR ORGANISASI BAG SDM POLRESTA BANYUMAS</h3>
            <div class="bg-gradient-to-r from-red-700 to-yellow-500 rounded-lg p-8 shadow-lg">
                <!-- KABAG SDM -->
                <div class="flex justify-center mb-12">
                    <div class="bg-white/20 backdrop-blur-md text-white rounded-lg p-16 shadow-lg transform hover:scale-110 transition-all duration-300 cursor-pointer border-2 border-yellow-400 hover:border-red-600">
                        <div class="text-center px-8">
                            <div class="w-20 h-20 bg-red-700 rounded-full mx-auto mb-6 flex items-center justify-center">
                                <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <h4 class="font-bold text-2xl mb-4 text-white">KABAG SDM</h4>
                            <p class="text-xl font-semibold mb-3 text-white">KOMPOL SUKARWAN, S.H., M.M.</p>
                            <div class="text-sm text-gray-200">Kepala Bagian SDM</div>
                        </div>
                    </div>
                </div>
                
                <!-- Connecting Line to PAURMIN -->
                <div class="flex justify-center mb-12">
                    <div class="w-1 h-16 bg-black"></div>
                </div>
                
                <!-- PAURMIN BAG SDM - Centered -->
                <div class="flex justify-center mb-12">
                    <div class="bg-white/20 backdrop-blur-md text-white rounded-lg p-6 shadow-lg max-w-md transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-yellow-400 hover:border-red-600">
                        <div class="text-center px-8">
                            <div class="w-16 h-16 bg-red-700 rounded-full mx-auto mb-4 flex items-center justify-center">
                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"></path>
                                </svg>
                            </div>
                            <h5 class="font-bold text-xl mb-3 text-white">PAURMIN BAG SDM</h5>
                            <p class="text-lg mb-4 font-semibold text-white">AIPTU DIAH AYU KUMALASARI</p>
                            <div class="space-y-4 text-sm">
                                <div class="bg-white/30 backdrop-blur-sm p-4 rounded-lg transform hover:scale-105 transition-all duration-200 border border-white/20">
                                    <strong class="text-yellow-300">a.</strong> BAMIN URMIN BAG SDM<br>
                                    <span class="ml-4 font-medium text-white">BRIPTU EGO DARMAWAN</span>
                                </div>
                                <div class="bg-white/30 backdrop-blur-sm p-4 rounded-lg transform hover:scale-105 transition-all duration-200 border border-white/20">
                                    <strong class="text-yellow-300">b.</strong> BAMIN URMIN BAG SDM<br>
                                    <span class="ml-4 font-medium text-white">PENGATUR KUSMIYATUN</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Connecting Line below PAURMIN -->
                <div class="flex justify-center mb-12">
                    <div class="w-1 h-16 bg-black"></div>
                </div>
                
                <!-- Three KASUBBAG sections in a responsive grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 md:grid-cols-2 gap-8">
                    <!-- KASUBBAG BINKAR BAG SDM -->
                    <div class="bg-white/20 backdrop-blur-md text-white rounded-lg p-6 shadow-lg transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-yellow-400 hover:border-red-600 group">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-red-700 rounded-full mx-auto mb-4 flex items-center justify-center group-hover:bg-yellow-600 transition-colors duration-300">
                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <h5 class="font-bold text-xl mb-3 text-white">KASUBBAG BINKAR</h5>
                            <p class="text-lg mb-4 font-semibold text-white">IPTU RIDWAN EFENDY, S.H.</p>
                            <div class="space-y-4 text-sm">
                                <div class="bg-white/30 backdrop-blur-sm p-4 rounded-lg transform hover:scale-105 transition-all duration-200 border border-white/20">
                                    <strong class="text-yellow-300">a.</strong> PAUR SUBBAG BINKAR BAG SDM<br>
                                    <span class="ml-4 font-medium text-white">AIPTU KASNO, S.H.</span>
                                </div>
                                <div class="bg-white/30 backdrop-blur-sm p-4 rounded-lg transform hover:scale-105 transition-all duration-200 border border-white/20">
                                    <strong class="text-yellow-300">b.</strong> BAMIN SUBBAG BINKAR BAG SDM<br>
                                    <span class="ml-4 font-medium text-white">BRIGPOL BUDIANTO, S.H</span>
                                </div>
                                <div class="bg-white/30 backdrop-blur-sm p-4 rounded-lg transform hover:scale-105 transition-all duration-200 border border-white/20">
                                    <strong class="text-yellow-300">c.</strong> BAMIN SUBBAG BINKAR BAG SDM<br>
                                    <span class="ml-4 font-medium text-white">BRIPDA RAHMAN ILHAM SAFATULOH</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- KASUBBAG WATPERS BAG SDM -->
                    <div class="bg-white/20 backdrop-blur-md text-white rounded-lg p-6 shadow-lg transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-yellow-400 hover:border-red-600 group">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-red-700 rounded-full mx-auto mb-4 flex items-center justify-center group-hover:bg-yellow-600 transition-colors duration-300">
                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <h5 class="font-bold text-xl mb-3 text-white">KASUBBAG WATPERS</h5>
                            <p class="text-lg mb-4 font-semibold text-white">IPDA SUDI PURNOMO</p>
                            <div class="space-y-4 text-sm">
                                <div class="bg-white/30 backdrop-blur-sm p-4 rounded-lg transform hover:scale-105 transition-all duration-200 border border-white/20">
                                    <strong class="text-yellow-300">a.</strong> BAMIN SUBBAG WATPERS BAG SDM<br>
                                    <span class="ml-4 font-medium text-white">AIPDA SUKARNO</span>
                                </div>
                                <div class="bg-white/30 backdrop-blur-sm p-4 rounded-lg transform hover:scale-105 transition-all duration-200 border border-white/20">
                                    <strong class="text-yellow-300">b.</strong> BAMIN SUBBAG WATPERS BAG SDM<br>
                                    <span class="ml-4 font-medium text-white">BRIGPOL OVIANA RUSMAWATI, S.H.</span>
                                </div>
                                <div class="bg-white/30 backdrop-blur-sm p-4 rounded-lg transform hover:scale-105 transition-all duration-200 border border-white/20">
                                    <strong class="text-yellow-300">c.</strong> BAMIN SUBBAG WATPERS BAG SDM<br>
                                    <span class="ml-4 font-medium text-white">BRIPDA MOHAMMAD WILDAN NASIHUL FURQON</span>
                                </div>
                                <div class="bg-white/30 backdrop-blur-sm p-4 rounded-lg transform hover:scale-105 transition-all duration-200 border border-white/20">
                                    <strong class="text-yellow-300">d.</strong> BAMIN SUBBAG WATPERS BAG SDM<br>
                                    <span class="ml-4 font-medium text-white">BRIPDA DIMAS SATRIO WIBOWO</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- KASUBBAG DALPERS BAG SDM -->
                    <div class="bg-white/20 backdrop-blur-md text-white rounded-lg p-6 shadow-lg transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-yellow-400 hover:border-red-600 group md:col-span-2 lg:col-span-1">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-red-700 rounded-full mx-auto mb-4 flex items-center justify-center group-hover:bg-yellow-600 transition-colors duration-300">
                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <h5 class="font-bold text-xl mb-3 text-white">KASUBBAG DALPERS</h5>
                            <p class="text-lg mb-4 font-semibold text-white">IPDA WIWID ADI SAPUTRO, S.Psi</p>
                            <div class="space-y-4 text-sm">
                                <div class="bg-white/30 backdrop-blur-sm p-4 rounded-lg transform hover:scale-105 transition-all duration-200 border border-white/20">
                                    <strong class="text-yellow-300">a.</strong> PAUR SUBBAG DALPERS BAG SDM<br>
                                    <span class="ml-4 font-medium text-white">PENATA MUDA TK I KRISWAHYONO, S.Kom.</span>
                                </div>
                                <div class="bg-white/30 backdrop-blur-sm p-4 rounded-lg transform hover:scale-105 transition-all duration-200 border border-white/20">
                                    <strong class="text-yellow-300">b.</strong> BAMIN SUBBAG DALPERS BAG SDM<br>
                                    <span class="ml-4 font-medium text-white">BRIGPOL MEGA BENING PRABAWATI</span>
                                </div>
                                <div class="bg-white/30 backdrop-blur-sm p-4 rounded-lg transform hover:scale-105 transition-all duration-200 border border-white/20">
                                    <strong class="text-yellow-300">c.</strong> BAMIN SUBBAG DALPERS BAG SDM<br>
                                    <span class="ml-4 font-medium text-white">BRIPTU ALAN DARMASAPUTRA</span>
                                </div>
                                <div class="bg-white/30 backdrop-blur-sm p-4 rounded-lg transform hover:scale-105 transition-all duration-200 border border-white/20">
                                    <strong class="text-yellow-300">d.</strong> BAMIN SUBBAG DALPERS BAG SDM<br>
                                    <span class="ml-4 font-medium text-white">BRIPDA ADAM ROZAQI SATRIA WIBOWO</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Prestasi dan Pencapaian Section -->
    <section class="py-12 bg-gradient-to-r from-red-700 to-yellow-500 text-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8">Prestasi dan Pencapaian</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-black bg-opacity-30 rounded-lg p-6 shadow-lg">
                    <h3 class="font-bold text-xl mb-4">Prestasi Anggota</h3>
                    <ul class="space-y-2">
                        <li>🏆 Juara 1 Porprov Taekwondo 2019</li>
                        <li>🥇 Juara 1 Turnamen Sepak Bola Antar Polsek</li>
                        <li>🥈 Juara 2 Lomba Karya Tulis Ilmiah</li>
                        <li>🏅 Penghargaan Satya Lencana Karya Satya</li>
                    </ul>
                </div>
                <div class="bg-black bg-opacity-30 rounded-lg p-6 shadow-lg">
                    <h3 class="font-bold text-xl mb-4">Pencapaian Unit</h3>
                    <ul class="space-y-2">
                        <li>✅ Akreditasi A untuk Sistem Informasi SDM</li>
                        <li>✅ Penghargaan Unit Terbaik Pengembangan SDM</li>
                        <li>✅ Sertifikasi ISO 9001:2015</li>
                        <li>✅ Penghargaan Inovasi Pelayanan Publik</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak Section -->
    <section class="py-12 bg-white text-center" id="kontak">
        <h2 class="text-3xl font-bold mb-4">Hubungi Kami</h2>
        <p class="mb-8 text-lg">BAG SDM POLRESTA BANYUMAS siap melayani dan memberikan informasi terkait pengembangan SDM POLRI</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
            <div class="bg-yellow-100 rounded-lg p-6 shadow">
                <h3 class="font-bold text-xl mb-2 text-red-700">Alamat</h3>
                <p>Jl. Jenderal Sudirman No. 1<br>Purwokerto, Banyumas<br>Jawa Tengah 53115</p>
            </div>
            <div class="bg-yellow-100 rounded-lg p-6 shadow">
                <h3 class="font-bold text-xl mb-2 text-red-700">Telepon</h3>
                <p>+62 281 637123<br>+62 281 637124</p>
            </div>
            <div class="bg-yellow-100 rounded-lg p-6 shadow">
                <h3 class="font-bold text-xl mb-2 text-red-700">Email</h3>
                <p>sdm@polrestabanyumas.polri.go.id<br>bag.sdm.banyumas@gmail.com</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-6 bg-black text-white text-center text-sm opacity-80">
        &copy; 2025 SDM POLRESTA BANYUMAS. Prasetyo Angga Permana.
    </footer>
</div>
</body>
</html> 