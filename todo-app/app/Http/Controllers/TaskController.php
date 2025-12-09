<?php

namespace App\Http\Controllers;

use App\Interfaces\TaskRepositoryInterface;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected $taskRepository;

    public function __construct(TaskRepositoryInterface $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    public function index()
    {
        return $this->taskRepository->getAll();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date'
        ]);

        $task = $this->taskRepository->create($validated);

        return response()->json($task, 201);
    }

    public function show(string $id)
    {
        return $this->taskRepository->getById($id);
    }

    public function update(Request $request, string $id)
    {
        // Validation remains in controller (it's HTTP logic)
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'sometimes|required|in:low,medium,high',
            'due_date' => 'nullable|date',
            'status' => 'sometimes|required|in:pending,in_progress,completed'
        ]);

        $task = $this->taskRepository->update($id, $validated);

        return response()->json($task);
    }

    public function destroy(string $id)
    {
        $this->taskRepository->delete($id);

        return response()->json(null, 204);
    }
}
