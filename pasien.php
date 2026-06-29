<?php 
include 'koneksi.php'; 

// Proses Tambah Pasien
if (isset($_POST['tambah'])) {
    $nim = $_POST['nim_nip'];
    $nama = $_POST['nama_pasien'];
    $jk = $_POST['jenis_kelamin'];
    $tgl = $_POST['tanggal_lahir'];
    mysqli_query($conn, "INSERT INTO pasien (nim_nip, nama_pasien, jenis_kelamin, tanggal_lahir) VALUES ('$nim', '$nama', '$jk', '$tgl')");
    header("Location: pasien.php");
}

// Proses Hapus Pasien
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pasien WHERE id_pasien = '$id'");
    header("Location: pasien.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pasien - Klinik Polinela</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-[#E0F2F1] border-b border-[#4DB6AC] p-4 shadow-sm">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-[#00796B] font-bold text-xl">Klinik Polinela</h1>
            <div class="space-x-6">
                <a href="index.php" class="text-gray-600 hover:text-[#00796B]">Dashboard</a>
                <a href="pasien.php" class="text-[#00796B] font-semibold border-b-2 border-[#00796B]">Data Pasien</a>
                <a href="rekam_medis.php" class="text-gray-600 hover:text-[#00796B]">Rekam Medis</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-10 p-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Tambah -->
            <div class="bg-white p-6 rounded-lg shadow-md border border-gray-100">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Tambah Pasien Baru</h3>
                <form action="" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600">NIM / NIP</label>
                        <input type="text" name="nim_nip" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-teal-200 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Nama Lengkap</label>
                        <input type="text" name="nama_pasien" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-teal-200 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-teal-200 outline-none">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-teal-200 outline-none">
                    </div>
                    <button type="submit" name="tambah" class="w-full bg-[#4DB6AC] text-white py-2 rounded hover:bg-[#00796B] transition">Simpan Data</button>
                </form>
            </div>

            <!-- Tabel Data -->
            <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md border border-gray-100">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Daftar Pasien</h3>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3 border-b text-sm font-semibold">NIM/NIP</th>
                            <th class="p-3 border-b text-sm font-semibold">Nama</th>
                            <th class="p-3 border-b text-sm font-semibold">Jenis Kelamin</th>
                            <th class="p-3 border-b text-sm font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $query = mysqli_query($conn, "SELECT * FROM pasien ORDER BY id_pasien DESC");
                        while($row = mysqli_fetch_assoc($query)) :
                        ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 border-b text-sm"><?= $row['nim_nip']; ?></td>
                            <td class="p-3 border-b text-sm"><?= $row['nama_pasien']; ?></td>
                            <td class="p-3 border-b text-sm"><?= $row['jenis_kelamin']; ?></td>
                            <td class="p-3 border-b text-sm text-red-500">
                                <a href="?hapus=<?= $row['id_pasien']; ?>" onclick="return confirm('Hapus data ini?')" class="hover:underline text-red-400">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>