<?php

namespace App\Http\Requests;

use App\Rules\TitleUpperCase;
use Illuminate\Foundation\Http\FormRequest;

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
            'title' => ['required', 'min:3', 'max:100', 'unique:posts,title', new TitleUpperCase],
            'description' => ['required','min:5'],
            'user_id' => ['required', 'exists:users,id'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'], 
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'The title is required.',
            'title.unique' => 'The title must be unique.',
            'description.required' => 'The description is required.',
            'user_id.exists' => 'The selected user does not exist.',

            'description.min'=> 'The description must be at least 5 characters.',
            'title.min'=> 'The title must be at least 3 characters',
            'title.max'=> 'The title may not be greater than 100 characters.',
            'user_id.required' => 'The user is required.',
            'description.max'=> 'The description may not be greater than 1000 characters.',
            'description.string'=> 'The description must be a string.',
            'title.string'=> 'The title must be a string.',
            'image.image' => 'The image must be an image file.',
            
        ];
    } 
}
