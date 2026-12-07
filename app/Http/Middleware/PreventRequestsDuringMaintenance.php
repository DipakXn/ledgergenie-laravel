<?php

namespace App\Http\Middleware;

use App\Support\Admin\AdminCapabilities;
use Closure;
use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as Middleware;

class PreventRequestsDuringMaintenance extends Middleware
{
    /**
     * @var array<int, string>
     */
    protected $except = [
        'up',
        'lg-admin',
        'lg-admin/*',
    ];

    public function handle($request, Closure $next)
    {
        if ($this->app->maintenanceMode()->active()) {
            $user = $request->user();

            if ($user !== null && AdminCapabilities::allows($user, 'admin.website_settings')) {
                return $next($request);
            }
        }

        return parent::handle($request, $next);
    }
}