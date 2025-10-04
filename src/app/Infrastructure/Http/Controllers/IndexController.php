<?php

namespace App\Infrastructure\Http\Controllers;

use App\Application\Task\Dto\TaskDto;
use App\Application\Task\UseCases\ShowTasks;
use App\Domain\Task\Repositories\TaskRepositoryPort;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class IndexController extends Controller
{

    public function __construct(private readonly TaskRepositoryPort $repository)
    {
    }


    public function index(): Factory|View
    {
        $paginator = new ShowTasks($this->repository)->execute();

        $dtoItems = $this->mapToDto($paginator);
        $dtoPaginator = $this->createDtoPaginator($dtoItems, $paginator);

        return view('tasks.index', ['tasks' => $dtoPaginator]);
    }


    private function mapToDto(LengthAwarePaginator $paginator): Collection
    {
        return $paginator->getCollection()->map(function ($model) {
            return new TaskDto(
                $model->getId()->asInt(),
                $model->getTitle()->asString(),
                $model->getDescription()?->asString(),
                $model->getStatus()->value,
            );
        });
    }


    private function createDtoPaginator(Collection $dtoItems, LengthAwarePaginator $paginator): LengthAwarePaginator
    {
        return new LengthAwarePaginator(
            $dtoItems,
            $paginator->total(),
            $paginator->perPage(),
            $paginator->currentPage(),
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );
    }
}
