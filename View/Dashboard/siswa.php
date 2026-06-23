<?php require_once __DIR__ . '/../header.php'; ?>

<div class="bg-emerald-600 rounded-xl shadow-lg p-6 mb-8 text-white flex justify-between items-center relative overflow-hidden">
    <div class="z-10">
        <h2 class="text-3xl font-bold mb-2">Selamat Datang, <?= htmlspecialchars($_SESSION['user']['nama_petugas'] ?? 'Siswa') ?>!</h2>
        <p class="text-emerald-100 mb-4 text-lg">NISN: <?= htmlspecialchars($_SESSION['user']['username'] ?? '') ?></p>
    </div>
    
    <div class="hidden md:block z-10 opacity-90 relative">
        <div class="w-48 h-48 bg-emerald-500 rounded-full flex items-center justify-center shadow-inner border-4 border-emerald-400">
            <i class="fas fa-user-graduate text-6xl text-emerald-200"></i>
        </div>
    </div>
    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white opacity-10"></div>
</div>

<h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Riwayat Pembayaran Terakhir Anda</h3>
<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="min-w-full leading-normal">
        <thead>
            <tr class="bg-gray-100 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                <th class="px-5 py-3">Tanggal Verifikasi</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Tgl Terakhir Bayar</th>
                <th class="px-5 py-3 text-center">Jumlah Bulan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($riwayat)): ?>
                <?php foreach ($riwayat as $r): ?>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-5 py-5 text-sm text-gray-900 font-semibold">
                        <?= $r['tgl_sekarang'] ? date('d F Y', strtotime($r['tgl_sekarang'])) : '-' ?>
                    </td>
                    <td class="px-5 py-5 text-sm">
                        <?php if ($r['status_pembayaran'] == 'Sudah Lunas'): ?>
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold"><i class="fas fa-check-circle mr-1"></i> Lunas</span>
                        <?php else: ?>
                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold"><i class="fas fa-times-circle mr-1"></i> Belum Lunas</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-5 text-sm text-gray-900">
                        <?= $r['tgl_terakhir_bayar'] ? date('d/m/Y', strtotime($r['tgl_terakhir_bayar'])) : '-' ?>
                    </td>
                    <td class="px-5 py-5 text-sm text-gray-900 text-center font-bold">
                        <?= htmlspecialchars($r['jumlah_bulan']) ?> Bulan
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="px-5 py-8 text-center text-gray-500">
                        <i class="fas fa-file-invoice text-3xl mb-3 text-gray-300 block"></i>
                        Belum ada riwayat pembayaran yang tercatat untuk akun Anda.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>