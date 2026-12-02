<?php
namespace App\Models;
use App\Models\BookingModel;

class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'id';
    protected $allowFields = [
        'username',
        'title',
        'booking_date',
        'notes',
        'status',
        'created_at'
        ];
        protected $useTimestamps = false;
}
?>