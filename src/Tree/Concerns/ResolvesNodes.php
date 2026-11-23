<?php

namespace SolutionForest\FilamentNestableTree\Tree\Concerns;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\Collection as NestedSetCollection;
use Kalnoy\Nestedset\NodeTrait;
use Kalnoy\Nestedset\QueryBuilder as NestedSetQueryBuilder;

trait ResolvesNodes
{
    /** @var class-string<Model>|Closure|null */
    protected string | Closure | null $model = null;

    /** @var array<int|string, mixed>|Closure */
    protected array | Closure $records = [];

    protected ?Closure $getRecordUsing = null;

    /**
     * @param  class-string<Model>|Closure|null  $model
     */
    public function model(string | Closure | null $model): static
    {
        $this->model = $model;

        return $this;
    }

    /**
     * @param  array<int|string, mixed>|Closure  $records
     */
    public function records(array | Closure $records): static
    {
        $this->records = $records;

        return $this;
    }

    public function getRecordUsing(?Closure $callback): static
    {
        $this->getRecordUsing = $callback;

        return $this;
    }

    /**
     * @return class-string<Model>|null
     */
    public function getModel(): ?string
    {
        $safe = $this->evaluate($this->model);

        if (! is_string($safe) || $safe === '' || ! is_a($safe, Model::class, allow_string: true)) {
            return null;
        }

        return $safe;
    }

    /**
     * @return array<int|string, mixed>
     */
    public function getRecords(): array
    {
        $safe = $this->evaluate($this->records);

        return is_array($safe) ? $safe : [];
    }

    /**
     * Load and return the tree data as a nested array.
     *
     * @return array<int|string, mixed>
     */
    public function getNodes(): array
    {
        if ($this->getModel() !== null) {
            return $this->loadFromModel();
        }

        return $this->getRecords();
    }

    public function getNodeById(int | string $id): mixed
    {
        return $this->getNodeRecord($id);
    }

    /**
     * Resolve the node record for the given primary-key value.
     *
     * - When a model class is configured, returns the Eloquent Model instance.
     * - When static records are used, returns the matching array node (flat search).
     * - Returns null when no match is found.
     *
     * @return Model|array<string, mixed>|null
     */
    public function getNodeRecord(int | string $id): mixed
    {
        if ($this->getRecordUsing !== null) {
            $record = $this->evaluate($this->getRecordUsing, [
                'id' => $id,
            ]);

            return $this->normalizeNodeRecord($record);
        }

        $keyField = $this->getRecordKeyField();

        $model = $this->getModel();

        if ($model !== null) {
            return $model::query()->where($keyField, $id)->first();
        }

        $nodes = $this->getRecords();

        $childrenField = $this->getChildrenField();

        $flatten = $this->flattenNodes($nodes, $childrenField);

        $record = collect($flatten)->firstWhere($keyField, $id);

        return $this->normalizeNodeRecord($record);
    }

    /**
     * @return Model|array<string, mixed>|null
     */
    private function normalizeNodeRecord(mixed $record): Model | array | null
    {
        if ($record instanceof Model) {
            return $record;
        }

        if (! is_array($record)) {
            return null;
        }

        $normalized = [];

        foreach ($record as $key => $value) {
            $normalized[(string) $key] = $value;
        }

        return $normalized;
    }

    /**
     * @return array<int|string, mixed>
     */
    protected function loadFromModel(): array
    {
        $model = $this->getModel();

        if ($model === null) {
            return [];
        }

        $instance = new $model;

        $parentKeyField = $this->getParentKeyField();
        $childrenField = $this->getChildrenField();

        // Detect kalnoy/nestedset NodeTrait presence.
        // Use defaultOrder()->get()->toTree() — the canonical way to load a
        // full nested-set tree. This fetches ALL nodes ordered by _lft so that
        // toTree()/linkNodes() groups them correctly AND siblings are returned
        // in their stored _lft order after every rebuildTree() call.
        $query = $model::query();

        if (
            in_array(NodeTrait::class, class_uses_recursive($instance), true)
            && $query instanceof NestedSetQueryBuilder
        ) {
            // When async children are enabled, return only root nodes so the JS
            // condition `!(node.children?.length > 0)` stays true and
            // _asyncExpandNode() is invoked on first expand.
            if ($this->hasAsyncChildren()) {
                return $query->whereIsRoot()->defaultOrder()->get()->toArray();
            }

            $nodes = $query->defaultOrder()->get();

            if ($nodes instanceof NestedSetCollection) {
                $nodes = $nodes->toTree();
            }

            return $nodes->toArray();
        }

        // Fallback (plain model, no NodeTrait).
        // With async children: load root nodes only — children are fetched
        // on-demand via loadChildren() / asyncChildrenUsing callback.
        if ($this->hasAsyncChildren()) {
            return $model::query()->whereNull($parentKeyField)->get()->toArray();
        }

        // Full eager load: requires the model to define a children() HasMany.
        return $model::query()
            ->whereNull($parentKeyField)
            ->with($childrenField)
            ->get()
            ->toArray();
    }

    /**
     * @param  array<int|string, mixed>  $nodes
     * @return array<int|string, mixed>
     */
    protected function flattenNodes(array $nodes, ?string $childrenField = null): array
    {
        $flattened = [];
        $childrenField ??= $this->getChildrenField();

        foreach ($nodes as $node) {
            $flattened[] = $node;

            if (! is_array($node)) {
                continue;
            }

            if (isset($node[$childrenField]) && is_array($node[$childrenField])) {
                $flattened = array_merge($flattened, $this->flattenNodes($node[$childrenField], $childrenField));
            }
        }

        return $flattened;
    }
}
