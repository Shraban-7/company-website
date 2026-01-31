<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectCreateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:100'],
            'phone' => ['required', 'string', 'max:16'],
            'company_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:300'],
            'budget_range' => ['required', 'string'],
            'start_within' => ['required', 'string'],
            'project_type' => ['required', 'string'],
            'country' => ['required', 'string'],
            'needed_within' => ['required', 'string'],
            'tags' => ['required', 'string', 'max:500'],
            'has_hosting' => ['required', 'string', 'in:0,1'],
            'has_domain' => ['required', 'string', 'in:0,1'],
            'has_content' => ['required', 'string', 'in:0,1'],
            'has_logo' => ['required', 'string', 'in:0,1'],
            'details' => ['required', 'string', 'max:1000'],
            'project_files' => ['mimes:doc,docx,pdf', 'max:5000']
        ];
    }
}
