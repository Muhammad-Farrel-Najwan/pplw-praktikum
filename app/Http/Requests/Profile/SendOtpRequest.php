<?php

namespace App\Http\Requests\Profile;

use App\Enums\ContactVerificationPurpose;
use App\Enums\OtpChannel;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendOtpRequest extends FormRequest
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
            'pending_value' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            if ($this->input('purpose') !== ContactVerificationPurpose::Change->value) {
                return;
            }

            $value = (string) $this->input('pending_value');

            if ($value === '') {
                $validator->errors()->add('pending_value', 'Nilai baru wajib diisi.');

                return;
            }

            $channel = $this->input('channel');
            $column = $channel === OtpChannel::Email->value ? 'email' : 'phone';

            $exists = User::query()
                ->where($column, $value)
                ->whereKeyNot($this->user()->id)
                ->exists();

            if ($exists) {
                $validator->errors()->add('pending_value', 'Nilai tersebut sudah digunakan akun lain.');
            }
        });
    }
}
