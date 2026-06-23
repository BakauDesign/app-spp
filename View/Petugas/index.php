<?php require_once __DIR__ . '/../header.php'; ?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Manajemen Pengguna & Petugas</h2>
    <a href="/05TPLP003_AchmadJulian/aplikasi-spp/petugas/tambah" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
        <i class="fas fa-user-plus mr-1"></i> Tambah Petugas
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="min-w-full leading-normal">
        <thead>
            <tr class="bg-gray-100 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                <th class="px-5 py-3">ID Petugas</th>
                <th class="px-5 py-3">Nama Lengkap</th>
                <th class="px-5 py-3">Username</th>
                <th class="px-5 py-3 text-center">Hak Akses (Level)</th>
                <th class="px-5 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($petugasList)): ?>
                <?php foreach ($petugasList as $p): ?>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-5 py-5 text-sm text-gray-900 font-semibold"><?= htmlspecialchars($p->getIdPetugas()) ?></td>
                    <td class="px-5 py-5 text-sm text-gray-900"><?= htmlspecialchars($p->getNamaPetugas()) ?></td>
                    <td class="px-5 py-5 text-sm text-gray-900"><?= htmlspecialchars($p->getUsername()) ?></td>
                    <td class="px-5 py-5 text-sm text-center">
                        <?php if ($p->getLevel() == 'admin'): ?>
                            <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-bold uppercase"><i class="fas fa-crown mr-1"></i> Admin</span>
                        <?php elseif ($p->getLevel() == 'petugas'): ?>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-bold uppercase">Petugas</span>
                        <?php else: ?>
                            <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-bold uppercase">Siswa</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-5 text-sm text-center">
                        <a href="/05TPLP003_AchmadJulian/aplikasi-spp/petugas/edit/<?= $p->getIdPetugas() ?>" class="text-blue-500 hover:text-blue-800 mr-3">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="/05TPLP003_AchmadJulian/aplikasi-spp/petugas/hapus/<?= $p->getIdPetugas() ?>" class="text-red-500 hover:text-red-800" onclick="return confirm('Hapus petugas ini dari sistem?');">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="px-5 py-5 text-center text-gray-500">Belum ada data petugas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>