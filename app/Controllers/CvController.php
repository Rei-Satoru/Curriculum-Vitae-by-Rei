<?php

namespace App\Controllers;

use App\Models\BiodataModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\KeahlianModel;
use App\Models\PortofolioModel;

class CvController extends BaseController
{
    // ID Biodata yang akan ditampilkan.
    // Sesuai instruksi, kita hardcode ID-nya karena tidak ada CRUD.
    // Berdasarkan file cv.sql, data Anda memiliki id = 1.
    private $biodata_id = 1;

    protected $biodataModel;
    protected $pendidikanModel;
    protected $pengalamanModel;
    protected $keahlianModel;
    protected $portofolioModel;
    protected $biodata;

    public function __construct()
    {
        // Inisialisasi semua model
        $this->biodataModel = new BiodataModel();
        $this->pendidikanModel = new PendidikanModel();
        $this->pengalamanModel = new PengalamanModel();
        $this->keahlianModel = new KeahlianModel();
        $this->portofolioModel = new PortofolioModel();

        // Ambil data biodata utama sekali saja untuk digunakan di semua halaman (misal: untuk navbar)
        $this->biodata = $this->biodataModel->find($this->biodata_id);

        // Jika data tidak ditemukan, tampilkan error 404
        if (empty($this->biodata)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data biodata tidak ditemukan untuk ID: ' . $this->biodata_id);
        }
    }

    /**
     * Menampilkan halaman Home (CV Utama)
     */
    public function index()
    {
        $data = [
            'title' => 'Home | CV Pribadi',
            'biodata' => $this->biodata // Data ini sudah diambil di constructor
        ];

        return view('cv_view', $data);
    }

    /**
     * Menampilkan halaman Riwayat Pendidikan
     */
    public function pendidikan()
    {
        $data = [
            'title' => 'Riwayat Pendidikan',
            'biodata' => $this->biodata, // Untuk data umum di template (misal: nama di navbar)
            'pendidikan' => $this->pendidikanModel->where('biodata_id', $this->biodata_id)->findAll()
        ];

        return view('pendidikan_view', $data);
    }

    /**
     * Menampilkan halaman Riwayat Pengalaman
     */
    public function pengalaman()
    {
        $data = [
            'title' => 'Riwayat Pengalaman',
            'biodata' => $this->biodata,
            'pengalaman' => $this->pengalamanModel->where('biodata_id', $this->biodata_id)->findAll()
        ];

        return view('pengalaman_view', $data);
    }

    /**
     * Menampilkan halaman Keahlian
     */
    public function keahlian()
    {
        $data = [
            'title' => 'Keahlian',
            'biodata' => $this->biodata,
            'keahlian' => $this->keahlianModel->where('biodata_id', $this->biodata_id)->findAll()
        ];

        return view('keahlian_view', $data);
    }

    /**
     * Menampilkan halaman Portofolio
     */
    public function portofolio()
    {
        $data = [
            'title' => 'Portofolio',
            'biodata' => $this->biodata,
            'portofolio' => $this->portofolioModel->where('biodata_id', $this->biodata_id)->findAll()
        ];

        return view('portofolio_view', $data);
    }
}