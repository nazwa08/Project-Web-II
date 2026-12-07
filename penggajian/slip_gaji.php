<?php
require "koneksi.php";

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    exit("ID penggajian tidak valid.");
}

$stmt = $conn->prepare(
    "SELECT p.id, p.tanggal, p.gaji_pokok, p.tunjangan, p.potongan, p.gaji_bersih,
            k.nama, k.jabatan
     FROM penggajian p
     JOIN karyawan k ON p.karyawan_id = k.id
     WHERE p.id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    exit("Data slip gaji tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - <?= e($data['nama']) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            margin: 0;
            padding: 30px;
        }
        .slip {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #ddd;
        }
        h2 {
            margin-top: 0;
            color: #174ea6;
            border-bottom: 2px solid #174ea6;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 18px 0;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        .total td {
            font-weight: bold;
            font-size: 16px;
            color: #218838;
            border-top: 2px solid #333;
        }
        .btn {
            background: #174ea6;
            color: white;
            padding: 10px 14px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            display: inline-block;
            margin-right: 8px;
        }
        .secondary {
            background: #666;
        }
        @media print {
            .aksi { display: none; }
            body { background: white; padding: 0; }
            .slip { box-shadow: none; }
        }
    </style>
</head>
<body>
<div class="slip">
    <h2>SLIP GAJI KARYAWAN</h2>
    <p><strong>No. Slip:</strong> #<?= (int)$data['id'] ?></p>
    <p><strong>Tanggal:</strong> <?= e($data['tanggal']) ?></p>
    <p><strong>Nama Karyawan:</strong> <?= e($data['nama']) ?></p>
    <p><strong>Jabatan:</strong> <?= e($data['jabatan']) ?></p>

    <table>
        <tr>
            <th>Keterangan</th>
            <th>Jumlah</th>
        </tr>
        <tr>
            <td>Gaji Pokok</td>
            <td><?= rupiah($data['gaji_pokok']) ?></td>
        </tr>
        <tr>
            <td>Tunjangan</td>
            <td><?= rupiah($data['tunjangan']) ?></td>
        </tr>
        <tr>
            <td>Potongan</td>
            <td>-<?= rupiah($data['potongan']) ?></td>
        </tr>
        <tr class="total">
            <td>Gaji Bersih</td>
            <td><?= rupiah($data['gaji_bersih']) ?></td>
        </tr>
    </table>

    <div class="aksi">
        <button class="btn" onclick="window.print()">Cetak Slip Gaji</button>
        <a href="index.php" class="btn secondary">Kembali</a>
    </div>
</div>
</body>
</html>