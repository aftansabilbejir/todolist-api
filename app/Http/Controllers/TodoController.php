<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTodoRequest;
use App\Http\Requests\UpdateTodoRequest;
use App\Services\TodoService;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function __construct(protected TodoService $service) {}

    public function index(Request $request)
    {
        $categoryId = $request->query('category_id');
        return response()->json(
            $this->service->getTodosForUser($request->user()->id, $categoryId)
        );
    }

    public function store(StoreTodoRequest $request)
    {
        $todo = $this->service->createTodo($request->validated(), $request->user()->id);
        return response()->json($todo, 201);
    }

    public function show(Request $request, $id)
    {
        $todo = $this->service->getTodoForUser($id, $request->user()->id);

        if (!$todo) {
            return response()->json(['message' => 'Kegiatan tidak ditemukan'], 404);
        }
        return response()->json($todo);
    }

    public function update(UpdateTodoRequest $request, $id)
    {
        $todo = $this->service->updateTodo($id, $request->validated(), $request->user()->id);

        if (!$todo) {
            return response()->json(['message' => 'Kegiatan tidak ditemukan'], 404);
        }
        return response()->json($todo);
    }

    public function destroy(Request $request, $id)
    {
        $deleted = $this->service->deleteTodo($id, $request->user()->id);

        if (!$deleted) {
            return response()->json(['message' => 'Kegiatan tidak ditemukan'], 404);
        }
        return response()->json(['message' => 'Kegiatan berhasil dihapus']);
    }
}