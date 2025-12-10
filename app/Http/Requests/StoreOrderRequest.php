<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class StoreOrderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'profile_id' => 'required|exists:profiles,id',
            'package_id' => 'required|exists:packages,id',
            'add_ons' => 'nullable|array',
            'add_ons.*' => 'in:extra_visual,extra_video_30s,extra_video_long,photo_session,ad_setup,landing_page,audit',
            'notes' => 'nullable|string|max:1000',
            'payment_method' => 'nullable|in:mobile_money,bank_transfer,card,cash',
        ];
    }

    public function messages()
    {
        return [
            'profile_id.required' => 'Veuillez sélectionner un profil',
            'package_id.required' => 'Veuillez sélectionner un pack',
            'profile_id.exists' => 'Le profil sélectionné n\'existe pas',
            'package_id.exists' => 'Le pack sélectionné n\'existe pas',
        ];
    }
}