<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComputerServiceOrderActivity extends Model
{
    use HasFactory;

    protected $table = 'computer_service_order_activities';

    protected $fillable = [
        'service_order_id',
        'concentrate_id',
        'description',
        'observations',
        'completed',
    ];

    protected $casts = [
        'completed' => 'boolean',
    ];

    public function serviceOrder()
    {
        return $this->belongsTo(ComputerServiceOrder::class, 'service_order_id');
    }

    public function concentrate()
    {
        return $this->belongsTo(MaintenanceGeneralConcentrate::class, 'concentrate_id');
    }
}
