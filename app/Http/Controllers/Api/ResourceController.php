<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

/**
 * Shared list, create, update, bulk update and delete behaviour. Field names are the
 * same in present() and rules(), so a partial update is validated as a whole record.
 * Bulk calls act on exactly the IDs sent, all or nothing.
 *
 * Writes to one resource run one at a time. Several rules read other rows before writing
 * (the next document number, the last administrator, the primary contact), so two writes
 * at the same moment could both pass the check, or lock each other out in the database.
 */
abstract class ResourceController extends Controller
{
    /** A lock is released after this long even if the request that took it died. */
    private const int LOCK_SECONDS = 30;

    /** How long a write waits for the one before it. */
    private const int WAIT_SECONDS = 10;

    /** @var class-string<Model> */
    protected string $model;

    protected string $writeAbility = 'write';

    protected string $deleteAbility = 'delete-records';

    /** @var list<string> Fields a bulk update may change. */
    protected array $bulkFields = [];

    /** @return array<string, mixed> */
    abstract protected function rules(?Model $record): array;

    /** @return array<string, mixed> */
    abstract protected function present(Model $record): array;

    /** @return array<string, string> Readable names for validation messages. */
    protected function attributeNames(): array
    {
        return [];
    }

    protected function query(): Builder
    {
        return $this->model::query();
    }

    /** @param array<string, mixed> $data */
    protected function persist(Model $record, array $data): void
    {
        $record->fill($data)->save();
    }

    /** Runs inside the transaction after changes; throw to roll everything back. */
    protected function verify(): void {}

    /** @param Collection<int, Model> $records */
    protected function guardDelete(Collection $records): void {}

    public function index(): JsonResponse
    {
        return response()->json(['data' => $this->query()->orderBy('id')->get()->map(fn (Model $record): array => $this->present($record))]);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize($this->writeAbility);
        $data = Validator::make($request->all(), $this->rules(null), attributes: $this->attributeNames())->validate();

        $record = $this->oneAtATime(function () use ($data): Model {
            $record = new $this->model;
            $this->persist($record, $data);
            $this->verify();

            return $record;
        });

        return response()->json(['data' => $this->present($record->refresh())], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        Gate::authorize($this->writeAbility);

        $record = $this->oneAtATime(function () use ($request, $id): Model {
            $record = $this->query()->findOrFail($id);
            $this->apply($record, $request->all());
            $this->verify();

            return $record;
        });

        return response()->json(['data' => $this->present($record->refresh())]);
    }

    public function bulkUpdate(Request $request): JsonResponse
    {
        Gate::authorize($this->writeAbility);
        $request->validate(['ids' => ['required', 'array', 'min:1'], 'changes' => ['required', 'array']]);
        $changes = $request->collect('changes')->only($this->bulkFields)->all();
        abort_if($changes === [] || count($changes) !== count($request->input('changes')), 422, 'That field cannot be changed in bulk.');

        $this->oneAtATime(function () use ($request, $changes): void {
            foreach ($this->selected($request) as $record) {
                $this->apply($record, $changes);
            }

            $this->verify();
        });

        return response()->json(['ok' => true]);
    }

    public function destroy(Request $request): JsonResponse
    {
        Gate::authorize($this->deleteAbility);
        $request->validate(['ids' => ['required', 'array', 'min:1']]);

        $this->oneAtATime(function () use ($request): void {
            $records = $this->selected($request);
            $this->guardDelete($records);
            $records->each->delete();
            $this->verify();
        });

        return response()->json(['ok' => true]);
    }

    /**
     * Runs a write in a transaction while holding this resource's lock. The lock is taken
     * before the transaction starts, so the work always sees what the previous write saved.
     *
     * @template TResult
     *
     * @param  Closure(): TResult  $work
     * @return TResult
     */
    private function oneAtATime(Closure $work): mixed
    {
        try {
            return Cache::lock('orbit-write:'.$this->model, self::LOCK_SECONDS)
                ->block(self::WAIT_SECONDS, fn (): mixed => DB::transaction($work));
        } catch (LockTimeoutException) {
            abort(503, 'The server is busy saving other changes. Try again in a moment.');
        }
    }

    /** @return Collection<int, Model> */
    private function selected(Request $request): Collection
    {
        $ids = array_unique($request->input('ids'));
        $records = $this->query()->whereKey($ids)->get();
        abort_if($records->count() !== count($ids), 422, 'Some records no longer exist. Reload and try again.');

        return $records;
    }

    /** @param array<string, mixed> $input */
    private function apply(Model $record, array $input): void
    {
        $merged = array_merge($this->present($record), $input);

        $this->persist($record, Validator::make($merged, $this->rules($record), attributes: $this->attributeNames())->validate());
    }
}
