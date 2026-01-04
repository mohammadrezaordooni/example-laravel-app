<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostStoreRequest extends FormRequest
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
            'user_id' => 'sometimes|exists:users,id',
            'title'=>'required|string|min:5|max:255',
            'slug'=>['required','string','max:255',
                    Rule::unique('posts')->ignore($this->route('post'))
                ],
            'content'=>'required|string|min:100',
            'status'=>'required|in:draft,published,archived,pending_review',
            'visibility'=>'required|in:public,private,password_protected'
        ];
    }

    public function messages()
    {
        return parent::messages();
    }

    protected function prepareForValidation(): void
    {
        // Set default values
        $this->merge([
            'user_id' => auth()->id(),
        ]);
    }
}
