<?php 
require_once __DIR__ . '/../header.php'; 
require_once __DIR__ . '/../Component/FormComponents.php'; 
?>

<div class="max-w-2xl bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Data Siswa Baru</h2>

    <?php if (isset($errorMessage)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            <?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>

    <form action="/05TPLP003_AchmadJulian/aplikasi-spp/siswa/tambah" method="POST">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php 
            // Menggunakan fungsi komponen dari FormComponents.php
            renderInput('nisn', 'NISN (Max 10)', 'text', '', 'Masukkan NISN');
            renderInput('nis', 'NIS (Max 8)', 'text', '', 'Masukkan NIS');
            ?>
        </div>
        
        <?php renderInput('nama', 'Nama Lengkap', 'text', '', 'Masukkan Nama Lengkap'); ?>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php 
            renderInput('id_kelas', 'ID Kelas', 'text', '', 'Contoh: KLS001');
            renderInput('nama_kelas', 'Nama Kelas', 'text', '', 'Contoh: XII RPL 1');
            ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php 
            renderInput('no_telp', 'Nomor Telepon', 'text', '', '08xxxx');
            renderInput('id_spp', 'ID SPP', 'text', '', 'Contoh: SPP001');
            ?>
        </div>

        <div class="mb-6">
            <label for="alamat" class="block text-gray-700 font-medium mb-2">Alamat Lengkap</label>
            <textarea name="alamat" id="alamat" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"></textarea>
        </div>

        <div class="flex justify-end gap-2">
            <a href="/05TPLP003_AchmadJulian/aplikasi-spp/siswa" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Batal</a>
            <?php renderButtonSubmit('Simpan Data'); ?>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>