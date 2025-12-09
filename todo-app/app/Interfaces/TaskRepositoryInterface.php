<?php

namespace App\Interfaces;

interface TaskRepositoryInterface
{
    public function getAll();
    public function getById($taskId);
    public function create(array $details);
    public function update($taskId, array $newDetails);
    public function delete($taskId);
}
