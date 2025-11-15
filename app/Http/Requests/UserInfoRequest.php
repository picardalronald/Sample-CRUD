<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserInfoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'gender' => 'required',
            'address' => 'required',
            'email' => 'required|unique:userinfos,email',
            'phone' => 'required|string|digits:11',
        ];
    }

    public function validated($key = null, $default = null)
    {
        $user = parent::validated();

        return $user;
    }
}
