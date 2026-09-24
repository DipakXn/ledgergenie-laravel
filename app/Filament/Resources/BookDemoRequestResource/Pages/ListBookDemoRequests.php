<?php

namespace App\Filament\Resources\BookDemoRequestResource\Pages;

use App\Filament\Resources\BookDemoRequestResource;
use App\Filament\Resources\BookDemoRequestResource\Widgets\BookDemoRequestStats;
use App\Models\BookDemoRequest;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListBookDemoRequests extends ListRecords
{
    protected static string $resource = BookDemoRequestResource::class;

    public function getSubheading(): string | Htmlable | null
    {
        return 'Demo bookings submitted from the website.';
    }

    /**
     * @return int | array<string, int | null>
     */
    public function getHeaderWidgetsColumns(): int | array
    {
        return 4;
    }

    /**
     * @return array<class-string>
     */
    protected function getHeaderWidgets(): array
    {
        return [
            BookDemoRequestStats::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_csv')
                ->label('Export to CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(function (): StreamedResponse {
                    $headers = [
                        'Content-Type'        => 'text/csv',
                        'Content-Disposition' => 'attachment; filename="book_demo_requests_' . date('Y-m-d_H-i-s') . '.csv"',
                    ];

                    $callback = function () {
                        $file = fopen('php://output', 'w');

                        // UTF-8 BOM for Excel compatibility
                        fputs($file, "\xEF\xBB\xBF");

                        // CSV Header Row
                        fputcsv($file, [
                            'ID',
                            'Name',
                            'Email',
                            'User Type',
                            'Plan',
                            'Region',
                            'Preferred Date',
                            'Preferred Time',
                            'Company',
                            'Phone',
                            'Message',
                            'IP Address',
                            'Status',
                            'Source',
                            'Submitted At',
                        ]);

                        BookDemoRequest::query()
                            ->orderBy('created_at', 'desc')
                            ->chunk(100, function ($requests) use ($file) {
                                foreach ($requests as $req) {
                                    fputcsv($file, [
                                        $req->id,
                                        $req->name,
                                        $req->email,
                                        $req->user_type,
                                        $req->plan,
                                        $req->region,
                                        $req->preferred_date ? $req->preferred_date->format('Y-m-d') : '',
                                        $req->preferred_time,
                                        $req->company ?? '',
                                        $req->phone ?? '',
                                        $req->message ?? '',
                                        $req->ip_address ?? '',
                                        $req->is_read ? 'Read' : 'Unread',
                                        filled($req->calendly_invitee_uri) ? 'Calendly' : 'Website form',
                                        $req->created_at ? $req->created_at->format('Y-m-d H:i:s') : '',
                                    ]);
                                }
                            });

                        fclose($file);
                    };

                    return response()->stream($callback, 200, $headers);
                }),
        ];
    }
}
