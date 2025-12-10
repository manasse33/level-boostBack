<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class StoreProfileRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'type' => 'required|in:artist,entrepreneur,startup,freelance,influencer,event,association,business',
            'title' => 'required|string|max:255|unique:profiles,title',
            'description' => 'required|string|min:50',
            'category' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
            'social_links' => 'nullable|array',
            'social_links.facebook' => 'nullable|url',
            'social_links.instagram' => 'nullable|url',
            'social_links.linkedin' => 'nullable|url',
            'social_links.tiktok' => 'nullable|url',
            'social_links.youtube' => 'nullable|url',
            'logo' => 'nullable|image|max:5120',
            'cover_image' => 'nullable|image|max:10240',
        ];
    }
}