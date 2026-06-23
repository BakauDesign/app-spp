<?php require_once __DIR__ . '/../header.php'; ?>

<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <h2 class="text-2xl font-bold text-gray-800">Verifikasi & Cek Pembayaran</h2>
    
    <form action="/05TPLP003_AchmadJulian/aplikasi-spp/cek-pembayaran" method="GET" class="flex w-full md:w-auto">
        <input type="text" name="cari_nisn" placeholder="Cari NISN Siswa..." value="<?= htmlspecialchars($_GET['cari_nisn'] ?? '') ?>" class="px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:border-blue-500 w-full md:w-64">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r-lg hover:bg-blue-700 transition">
            <i class="fas fa-search"></i>
        </button>
        
        <?php if(!empty($_GET['cari_nisn'])): ?>
            <a href="/05TPLP003_AchmadJulian/aplikasi-spp/cek-pembayaran" class="ml-2 bg-gray-500 text-white px-3 py-2 rounded-lg hover:bg-gray-600 transition" title="Reset Pencarian">
                <i class="fas fa-times"></i>
            </a>
        <?php endif; ?>
    </form>
</div>

<?php if (isset($errorMessage)): ?>
    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4" role="alert">
        <p><i class="fas fa-info-circle mr-2"></i><?= htmlspecialchars($errorMessage) ?></p>
    </div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="min-w-full leading-normal">
        <thead>
            <tr class="bg-gray-100 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                <th class="px-5 py-3">Tanggal Cek/Verifikasi</th>
                <th class="px-5 py-3">Data Siswa</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Tgl Terakhir Bayar</th>
                <th class="px-5 py-3">Jml. Bulan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($cekList)): ?>
                <?php foreach ($cekList as $c): ?>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-5 py-5 text-sm text-gray-900 font-semibold">
                        <?= $c->getTglSekarang() ? date('d/m/Y', strtotime($c->getTglSekarang())) : '-' ?>
                    </td>
                    <td class="px-5 py-5 text-sm">
                        <p class="text-gray-900 font-bold"><?= htmlspecialchars($c->getNama()) ?></p>
                        <p class="text-gray-500 text-xs">NISN: <?= htmlspecialchars($c->getNisn()) ?> | Telp: <?= htmlspecialchars($c->getNoTelp()) ?></p>
                    </td>
                    <td class="px-5 py-5 text-sm">
                        <?php if ($c->getStatusPembayaran() == 'Sudah Lunas'): ?>
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold"><i class="fas fa-check-circle mr-1"></i> Lunas</span>
                        <?php else: ?>
                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold"><i class="fas fa-times-circle mr-1"></i> Belum Lunas</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-5 text-sm text-gray-900">
                        <?= $c->getTglTerakhirBayar() ? date('d/m/Y', strtotime($c->getTglTerakhirBayar())) : '-' ?>
                    </td>
                    <td class="px-5 py-5 text-sm text-gray-900 text-center font-bold">
                        <?= htmlspecialchars($c->getJumlahBulan()) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                        <i class="fas fa-search text-3xl mb-3 text-gray-300 block"></i>
                        Tidak ada riwayat atau data verifikasi ditemukan.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>