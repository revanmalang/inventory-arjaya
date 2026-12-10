<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    const UPDATED_AT = null;
    protected $guarded = [];

    public function user() { return $this->belongsTo(User::class); }

    public static function record(string $action, string $description, ?int $userId = null): void
    {
        try {
            static::create([
                'user_id' => $userId ?? auth()->id(),
                'action' => $action,
                'description' => mb_substr($description, 0, 500),
                'ip' => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
