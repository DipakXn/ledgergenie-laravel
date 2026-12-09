<?php

namespace App\Services\Admin;

use App\Filament\Resources\BookDemoRequestResource;
use App\Filament\Resources\ContactLeadResource;
use App\Filament\Resources\SignInRequestResource;
use App\Filament\Resources\SubscriberResource;
use App\Models\BookDemoRequest;
use App\Models\ContactLead;
use App\Models\SignInRequest;
use App\Models\User;
use App\Modules\Newsletter\Models\Subscriber;
use App\Support\Admin\AdminCapabilities;
use App\Support\Admin\FilamentAdminPanel;
use Illuminate\Support\Facades\Cache;

class CrmUnreadCountsService
{
    private const CACHE_SECONDS = 60;

    public function totalUnreadFor(User $user): int
    {
        return array_sum(array_column($this->itemsFor($user), 'count'));
    }

    /**
     * @return array<int, array{label: string, url: string, count: int}>
     */
    public function itemsFor(User $user): array
    {
        $items = [];

        if (AdminCapabilities::allows($user, 'crm.contact_leads')) {
            $items[] = [
                'label' => 'Contact leads',
                'url' => FilamentAdminPanel::url(fn () => ContactLeadResource::getUrl()),
                'count' => $this->rememberCount($user, 'contact_leads', fn () => ContactLead::query()->unread()->count()),
            ];
        }

        if (AdminCapabilities::allows($user, 'crm.sign_in_requests')) {
            $items[] = [
                'label' => 'Sign-in requests',
                'url' => FilamentAdminPanel::url(fn () => SignInRequestResource::getUrl()),
                'count' => $this->rememberCount($user, 'sign_in_requests', fn () => SignInRequest::query()->unread()->count()),
            ];
        }

        if (AdminCapabilities::allows($user, 'crm.book_demo_requests')) {
            $items[] = [
                'label' => 'Book demo requests',
                'url' => FilamentAdminPanel::url(fn () => BookDemoRequestResource::getUrl()),
                'count' => $this->rememberCount($user, 'book_demo_requests', fn () => BookDemoRequest::query()->unread()->count()),
            ];
        }

        if (AdminCapabilities::allows($user, 'crm.subscribers')) {
            $items[] = [
                'label' => 'Subscribers',
                'url' => FilamentAdminPanel::url(fn () => SubscriberResource::getUrl()),
                'count' => $this->rememberCount($user, 'subscribers', fn () => Subscriber::query()->unread()->count()),
            ];
        }

        return $items;
    }

    /**
     * @param  callable(): int  $counter
     */
    private function rememberCount(User $user, string $key, callable $counter): int
    {
        return (int) Cache::remember(
            sprintf('frontend_admin_toolbar.crm_unread.%s.%s', $user->getKey(), $key),
            self::CACHE_SECONDS,
            $counter,
        );
    }
}