<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Klinik Polinela</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome CDN untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC]">

    <!-- NAVBAR -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-teal-100 shadow-sm">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="bg-teal-500 p-2 rounded-lg text-white">
                    <i class="fas fa-hospital-user text-xl"></i>
                </div>
                <h1 class="text-teal-800 font-bold text-xl tracking-tight">Klinik <span class="text-teal-500">Polinela</span></h1>
            </div>
            <div class="hidden md:flex space-x-8 items-center">
                <a href="index.php" class="text-teal-600 font-semibold flex items-center space-x-2 border-b-2 border-teal-500 pb-1">
                    <i class="fas fa-columns"></i> <span>Dashboard</span>
                </a>
                <a href="pasien.php" class="text-gray-500 hover:text-teal-600 font-medium transition flex items-center space-x-2">
                    <i class="fas fa-user-injured"></i> <span>Data Pasien</span>
                </a>
                <a href="rekam_medis.php" class="text-gray-500 hover:text-teal-600 font-medium transition flex items-center space-x-2">
                    <i class="fas fa-notes-medical"></i> <span>Rekam Medis</span>
                </a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-6 py-10">
        <!-- HEADER GREETING -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-800 flex items-center">
                    Selamat Datang <i class="fas fa-chart-line ml-3 text-teal-400 text-2xl"></i>
                </h2>
                <p class="text-gray-500 mt-1">Sistem Manajemen Rekam Medis Digital Klinik Politeknik Negeri Lampung.</p>
            </div>
            <div class="mt-4 md:mt-0 text-sm font-medium text-teal-700 bg-teal-50 px-4 py-2 rounded-full border border-teal-100">
                <i class="far fa-calendar-alt mr-2"></i> <?php echo date('d F Y'); ?>
            </div>
        </div>

        <!-- STATISTIC CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
            <!-- Card Pasien -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-bold text-blue-400 uppercase tracking-wider">Total Pasien</p>
                        <?php 
                        $qPasien = mysqli_query($conn, "SELECT count(*) as total FROM pasien");
                        $dPasien = mysqli_fetch_assoc($qPasien);
                        ?>
                        <h3 class="text-5xl font-black text-gray-800 mt-2"><?= $dPasien['total']; ?></h3>
                        <p class="text-gray-400 text-xs mt-2 italic">Mahasiswa & Dosen terdaftar</p>
                    </div>
                    <div class="bg-blue-50 p-5 rounded-2xl text-blue-500 group-hover:bg-blue-500 group-hover:text-white transition-colors duration-300">
                        <i class="fas fa-users text-4xl"></i>
                    </div>
                </div>
            </div>

            <!-- Card Rekam Medis -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-bold text-teal-400 uppercase tracking-wider">Kunjungan Medis</p>
                        <?php 
                        $qRM = mysqli_query($conn, "SELECT count(*) as total FROM rekam_medis");
                        $dRM = mysqli_fetch_assoc($qRM);
                        ?>
                        <h3 class="text-5xl font-black text-gray-800 mt-2"><?= $dRM['total']; ?></h3>
                        <p class="text-gray-400 text-xs mt-2 italic">Total riwayat pemeriksaan</p>
                    </div>
                    <div class="bg-teal-50 p-5 rounded-2xl text-teal-500 group-hover:bg-teal-500 group-hover:text-white transition-colors duration-300">
                        <i class="fas fa-file-medical text-4xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- KOLOM KIRI: VISI & INFO -->
            <div class="space-y-6">
                <div class="bg-emerald-50 border border-emerald-100 p-8 rounded-2xl relative overflow-hidden">
                    <!-- Ornamen Dekoratif -->
                    <i class="fas fa-quote-right absolute top-4 right-6 text-emerald-100 text-6xl"></i>
                    
                    <h4 class="text-emerald-800 font-bold text-lg mb-3 flex items-center">
                        <i class="fas fa-eye mr-2"></i> Visi Klinik Polinela
                    </h4>
                    <p class="text-emerald-700 leading-relaxed italic text-lg relative z-10">
                        "Mewujudkan Civitas Akademika Politeknik Negeri Lampung yang Sehat, Produktif, dan Unggul melalui pelayanan kesehatan primer yang berkualitas."
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h4 class="text-gray-700 font-bold mb-4 flex items-center">
                        <i class="fas fa-clock mr-2 text-teal-500"></i> Jam Operasional
                    </h4>
                    <ul class="space-y-3">
                        <li class="flex justify-between text-sm border-b border-gray-50 pb-2">
                            <span class="text-gray-500">Senin - Kamis</span>
                            <span class="font-semibold text-gray-700">08.00 - 16.00 WIB</span>
                        </li>
                        <li class="flex justify-between text-sm border-b border-gray-50 pb-2">
                            <span class="text-gray-500">Jumat</span>
                            <span class="font-semibold text-gray-700">08.00 - 11.30 WIB</span>
                        </li>
                        <li class="flex justify-between text-sm text-red-400">
                            <span>Sabtu - Minggu</span>
                            <span class="font-bold">Tutup</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- KOLOM KANAN: AKTIVITAS TERAKHIR -->
            <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h4 class="text-gray-700 font-bold text-lg flex items-center">
                        <i class="fas fa-history mr-2 text-blue-500"></i> Aktivitas Terakhir
                    </h4>
                    <a href="rekam_medis.php" class="text-xs text-blue-500 hover:underline font-bold uppercase">Lihat Semua</a>
                </div>

                <div class="space-y-4">
                    <?php 
                    // Query untuk mengambil 3 rekam medis terbaru dengan JOIN
                    $qRecent = mysqli_query($conn, "SELECT rm.*, p.nama_pasien 
                                                   FROM rekam_medis rm 
                                                   JOIN pasien p ON rm.id_pasien = p.id_pasien 
                                                   ORDER BY rm.id_rm DESC LIMIT 3");
                    
                    if(mysqli_num_rows($qRecent) > 0) {
                        while($row = mysqli_fetch_assoc($qRecent)) :
                    ?>
                    <div class="flex items-start space-x-4 p-4 rounded-xl border border-gray-50 hover:bg-gray-50 transition">
                        <div class="bg-blue-100 text-blue-600 p-3 rounded-full mt-1">
                            <i class="fas fa-user-md text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between">
                                <h5 class="text-sm font-bold text-gray-800"><?= $row['nama_pasien']; ?></h5>
                                <span class="text-[10px] text-gray-400 font-medium uppercase tracking-tighter"><?= date('d M Y', strtotime($row['tanggal_periksa'])); ?></span>
                            </div>
                            <p class="text-xs text-teal-600 font-medium mt-1">Diagnosa: <?= $row['diagnosa']; ?></p>
                        </div>
                    </div>
                    <?php 
                        endwhile; 
                    } else {
                        echo "<p class='text-center text-gray-400 py-10 text-sm italic'>Belum ada aktivitas.</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </main>

    <footer class="mt-20 py-10 border-t border-gray-100 text-center">
        <p class="text-gray-400 text-sm">© <?php echo date('Y'); ?> Klinik Politeknik Negeri Lampung. Dikembangkan untuk Tugas Final Project SQL II.</p>
    </footer>

</body>
</html>