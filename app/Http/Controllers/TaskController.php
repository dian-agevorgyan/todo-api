<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    public function __construct(protected TaskService $taskService)
    {
    }

    public function index(
        Request $request
    ): AnonymousResourceCollection
    {
        $query = Task::query()->where('user_id', $request->user()->id);

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        return TaskResource::collection($query->latest('id')->paginate(10));
    }

    public function store(
        StoreTaskRequest $request
    ): TaskResource
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $task = $this->taskService->create($data);

        return new TaskResource($task);
    }

    public function show(
        Task $task
    ): TaskResource
    {
        $this->authorizeTask($task);
        return new TaskResource($task);
    }

    public function update(
        UpdateTaskRequest $request,
        Task              $task
    ): TaskResource
    {
        $this->authorizeTask($task);
        $task = $this->taskService->update($task, $request->validated());

        return new TaskResource($task);
    }

    public function destroy(
        Task $task
    ): Response
    {
        $this->authorizeTask($task);
        $this->taskService->delete($task);
        return response()->noContent();
    }

    private function authorizeTask(
        Task $task): void
    {
        abort_unless($task->user_id === auth()->id(), 403);
    }
}
