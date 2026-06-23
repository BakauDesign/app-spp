<?php 
require_once __DIR__ . '/../header.php'; 
require_once __DIR__ . '/../Component/FormComponents.php'; 

// Troubleshooting: Mencegah error fatal jika user memaksa akses URL edit tanpa data yang valid
if (!isset($kelas)) {
    echo "<div class='p-4 bg-red-100 text-red-700'>Akses Ditolak: Data Kelas tidak ditemukan.</div>";
    require_once __DIR__ . '/../footer.php';
    exit();
}
?>

<div class="max-w-2xl bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Data Kelas</h2>

    <?php if (isset($errorMessage)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>

    <form action="/05TPLP003_AchmadJulian/aplikasi-spp/kelas/edit/<?= htmlspecialchars($kelas->getIdKelas()) ?>" method="POST">
        
        <div class='mb-4'>
            <label class='block text-gray-700 font-medium mb-2'>ID Kelas (Primary Key - Tidak bisa diubah)</label>
            <input type="text" value="<?= htmlspecialchars($kelas->getIdKelas()) ?>" readonly class='w-full px-3 py-2 border border-gray-300 bg-gray-100 rounded text-gray-500 cursor-not-allowed'>
        </div>
        
        <?php 
        // Mengisi otomatis form dengan data lama yang diambil dari database
        renderInput('nama_kelas', 'Nama Kelas', 'text', $kelas->getNamaKelas());
        renderInput('komp_keahlian', 'Kompetensi Keahlian', 'text', $kelas->getKompKeahlian());
        ?>

        <div class="flex justify-end gap-2 mt-6">
            <a href="/05TPLP003_AchmadJulian/aplikasi-spp/kelas" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Batal</a>
            <?php renderButtonSubmit('Perbarui Kelas'); ?>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>