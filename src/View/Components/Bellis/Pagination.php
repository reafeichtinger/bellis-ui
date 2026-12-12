<?php

namespace Bellis\View\Components\Bellis;

use ArrayAccess;
use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;

class Pagination extends Component
{
    public function __construct(
        public ArrayAccess|array $rows,
        public ?string $id = null,
        public ?array $perPageValues = [10, 20, 50, 100],
    ) {
        $this->id ??= $this->generateUuid();
    }

    public function modelName(): ?string
    {
        return $this->attributes->whereStartsWith('wire:model.live')->first();
    }

    public function isShowable(): bool
    {
        return !empty($this->modelName()) && $this->rows instanceof LengthAwarePaginator && $this->rows->isNotEmpty();
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div class="bellis-table-pagination">
                <div {{ $attributes->class(["mb-4 border-t-[length:var(--border)] border-t-base-content/5"]) }}></div>
                <div class="justify-between md:flex md:flex-row w-auto md:w-full items-center overflow-y-auto ps-2 pe-2 relative">
                    @if($isShowable())
                    <div class="flex flex-row justify-center md:justify-start mb-2 md:mb-0 py-1">
                        <select id="{{ $id }}" @if(!empty($modelName())) wire:model.live="{{ $modelName() }}" @endif
                                class="select select-sm flex sm:text-sm sm:leading-6 w-auto md:mr-5">
                            @foreach ($perPageValues as $option)
                                <option value="{{ $option }}" @selected($rows->perPage() === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="w-full">
                    @if($rows instanceof LengthAwarePaginator)
                        {{ $rows->onEachSide(1)->links(data: ['scrollTo' => false]) }}
                    @else
                        {{ $rows->links(data: ['scrollTo' => false]) }}
                    @endif
                    </div>
                </div>
            </div>
        BLADE;
    }
}
