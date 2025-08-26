<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table = 'events';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'name', 'category', 'location', 'date',
        'start_time', 'end_time', 'price', 'poster', 'description'
    ];
}
