<?php
namespace App\Controllers;
use App\Models\FutsalModel;

class Futsal extends BaseController
{
    public function index()
    {
        return view('futsal_map');
    }

    public function api()
    {
        $model = new FutsalModel();

        $search = $this->request->getGet('search') ?? ''; 
        $harga = $this->request->getGet('harga') ?? 300000;
        $rating = $this->request->getGet('rating') ?? 0;
        $jarak = $this->request->getGet('jarak') ?? 10000;
        $fasilitas = $this->request->getGet('fasilitas') ?? '';

        $data = $model->getLapanganTerfilter($search, $harga, $rating, $jarak, $fasilitas);
        return $this->response->setJSON($data);
    }

    // FUNGSI BARU: Menerima data ulasan dari form web
    public function tambah_ulasan()
    {
        $model = new FutsalModel();
        
        $data = [
            'id_lapangan'   => $this->request->getPost('id_lapangan'),
            'nama_pengguna' => $this->request->getPost('nama_pengguna'),
            'rating'        => $this->request->getPost('rating'),
            'komentar'      => $this->request->getPost('komentar')
        ];

        if ($model->insertUlasan($data)) {
            return $this->response->setJSON(['status' => 'success']);
        } else {
            return $this->response->setJSON(['status' => 'error']);
        }
    }

    // FUNGSI BARU: Mengirim data ulasan ke web
    public function list_ulasan($id_lapangan)
    {
        $model = new FutsalModel();
        $data = $model->getUlasanByLapangan($id_lapangan);
        return $this->response->setJSON($data);
    }
}