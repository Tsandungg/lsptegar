
<?php
session_start(); // Memulai session untuk menyimpan data sementara

// Membuat tempat penyimpanan data siswa jika belum tersedia
if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [];
}

// Memeriksa apakah tombol tambah data ditekan
if (isset($_POST['tambah'])) {

    // Mengambil nama siswa dari form
    $nama = htmlspecialchars($_POST['nama']);

    // Mengambil nilai Matematika
    $matematika = (int) $_POST['matematika'];

    // Mengambil nilai Bahasa
    $bahasa = (int) $_POST['bahasa'];

    // Mengambil nilai IPA
    $ipa = (int) $_POST['ipa'];

    // Menghitung jumlah seluruh nilai
    $total = $matematika + $bahasa + $ipa;

    // Menghitung nilai rata-rata
    $rata = $total / 3;

    // Menentukan status kelulusan siswa
    $keterangan = ($rata >= 70) ? "Lulus" : "Tidak Lulus";

    // Memasukkan data siswa ke dalam session
    $_SESSION['siswa'][] = [
        'nama' => $nama,
        'matematika' => $matematika,
        'bahasa' => $bahasa,
        'ipa' => $ipa,
        'total' => $total,
        'rata' => $rata,
        'keterangan' => $keterangan
    ];

    // Mengarahkan kembali ke halaman utama
    header("Location: index.php");
    exit;
}

// Mengambil seluruh data siswa
$dataSiswa = $_SESSION['siswa'];

// Menyiapkan variabel nilai tertinggi dan terendah
$nilaiTertinggi = null;
$nilaiTerendah = null;

// Menghitung nilai tertinggi dan terendah
foreach ($dataSiswa as $siswa) {
    $semuaNilai = [
        $siswa['matematika'],
        $siswa['bahasa'],
        $siswa['ipa']
    ];

    // Mencari nilai tertinggi
    $tertinggi = max($semuaNilai);

    // Mencari nilai terendah
    $terendah = min($semuaNilai);

    // Memperbarui nilai tertinggi keseluruhan
    $nilaiTertinggi = ($nilaiTertinggi === null)
        ? $tertinggi : max($nilaiTertinggi, $tertinggi);

    // Memperbarui nilai terendah keseluruhan
    $nilaiTerendah = ($nilaiTerendah === null)
        ? $terendah : min($nilaiTerendah, $terendah);
}

// Memeriksa apakah pengguna membuka halaman detail
$detail = null;

if (isset($_GET['detail'])) {
    $id = (int) $_GET['detail'];

    // Mengambil data siswa berdasarkan nomor urut
    if (isset($dataSiswa[$id])) {
        $detail = $dataSiswa[$id];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Mengatur karakter halaman -->
    <meta charset="UTF-8">

    <!-- Mengatur tampilan agar responsif -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Memberikan judul website -->
    <title>Pengelolaan Nilai Siswa</title>

    <!-- Menghubungkan file CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>


<!-- Bagian identitas sekolah -->
<div class="identitas-sekolah">

    <!-- Logo sekolah -->
    <img src="logo.png" alt="Logo Sekolah" class="logo-sekolah">

    <!-- Nama aplikasi -->
    <h2>APLIKASI PENGELOLAAN NILAI UJIAN</h2>

    <!-- Nama sekolah -->
    <h3>SMK NEGERI TENGARAN</h3>

    <!-- Alamat sekolah -->
    <p>JL. DARUN NAIM, KARANGDUREN TENGARAN KAB. SEMARANG, Karangduren, Kec. Tengaran, Kab. Semarang, Jawa Tengah.

</p>

    <!-- Garis pembatas -->
    <hr>

</div>


<!-- Membuat kontainer utama -->
<div class="container">

    <?php if ($detail !== null): ?>

        <!-- Menampilkan halaman detail siswa -->
        <h3>Detail Nilai Siswa</h3>

        <table>
            <tr>
                <th>Nama</th>
                <th>Matematika</th>
                <th>Bahasa</th>
                <th>IPA</th>
                <th>Total</th>
                <th>Rata-rata</th>
                <th>Keterangan</th>
            </tr>

            <tr>
                <td><?= $detail['nama'] ?></td>
                <td><?= $detail['matematika'] ?></td>
                <td><?= $detail['bahasa'] ?></td>
                <td><?= $detail['ipa'] ?></td>
                <td><?= $detail['total'] ?></td>
                <td><?= number_format($detail['rata'], 2) ?></td>
                <td><?= $detail['keterangan'] ?></td>
            </tr>
        </table>

        <!-- Tombol kembali ke halaman utama -->
        <a href="index.php" class="btn">Kembali</a>

    <?php else: ?>

        <!-- Membuat form input nilai siswa -->
        <h3>Input Data Siswa</h3>

        <form method="POST" action="">

            <!-- Input nama siswa -->
            <label>Nama Siswa</label>
            <input type="text" name="nama" required>

            <!-- Input nilai Matematika -->
            <label>Nilai Matematika</label>
            <input type="number" name="matematika" min="0" max="100" required>

            <!-- Input nilai Bahasa -->
            <label>Nilai Bahasa</label>
            <input type="number" name="bahasa" min="0" max="100" required>

            <!-- Input nilai IPA -->
            <label>Nilai IPA</label>
            <input type="number" name="ipa" min="0" max="100" required>

            <!-- Tombol untuk menyimpan data -->
            <button type="submit" name="tambah">Tambah Data</button>
        </form>

        <!-- Menampilkan daftar nilai siswa -->
        <h3>Daftar Nilai Siswa</h3>

        <div class="table-wrapper">
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Matematika</th>
                <th>Bahasa</th>
                <th>IPA</th>
                <th>Total</th>
                <th>Rata-rata</th>
                <th>Keterangan</th>
                <th>Detail</th>
            </tr>

            <?php foreach ($dataSiswa as $i => $siswa): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= $siswa['nama'] ?></td>
                <td><?= $siswa['matematika'] ?></td>
                <td><?= $siswa['bahasa'] ?></td>
                <td><?= $siswa['ipa'] ?></td>
                <td><?= $siswa['total'] ?></td>
                <td><?= number_format($siswa['rata'], 2) ?></td>
                <td class="<?= $siswa['keterangan'] == 'Lulus' ? 'lulus' : 'tidak-lulus' ?>">
                    <?= $siswa['keterangan'] ?>
                </td>
                <td>
                    <a href="index.php?detail=<?= $i ?>">Detail</a>
                </td>
            </tr>
            <?php endforeach; ?>

            <!-- Menampilkan pesan jika data masih kosong -->
            <?php if (empty($dataSiswa)): ?>
            <tr>
                <td colspan="9">Belum ada data siswa.</td>
            </tr>
            <?php endif; ?>
        </table>
        </div>

        <!-- Menampilkan statistik nilai -->
        <h3>Statistik Nilai</h3>

        <div class="statistik">
            <p>Nilai Tertinggi:
                <strong><?= $nilaiTertinggi ?? '-' ?></strong>
            </p>

            <p>Nilai Terendah:
                <strong><?= $nilaiTerendah ?? '-' ?></strong>
            </p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
