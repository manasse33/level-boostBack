<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class UpdateProfileRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->id === $this->route('profile')->user_id ||
               in_array($this->user()->role, ['admin', 'cm']);
    }

    public function rules()
    {
        return [
            'title' => 'sometimes|string|max:255|unique:profiles,title,' . $this->route('profile')->id,
            'description' => 'sometimes|string|min:50',
            'category' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
            'social_links' => 'nullable|array',
            'status' => 'sometimes|in:draft,active,paused,archived',
        ];
    }
}