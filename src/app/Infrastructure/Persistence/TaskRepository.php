<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Task\Entities\RegisteredTask;
use App\Domain\Task\Entities\UnpersistedTask;
use App\Domain\Task\Repositories\TaskRepositoryPort;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use App\Infrastructure\Persistence\Models\Task as EloquentTaskModel;
use Illuminate\Pagination\LengthAwarePaginator;


class TaskRepository implements TaskRepositoryPort
{

    private const string SORT = 'desc';
    private const int MAX_ITEMS_PER_PAGE = 10;


    public function findById(Id $id): ?RegisteredTask
    {
        $model = EloquentTaskModel::find($id->asInt());
        if (!$model) {
            return null;
        }

        return RegisteredTask::rehydrate(
            Id::fromInt($model->id),
            Title::fromString($model->title),
            $this->getDescription($model),
            TaskStatus::tryFrom($model->status)
        );
    }


    public function getAll(): LengthAwarePaginator
    {
        $paginator = EloquentTaskModel::orderBy('created_at', self::SORT)
            ->paginate(self::MAX_ITEMS_PER_PAGE);

        $entities = $paginator->getCollection()->map(function ($model) {
            return RegisteredTask::rehydrate(
                Id::fromInt($model->id),
                Title::fromString($model->title),
                $this->getDescription($model),
                TaskStatus::tryFrom($model->status)
            );
        });

        $paginator->setCollection($entities);

        return $paginator;
    }


    public function create(UnpersistedTask $task): void
    {
        EloquentTaskModel::create(
            [
                'title' => $task->getTitle()->asString(),
                'description' => $task->getDescription()?->asString(),
                'status' => $task->getStatus()->value,
            ]
        );
    }


    public function delete(Id $id): void
    {
        $task = EloquentTaskModel::findOrFail($id->asInt());
        $task->delete();
    }


    public function changeStatus(Id $id, TaskStatus $taskStatus): void
    {
        EloquentTaskModel::where('id', $id->asInt())
            ->update([
                'status' => $taskStatus->value,
            ]);
    }


    public function update(Id $id, UnpersistedTask $task): void
    {
        EloquentTaskModel::where('id', $id->asInt())
            ->update([
                'title' => $task->getTitle()->asString(),
                'description' => $task->getDescription()?->asString(),
            ]);
    }


    private function getDescription(object $model): ?Description
    {
        if ($model->description !== null) {
            return Description::fromString($model->description);
        }

        return null;
    }
}
