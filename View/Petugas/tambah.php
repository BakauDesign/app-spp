<?php 
require_once __DIR__ . '/../header.php'; 
require_once __DIR__ . '/../Component/FormComponents.php'; 
?>

<div class="max-w-2xl bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Registrasi Petugas Baru</h2>

    <?php if (isset($errorMessage)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            <?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>

    <form action="/05TPLP003_AchmadJulian/aplikasi-spp/petugas/tambah" method="POST">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php 
            renderInput('id_petugas', 'ID Petugas', 'text', '', 'Contoh: PTG001');
            renderInput('nama_petugas', 'Nama Lengkap', 'text', '', 'Masukkan nama asli');
            ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php 
            renderInput('username', 'Username', 'text', '', 'Untuk keperluan login');
            // Field password menggunakan type=password agar inputan disensor browser
            renderInput('password', 'Password', 'password', '', 'Masukkan kata sandi');
            ?>
        </div>

        <div class="mb-6">
            <label for="level" class="block text-gray-700 font-medium mb-2">Hak Akses (Level)</label>
            <select name="level" id="level" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 bg-white">
                <option value="" disabled selected>-- Pilih Hak Akses --</option>
                <option value="admin">Administrator</option>
                <option value="petugas">Petugas Loket</option>
                <option value="siswa">Siswa</option>
            </select>
        </div>

        <div class="flex justify-end gap-2 mt-6">
            <a href="/05TPLP003_AchmadJulian/aplikasi-spp/petugas" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Batal</a>
            <?php renderButtonSubmit('Simpan Petugas'); ?>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>