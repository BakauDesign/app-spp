<?php 
require_once __DIR__ . '/../header.php'; 
require_once __DIR__ . '/../Component/FormComponents.php'; 

if (!isset($pembayaran)) {
    die("Data Transaksi tidak ditemukan.");
}
?>

<div class="max-w-4xl bg-white p-8 rounded-lg shadow mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Transaksi Pembayaran</h2>

    <?php if (isset($errorMessage)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            <i class="fas fa-exclamation-triangle mr-2"></i><?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>

    <form action="/05TPLP003_AchmadJulian/aplikasi-spp/pembayaran/edit/<?= htmlspecialchars($pembayaran->getIdPembayaran()) ?>" method="POST">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-b pb-4 mb-4">
            <div class='mb-4'>
                <label class='block text-gray-700 font-medium mb-2'>ID Transaksi</label>
                <input type="text" value="<?= htmlspecialchars($pembayaran->getIdPembayaran()) ?>" readonly class='w-full px-3 py-2 border border-gray-300 bg-gray-100 rounded text-gray-500 cursor-not-allowed'>
            </div>
            <?php 
            renderInput('nisn', 'NISN Siswa', 'text', $pembayaran->getNisn());
            renderInput('id_spp', 'ID SPP', 'text', $pembayaran->getIdSpp());
            ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-b pb-4 mb-4">
            <?php 
            renderInput('tgl_bayar', 'Tanggal Bayar', 'date', $pembayaran->getTglBayar() ?? '', '', false);
            renderInput('tgl_terakhir_bayar', 'Tgl Terakhir Bayar', 'date', $pembayaran->getTglTerakhirBayar() ?? '', '', false);
            renderInput('batas_pembayaran', 'Batas Pembayaran', 'date', $pembayaran->getBatasPembayaran() ?? '', '', false);
            ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <?php 
            renderInput('jumlah_bulan', 'Jumlah Bulan', 'number', $pembayaran->getJumlahBulan());
            renderInput('nominal_bayar', 'Nominal Tagihan (Rp)', 'number', $pembayaran->getNominalBayar());
            renderInput('jumlah_bayar', 'Uang Diterima (Rp)', 'number', $pembayaran->getJumlahBayar());
            ?>
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
            <a href="/05TPLP003_AchmadJulian/aplikasi-spp/pembayaran" class="bg-gray-500 text-white px-5 py-2 rounded hover:bg-gray-600 transition">Batal</a>
            <?php renderButtonSubmit('Perbarui Transaksi'); ?>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>