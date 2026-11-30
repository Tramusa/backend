<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComputerServiceOrder extends Model
{
    use HasFactory;

    protected $table = 'computer_service_orders';
    
    protected $fillable = [
        'area',
        'equipment',
        'equipment_model',
        'equipment_user',
        'equipment_observations',
        'status',
        'authorized_by',
        'authorized_at',
        'responsible_id',
        'started_by',
        'started_at',
        'finished_by',
        'finished_at',
        'summary',
        'materials',
        'observations',
        'created_by',
    ];

    protected $casts = [
        'status' => 'integer',
        'authorized_at' => 'datetime',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function activities()
    {
        return $this->hasMany(ComputerServiceOrderActivity::class, 'service_order_id');
    }

    public function authorizer()
    {
        return $this->belongsTo(User::class, 'authorized_by');
    }

    // Técnico asignado al mantenimiento
    public function responsible()
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    public function starter()
    {
        return $this->belongsTo(User::class, 'started_by');
    }

    public function finalizer()
    {
        return $this->belongsTo(User::class, 'finished_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
