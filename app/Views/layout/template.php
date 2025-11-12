<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Curriculum Vitae | <?= esc(data: $biodata['nama']); ?></title>
    <!-- Memanggil Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Font kustom */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #1e2e49; /* warna gelap utama */
            color: #e5e7eb; /* abu muda untuk teks */
        }

        /* Navbar dan footer */
        nav, footer {
            background-color: #243654; /* sedikit lebih terang dari background utama */
        }

        /* Teks dan link */
        a {
            color: #93c5fd; /* biru lembut */
            transition: color 0.3s ease;
        }

        a:hover {
            color: #60a5fa; /* biru terang saat hover */
        }

        /* Link aktif di navbar */
        .nav-active {
            color: #60a5fa;
            font-weight: 600;
        }

        /* Warna border dan elemen */
        .border-gray-200 {
            border-color: #374151; /* ganti dengan abu gelap */
        }

        /* Hover item di mobile nav */
        .hover\:bg-gray-50:hover {
            background-color: #2c3f61 !important;
        }
        .hover\:text-gray-800:hover {
            color: #ffffff !important;
        }

        /* Warna teks di mobile nav */
        .text-gray-600, .text-gray-500, .text-gray-900 {
            color: #e5e7eb !important;
        }

        /* Tombol mobile */
        button:hover, button:focus {
            background-color: #2c3f61 !important;
        }
    </style>
</head>
<body class="antialiased">

    <!-- Header / Navbar -->
    <nav class="shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo / Nama -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?= base_url('/'); ?>" class="text-2xl font-bold text-blue-400">
                        <?= esc(strtok($biodata['nama'], ' ')); ?>
                    </a>
                </div>
                
                <!-- Navigasi Desktop -->
                <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                    <a href="<?= base_url('/'); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 <?= (uri_string() == '/') ? 'border-blue-400 text-white' : 'border-transparent text-gray-400 hover:border-blue-300 hover:text-blue-200'; ?>">
                        Home
                    </a>
                    <a href="<?= base_url('/pendidikan'); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 <?= (uri_string() == 'pendidikan') ? 'border-blue-400 text-white' : 'border-transparent text-gray-400 hover:border-blue-300 hover:text-blue-200'; ?>">
                        Pendidikan
                    </a>
                    <a href="<?= base_url('/pengalaman'); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 <?= (uri_string() == 'pengalaman') ? 'border-blue-400 text-white' : 'border-transparent text-gray-400 hover:border-blue-300 hover:text-blue-200'; ?>">
                        Pengalaman
                    </a>
                    <a href="<?= base_url('/keahlian'); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 <?= (uri_string() == 'keahlian') ? 'border-blue-400 text-white' : 'border-transparent text-gray-400 hover:border-blue-300 hover:text-blue-200'; ?>">
                        Keahlian
                    </a>
                    <a href="<?= base_url('/portofolio'); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 <?= (uri_string() == 'portofolio') ? 'border-blue-400 text-white' : 'border-transparent text-gray-400 hover:border-blue-300 hover:text-blue-200'; ?>">
                        Portofolio
                    </a>
                </div>
                
                <!-- Tombol Hamburger (Mobile) -->
                <div class="-mr-2 flex items-center sm:hidden">
                    <button type="button" id="mobile-menu-button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-300 hover:text-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-400" aria-controls="mobile-menu" aria-expanded="false">
                        <span class="sr-only">Buka menu</span>
                        <!-- Icon Buka -->
                        <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <!-- Icon Tutup -->
                        <svg class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Mobile -->
        <div class="sm:hidden hidden" id="mobile-menu">
            <div class="pt-2 pb-3 space-y-1 bg-[#243654] border-t border-gray-600">
                <a href="<?= base_url('/'); ?>" class="block pl-3 pr-4 py-2 border-l-4 <?= (uri_string() == '/') ? 'border-blue-400 bg-[#2c3f61] text-blue-200' : 'border-transparent text-gray-300 hover:bg-[#2c3f61] hover:border-blue-300 hover:text-white'; ?>">Home</a>
                <a href="<?= base_url('/pendidikan'); ?>" class="block pl-3 pr-4 py-2 border-l-4 <?= (uri_string() == 'pendidikan') ? 'border-blue-400 bg-[#2c3f61] text-blue-200' : 'border-transparent text-gray-300 hover:bg-[#2c3f61] hover:border-blue-300 hover:text-white'; ?>">Pendidikan</a>
                <a href="<?= base_url('/pengalaman'); ?>" class="block pl-3 pr-4 py-2 border-l-4 <?= (uri_string() == 'pengalaman') ? 'border-blue-400 bg-[#2c3f61] text-blue-200' : 'border-transparent text-gray-300 hover:bg-[#2c3f61] hover:border-blue-300 hover:text-white'; ?>">Pengalaman</a>
                <a href="<?= base_url('/keahlian'); ?>" class="block pl-3 pr-4 py-2 border-l-4 <?= (uri_string() == 'keahlian') ? 'border-blue-400 bg-[#2c3f61] text-blue-200' : 'border-transparent text-gray-300 hover:bg-[#2c3f61] hover:border-blue-300 hover:text-white'; ?>">Keahlian</a>
                <a href="<?= base_url('/portofolio'); ?>" class="block pl-3 pr-4 py-2 border-l-4 <?= (uri_string() == 'portofolio') ? 'border-blue-400 bg-[#2c3f61] text-blue-200' : 'border-transparent text-gray-300 hover:bg-[#2c3f61] hover:border-blue-300 hover:text-white'; ?>">Portofolio</a>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main>
        <div class="container mx-auto max-w-7xl py-6 px-4 sm:px-6 lg:px-8">
            <?= $this->renderSection('content'); ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-gray-600 mt-12">
        <div class="container mx-auto max-w-7xl py-6 px-4 sm:px-6 lg:px-8 text-center text-gray-300">
            <p>&copy; <?= date('Y'); ?> <?= esc($biodata['nama']); ?>. Dibuat dengan CodeIgniter 4.</p>
        </div>
    </footer>

    <!-- Script untuk menu mobile -->
    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function () {
            var menu = document.getElementById('mobile-menu');
            var iconOpen = this.querySelector('svg:first-child');
            var iconClose = this.querySelector('svg:last-child');
            
            menu.classList.toggle('hidden');
            iconOpen.classList.toggle('hidden');
            iconClose.classList.toggle('hidden');
        });
    </script>

</body>
</html>
