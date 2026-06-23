<?php 
require_once __DIR__ . '/../header.php'; 
require_once __DIR__ . '/../Component/FormComponents.php'; 
?>

<div class="max-w-2xl bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Data Kelas</h2>

    <?php if (isset($errorMessage)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>

    <form action="/05TPLP003_AchmadJulian/aplikasi-spp/kelas/tambah" method="POST">
        
        <?php 
        // Menggunakan komponen fungsi re-usable agar kode lebih rapi
        renderInput('id_kelas', 'ID Kelas (Max 11 Karakter)', 'text', '', 'Contoh: KLS001');
        renderInput('nama_kelas', 'Nama Kelas (Max 10 Karakter)', 'text', '', 'Contoh: XII RPL 1');
        renderInput('komp_keahlian', 'Kompetensi Keahlian', 'text', '', 'Contoh: Rekayasa Perangkat Lunak');
        ?>

        <div class="flex justify-end gap-2 mt-6">
            <a href="/05TPLP003_AchmadJulian/aplikasi-spp/kelas" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Batal</a>
            <?php renderButtonSubmit('Simpan Kelas'); ?>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>