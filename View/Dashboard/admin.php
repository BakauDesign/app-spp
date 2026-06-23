<?php require_once __DIR__ . '/../header.php'; ?>

<div class="bg-blue-600 rounded-xl shadow-lg p-6 mb-8 text-white flex justify-between items-center relative overflow-hidden">
    <div class="z-10">
        <h2 class="text-3xl font-bold mb-2">Selamat Datang di Sistem SPP!</h2>
        <p class="text-blue-100 mb-4 text-lg">Kelola pembayaran sumbangan pembinaan pendidikan dengan mudah dan cepat.</p>
        <p class="text-sm font-medium px-3 py-1 bg-blue-800 rounded-full inline-block">
            <i class="fas fa-calendar-alt mr-2"></i> <?= date('l, d F Y') ?>
        </p>
    </div>
    
    <div class="hidden md:block z-10 opacity-90 relative">
        <div class="w-48 h-48 bg-blue-500 rounded-full flex items-center justify-center shadow-inner border-4 border-blue-400">
            <i class="fas fa-laptop-code text-6xl text-blue-200"></i>
        </div>
    </div>
    
    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white opacity-10"></div>
    <div class="absolute bottom-0 right-32 -mb-12 w-40 h-40 rounded-full bg-white opacity-10"></div>
</div>

<h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Ringkasan Data Utama</h3>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition">
        <div class="p-4 rounded-full bg-blue-100 text-blue-600 mr-4">
            <i class="fas fa-user-graduate text-2xl w-6 text-center"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Total Siswa</p>
            <p class="text-3xl font-bold text-gray-800"><?= htmlspecialchars($totalSiswa ?? 0) ?></p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition">
        <div class="p-4 rounded-full bg-emerald-100 text-emerald-600 mr-4">
            <i class="fas fa-school text-2xl w-6 text-center"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Total Kelas</p>
            <p class="text-3xl font-bold text-gray-800"><?= htmlspecialchars($totalKelas ?? 0) ?></p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition">
        <div class="p-4 rounded-full bg-purple-100 text-purple-600 mr-4">
            <i class="fas fa-user-tie text-2xl w-6 text-center"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Total Petugas</p>
            <p class="text-3xl font-bold text-gray-800"><?= htmlspecialchars($totalPetugas ?? 0) ?></p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition">
        <div class="p-4 rounded-full bg-amber-100 text-amber-600 mr-4">
            <i class="fas fa-file-invoice-dollar text-2xl w-6 text-center"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Transaksi</p>
            <p class="text-3xl font-bold text-gray-800"><?= htmlspecialchars($totalTransaksi ?? 0) ?></p>
        </div>
    </div>

</div>

<h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Aksi Cepat</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <a href="/05TPLP003_AchmadJulian/aplikasi-spp/pembayaran/tambah" class="block p-4 border border-blue-200 rounded-lg bg-blue-50 hover:bg-blue-100 transition text-center group">
        <i class="fas fa-plus-circle text-blue-500 text-3xl mb-2 group-hover:scale-110 transition-transform"></i>
        <p class="font-semibold text-blue-800">Catat Transaksi Baru</p>
    </a>
    <a href="/05TPLP003_AchmadJulian/aplikasi-spp/siswa/tambah" class="block p-4 border border-green-200 rounded-lg bg-green-50 hover:bg-green-100 transition text-center group">
        <i class="fas fa-user-plus text-green-500 text-3xl mb-2 group-hover:scale-110 transition-transform"></i>
        <p class="font-semibold text-green-800">Daftarkan Siswa Baru</p>
    </a>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>