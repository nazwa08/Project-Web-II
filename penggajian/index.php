
<?php
require "koneksi.php";

$data = $conn->query(
    "SELECT * FROM karyawan ORDER BY id DESC"
);

$riwayat = $conn->query(
    "SELECT p.*, k.nama
     FROM penggajian p
     JOIN karyawan k ON p.karyawan_id = k.id
     ORDER BY p.id DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sistem Penggajian Karyawan</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: linear-gradient(135deg, #fff0f6, #f3e8ff);
    color: #4b365f;
    margin: 0;
}

/* HEADER */
header {
    background: linear-gradient(120deg, #a855f7, #ec4899);
    color: white;
    padding: 35px 20px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(168,85,247,0.25);
}

header h1 {
    margin: 0 0 8px;
    font-size: 30px;
}

header p {
    margin: 0;
    color: #ffe4f1;
}

/* CONTAINER */
.container {
    max-width: 1150px;
    margin: 35px auto;
    padding: 0 18px;
}

/* CARD */
.card {
    background: white;
    padding: 26px;
    border-radius: 18px;
    margin-bottom: 28px;
    box-shadow: 0 6px 22px rgba(126, 87, 194, 0.12);
    border: 1px solid #f3e8ff;
    border-top: 5px solid #c084fc;
}

/* JUDUL */
h2 {
    color: #9333ea;
    margin-top: 0;
    margin-bottom: 22px;
    padding-bottom: 12px;
    border-bottom: 2px solid #f3e8ff;
    font-size: 22px;
}

/* INPUT */
input, select {
    padding: 12px 14px;
    margin: 7px 4px;
    border: 1px solid #e9d5ff;
    border-radius: 9px;
    background: #fdfaff;
    color: #5b3b76;
    outline: none;
    transition: 0.3s;
}

input:focus, select:focus {
    border-color: #c084fc;
    box-shadow: 0 0 0 3px rgba(192,132,252,0.15);
    background: white;
}

label {
    color: #9333ea;
    font-weight: 600;
    margin-left: 6px;
}

/* BUTTON */
button, .btn {
    background: linear-gradient(120deg, #a855f7, #d946ef);
    color: white;
    padding: 11px 18px;
    border: none;
    border-radius: 9px;
    cursor: pointer;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    transition: 0.3s;
}

button:hover, .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(168,85,247,0.2);
}

.danger {
    background: #fb7185;
}

.danger:hover {
    background: #e11d48;
}

.success {
    background: linear-gradient(120deg, #34d399, #10b981);
}

.success:hover {
    background: #059669;
}

/* TABEL */
.table-wrap {
    overflow-x: auto;
    border-radius: 12px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th, td {
    padding: 14px 13px;
    text-align: left;
    border-bottom: 1px solid #f3e8ff;
}

th {
    background: linear-gradient(120deg, #a855f7, #c084fc);
    color: white;
    font-weight: 600;
}

td {
    color: #5b456d;
}

tbody tr:nth-child(even) {
    background: #faf5ff;
}

tbody tr:hover {
    background: #fce7f3;
}

/* NOMINAL */
.nominal-link {
    background: #f3e8ff;
    color: #9333ea;
    border: 1px solid #e9d5ff;
    border-radius: 8px;
    padding: 8px 11px;
    font-weight: bold;
    cursor: pointer;
    font-size: 13px;
}

.nominal-link:hover {
    background: #e9d5ff;
    color: #7e22ce;
}

/* FORM */
form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}

form input, form select {
    flex: 1;
    min-width: 150px;
}

/* RESPONSIVE */
@media (max-width: 600px) {
    header h1 {
        font-size: 23px;
    }

    .card {
        padding: 18px;
    }

    form {
        display: flex;
        flex-direction: column;
        align-items: stretch;
    }

    form input, form select, form button {
        width: 100%;
        margin: 5px 0;
    }
}
</style>
</head>

<body>

<header>
    <h1>🌸 Sistem Informasi Penggajian Karyawan</h1>
    <p>Dashboard Pengelolaan Data dan Penggajian Karyawan</p>
</header>

<div class="container">

<!-- TAMBAH KARYAWAN -->
<div class="card">
<h2>👩‍💼 Tambah Karyawan</h2>

<form action="tambah_karyawan.php" method="POST">

    <input type="text" name="nama"
           placeholder="Nama Karyawan" required>

    <input type="text" name="jabatan"
           placeholder="Jabatan" required>

    
<!-- Ketik gaji sendiri -->
<input type="number"
       id="gaji_pokok"
       name="gaji_pokok"
       placeholder="Masukkan Gaji Sendiri (Rp)"
       min="1"
       required>

<!-- Pilihan gaji tetap ada -->
<select onchange="document.getElementById('gaji_pokok').value=this.value">
    <option value="">-- Atau Pilih Gaji --</option>
    <option value="3500000">Rp 3.500.000</option>
    <option value="4000000">Rp 4.000.000</option>
    <option value="5000000">Rp 5.000.000</option>
    <option value="7000000">Rp 7.000.000</option>
</select>


    <select name="tunjangan" required>
        <option value="">-- Pilih Tunjangan --</option>
        <option value="0">Rp 0</option>
        <option value="300000">Rp 300.000</option>
        <option value="500000">Rp 500.000</option>
        <option value="1000000">Rp 1.000.000</option>
        <option value="1500000">Rp 1.500.000</option>
    </select>

    <button type="submit">💾 Simpan Karyawan</button>

</form>
</div>

<!-- DATA KARYAWAN -->
<div class="card">
<h2>📋 Data Karyawan</h2>

<div class="table-wrap">
<table>
<thead>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Jabatan</th>
    <th>Gaji Pokok</th>
    <th>Tunjangan</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php $no = 1; ?>

<?php while ($row = $data->fetch_assoc()): ?>

<?php
    $gajiPokokFmt = rupiah($row['gaji_pokok']);
    $tunjanganFmt = rupiah($row['tunjangan']);
    $totalAwalFmt = rupiah(
        (float)$row['gaji_pokok'] +
        (float)$row['tunjangan']
    );
    $namaJs = json_encode($row['nama']);
?>

<tr>
    <td><?= $no++ ?></td>
    <td><?= e($row['nama']) ?></td>
    <td><?= e($row['jabatan']) ?></td>

    <td>
        <button type="button" class="nominal-link"
        onclick='alert("Karyawan: " + <?= $namaJs ?> + "\nGaji Pokok: <?= $gajiPokokFmt ?>\nTunjangan: <?= $tunjanganFmt ?>\nTotal: <?= $totalAwalFmt ?>")'>
            <?= $gajiPokokFmt ?>
        </button>
    </td>

    <td>
        <button type="button" class="nominal-link"
        onclick='alert("Karyawan: " + <?= $namaJs ?> + "\nGaji Pokok: <?= $gajiPokokFmt ?>\nTunjangan: <?= $tunjanganFmt ?>\nTotal: <?= $totalAwalFmt ?>")'>
            <?= $tunjanganFmt ?>
        </button>
    </td>

    <td>
        <form action="hapus_karyawan.php"
              method="POST"
              onsubmit="return confirm('Yakin ingin menghapus karyawan?')">

            <input type="hidden" name="id"
                   value="<?= (int)$row['id'] ?>">

            <button type="submit" class="danger">
                🗑 Hapus
            </button>
        </form>
    </td>
</tr>

<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

<!-- PROSES PENGGAJIAN -->
<div class="card">
<h2>💰 Proses Penggajian</h2>

<form action="proses_gaji.php" method="POST">

    <label>Pilih Karyawan</label>

    <select name="karyawan_id" required>
        <option value="">-- Pilih Karyawan --</option>

        <?php
        $list = $conn->query(
            "SELECT id, nama FROM karyawan ORDER BY nama"
        );

        while ($k = $list->fetch_assoc()):
        ?>

        <option value="<?= (int)$k['id'] ?>">
            <?= e($k['nama']) ?>
        </option>

        <?php endwhile; ?>
    </select>

    <label>Tanggal</label>

    <input type="date" name="tanggal"
           value="<?= date('Y-m-d') ?>" required>

    <label>Potongan (Rp)</label>

    <input type="number" name="potongan"
           value="0" min="0" step="0.01" required>

    <button type="submit" class="success">
        💵 Hitung dan Simpan Gaji
    </button>

</form>
</div>

<!-- RIWAYAT PENGGAJIAN -->
<div class="card">
<h2>📊 Riwayat Penggajian</h2>

<div class="table-wrap">
<table>

<thead>
<tr>
    <th>Tanggal</th>
    <th>Karyawan</th>
    <th>Gaji Pokok</th>
    <th>Tunjangan</th>
    <th>Potongan</th>
    <th>Gaji Bersih</th>
    <th>Slip Gaji</th>
</tr>
</thead>

<tbody>

<?php while ($g = $riwayat->fetch_assoc()): ?>

<?php
    $gPokok = rupiah($g['gaji_pokok']);
    $gTunj = rupiah($g['tunjangan']);
    $gPot = rupiah($g['potongan']);
    $gBersih = rupiah($g['gaji_bersih']);
    $gNamaJs = json_encode($g['nama']);
    $gTglJs = json_encode($g['tanggal']);
?>

<tr>
    <td><?= e($g['tanggal']) ?></td>
    <td><?= e($g['nama']) ?></td>

    <td>
        <button type="button" class="nominal-link"
        onclick='alert("Tanggal: " + <?= $gTglJs ?> + "\nKaryawan: " + <?= $gNamaJs ?> + "\nGaji Pokok: <?= $gPokok ?>\nTunjangan: <?= $gTunj ?>\nPotongan: <?= $gPot ?>\nGaji Bersih: <?= $gBersih ?>")'>
            <?= $gPokok ?>
        </button>
    </td>

    <td>
        <button type="button" class="nominal-link"
        onclick='alert("Tanggal: " + <?= $gTglJs ?> + "\nKaryawan: " + <?= $gNamaJs ?> + "\nGaji Pokok: <?= $gPokok ?>\nTunjangan: <?= $gTunj ?>\nPotongan: <?= $gPot ?>\nGaji Bersih: <?= $gBersih ?>")'>
            <?= $gTunj ?>
        </button>
    </td>

    <td>
        <button type="button" class="nominal-link"
        onclick='alert("Tanggal: " + <?= $gTglJs ?> + "\nKaryawan: " + <?= $gNamaJs ?> + "\nGaji Pokok: <?= $gPokok ?>\nTunjangan: <?= $gTunj ?>\nPotongan: <?= $gPot ?>\nGaji Bersih: <?= $gBersih ?>")'>
            <?= $gPot ?>
        </button>
    </td>

    <td>
        <button type="button" class="nominal-link"
        onclick='alert("Tanggal: " + <?= $gTglJs ?> + "\nKaryawan: " + <?= $gNamaJs ?> + "\nGaji Pokok: <?= $gPokok ?>\nTunjangan: <?= $gTunj ?>\nPotongan: <?= $gPot ?>\nGaji Bersih: <?= $gBersih ?>")'>
            <strong><?= $gBersih ?></strong>
        </button>
    </td>

    <td>
        <a href="slip_gaji.php?id=<?= (int)$g['id'] ?>"
           class="btn">
            🧾 Lihat Slip
        </a>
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
