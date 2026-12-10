<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $guarded = [];

    public function isLow(): bool { return $this->stok <= $this->minimum_stok; }
}
