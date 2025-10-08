<?php

namespace App\Http\Requests;

use App\Services\Beast\DTO\CreateBeastDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class CreateBeastRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cage_id' => 'integer|exists:cages,id',
            'species' => 'string|required',
            'name' => 'string|required',
            'age' => 'integer|required',
            'description' => 'string',
            'image' => 'image',
        ];
    }

    public function getData(): CreateBeastDTO
    {
        return new CreateBeastDTO(
            $this->input('cage_id'),
            $this->input('species'),
            $this->input('name'),
            $this->input('age'),
            $this->input('description'),
            $this->file('image')
        );
    }

}
