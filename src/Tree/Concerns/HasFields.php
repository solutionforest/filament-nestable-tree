<?php

namespace SolutionForest\FilamentNestableTree\Tree\Concerns;

use Closure;

trait HasFields
{
    protected string | Closure $labelField = 'name';

    protected string | Closure $childrenField = 'children';

    protected string | Closure $parentKeyField = 'parent_id';

    protected string | Closure $recordKeyField = 'id';

    public function labelField(string | Closure $field): static
    {
        $this->labelField = $field;

        return $this;
    }

    public function childrenField(string | Closure $field): static
    {
        $this->childrenField = $field;

        return $this;
    }

    public function parentKeyField(string | Closure $field): static
    {
        $this->parentKeyField = $field;

        return $this;
    }

    public function recordKeyField(string | Closure $field): static
    {
        $this->recordKeyField = $field;

        return $this;
    }

    public function getLabelField(): string
    {
        $safe = $this->evaluate($this->labelField);

        return is_string($safe) && $safe !== '' ? $safe : 'name';
    }

    public function getChildrenField(): string
    {
        $safe = $this->evaluate($this->childrenField);

        return is_string($safe) && $safe !== '' ? $safe : 'children';
    }

    public function getParentKeyField(): string
    {
        $safe = $this->evaluate($this->parentKeyField);

        return is_string($safe) && $safe !== '' ? $safe : 'parent_id';
    }

    public function getRecordKeyField(): string
    {
        $safe = $this->evaluate($this->recordKeyField);

        return is_string($safe) && $safe !== '' ? $safe : 'id';
    }
}
