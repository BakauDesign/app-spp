<?php require_once __DIR__ . '/../header.php'; ?>

<div class="bg-indigo-600 rounded-xl shadow-lg p-6 mb-8 text-white flex justify-between items-center relative overflow-hidden">
    <div class="z-10">
        <h2 class="text-3xl font-bold mb-2">Halo, <?= htmlspecialchars($_SESSION['user']['nama_petugas'] ?? 'Petugas') ?>!</h2>
        <p class="text-indigo-100 mb-4 text-lg">Siap melayani transaksi SPP hari ini?</p>
        <p class="text-sm font-medium px-3 py-1 bg-indigo-800 rounded-full inline-block">
            <i class="fas fa-clock mr-2"></i> Shift Anda Aktif
        </p>
    </div>
    
    <div class="hidden md:block z-10 opacity-90 relative">
        <div class="w-48 h-48 bg-indigo-500 rounded-full flex items-center justify-center shadow-inner border-4 border-indigo-400">
            <i class="fas fa-cash-register text-6xl text-indigo-200"></i>
        </div>
    </div>
    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white opacity-10"></div>
</div>

<h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Statistik Pembayaran</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 flex items-center">
        <div class="p-4 rounded-full bg-amber-100 text-amber-600 mr-4">
            <i class="fas fa-file-invoice-dollar text-2xl w-6 text-center"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Total Transaksi Tercatat</p>
            <p class="text-3xl font-bold text-gray-800"><?= htmlspecialchars($totalTransaksi ?? 0) ?></p>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 flex items-center">
        <div class="p-4 rounded-full bg-blue-100 text-blue-600 mr-4">
            <i class="fas fa-users text-2xl w-6 text-center"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Total Siswa Aktif</p>
            <p class="text-3xl font-bold text-gray-800"><?= htmlspecialchars($totalSiswa ?? 0) ?></p>
        </div>
    </div>
</div>

<h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Aksi Cepat Loket</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <a href="/05TPLP003_AchmadJulian/aplikasi-spp/pembayaran/tambah" class="block p-4 border border-indigo-200 rounded-lg bg-indigo-50 hover:bg-indigo-100 transition text-center group">
        <i class="fas fa-plus-circle text-indigo-500 text-3xl mb-2 group-hover:scale-110 transition-transform"></i>
        <p class="font-semibold text-indigo-800">Catat Transaksi SPP</p>
    </a>
    <a href="/05TPLP003_AchmadJulian/aplikasi-spp/cek-pembayaran" class="block p-4 border border-blue-200 rounded-lg bg-blue-50 hover:bg-blue-100 transition text-center group">
        <i class="fas fa-search text-blue-500 text-3xl mb-2 group-hover:scale-110 transition-transform"></i>
        <p class="font-semibold text-blue-800">Cari Status Siswa</p>
    </a>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>