<?php

namespace App\Models;

use App\Enums\EmailLogStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    protected $fillable = [
        'subject',
        'recipient',
        'sender',
        'status',
        'mailer',
        'smtp_host',
        'smtp_port',
        'encryption',
        'connection_summary',
        'error_message',
        'body',
        'mailable',
        'resend_context',
    ];

    protected function casts(): array
    {
        return [
            'status' => EmailLogStatus::class,
            'smtp_port' => 'integer',
            'resend_context' => 'array',
        ];
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $inner) use ($term) {
            $inner->where('subject', 'like', '%'.$term.'%')
                ->orWhere('recipient', 'like', '%'.$term.'%');
        });
    }

    public function canResend(): bool
    {
        $context = $this->resend_context ?? [];

        if (($context['type'] ?? null) === 'test') {
            return filled($this->recipient) && filled($context['subject'] ?? $this->subject);
        }

        if (filled($context['model'] ?? null) && filled($context['id'] ?? null)) {
            $model = $context['model'];

            return class_exists($model) && $model::query()->whereKey($context['id'])->exists();
        }

        return false;
    }
}
