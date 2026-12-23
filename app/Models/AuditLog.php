<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AuditLog extends Model
{
    protected $table = 'audit_logs';

    protected $fillable = ['users_id', 'audit_type', 'audit_description'];

    /**
     * Write one audit entry, tagged with the request's IP address.
     * Never pass passwords or tokens in the description.
     */
    public static function record(string $type, string $description, ?int $userId = null): void
    {
        static::create([
            'users_id' => $userId ?? auth()->id(),
            'audit_type' => $type,
            'audit_description' => Str::limit($description, 500).' (IP: '.request()->ip().')',
        ]);
    }
}