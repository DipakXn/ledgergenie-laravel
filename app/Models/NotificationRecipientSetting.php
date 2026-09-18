<?php

namespace App\Models;

use App\Enums\NotificationKey;
use Illuminate\Database\Eloquent\Model;

class NotificationRecipientSetting extends Model
{
    protected $fillable = [
        'notification_key',
        'email',
        'label',
    ];

    protected function casts(): array
    {
        return [
            'notification_key' => NotificationKey::class,
        ];
    }

    public static function emailFor(NotificationKey $key): ?string
    {
        $email = static::query()
            ->where('notification_key', $key->value)
            ->value('email');

        return filled($email) ? (string) $email : null;
    }
}
