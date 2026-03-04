<?php

namespace App\Models;

use CodeIgniter\Model;

class UlasanModel extends Model
{
    protected $table            = 'ulasan';
    protected $primaryKey       = 'id_ulasan'; 

    protected $allowedFields    = [
        'user_id', 
        'rating', 
        'created_at', 
        'media_path', 
        'media_type', 
        'komentar', 
        'target_type', 
        'target_id'   
    ];

    protected $useTimestamps    = true; 
    protected $createdField     = 'created_at';
    protected $updatedField     = ''; 

    public function getUlasanLengkap()
    {
        return $this->select('ulasan.*, users.username, users.user_image')
                    ->join('users', 'users.id = ulasan.user_id')
                    ->orderBy('ulasan.created_at', 'DESC')
                    ->findAll();
    }

    public function getRating($productId)
    {
        $query = $this->db->table('ulasan')
             ->select('AVG(rating) as avg_rating, COUNT(*) as total')
             ->where('target_type', 'produk') 
             ->where('target_id', $productId)
             ->get()
             ->getRowArray();

        if (!$query) {
            return ['avg_rating' => 0, 'total' => 0];
        }

        return [
            'avg_rating' => number_format((float)($query['avg_rating'] ?? 0), 1),
            'total'      => $query['total'] ?? 0
        ];
    }
}