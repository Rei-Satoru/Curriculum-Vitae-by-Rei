<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="bg-[#233758] shadow-xl rounded-lg overflow-hidden text-gray-100">
    <div class="md:flex">
        <!-- Bagian Kiri (Foto & Kontak) -->
        <div class="md:w-1/3 bg-[#2d4770] p-8">
            <div class="flex justify-center md:justify-start">
                <img class="rounded-full w-48 h-48 md:w-full md:h-auto md:rounded-lg object-cover shadow-lg border-4 border-[#1b2b45]" 
                     src="<?= base_url('Uploads/' . $biodata['foto']); ?>" 
                     alt="Foto Profil <?= esc($biodata['nama']); ?>"
                     onerror="this.src='https://placehold.co/400x400/1b2b45/93c5fd?text=Foto+Profil';">
            </div>
            <div class="mt-8 text-center md:text-left">
                <h2 class="text-xl font-bold text-blue-200 mb-4">Kontak</h2>
                <div class="space-y-3 text-gray-200">
                    <div class="flex items-center justify-center md:justify-start">
                        <svg class="w-5 h-5 mr-3 text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                        </svg>
                        <span><?= esc($biodata['email']); ?></span>
                    </div>
                    <div class="flex items-center justify-center md:justify-start">
                        <svg class="w-5 h-5 mr-3 text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.06-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2.153a1 1 0 01-.986-.836l-.74-4.435a1 1 0 01.54-1.06l1.548-.773a11.037 11.037 0 00-6.105-6.105l-.774 1.548a1 1 0 01-1.06.54l-4.435-.74A1 1 0 012 3z"></path>
                        </svg>
                        <span><?= esc($biodata['telepon']); ?></span>
                    </div>
                    <div class="flex items-start justify-center md:justify-start">
                        <svg class="w-5 h-5 mr-3 text-blue-300 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                        </svg>
                        <span><?= esc($biodata['alamat']); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian Kanan (Deskripsi) -->
        <div class="md:w-2/3 p-8 md:p-12 bg-[#233758]">
            <h1 class="text-4xl md:text-5xl font-bold text-white"><?= esc($biodata['nama']); ?></h1>
            <p class="text-xl md:text-2xl text-blue-300 mt-2"><?= esc($biodata['gelar']); ?></p>
            <hr class="my-6 border-blue-300 opacity-40">
            
            <h2 class="text-2xl font-bold text-blue-200 mb-4">Tentang Saya</h2>
            <p class="text-gray-200 leading-relaxed text-justify">
                <?= nl2br(esc($biodata['deskripsi'])); ?>
            </p>

            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-[#2d4770] p-4 rounded-lg shadow-sm border border-[#3b5a8c]">
                    <h3 class="text-lg font-semibold text-blue-200">Tempat, Tanggal Lahir</h3>
                    <p class="text-gray-100 mt-1"><?= esc($biodata['tempat_tanggal_lahir']); ?></p>
                </div>
                <div class="bg-[#2d4770] p-4 rounded-lg shadow-sm border border-[#3b5a8c]">
                    <h3 class="text-lg font-semibold text-blue-200">Total Pengalaman</h3>
                    <p class="text-gray-100 mt-1"><?= esc($biodata['pengalaman']); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
