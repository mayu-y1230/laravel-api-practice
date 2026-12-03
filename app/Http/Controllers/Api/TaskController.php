<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;


class TaskController extends Controller
{
    public function index()
    {
        // user_id = 1　のタスクを取得
        $tasks = Task::where('user_id', 1)->get();

        return TaskResource::collection($tasks);
    }

    public function store(Request $request)
    {
        //バリデーション
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        // タスクを作成
        $data = array_merge($validated, [
        'user_id' => 1,
        'status' => 'pending',
        ]);

        $task = Task::create($data);

        return (new TaskResource($task))
            ->additional(['message' => 'タスクを作成しました'])->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        // データベースから特定のタスクを取得
        $task = Task::where('user_id', 1)->find($id);

        if(!$task) {
            return response()->json([
                'message' => 'タスクが見つかりません',
                'error_code' => 'TASK_NOT_FOUND'
            ], 404);
        }

        return new TaskResource($task);
    }

    public function update(Request $request, string $id)
    {
        // タスクを取得
        $task = Task::where('user_id', 1)->find($id);

        // タスクが見つからない場合
        if (!$task) {
            return response()->json([
                'message' => 'タスクが見つかりません',
                'error_code' => 'TASK_NOT_FOUND'
            ], 404);
        }

        // バリデーション
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|required|in:pending,in_progress,completed',
            'due_date' => 'nullable|date',
        ]);

        // タスクを更新
        $task->update($validated);

        return (new TaskResource($task))
            ->additional(['message'=> 'タスクを更新しました']);
    }

    public function destroy(string $id)
    {
        // タスクを取得
        $task = Task::where('user_id', 1)->find($id);

        // タスクが見つからない場合
        if (!$task) {
            return response()->json([
                'message' => 'タスクが見つかりません',
                'error_code' => 'TASK_NOT_FOUND'
            ], 404);
        }

        // タスクを削除
        $task->delete();

        return response()->json(null, 204);
    }
}
