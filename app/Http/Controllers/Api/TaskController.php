<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TaskController extends EventScopedController
{
    protected string $model = Task::class;

    protected array $bulkFields = ['status', 'owner_id'];

    protected function rules(?Model $record): array
    {
        return [
            'event_id' => $this->eventRule(),
            'title' => ['required', 'string', 'max:255'],
            'owner_id' => ['nullable', 'integer', Rule::exists('users', 'id')->withoutTrashed()],
            'depends_on_id' => ['nullable', 'integer', Rule::exists('tasks', 'id')->withoutTrashed()],
            'workstream' => ['nullable', 'string', 'max:100'],
            'tags' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(Task::STATUSES)],
            'priority' => ['required', Rule::in(Task::PRIORITIES)],
            'start_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1000-01-01'],
            'due_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1000-01-01', 'after_or_equal:start_on'],
            'is_milestone' => ['boolean'],
        ];
    }

    protected function present(Model $record): array
    {
        return [
            ...$record->only(['id', 'event_id', 'title', 'owner_id', 'depends_on_id', 'workstream', 'tags', 'status', 'priority', 'is_milestone']),
            'start_on' => $record->start_on?->format('Y-m-d'),
            'due_on' => $record->due_on?->format('Y-m-d'),
        ];
    }

    /** A dependency must be in the same event and must not lead back to this task. */
    protected function persist(Model $record, array $data): void
    {
        $dependency = $data['depends_on_id'] ?? null;
        $seen = [];

        while ($dependency !== null && ! isset($seen[$dependency])) {
            $task = Task::find($dependency);

            if ($task === null) {
                break;
            }

            if ($record->exists && $task->id === $record->id) {
                throw ValidationException::withMessages(['depends_on_id' => 'This would make a circular dependency.']);
            }

            if ($task->event_id !== (int) $data['event_id']) {
                throw ValidationException::withMessages(['depends_on_id' => 'Choose a task from the same event.']);
            }

            $seen[$dependency] = true;
            $dependency = $task->depends_on_id;
        }

        parent::persist($record, $data);
    }
}
