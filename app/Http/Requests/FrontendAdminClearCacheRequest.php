<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Support\Admin\AdminCapabilities;
use Illuminate\Foundation\Http\FormRequest;

class FrontendAdminClearCacheRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User
            && $user->isActive()
            && AdminCapabilities::allows($user, 'admin.website_settings_maintenance');
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [];
    }
}