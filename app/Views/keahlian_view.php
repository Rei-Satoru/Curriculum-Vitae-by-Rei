<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="bg-[#233758] shadow-xl rounded-lg p-8 md:p-12 text-gray-100">
    <h1 class="text-3xl font-bold text-blue-200 mb-8">Riwayat Keahlian</h1>

    <?php if (empty($keahlian)) : ?>
        <p class="text-gray-300">Data keahlian belum ditambahkan.</p>
    <?php else : ?>
        <div class="flex flex-wrap gap-4">
            <?php foreach ($keahlian as $k) : ?>
                <div class="bg-[#2d4770] p-6 rounded-lg shadow-md border border-[#3b5a8c] text-center flex-grow sm:flex-grow-0 hover:bg-[#3b5a8c] transition duration-300">
                    <h3 class="text-xl font-semibold text-blue-100"><?= esc($k['skill']); ?></h3>
                    <p class="mt-1 text-blue-300 font-medium"><?= esc($k['level']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection(); ?>
