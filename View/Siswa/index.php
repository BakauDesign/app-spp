<?php require_once __DIR__ . '/../header.php'; ?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Manajemen Data Siswa</h2>
    <a href="/05TPLP003_AchmadJulian/aplikasi-spp/siswa/tambah" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
        <i class="fas fa-plus mr-1"></i> Tambah Siswa
    </a>
</div>

<?php if (isset($errorMessage)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
        <p><?= htmlspecialchars($errorMessage) ?></p>
    </div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="min-w-full leading-normal">
        <thead>
            <tr class="bg-gray-100 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                <th class="px-5 py-3">NISN / NIS</th>
                <th class="px-5 py-3">Nama Lengkap</th>
                <th class="px-5 py-3">Kelas</th>
                <th class="px-5 py-3">No. Telp</th>
                <th class="px-5 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($siswaList)): ?>
                <?php foreach ($siswaList as $s): ?>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-5 py-5 text-sm">
                        <p class="text-gray-900 font-semibold"><?= htmlspecialchars($s->getNisn()) ?></p>
                        <p class="text-gray-500 text-xs"><?= htmlspecialchars($s->getNis()) ?></p>
                    </td>
                    <td class="px-5 py-5 text-sm text-gray-900"><?= htmlspecialchars($s->getNama()) ?></td>
                    <td class="px-5 py-5 text-sm text-gray-900"><?= htmlspecialchars($s->getNamaKelas()) ?></td>
                    <td class="px-5 py-5 text-sm text-gray-900"><?= htmlspecialchars($s->getNoTelp()) ?></td>
                    <td class="px-5 py-5 text-sm text-center">
                        <a href="/05TPLP003_AchmadJulian/aplikasi-spp/siswa/edit/<?= $s->getNisn() ?>" class="text-blue-500 hover:text-blue-800 mr-3">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="/05TPLP003_AchmadJulian/aplikasi-spp/siswa/hapus/<?= $s->getNisn() ?>" class="text-red-500 hover:text-red-800" onclick="return confirm('Yakin ingin menghapus data siswa ini?');">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="px-5 py-5 text-center text-gray-500">Belum ada data siswa.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>