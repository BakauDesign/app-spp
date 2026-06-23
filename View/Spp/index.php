<?php require_once __DIR__ . '/../header.php'; ?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Manajemen Data SPP</h2>
    <a href="/05TPLP003_AchmadJulian/aplikasi-spp/spp/tambah" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
        <i class="fas fa-plus mr-1"></i> Tambah Tarif SPP
    </a>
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
                <th class="px-5 py-3">ID SPP</th>
                <th class="px-5 py-3">Tahun Ajaran</th>
                <th class="px-5 py-3">Nominal (Rp)</th>
                <th class="px-5 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($sppList)): ?>
                <?php foreach ($sppList as $s): ?>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-5 py-5 text-sm text-gray-900 font-semibold"><?= htmlspecialchars($s->getIdSpp()) ?></td>
                    <td class="px-5 py-5 text-sm text-gray-900"><?= htmlspecialchars($s->getTahun()) ?></td>
                    <td class="px-5 py-5 text-sm text-gray-900 font-bold text-green-600">
                        Rp <?= number_format((float)$s->getNominal(), 0, ',', '.') ?>
                    </td>
                    <td class="px-5 py-5 text-sm text-center">
                        <a href="/05TPLP003_AchmadJulian/aplikasi-spp/spp/edit/<?= $s->getIdSpp() ?>" class="text-blue-500 hover:text-blue-800 mr-3">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="/05TPLP003_AchmadJulian/aplikasi-spp/spp/hapus/<?= $s->getIdSpp() ?>" class="text-red-500 hover:text-red-800" onclick="return confirm('Yakin ingin menghapus tarif SPP ini? Pastikan tidak ada siswa yang masih menggunakan tarif ini.');">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="px-5 py-5 text-center text-gray-500">Belum ada data tarif SPP.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>