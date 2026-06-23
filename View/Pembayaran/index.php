<?php require_once __DIR__ . '/../header.php'; ?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Manajemen Transaksi Pembayaran</h2>
    
    <div class="flex gap-2">
        <a href="/05TPLP003_AchmadJulian/aplikasi-spp/pembayaran/export" class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700 transition shadow flex items-center">
            <i class="fas fa-file-excel mr-2"></i> Unduh Laporan
        </a>
        
        <a href="/05TPLP003_AchmadJulian/aplikasi-spp/pembayaran/tambah" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition shadow flex items-center">
            <i class="fas fa-plus mr-1"></i> Transaksi Baru
        </a>
    </div>
</div>

<?php if (isset($errorMessage)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
        <p><?= htmlspecialchars($errorMessage) ?></p>
    </div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="min-w-full leading-normal">
        <thead>
            <tr class="bg-gray-100 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                <th class="px-5 py-3">ID Transaksi</th>
                <th class="px-5 py-3">NISN</th>
                <th class="px-5 py-3">Tanggal Bayar</th>
                <th class="px-5 py-3">Bayar / Nominal</th>
                <th class="px-5 py-3 text-center">Status</th>
                <th class="px-5 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($pembayaranList)): ?>
                <?php foreach ($pembayaranList as $p): ?>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-5 py-5 text-sm text-gray-900 font-semibold"><?= htmlspecialchars($p->getIdPembayaran()) ?></td>
                    <td class="px-5 py-5 text-sm text-gray-900"><?= htmlspecialchars($p->getNisn()) ?></td>
                    <td class="px-5 py-5 text-sm text-gray-900"><?= htmlspecialchars($p->getTglBayar() ?? 'Belum ada') ?></td>
                    <td class="px-5 py-5 text-sm">
                        <p class="text-green-600 font-bold">Rp <?= number_format((float)$p->getJumlahBayar(), 0, ',', '.') ?></p>
                        <p class="text-gray-500 text-xs">Tagihan: Rp <?= number_format((float)$p->getNominalBayar(), 0, ',', '.') ?></p>
                    </td>
                    <td class="px-5 py-5 text-sm text-center">
                        <?php if ($p->getStatus() == 'Sudah Lunas'): ?>
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Lunas</span>
                        <?php else: ?>
                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Belum Lunas</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-5 text-sm text-center">
                        <a href="/05TPLP003_AchmadJulian/aplikasi-spp/pembayaran/edit/<?= $p->getIdPembayaran() ?>" class="text-blue-500 hover:text-blue-800 mr-3">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="/05TPLP003_AchmadJulian/aplikasi-spp/pembayaran/hapus/<?= $p->getIdPembayaran() ?>" class="text-red-500 hover:text-red-800" onclick="return confirm('Hapus data transaksi ini? Data yang terhapus tidak bisa dikembalikan.');">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="px-5 py-5 text-center text-gray-500">Belum ada riwayat transaksi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>