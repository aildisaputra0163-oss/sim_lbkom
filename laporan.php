<?php

include 'config/koneksi.php';

$data = mysqli_query(
    $conn,
    "SELECT *
FROM peminjaman
WHERE status='Disetujui'"
);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Laporan</title>
</head>
<body onload="window.print()">
    <h2 align="center">

        LAPORAN PEMINJAMAN LAB

    </h2>
    <table
        border="1"
        width="100%"
        cellpadding="10">
        <tr>
            <th>No</th>
            <th>Laboratorium</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Status</th>
        </tr>
        <?php
        $no = 1;
        while ($d = mysqli_fetch_array($data)) {
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $d['laboratorium']; ?></td>
                <td><?= $d['tanggal']; ?></td>
                <td>
                    <?= $d['jam_mulai']; ?>
                    -
                    <?= $d['jam_selesai']; ?>
                </td>
                <td><?= $d['status']; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>