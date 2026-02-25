<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Title' => ['required', 'string', 'max:250'],
            'Content' => ['required', 'string'],
            'Image' => ['nullable', 'string', 'max:500'],
            'DepartmentID' => ['required', 'integer', 'exists:Department,DepartmentID'],
            'ProfessionID' => ['nullable', 'integer', 'exists:Profession,ProfessionID'],
            'NewsTypeID' => ['required', 'integer', 'exists:NewsType,NewsTypeID'],
            'CreatedBy' => ['required', 'integer', 'exists:User,UserID'],
            'Status' => ['nullable', 'integer', 'in:0,1'],
        ];
    }
}
