<?php

namespace App\Infrastructure\Http\Controllers;

use App\Application\Task\UseCases\ShowTasks;
use App\Domain\Task\Repositories\TaskRepositoryPort;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class IndexController extends Controller
{

    public function __construct(private readonly TaskRepositoryPort $repository)
    {
    }


    public function index(): Factory|View
    {
        $tasks = new ShowTasks($this->repository)->execute();

        return view('tasks.index', compact('tasks'));
    }
}
