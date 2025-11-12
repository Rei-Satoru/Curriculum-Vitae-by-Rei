<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="bg-[#233758] shadow-xl rounded-lg p-8 md:p-12 text-gray-100">
    <h1 class="text-3xl font-bold text-blue-200 mb-8">Riwayat Pendidikan</h1>

    <!-- Timeline Pendidikan -->
    <div class="relative border-l-2 border-[#3b5a8c] ml-4">
        
        <?php if (empty($pendidikan)) : ?>
            <p class="text-gray-300 ml-6">Data pendidikan belum ditambahkan.</p>
        <?php else : ?>
            <?php foreach ($pendidikan as $p) : ?>
                <div class="mb-10 ml-6 relative">
                    <!-- Titik di timeline -->
                    <span class="absolute flex items-center justify-center w-6 h-6 bg-[#3b5a8c] rounded-full -left-3 ring-8 ring-[#1b2b45]">
                        <svg class="w-3 h-3 text-blue-200" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V4a2 2 0 00-2-2H6zm2 2a1 1 0 00-1 1v1a1 1 0 002 0V5a1 1 0 00-1-1zm2 0a1 1 0 00-1 1v1a1 1 0 002 0V5a1 1 0 00-1-1zm2 0a1 1 0 00-1 1v1a1 1 0 002 0V5a1 1 0 00-1-1zM6 9a1 1 0 00-1 1v1a1 1 0 002 0v-1a1 1 0 00-1-1zm2 0a1 1 0 00-1 1v1a1 1 0 002 0v-1a1 1 0 00-1-1zm2 0a1 1 0 00-1 1v1a1 1 0 002 0v-1a1 1 0 00-1-1zm2 0a1 1 0 00-1 1v1a1 1 0 002 0v-1a1 1 0 00-1-1zM6 13a1 1 0 00-1 1v1a1 1 0 002 0v-1a1 1 0 00-1-1zm2 0a1 1 0 00-1 1v1a1 1 0 002 0v-1a1 1 0 00-1-1zm2 0a1 1 0 00-1 1v1a1 1 0 002 0v-1a1 1 0 00-1-1zm2 0a1 1 0 00-1 1v1a1 1 0 002 0v-1a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                    </span>
                    
                    <!-- Card Riwayat -->
                    <div class="p-4 bg-[#2d4770] rounded-lg shadow-sm border border-[#3b5a8c]">
                        <div class="flex justify-between items-center mb-1">
                            <h3 class="text-xl font-semibold text-blue-100"><?= esc($p['jenjang']); ?></h3>
                            <span class="bg-[#1b2b45] text-blue-200 text-sm font-medium px-2.5 py-0.5 rounded">
                                <?= esc($p['tahun_mulai']); ?> - <?= esc($p['tahun_selesai'] ?? 'Sekarang'); ?>
                            </span>
                        </div>
                        <p class="text-lg font-medium text-blue-300"><?= esc($p['institusi']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>

</div>

<?= $this->endSection(); ?>
