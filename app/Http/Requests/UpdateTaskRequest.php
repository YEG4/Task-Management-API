<?php

namespace App\Http\Requests;

use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Validator;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->task);
    }

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Resource not found',
        ], 404));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'min:5'],
            'description' => ['sometimes', 'nullable', 'min:10', 'string'],
            'status' => ['sometimes', 'string', 'in:done,archived,in_progress,draft'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->task->status === TaskStatus::ARCHIVED) {
                    if ($this->input('status') !== 'in_progress') {
                        $validator->errors()->add('status', ' Archived tasks must be changed to `in_progress` first.');
                    }
                }

            },
            function (Validator $validator) {
                if ($this->input('status') === 'done') {
                    if (! $this->task->comments()->exists()) {
                        $validator->errors()->add('message', 'Cannot mark the task done without any comments.');
                    }
                }

            },
        ];
    }
}
