<?php 
require_once __DIR__ . '/../header.php'; 
require_once __DIR__ . '/../Component/FormComponents.php'; 

if (!isset($petugas)) { die("Data Petugas tidak ditemukan."); }
?>

<div class="max-w-2xl bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Data Petugas</h2>

    <form action="/05TPLP003_AchmadJulian/aplikasi-spp/petugas/edit/<?= htmlspecialchars($petugas->getIdPetugas()) ?>" method="POST">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div class='mb-4'>
                <label class='block text-gray-700 font-medium mb-2'>ID Petugas</label>
                <input type="text" value="<?= htmlspecialchars($petugas->getIdPetugas()) ?>" readonly class='w-full px-3 py-2 border border-gray-300 bg-gray-100 rounded text-gray-500 cursor-not-allowed'>
            </div>
            <?php renderInput('nama_petugas', 'Nama Lengkap', 'text', $petugas->getNamaPetugas()); ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php renderInput('username', 'Username', 'text', $petugas->getUsername()); ?>
            
            <div class='mb-4'>
                <label for="password" class='block text-gray-700 font-medium mb-2'>Password Baru</label>
                <input type="password" name="password" id="password" placeholder="Kosongkan jika tidak diganti" class='w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500'>
                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah password.</p>
            </div>
        </div>

        <div class="mb-6">
            <label for="level" class="block text-gray-700 font-medium mb-2">Hak Akses (Level)</label>
            <select name="level" id="level" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 bg-white">
                <option value="admin" <?= $petugas->getLevel() == 'admin' ? 'selected' : '' ?>>Administrator</option>
                <option value="petugas" <?= $petugas->getLevel() == 'petugas' ? 'selected' : '' ?>>Petugas Loket</option>
                <option value="siswa" <?= $petugas->getLevel() == 'siswa' ? 'selected' : '' ?>>Siswa</option>
            </select>
        </div>

        <div class="flex justify-end gap-2 mt-6">
            <a href="/05TPLP003_AchmadJulian/aplikasi-spp/petugas" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Batal</a>
            <?php renderButtonSubmit('Perbarui Petugas'); ?>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>