<?php

namespace App\Repositories;

use App\Interfaces\TaskRepositoryInterface;
use App\Models\Task;

class TaskRepository implements TaskRepositoryInterface
{
    public function getAll()
    {
        return Task::latest()
            ->orderBy('is_completed', 'asc') // Active first
            ->get();
    }

    public function getById($taskId)
    {
        return Task::findOrFail($taskId);
    }

    public function create(array $details)
    {
        return Task::create($details);
    }

    public function update($taskId, array $newDetails)
    {
        $task = Task::findOrFail($taskId);
        $task->update($newDetails);
        return $task;
    }

    public function delete($taskId)
    {
        Task::destroy($taskId);
    }
}
