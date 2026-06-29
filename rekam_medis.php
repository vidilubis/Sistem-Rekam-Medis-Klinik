<?php 
include 'koneksi.php'; 

// Proses Tambah Rekam Medis
if (isset($_POST['tambah_rm'])) {
    $id_pasien = $_POST['id_pasien'];
    $id_dokter = $_POST['id_dokter'];
    $tgl = $_POST['tanggal_periksa'];
    $keluhan = $_POST['keluhan'];
    $diagnosa = $_POST['diagnosa'];
    
    mysqli_query($conn, "INSERT INTO rekam_medis (id_pasien, id_dokter, tanggal_periksa, keluhan, diagnosa) 
                        VALUES ('$id_pasien', '$id_dokter', '$tgl', '$keluhan', '$diagnosa')");
    header("Location: rekam_medis.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekam Medis - Klinik Polinela</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-[#E0F2F1] border-b border-[#4DB6AC] p-4 shadow-sm">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-[#00796B] font-bold text-xl">Klinik Polinela</h1>
            <div class="space-x-6">
                <a href="index.php" class="text-gray-600 hover:text-[#00796B]">Dashboard</a>
                <a href="pasien.php" class="text-gray-600 hover:text-[#00796B]">Data Pasien</a>
                <a href="rekam_medis.php" class="text-[#00796B] font-semibold border-b-2 border-[#00796B]">Rekam Medis</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-10 p-4">
        <!-- Form Input -->
        <div class="bg-white p-8 rounded-lg shadow-md mb-10 border border-gray-100">
            <h3 class="text-lg font-bold text-teal-700 mb-6">Input Pemeriksaan Baru</h3>
            <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Pilih Pasien</label>
                    <select name="id_pasien" required class="w-full p-2 border border-gray-300 rounded">
                        <?php 
                        $p = mysqli_query($conn, "SELECT * FROM pasien");
                        while($dp = mysqli_fetch_assoc($p)) echo "<option value='".$dp['id_pasien']."'>".$dp['nim_nip']." - ".$dp['nama_pasien']."</option>";
                        ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Pilih Dokter</label>
                    <select name="id_dokter" required class="w-full p-2 border border-gray-300 rounded">
                        <?php 
                        $d = mysqli_query($conn, "SELECT * FROM dokter");
                        while($dd = mysqli_fetch_assoc($d)) echo "<option value='".$dd['id_dokter']."'>".$dd['nama_dokter']." (".$dd['spesialis'].")</option>";
                        ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Tanggal Periksa</label>
                    <input type="date" name="tanggal_periksa" required class="w-full p-2 border border-gray-300 rounded">
                </div>
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Keluhan</label>
                        <textarea name="keluhan" required class="w-full p-2 border border-gray-300 rounded" rows="3"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Diagnosa</label>
                        <textarea name="diagnosa" required class="w-full p-2 border border-gray-300 rounded" rows="3"></textarea>
                    </div>
                </div>
                <button type="submit" name="tambah_rm" class="md:col-span-2 bg-[#4DB6AC] text-white py-3 rounded hover:bg-[#00796B] font-bold">Simpan Rekam Medis</button>
            </form>
        </div>

        <!-- Tabel Rekam Medis (JOIN QUERY) -->
        <div class="bg-white p-6 rounded-lg shadow-md border border-gray-100 overflow-x-auto">
            <h3 class="text-lg font-bold text-gray-700 mb-4">Riwayat Pemeriksaan (JOIN Data)</h3>
            <table class="w-full text-left border-collapse min-w-max">
                <thead>
                    <tr class="bg-blue-50">
                        <th class="p-3 border-b text-sm font-semibold">Tgl Periksa</th>
                        <th class="p-3 border-b text-sm font-semibold">Nama Pasien</th>
                        <th class="p-3 border-b text-sm font-semibold">Dokter Pemeriksa</th>
                        <th class="p-3 border-b text-sm font-semibold">Keluhan</th>
                        <th class="p-3 border-b text-sm font-semibold">Diagnosa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Query JOIN 3 Tabel
                    $sql = "SELECT rm.*, p.nama_pasien, d.nama_dokter 
                            FROM rekam_medis rm
                            JOIN pasien p ON rm.id_pasien = p.id_pasien
                            JOIN dokter d ON rm.id_dokter = d.id_dokter
                            ORDER BY rm.tanggal_periksa DESC";
                    $query = mysqli_query($conn, $sql);
                    
                    while($row = mysqli_fetch_assoc($query)) :
                    ?>
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 border-b text-sm"><?= $row['tanggal_periksa']; ?></td>
                        <td class="p-3 border-b text-sm font-bold text-blue-600"><?= $row['nama_pasien']; ?></td>
                        <td class="p-3 border-b text-sm"><?= $row['nama_dokter']; ?></td>
                        <td class="p-3 border-b text-sm italic">"<?= $row['keluhan']; ?>"</td>
                        <td class="p-3 border-b text-sm text-teal-600"><?= $row['diagnosa']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>