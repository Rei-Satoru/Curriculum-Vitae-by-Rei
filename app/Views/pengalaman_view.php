<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="bg-[#233758] shadow-xl rounded-lg p-8 md:p-12 text-gray-100">
    <h1 class="text-3xl font-bold text-blue-200 mb-8">Riwayat Pengalaman</h1>

    <!-- Timeline Pengalaman -->
    <div class="relative border-l-2 border-[#3b5a8c] ml-4">
        
        <?php if (empty($pengalaman)) : ?>
            <p class="text-gray-300 ml-6">Data pengalaman belum ditambahkan.</p>
        <?php else : ?>
            <?php foreach ($pengalaman as $p) : ?>
                <div class="mb-10 ml-6 relative">
                    <!-- Titik di timeline -->
                    <span class="absolute flex items-center justify-center w-6 h-6 bg-[#3b5a8c] rounded-full -left-3 ring-8 ring-[#1b2b45]">
                        <svg class="w-3 h-3 text-blue-200" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                            <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.97 24.97 0 0110 15c-2.796 0-5.487-.46-8-1.308z"></path>
                        </svg>
                    </span>
                    
                    <!-- Card Pengalaman -->
                    <div class="p-4 bg-[#2d4770] rounded-lg shadow-sm border border-[#3b5a8c]">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-2">
                            <h3 class="text-xl font-semibold text-blue-100"><?= esc($p['posisi']); ?></h3>
                            <span class="text-sm font-medium text-blue-200 mt-1 sm:mt-0">
                                <?= esc($p['tahun_mulai']); ?> - <?= esc($p['tahun_selesai'] ?? 'Sekarang'); ?>
                            </span>
                        </div>
                        <p class="text-lg font-medium text-blue-300 mb-2"><?= esc($p['tempat']); ?></p>
                        <p class="text-gray-200 text-justify">
                            <?= nl2br(esc($p['jabatan'])); ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>

</div>

<?= $this->endSection(); ?>
