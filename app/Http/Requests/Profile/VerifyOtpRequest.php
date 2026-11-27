<?php

namespace App\Http\Requests\Profile;

use App\Enums\ContactVerificationPurpose;
use App\Enums\OtpChannel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifyOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'channel' => ['required', Rule::enum(OtpChannel::class)],
            'purpose' => ['required', Rule::enum(ContactVerificationPurpose::class)],
            'code' => ['required', 'digits:6'],
        ];
    }
}
