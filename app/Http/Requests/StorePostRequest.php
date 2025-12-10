<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class StorePostRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'profile_id' => 'required|exists:profiles,id',
            'type' => 'required|in:image,video,carousel,story,article',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'media' => 'nullable|array',
            'media.*.url' => 'required|url',
            'media.*.type' => 'required|in:image,video',
            'platform' => 'nullable|array',
            'platform.*' => 'in:facebook,instagram,linkedin,tiktok,youtube,twitter',
            'scheduled_at' => 'nullable|date|after:now',
        ];
    }
}