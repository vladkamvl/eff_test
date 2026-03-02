<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class TaskController extends Controller
{
    #[OA\Get(
        path: '/api/tasks',
        tags: ['Задачи'],
        summary: 'Получить список задач',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Список задач',
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Task'))
            ),
        ]
    )]
    public function index(): JsonResponse
    {
        $tasks = Task::query()->latest()->get();

        return response()->json($tasks);
    }

    #[OA\Post(
        path: '/api/tasks',
        tags: ['Задачи'],
        summary: 'Создать задачу',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/TaskInput')
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Задача создана',
                content: new OA\JsonContent(ref: '#/components/schemas/Task')
            ),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
        ]
    )]
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = Task::query()->create($request->validated());

        return response()->json($task, 201);
    }

    #[OA\Get(
        path: '/api/tasks/{task}',
        tags: ['Задачи'],
        summary: 'Получить одну задачу',
        parameters: [
            new OA\Parameter(name: 'task', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Данные задачи',
                content: new OA\JsonContent(ref: '#/components/schemas/Task')
            ),
            new OA\Response(response: 404, description: 'Задача не найдена'),
        ]
    )]
    public function show(Task $task): JsonResponse
    {
        return response()->json($task);
    }

    #[OA\Put(
        path: '/api/tasks/{task}',
        tags: ['Задачи'],
        summary: 'Обновить задачу',
        parameters: [
            new OA\Parameter(name: 'task', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/TaskInput')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Задача обновлена',
                content: new OA\JsonContent(ref: '#/components/schemas/Task')
            ),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
            new OA\Response(response: 404, description: 'Задача не найдена'),
        ]
    )]
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $task->update($request->validated());

        return response()->json($task);
    }

    #[OA\Delete(
        path: '/api/tasks/{task}',
        tags: ['Задачи'],
        summary: 'Удалить задачу',
        parameters: [
            new OA\Parameter(name: 'task', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Задача удалена'),
            new OA\Response(response: 404, description: 'Задача не найдена'),
        ]
    )]
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->noContent();
    }
}