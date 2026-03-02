<?php

namespace App\Http\Requests;

use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UpdateTaskRequest',
    type: 'object',
    required: ['title', 'status'],
    properties: [
        new OA\Property(property: 'title', type: 'string', maxLength: 255, example: 'Купить молоко'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: '2 литра, 3.2%'),
        new OA\Property(property: 'status', type: 'string', enum: ['pending', 'in_progress', 'completed'], example: 'pending'),
    ]
)]
class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::enum(TaskStatus::class)],
        ];
    }
}