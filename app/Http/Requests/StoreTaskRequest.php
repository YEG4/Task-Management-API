<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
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
            'title' => ['required', 'min:5'],
            'description' => ['required', 'string', 'min:10'],
            'status' => ['sometimes', 'string', 'in:done,archived,in_progress,draft'],
            'assignee_id' => ['sometimes', 'exists:users,id'],
            'project_id' => ['required', 'integer', Rule::exists('project_user', 'project_id')->where(function ($query) {
                // Must be the one who created it
                return $query->where('user_id', $this->user()->id)
                    ->where('role', 'admin');
            })],
        ];
    }
}
