<?php

namespace App\Http\Requests;

class StoreTaskRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'description' => 'nullable|string',
            'status' => 'in:new,in_progress,done'
        ];
    }
}
