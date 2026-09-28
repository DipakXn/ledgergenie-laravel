<?php

namespace App\Services\Calendly;

use App\Models\BookDemoRequest;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CalendlyBookDemoSync
{
    public function __construct(private CalendlySettings $settings) {}

    private const EVENT_URI = '#\Ahttps://api\.calendly\.com/scheduled_events/[A-Za-z0-9_-]{1,80}\z#';

    private const INVITEE_URI = '#\Ahttps://api\.calendly\.com/scheduled_events/[A-Za-z0-9_-]{1,80}/invitees/[A-Za-z0-9_-]{1,80}\z#';

    private const EVENT_TYPE_URI = '#\Ahttps://api\.calendly\.com/event_types/[A-Za-z0-9_-]{1,80}\z#';

    /**
     * @return array{lead: BookDemoRequest, created: bool}
     */
    public function import(string $eventUri, string $inviteeUri, ?string $ipAddress): array
    {
        $this->assertUris($eventUri, $inviteeUri);

        $existing = BookDemoRequest::query()
            ->where('calendly_invitee_uri', $inviteeUri)
            ->first();

        if ($existing) {
            return ['lead' => $existing, 'created' => false];
        }

        $invitee = $this->resource($inviteeUri);
        $event = $this->resource($eventUri);

        if (($invitee['event'] ?? null) !== $eventUri || ($event['uri'] ?? null) !== $eventUri) {
            throw new CalendlyBookingException('Calendly booking URIs did not match.');
        }

        $this->assertBookDemoEvent($event);

        $attributes = $this->attributes($invitee, $event, $inviteeUri, $ipAddress);

        try {
            $lead = BookDemoRequest::create($attributes);
        } catch (UniqueConstraintViolationException) {
            $lead = BookDemoRequest::query()
                ->where('calendly_invitee_uri', $inviteeUri)
                ->first();

            if (! $lead) {
                throw new CalendlyBookingException('Calendly booking could not be saved.', 502);
            }

            return ['lead' => $lead, 'created' => false];
        }

        return ['lead' => $lead, 'created' => true];
    }

    private function assertUris(string $eventUri, string $inviteeUri): void
    {
        if (! preg_match(self::EVENT_URI, $eventUri) || ! preg_match(self::INVITEE_URI, $inviteeUri)) {
            throw new CalendlyBookingException('Calendly booking URI is invalid.');
        }

        if (! str_starts_with($inviteeUri, $eventUri.'/invitees/')) {
            throw new CalendlyBookingException('Calendly booking URI is invalid.');
        }
    }

    /**
     * @param  array<string, mixed>  $event
     */
    private function assertBookDemoEvent(array $event): void
    {
        $eventTypeUri = $event['event_type'] ?? null;

        if (! is_string($eventTypeUri) || ! preg_match(self::EVENT_TYPE_URI, $eventTypeUri)) {
            throw new CalendlyBookingException('Calendly booking is not the demo event.');
        }

        $eventType = $this->resource($eventTypeUri);
        $schedulingUrl = $eventType['scheduling_url'] ?? null;
        $expectedUrl = $this->settings->meetingUrl();

        if (! is_string($schedulingUrl) || ! is_string($expectedUrl) || $schedulingUrl === '' || $expectedUrl === '') {
            throw new CalendlyBookingException('Calendly booking is not the demo event.');
        }

        if ($this->canonicalSchedulingUrl($schedulingUrl) !== $this->canonicalSchedulingUrl($expectedUrl)) {
            throw new CalendlyBookingException('Calendly booking is not the demo event.');
        }
    }

    private function canonicalSchedulingUrl(string $url): string
    {
        $parts = parse_url(trim($url));

        if (! is_array($parts) || ! isset($parts['host'], $parts['path'])) {
            return '';
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) $parts['host']);
        $path = rtrim((string) $parts['path'], '/');

        return $scheme.'://'.$host.$path;
    }

    /**
     * @return array<string, mixed>
     */
    private function resource(string $uri): array
    {
        $token = $this->settings->apiToken();

        if (! is_string($token) || $token === '') {
            throw new CalendlyBookingException('Calendly API token is not configured.', 503);
        }

        $response = Http::withToken($token)
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(10)
            ->withOptions(['allow_redirects' => false])
            ->get($uri);

        if (! $response->successful()) {
            Log::warning('Calendly booking lookup failed', [
                'status' => $response->status(),
            ]);

            $status = match ($response->status()) {
                404 => 422,
                401, 403 => 502,
                default => 502,
            };

            throw new CalendlyBookingException(
                $response->status() === 404
                    ? 'Calendly booking was not found.'
                    : 'Calendly booking lookup failed.',
                $status,
            );
        }

        $resource = $response->json('resource');

        if (! is_array($resource)) {
            throw new CalendlyBookingException('Calendly booking lookup failed.', 502);
        }

        return $resource;
    }

    /**
     * @param  array<string, mixed>  $invitee
     * @param  array<string, mixed>  $event
     * @return array<string, mixed>
     */
    private function attributes(array $invitee, array $event, string $inviteeUri, ?string $ipAddress): array
    {
        $name = trim((string) ($invitee['name'] ?? ''));
        $email = trim((string) ($invitee['email'] ?? ''));

        if ($name === '' || $email === '') {
            throw new CalendlyBookingException('Calendly booking is missing a name or email.');
        }

        $answers = is_array($invitee['questions_and_answers'] ?? null)
            ? $invitee['questions_and_answers']
            : [];
        $used = [];

        $region = $this->takeAnswer($answers, ['region', 'country'], $used);
        $userType = $this->takeAnswer($answers, ['i am'], $used);
        $phone = $this->takeAnswer($answers, ['contact number', 'phone'], $used);
        $company = $this->takeAnswer($answers, ['company'], $used);

        $messageParts = [];

        foreach ($answers as $index => $answer) {
            if (isset($used[$index]) || ! is_array($answer)) {
                continue;
            }

            $value = trim((string) ($answer['answer'] ?? ''));

            if ($value === '') {
                continue;
            }

            $question = trim((string) ($answer['question'] ?? ''));
            $messageParts[] = $question !== '' ? $question."\n".$value : $value;
        }

        $guests = collect($event['event_guests'] ?? [])
            ->pluck('email')
            ->filter(fn ($emailAddress) => is_string($emailAddress) && $emailAddress !== '')
            ->implode(', ');

        if ($guests !== '') {
            $messageParts[] = 'Guests: '.$guests;
        }

        $timezone = is_string($invitee['timezone'] ?? null) && $invitee['timezone'] !== ''
            ? $invitee['timezone']
            : 'UTC';
        $start = Carbon::parse((string) ($event['start_time'] ?? ''))->timezone($timezone);
        $end = Carbon::parse((string) ($event['end_time'] ?? $event['start_time'] ?? ''))->timezone($timezone);
        $preferredTime = $start->format('g:i A').' - '.$end->format('g:i A');

        if (strlen($preferredTime) > 50) {
            $preferredTime = $start->format('g:i A');
        }

        return [
            'region' => $this->limit($region ?: 'Not provided', 100),
            'user_type' => $this->limit($userType ?: 'Not provided', 50),
            'plan' => '',
            'preferred_date' => $start->toDateString(),
            'preferred_time' => $preferredTime,
            'name' => $this->limit($name, 100),
            'email' => $email,
            'company' => $company ? $this->limit($company, 150) : null,
            'phone' => $phone,
            'message' => $messageParts === [] ? null : implode("\n\n", $messageParts),
            'ip_address' => $ipAddress,
            'calendly_invitee_uri' => $inviteeUri,
        ];
    }

    /**
     * @param  array<int, mixed>  $answers
     * @param  array<int, string>  $needles
     * @param  array<int, true>  $used
     */
    private function takeAnswer(array $answers, array $needles, array &$used): ?string
    {
        foreach ($answers as $index => $answer) {
            if (! is_array($answer)) {
                continue;
            }

            $question = strtolower(trim((string) ($answer['question'] ?? '')));

            foreach ($needles as $needle) {
                if (! str_contains($question, $needle)) {
                    continue;
                }

                $used[$index] = true;
                $value = trim((string) ($answer['answer'] ?? ''));

                return $value === '' ? null : $value;
            }
        }

        return null;
    }

    private function limit(string $value, int $length): string
    {
        return mb_substr($value, 0, $length);
    }
}
