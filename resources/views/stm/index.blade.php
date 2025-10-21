@extends('layouts-stm.main')

    @section('content')
        <section class="bg-gradient-to-br from-blue-200 to-blue-100 py-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid lg:grid-cols-2 gap-10 items-center">
            <div>
                <h1 class="text-4xl font-extrabold text-blue-900 mb-6">
                    Layanan Smart Traffic Management
                </h1>
                <p class="text-gray-700 text-lg mb-6">
                    Platform terintegrasi untuk akses informasi lalu lintas dan pelaporan masalah di Kabupaten Bandung. Kami hadir untuk meningkatkan keselamatan dan kenyamanan mobilitas masyarakat.
                </p>
                <div class="flex gap-4">
                    <a href="cctv.php" class="bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-800">Akses CCTV</a>
                    <a href="pengaduan.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">Kirim Pengaduan</a>
                </div>
            </div>
            <div class="flex justify-center">
                <img src="asset/layanan.png" alt="Ilustrasi Layanan" class="w-full max-w-md rounded-lg shadow-xl" />
            </div>
        </div>
    </section>

    <!-- FITUR-FITUR -->
    @include('partials-stm.stm-card-fitur')

    <!-- CTA -->
    <section class="bg-blue-800 py-12">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h2 class="text-3xl font-bold mb-4">Bersama Kita Wujudkan Lalu Lintas Bandung yang Tertib & Aman</h2>
            <p class="mb-6">Laporkan setiap masalah, bantu sesama, dan gunakan fitur kami dengan bijak.</p>
            <a href="pengaduan.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">Laporkan Sekarang</a>
        </div>
    </section>
    @endsection