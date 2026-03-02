<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(version: '1.0.0', title: 'API списка задач', description: 'REST API для управления задачами')]
#[OA\Server(url: 'http://127.0.0.1:8000', description: 'Локальный сервер')]
#[OA\Tag(name: 'Задачи', description: 'CRUD-операции для задач')]
#[OA\Schema(
    schema: 'Task',
    type: 'object',
    required: ['id', 'title', 'status', 'created_at', 'updated_at'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'title', type: 'string', example: 'Купить молоко'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: '2 литра, 3.2%'),
        new OA\Property(property: 'status', type: 'string', enum: ['pending', 'in_progress', 'completed'], example: 'pending'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ]
)]
#[OA\Schema(
    schema: 'TaskInput',
    type: 'object',
    required: ['title', 'status'],
    properties: [
        new OA\Property(property: 'title', type: 'string', maxLength: 255, example: 'Купить молоко'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: '2 литра, 3.2%'),
        new OA\Property(property: 'status', type: 'string', enum: ['pending', 'in_progress', 'completed'], example: 'pending'),
    ]
)]
class OpenApiSpec
{
}