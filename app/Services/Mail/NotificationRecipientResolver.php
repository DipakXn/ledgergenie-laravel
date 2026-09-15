<?php

namespace App\Services\Mail;

use App\Enums\NotificationKey;
use App\Models\NotificationRecipientSetting;
use Illuminate\Support\Facades\Schema;
use Throwable;

class NotificationRecipientResolver
{
    public function admin(NotificationKey|string $notification): string
    {
        $key = $notification instanceof NotificationKey
            ? $notification
            : (NotificationKey::tryFrom($notification) ?? NotificationKey::Default);

        if ($override = $this->storedEmail($key)) {
            return $override;
        }

        if ($key !== NotificationKey::Default && $default = $this->storedEmail(NotificationKey::Default)) {
            return $default;
        }

        $adminAddress = config('mail.admin_address');
        if (filled($adminAddress)) {
            return (string) $adminAddress;
        }

        return (string) config('mail.from.address');
    }

    public function customer(?string $email): ?string
    {
        return filled($email) ? (string) $email : null;
    }

    protected function storedEmail(NotificationKey $key): ?string
    {
        if (! $this->tableReady()) {
            return null;
        }

        return NotificationRecipientSetting::emailFor($key);
    }

    protected function tableReady(): bool
    {
        try {
            return Schema::hasTable('notification_recipient_settings');
        } catch (Throwable) {
            return false;
        }
    }
}
