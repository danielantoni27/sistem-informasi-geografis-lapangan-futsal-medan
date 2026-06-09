<?php
namespace App\Models;
use CodeIgniter\Model;

class FutsalModel extends Model
{
    public function getLapanganTerfilter($search, $harga, $rating, $jarak, $fasilitas)
    {
        $db = \Config\Database::connect();
        $centerLon = 98.65554965235378; 
        $centerLat = 3.5629996833795974;

        // WAJIB: Kolom 'id' ditambahkan di baris pertama SELECT
        $sql = "SELECT 
                    id, 
                    nama_lapangan, 
                    alamat,
                    harga_per_jam, 
                    jam_buka, 
                    rating, 
                    total_ulasan,
                    fasilitas, 
                    image_url,
                    ST_X(geom) as lng, 
                    ST_Y(geom) as lat,
                    ROUND(ST_Distance(geom::geography, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography)) as jarak
                FROM lapangan_futsal
                WHERE harga_per_jam <= ? 
                  AND rating >= ?
                  AND ST_DWithin(geom::geography, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography, ?)
                  AND nama_lapangan ILIKE ?
                  AND nama_lapangan NOT ILIKE '%Gelanggang Mahasiswa%'";

        $params = [
            $centerLon, $centerLat,          
            $harga,                          
            $rating,                         
            $centerLon, $centerLat, $jarak,  
            "%$search%"                      
        ];

        if (!empty($fasilitas)) {
            $fasilitasArr = explode(',', $fasilitas);
            foreach ($fasilitasArr as $f) {
                $sql .= " AND fasilitas ILIKE ?";
                $params[] = "%" . trim($f) . "%";
            }
        }

        $sql .= " ORDER BY jarak ASC";
        $query = $db->query($sql, $params);
        
        return $query->getResultArray();
    }

    // FUNGSI BARU: Menyimpan Ulasan ke Database
    public function insertUlasan($data)
    {
        $db = \Config\Database::connect();
        return $db->table('ulasan_lapangan')->insert($data);
    }

    // FUNGSI BARU: Mengambil Ulasan berdasarkan Lapangan
    public function getUlasanByLapangan($id_lapangan)
    {
        $db = \Config\Database::connect();
        return $db->table('ulasan_lapangan')
                  ->where('id_lapangan', $id_lapangan)
                  ->orderBy('tanggal_dibuat', 'DESC')
                  ->get()->getResultArray();
    }
}