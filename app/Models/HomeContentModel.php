<?php

namespace App\Models;

use CodeIgniter\Model;

class HomeContentModel extends Model
{
    protected $table = 'home_content'; 
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'hero_title', 'hero_desc', 'hero_bg', 
        'about_title', 'about_desc', 'about_image',
        'promo_1', 'promo_2', 'promo_3', 'promo_4', 'promo_5', 'promo_6'
    ];
}