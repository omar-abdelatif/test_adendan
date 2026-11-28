<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $member_id
 * @property string $type
 * @property string $title
 * @property string $body
 * @property array<string, string>|null $data
 * @property Carbon|null $read_at
 * @property Carbon $created_at
 */
class MemberNotification extends Model
{
    protected $fillable = ['member_id', 'type', 'title', 'body', 'data', 'read_at'];

    protected $casts = [
        'member_id' => 'integer',
        'data' => 'array',
        'read_at' => 'datetime',
    ];
}
