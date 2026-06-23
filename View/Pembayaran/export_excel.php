<?php
// Troubleshooting & Debugging: 
// Membersihkan output buffer untuk mencegah spasi/karakter kosong tak terlihat (white space) 
// yang sering membuat file Excel "corrupt" saat dibuka.
if (ob_get_length() > 0) {
    ob_clean();
}

// Set Header untuk memaksa browser mengunduh file ini sebagai Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Transaksi_SPP_" . date('Y-m-d_H-i-s') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>

<table border="1">
    <thead>
        <tr>
            <th colspan="7" style="font-size: 16px; font-weight: bold; text-align: center; padding: 10px;">
                LAPORAN REKAPITULASI PEMBAYARAN SPP
            </th>
        </tr>
        <tr>
            <th colspan="7" style="text-align: center;">
                Dicetak pada: <?= date('d F Y H:i:s') ?>
            </th>
        </tr>
        <tr>
            <th>No</th>
            <th>ID Transaksi</th>
            <th>NISN Siswa</th>
            <th>Tanggal Bayar</th>
            <th>Nominal Tagihan (Rp)</th>
            <th>Uang Diterima (Rp)</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($pembayaranList)): ?>
            <?php 
            $no = 1;
            foreach ($pembayaranList as $p): 
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>'<?= htmlspecialchars($p->getIdPembayaran()) ?></td>
                <td>'<?= htmlspecialchars($p->getNisn()) ?></td>
                <td><?= $p->getTglBayar() ? date('d-m-Y', strtotime($p->getTglBayar())) : 'Belum Lunas' ?></td>
                <td><?= $p->getNominalBayar() ?></td>
                <td><?= $p->getJumlahBayar() ?></td>
                <td><?= htmlspecialchars($p->getStatus()) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" style="text-align: center;">Tidak ada data transaksi.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>