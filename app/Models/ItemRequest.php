<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemRequest extends Model
{
    protected $guarded = [];
    protected $casts = ['tanggal' => 'date', 'decided_at' => 'datetime'];

    public function item() { return $this->belongsTo(Item::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function decider() { return $this->belongsTo(User::class, 'decided_by'); }

    public function statusLabel(): string
    {
        return ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'][$this->status] ?? $this->status;
    }
}
