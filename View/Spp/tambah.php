<?php 
require_once __DIR__ . '/../header.php'; 
require_once __DIR__ . '/../Component/FormComponents.php'; 
?>

<div class="max-w-2xl bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Tarif SPP Baru</h2>

    <?php if (isset($errorMessage)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            <?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>

    <form action="/05TPLP003_AchmadJulian/aplikasi-spp/spp/tambah" method="POST">
        <?php 
        renderInput('id_spp', 'ID SPP (Max 11 Karakter)', 'text', '', 'Contoh: SPP001');
        renderInput('tahun', 'Tahun Ajaran', 'number', date('Y'), 'Contoh: 2026');
        renderInput('nominal', 'Nominal SPP (Rp)', 'number', '0', 'Contoh: 350000');
        ?>

        <div class="flex justify-end gap-2 mt-6">
            <a href="/05TPLP003_AchmadJulian/aplikasi-spp/spp" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Batal</a>
            <?php renderButtonSubmit('Simpan Data'); ?>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>