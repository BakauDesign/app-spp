<?php 
require_once __DIR__ . '/../header.php'; 
require_once __DIR__ . '/../Component/FormComponents.php'; 
?>

<div class="max-w-4xl bg-white p-8 rounded-lg shadow mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Input Transaksi Pembayaran</h2>

    <?php if (isset($errorMessage)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            <i class="fas fa-exclamation-triangle mr-2"></i><?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>

    <form action="/05TPLP003_AchmadJulian/aplikasi-spp/pembayaran/tambah" method="POST">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-b pb-4 mb-4">
            <?php 
            renderInput('id_pembayaran', 'ID Transaksi', 'text', '', 'Contoh: BYR001');
            renderInput('nisn', 'NISN Siswa', 'text', '', 'Masukkan NISN terdaftar');
            renderInput('id_spp', 'ID SPP', 'text', '', 'Contoh: SPP001');
            ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-b pb-4 mb-4">
            <?php 
            renderInput('tgl_bayar', 'Tanggal Bayar', 'date', '', '', false);
            renderInput('tgl_terakhir_bayar', 'Tgl Terakhir Bayar', 'date', '', '', false);
            renderInput('batas_pembayaran', 'Batas Pembayaran', 'date', '', '', false);
            ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <?php 
            renderInput('jumlah_bulan', 'Jumlah Bulan', 'number', '1');
            renderInput('nominal_bayar', 'Nominal Tagihan (Rp)', 'number', '0');
            renderInput('jumlah_bayar', 'Uang Diterima (Rp)', 'number', '0');
            ?>
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
            <a href="/05TPLP003_AchmadJulian/aplikasi-spp/pembayaran" class="bg-gray-500 text-white px-5 py-2 rounded hover:bg-gray-600 transition">Batal</a>
            <?php renderButtonSubmit('Proses Pembayaran'); ?>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>