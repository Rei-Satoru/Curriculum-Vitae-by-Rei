<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="bg-[#233758] shadow-xl rounded-lg p-8 md:p-12 text-gray-100">
    <h1 class="text-3xl font-bold text-blue-200 mb-8">Portofolio</h1>

    <?php if (empty($portofolio)) : ?>
        <p class="text-gray-300">Data portofolio belum ditambahkan.</p>
    <?php else : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($portofolio as $p) : ?>
                <div class="bg-[#2d4770] rounded-lg shadow-md border border-[#3b5a8c] overflow-hidden flex flex-col hover:bg-[#3b5a8c] transition duration-300">
                    <!-- Gambar Proyek -->
                    <div class="aspect-square w-full overflow-hidden rounded-lg">
                        <img class="w-full h-full object-cover"
                            src="<?= $p['foto'] ? base_url('Uploads/' . $p['foto']) : 'https://placehold.co/500x500/233758/93c5fd?text=Proyek'; ?>"
                            alt="Foto Proyek <?= esc($p['nama_proyek']); ?>"
                            onerror="this.src='https://placehold.co/500x500/233758/93c5fd?text=Proyek';">
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="text-xl font-semibold text-blue-100"><?= esc($p['nama_proyek']); ?></h3>
                        <p class="text-gray-200 mt-2 text-justify flex-grow">
                            <?= nl2br(esc($p['deskripsi'])); ?>
                        </p>
                        
                        <?php if (!empty($p['link'])) : ?>
                            <div class="mt-4">
                                <a href="<?= esc($p['link']); ?>" 
                                   target="_blank" 
                                   rel="noopener noreferrer" 
                                   class="inline-block bg-blue-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-600 transition duration-300">
                                    Lihat Proyek
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection(); ?>
