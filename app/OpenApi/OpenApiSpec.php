<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(version: '1.0.0', title: 'API списка задач', description: 'REST API для управления задачами')]
#[OA\Server(url: L5_SWAGGER_CONST_HOST, description: 'Сервер API')]
#[OA\Tag(name: 'Задачи', description: 'CRUD-операции для задач')]
class OpenApiSpec
{
}