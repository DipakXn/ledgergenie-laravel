<div
    @class([
        'lg-smtp-status-banner',
        'lg-smtp-status-banner--active' => $enabled,
        'lg-smtp-status-banner--env' => ! $enabled,
    ])
>
    <span class="lg-smtp-status-banner__dot" aria-hidden="true"></span>
    <span class="lg-smtp-status-banner__label">
        {{ $enabled ? 'Dynamic SMTP Active' : 'Using Environment Configuration' }}
    </span>
    @if (! empty($summary))
        <span class="lg-smtp-status-banner__summary">{{ $summary }}</span>
    @endif
</div>
