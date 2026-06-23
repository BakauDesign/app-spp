<?php 
require_once __DIR__ . '/../header.php'; 
require_once __DIR__ . '/../Component/FormComponents.php'; 

if (!isset($spp)) { die("Data SPP tidak ditemukan."); }
?>

<div class="max-w-2xl bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Tarif SPP</h2>

    <form action="/05TPLP003_AchmadJulian/aplikasi-spp/spp/edit/<?= htmlspecialchars($spp->getIdSpp()) ?>" method="POST">
        <div class='mb-4'>
            <label class='block text-gray-700 font-medium mb-2'>ID SPP (Tidak dapat diubah)</label>
            <input type="text" value="<?= htmlspecialchars($spp->getIdSpp()) ?>" readonly class='w-full px-3 py-2 border border-gray-300 bg-gray-100 rounded text-gray-500 cursor-not-allowed'>
        </div>
        
        <?php 
        renderInput('tahun', 'Tahun Ajaran', 'number', $spp->getTahun());
        renderInput('nominal', 'Nominal SPP (Rp)', 'number', $spp->getNominal());
        ?>

        <div class="flex justify-end gap-2 mt-6">
            <a href="/05TPLP003_AchmadJulian/aplikasi-spp/spp" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Batal</a>
            <?php renderButtonSubmit('Perbarui Data'); ?>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>