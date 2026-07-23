<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengajuan Magang - SDM POLRES BANYUMAS</title>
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
        <a href="{{ url('/kegiatan') }}" class="text-white font-bold text-lg text-yellow-400">Internship</a>
        <a href="{{ url('/tentang') }}" class="text-white font-bold text-lg hover:text-yellow-400 transition duration-300">Tentang</a>
        <a href="{{ url('/beranda') }}#info" class="text-white font-bold text-lg hover:text-yellow-400 transition duration-300">Informasi Pendaftaran</a>
    </div>
</nav>

<div class="min-h-screen bg-gradient-to-br from-yellow-400 via-red-700 to-black font-sans">
    <!-- Hero Section -->
    <div class="relative overflow-hidden h-[35vh] flex items-center justify-center bg-cover bg-center" style="background-image: url('https://polri.go.id/assets/img/hero-polri.jpg');">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="relative z-10 text-center text-white px-4">
            <img src="{{ asset('img/SDM_POLRI.png') }}" alt="Logo POLRI" class="mx-auto mb-4 w-20 animate-pulse">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4 drop-shadow-lg">FORM PENGAJUAN MAGANG</h1>
            <h3 class="text-lg md:text-xl font-bold mb-2 drop-shadow">BAG SDM POLRESTA BANYUMAS</h3>
            <p class="text-lg mb-4 max-w-2xl mx-auto italic">Bergabunglah untuk mendapatkan pengalaman berharga di lingkungan Kepolisian Republik Indonesia</p>
        </div>
    </div>

    <!-- Form Section -->
    <section class="py-12 px-4">
        <div class="container mx-auto max-w-4xl">
            <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-12">
                <!-- Form Header -->
                <div class="text-center mb-8">
                    <div class="inline-block bg-gradient-to-r from-red-700 to-yellow-400 text-white px-6 py-2 rounded-full mb-4">
                        <span class="font-bold">📋 Isi Formulir dengan Lengkap</span>
                    </div>
                    <p class="text-gray-600">Pastikan semua informasi yang Anda berikan adalah benar dan valid</p>
                </div>

                <form id="magangForm" method="POST" action="#" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <!-- Data Pribadi -->
                    <div class="border-l-4 border-red-700 pl-4 mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Data Pribadi</h2>
                        <p class="text-gray-600 text-sm">Informasi lengkap tentang diri Anda</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nama_lengkap" class="block text-gray-700 font-bold mb-2">
                                Nama Lengkap <span class="text-red-700">*</span>
                            </label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-700 focus:ring-2 focus:ring-red-700 focus:outline-none transition duration-300"
                                placeholder="Masukkan nama lengkap">
                        </div>

                        <div>
                            <label for="nim" class="block text-gray-700 font-bold mb-2">
                                NIM <span class="text-red-700">*</span>
                            </label>
                            <input type="text" id="nim" name="nim" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-700 focus:ring-2 focus:ring-red-700 focus:outline-none transition duration-300"
                                placeholder="Contoh: 123456789">
                        </div>

                        <div>
                            <label for="email" class="block text-gray-700 font-bold mb-2">
                                Email <span class="text-red-700">*</span>
                            </label>
                            <input type="email" id="email" name="email" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-700 focus:ring-2 focus:ring-red-700 focus:outline-none transition duration-300"
                                placeholder="nama@email.com">
                        </div>

                        <div>
                            <label for="no_hp" class="block text-gray-700 font-bold mb-2">
                                No. HP / WhatsApp <span class="text-red-700">*</span>
                            </label>
                            <input type="tel" id="no_hp" name="no_hp" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-700 focus:ring-2 focus:ring-red-700 focus:outline-none transition duration-300"
                                placeholder="081234567890">
                        </div>

                        <div>
                            <label for="universitas" class="block text-gray-700 font-bold mb-2">
                                Universitas / Institusi <span class="text-red-700">*</span>
                            </label>
                            <input type="text" id="universitas" name="universitas" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-700 focus:ring-2 focus:ring-red-700 focus:outline-none transition duration-300"
                                placeholder="Nama universitas/institusi">
                        </div>

                        <div>
                            <label for="jurusan" class="block text-gray-700 font-bold mb-2">
                                Jurusan / Program Studi <span class="text-red-700">*</span>
                            </label>
                            <input type="text" id="jurusan" name="jurusan" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-700 focus:ring-2 focus:ring-red-700 focus:outline-none transition duration-300"
                                placeholder="Nama jurusan/program studi">
                        </div>

                        <div>
                            <label for="semester" class="block text-gray-700 font-bold mb-2">
                                Semester <span class="text-red-700">*</span>
                            </label>
                            <select id="semester" name="semester" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-700 focus:ring-2 focus:ring-red-700 focus:outline-none transition duration-300">
                                <option value="">Pilih Semester</option>
                                <option value="1">Semester 1</option>
                                <option value="2">Semester 2</option>
                                <option value="3">Semester 3</option>
                                <option value="4">Semester 4</option>
                                <option value="5">Semester 5</option>
                                <option value="6">Semester 6</option>
                                <option value="7">Semester 7</option>
                                <option value="8">Semester 8</option>
                            </select>
                        </div>

                        <div>
                            <label for="alamat" class="block text-gray-700 font-bold mb-2">
                                Alamat Lengkap <span class="text-red-700">*</span>
                            </label>
                            <textarea id="alamat" name="alamat" rows="3" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-700 focus:ring-2 focus:ring-red-700 focus:outline-none transition duration-300"
                                placeholder="Alamat lengkap tempat tinggal"></textarea>
                        </div>
                    </div>

                    <!-- Data Magang -->
                    <div class="border-l-4 border-yellow-400 pl-4 mb-6 mt-8">
                        <h2 class="text-2xl font-bold text-gray-800">Data Magang</h2>
                        <p class="text-gray-600 text-sm">Informasi mengenai periode dan tujuan magang</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="tanggal_mulai" class="block text-gray-700 font-bold mb-2">
                                Tanggal Mulai Magang <span class="text-red-700">*</span>
                            </label>
                            <input type="date" id="tanggal_mulai" name="tanggal_mulai" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-700 focus:ring-2 focus:ring-red-700 focus:outline-none transition duration-300">
                        </div>

                        <div>
                            <label for="tanggal_selesai" class="block text-gray-700 font-bold mb-2">
                                Tanggal Selesai Magang <span class="text-red-700">*</span>
                            </label>
                            <input type="date" id="tanggal_selesai" name="tanggal_selesai" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-700 focus:ring-2 focus:ring-red-700 focus:outline-none transition duration-300">
                        </div>

                        <div class="md:col-span-2">
                            <label for="durasi" class="block text-gray-700 font-bold mb-2">
                                Durasi Magang (Pekan) <span class="text-red-700">*</span>
                            </label>
                            <select id="durasi" name="durasi" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-700 focus:ring-2 focus:ring-red-700 focus:outline-none transition duration-300">
                                <option value="">Pilih Durasi</option>
                                <option value="2">2 Pekan</option>
                                <option value="4">4 Pekan</option>
                                <option value="8">8 Pekan</option>
                                <option value="12">12 Pekan</option>
                                <option value="24">24 Pekan</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label for="bidang_minat" class="block text-gray-700 font-bold mb-2">
                                Bidang Minat <span class="text-red-700">*</span>
                            </label>
                            <select id="bidang_minat" name="bidang_minat" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-700 focus:ring-2 focus:ring-red-700 focus:outline-none transition duration-300">
                                <option value="">Pilih Bidang Minat</option>
                                <option value="sdm">Sumber Daya Manusia</option>
                                <option value="administrasi">Administrasi</option>
                                <option value="teknologi">Teknologi Informasi</option>
                                <option value="komunikasi">Komunikasi & Publikasi</option>
                                <option value="operasional">Operasional</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label for="tujuan_magang" class="block text-gray-700 font-bold mb-2">
                                Tujuan Magang <span class="text-red-700">*</span>
                            </label>
                            <textarea id="tujuan_magang" name="tujuan_magang" rows="4" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-700 focus:ring-2 focus:ring-red-700 focus:outline-none transition duration-300"
                                placeholder="Jelaskan tujuan dan harapan Anda selama magang di BAG SDM POLRESTA BANYUMAS"></textarea>
                        </div>
                    </div>

                    <!-- Upload Dokumen -->
                    <div class="border-l-4 border-red-700 pl-4 mb-6 mt-8">
                        <h2 class="text-2xl font-bold text-gray-800">Dokumen Pendukung</h2>
                        <p class="text-gray-600 text-sm">Upload dokumen yang diperlukan (Format: PDF, JPG, PNG, Max: 5MB)</p>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label for="surat_pengantar" class="block text-gray-700 font-bold mb-2">
                                Surat Pengantar dari Kampus <span class="text-red-700">*</span>
                            </label>
                            <div class="flex items-center justify-center w-full">
                                <label for="surat_pengantar" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition duration-300">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk upload</span> atau drag and drop</p>
                                        <p class="text-xs text-gray-500">PDF, JPG, PNG (MAX. 5MB)</p>
                                    </div>
                                    <input id="surat_pengantar" name="surat_pengantar" type="file" class="hidden" accept=".pdf,.jpg,.jpeg,.png" required>
                                </label>
                            </div>
                            <p id="surat_pengantar_name" class="mt-2 text-sm text-gray-600"></p>
                        </div>

                        <div>
                            <label for="cv" class="block text-gray-700 font-bold mb-2">
                                Curriculum Vitae (CV) <span class="text-red-700">*</span>
                            </label>
                            <div class="flex items-center justify-center w-full">
                                <label for="cv" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition duration-300">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk upload</span> atau drag and drop</p>
                                        <p class="text-xs text-gray-500">PDF, JPG, PNG (MAX. 5MB)</p>
                                    </div>
                                    <input id="cv" name="cv" type="file" class="hidden" accept=".pdf,.jpg,.jpeg,.png" required>
                                </label>
                            </div>
                            <p id="cv_name" class="mt-2 text-sm text-gray-600"></p>
                        </div>

                        <div>
                            <label for="pas_foto" class="block text-gray-700 font-bold mb-2">
                                Pas Foto (3x4) <span class="text-red-700">*</span>
                            </label>
                            <div class="flex items-center justify-center w-full">
                                <label for="pas_foto" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition duration-300">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk upload</span> atau drag and drop</p>
                                        <p class="text-xs text-gray-500">JPG, PNG (MAX. 5MB)</p>
                                    </div>
                                    <input id="pas_foto" name="pas_foto" type="file" class="hidden" accept=".jpg,.jpeg,.png" required>
                                </label>
                            </div>
                            <p id="pas_foto_name" class="mt-2 text-sm text-gray-600"></p>
                        </div>

                        <div>
                            <label for="ktm" class="block text-gray-700 font-bold mb-2">
                                KTM / Surat Keterangan Mahasiswa <span class="text-red-700">*</span>
                            </label>
                            <div class="flex items-center justify-center w-full">
                                <label for="ktm" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition duration-300">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk upload</span> atau drag and drop</p>
                                        <p class="text-xs text-gray-500">PDF, JPG, PNG (MAX. 5MB)</p>
                                    </div>
                                    <input id="ktm" name="ktm" type="file" class="hidden" accept=".pdf,.jpg,.jpeg,.png" required>
                                </label>
                            </div>
                            <p id="ktm_name" class="mt-2 text-sm text-gray-600"></p>
                        </div>
                    </div>

                    <!-- Informasi Penting -->
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-lg mt-8">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-bold text-yellow-800">Informasi Penting</h3>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <ul class="list-disc list-inside space-y-1">
                                        <li>Pastikan semua dokumen yang diupload jelas dan dapat dibaca</li>
                                        <li>Form pengajuan akan diproses dalam waktu 3-5 hari kerja</li>
                                        <li>Status pengajuan akan dikirimkan via email yang terdaftar</li>
                                        <li>Pastikan email dan nomor HP aktif untuk menerima konfirmasi</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex flex-col sm:flex-row gap-4 mt-8">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-red-700 to-yellow-400 hover:from-red-800 hover:to-yellow-500 text-white font-bold py-4 px-8 rounded-lg shadow-lg transform hover:scale-105 transition duration-300 text-lg">
                            <span class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Kirim Pengajuan
                            </span>
                        </button>
                        <button type="reset" 
                            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-4 px-8 rounded-lg shadow-lg transition duration-300 text-lg">
                            Reset Form
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-6 bg-black text-white text-center text-sm opacity-80">
        &copy; 2025 SDM POLRESTA BANYUMAS. Prasetyo Angga Permana.
    </footer>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // File upload name display
    const fileInputs = ['surat_pengantar', 'cv', 'pas_foto', 'ktm'];
    
    fileInputs.forEach(inputId => {
        const input = document.getElementById(inputId);
        const nameDisplay = document.getElementById(inputId + '_name');
        
        if (input && nameDisplay) {
            input.addEventListener('change', function(e) {
                if (e.target.files.length > 0) {
                    const fileName = e.target.files[0].name;
                    const fileSize = (e.target.files[0].size / 1024 / 1024).toFixed(2);
                    
                    // Validate file size (5MB)
                    if (e.target.files[0].size > 5 * 1024 * 1024) {
                        alert('Ukuran file terlalu besar! Maksimal 5MB');
                        e.target.value = '';
                        nameDisplay.textContent = '';
                        return;
                    }
                    
                    nameDisplay.innerHTML = `<span class="text-green-600 font-semibold">✓</span> File terpilih: ${fileName} (${fileSize} MB)`;
                } else {
                    nameDisplay.textContent = '';
                }
            });
        }
    });

    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');
    
    if (tanggalMulai) {
        tanggalMulai.setAttribute('min', today);
        tanggalMulai.addEventListener('change', function() {
            if (tanggalSelesai) {
                tanggalSelesai.setAttribute('min', this.value);
            }
        });
    }
    
    if (tanggalSelesai) {
        tanggalSelesai.setAttribute('min', today);
    }

    // Form validation and submission
    const form = document.getElementById('magangForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Check if all required fields are filled
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('border-red-500');
                } else {
                    field.classList.remove('border-red-500');
                }
            });
            
            if (isValid) {
                // Show success message (you can customize this)
                alert('Form pengajuan magang berhasil dikirim! Kami akan menghubungi Anda dalam waktu 3-5 hari kerja.');
                // In production, you would submit the form to the server here
                // form.submit();
            } else {
                alert('Mohon lengkapi semua field yang wajib diisi!');
            }
        });
    }
});
</script>
</body>
</html>
