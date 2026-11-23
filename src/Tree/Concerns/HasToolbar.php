<?php

namespace SolutionForest\FilamentNestableTree\Tree\Concerns;

use Closure;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Support\Icons\Heroicon;

trait HasToolbar
{
    /**
     * When not null, replaces ALL toolbar actions (including the defaults).
     *
     * @var array<Action|ActionGroup>|Closure|null
     */
    protected array | Closure | null $toolbarActions = null;

    /** @var array<Action|ActionGroup>|Closure */
    protected array | Closure $prependedToolbarActions = [];

    /** @var array<Action|ActionGroup>|Closure */
    protected array | Closure $appendedToolbarActions = [];

    /**
     * Replace ALL toolbar actions (removes the built-in expand/collapse defaults).
     *
     * @param  array<Action|ActionGroup>|Closure  $actions
     */
    public function toolbarActions(array | Closure $actions): static
    {
        $this->toolbarActions = $actions;

        return $this;
    }

    /**
     * Add actions before the default expand/collapse actions.
     *
     * @param  array<Action|ActionGroup>|Closure  $actions
     */
    public function prependToolbarActions(array | Closure $actions): static
    {
        $this->prependedToolbarActions = $actions;

        return $this;
    }

    /**
     * Add actions after the default expand/collapse actions.
     *
     * @param  array<Action|ActionGroup>|Closure  $actions
     */
    public function appendToolbarActions(array | Closure $actions): static
    {
        $this->appendedToolbarActions = $actions;

        return $this;
    }

    /**
     * @return array<Action|ActionGroup>
     */
    public function getToolbarActions(): array
    {
        if ($this->toolbarActions !== null) {
            return $this->filterToolbarActions($this->evaluate($this->toolbarActions));
        }

        $defaultActions = $this->getDefaultToolbarActions();

        return [
            ...$this->filterToolbarActions($this->evaluate($this->prependedToolbarActions, [
                'defaultActions' => $defaultActions,
            ])),
            ...$defaultActions,
            ...$this->filterToolbarActions($this->evaluate($this->appendedToolbarActions, [
                'defaultActions' => $defaultActions,
            ])),
        ];
    }

    /**
     * @return array<Action|ActionGroup>
     */
    private function filterToolbarActions(mixed $actions): array
    {
        if (! is_array($actions)) {
            return [];
        }

        return array_values(array_filter(
            $actions,
            fn (mixed $action): bool => $action instanceof Action || $action instanceof ActionGroup,
        ));
    }

    /**
     * @return array<Action|ActionGroup>
     */
    protected function getDefaultToolbarActions(): array
    {
        return [
            // TODO: add translation keys for these default actions
            ActionGroup::make([

                Action::make('collapse_all')
                    ->label(__('filament-nestable-tree::messages.collapse_all'))
                    ->alpineClickHandler('collapseAll()')
                    ->icon(Heroicon::ChevronUp)
                    ->color('gray'),

                Action::make('expand_all')
                    ->label(__('filament-nestable-tree::messages.expand_all'))
                    ->alpineClickHandler('expandAll()')
                    ->icon(Heroicon::ChevronDown)
                    ->color('gray'),
            ])->buttonGroup(),

            Action::make('save')
                ->label(__('filament-nestable-tree::messages.save'))
                ->extraAttributes(['x-show' => 'hasUnsavedOrder', 'x-cloak' => true])
                ->alpineClickHandler('$wire.saveTreeOrder([], treeKey)'),

            Action::make('reset')
                ->label(__('filament-nestable-tree::messages.reset'))
                ->color('gray')
                ->icon(Heroicon::ArrowPath)
                ->iconButton()
                ->alpineClickHandler('$wire.resetTreeOrder(treeKey)'),
        ];
    }
}
