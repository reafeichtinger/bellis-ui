<?php

namespace Bellis\View\Components\Bellis;

use Bellis\View\Component;
use Closure;
use Illuminate\Contracts\View\View;
use Livewire\WireDirective;

use function is_string;

/**
 * An area to draw (a signature) on.
 *
 * @property array $config The config options to pass to the signature_pad.
 * @property int $height The height of the signature pad. [default=128]
 * @property string|array $format The data format of the content. [default="image/png"]
 * @property ?float $quality The quality of the output image for jpeg and webp.
 * @property ?string $id A unique identifier.
 * @property ?string $label The label above the input.
 * @property ?string $labelClass The class to apply to the label.
 * @property ?string $description The description below the input.
 * @property ?string $descriptionClass The class to apply to the description.
 * @property ?string $containerClass The class to apply to the container.
 * @property ?string $toolbarClass The class to apply to the toolbar.
 * @property bool $toolbar If the toolbar should be shown. [default=false]
 * @property bool $required If the input is required. Shows a '*' next to the label. [default=false]
 * @property ?string $info The content to show in the info popover.
 * @property ?string $infoIcon THe icon to use as the trigger for the info popover.
 * @property ?string $infoTriggerClass The class to apply to the trigger icon.
 * @property ?string $infoClass The class to apply to the info popover.
 * @property null|string|array $validationFor The property to use for validation. [default=wire:model value]
 * @property ?string $validationClass The class to apply to the validation.
 * @property bool $validationDismissible If the validation messages should be dismissable.
 * @property bool $validationOmit If the validation errors should be hidden. [default=false]
 * @property bool $validationFirst If only the first validation should be shown. [default=false]
 * @property bool $validationReserved .If the space for a single validation message should be reserved. [default=false]
 */
class SignaturePad extends Component
{
    public function __construct(
        public array $config = [],
        public int $height = 128,
        public string|array $format = 'image/png',
        public ?float $quality = null,
        public ?string $id = null,
        public ?string $label = null,
        public ?string $labelClass = null,
        public ?string $description = null,
        public ?string $descriptionClass = 'fieldset-label',
        public ?string $containerClass = null,
        public ?string $toolbarClass = 'flex justify-end items-center gap-2 px-2 py-1 bg-base-200',
        public ?bool $toolbar = false,
        public ?bool $required = false,
        // Info popover
        public ?string $info = null,
        public ?string $infoIcon = null,
        public ?string $infoTriggerClass = 'text-base-content/50 hover:text-base-content',
        public ?string $infoClass = null,
        // Validations
        public null|string|array $validationFor = null,
        public ?string $validationClass = 'pt-1',
        public bool $validationDismissible = false,
        public bool $validationOmit = false,
        public bool $validationFirst = false,
        public bool $validationReserved = false,
    ) {
        $this->id ??= $this->generateUuid();
        $this->infoIcon ??= config('bellis-ui.components.shared.info_icon', 'circle-question-mark');

        // Quality is only supported for jpeg and webp
        if (!is_string($format) || (!str_contains($format, 'jpeg') && !str_contains($format, 'webp'))) {
            $this->quality = null;
        }
    }

    public function entangle(?WireDirective $model = null): string
    {
        return "\$wire.entangle('{$model->value}')" . (str_contains($model->directive, 'live') ? '.live' : '');
    }

    public function modelName(): ?string
    {
        return $this->attributes->whereStartsWith('wire:model')->first();
    }

    public function validationFor(): null|string|array
    {
        return $this->validationFor ?? $this->modelName();
    }

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <div @class(['w-full', $containerClass])>
                {{-- Label --}}
                @if($label)
                    <div @class(['w-full flex justify-start fieldset-legend text-sm mb-px'])>
                        <label for="{{ $id }}" @class(['w-fit', $labelClass])>
                            {{ $label }}
                            @if($required) <span class="text-error">*</span> @endif
                        </label>
                        {{-- Info --}}
                        @if(is_string($info))
                            <c-popover offset="4" position="top">
                                <c-slot name="trigger" class="{{ $infoTriggerClass }}">
                                    <c-icon :name="$infoIcon" class="w-4 h-4" />
                                </c-slot>
                                <c-slot name="content" class="{{ $infoClass }}">
                                    {{ $info }}
                                </c-slot>
                            </c-popover>
                        @elseif ($info)
                            <div {{ $info->attributes->merge() }}>{{ $info }}</div>
                        @endif
                    </div>
                @endif
                
                <div class="select-none touch-none block" x-data="{
                    instance: null,
                    value: {{ $entangle($attributes->wire('model')) }},
                    config: @js($config),
                    undoStack: [],
                    redoStack: [],
                    async init() {
                        await this.$nextTick();
                        const canvas = this.$refs.canvas;
                        if (!canvas) return;

                        this.resizeCanvas(canvas);
                        this.instance = new window.SignaturePad(canvas, this.config);
                        if (this.value) await this.instance.fromDataURL(this.value);

                        this.instance.addEventListener('beginStroke', () => {
                            this.pushUndoState();
                        });

                        this.instance.addEventListener('endStroke', () => {
                            this.syncValue();
                            this.instance.fromData(this.cloneData(this.instance.toData()));
                        });

                        this._resizeHandler = () => {
                            const data = this.instance.toData();
                            this.resizeCanvas(canvas);
                            this.instance.fromData(data);
                        };
                        window.addEventListener('resize', this._resizeHandler);
                    },

                    syncValue() {
                        @if (is_string($format))
                            this.value = this.instance.isEmpty() ? null : this.instance.toDataURL('{{ $format }}'{{ $quality ? ", $quality" : '' }});
                        @else
                            this.value = this.instance.isEmpty() ? null : this.instance.toSVG(@js($format));
                        @endif
                    },

                    resizeCanvas(canvas) {
                        const ratio = Math.max(window.devicePixelRatio || 1, 1);
                        canvas.width = canvas.offsetWidth * ratio;
                        canvas.height = canvas.offsetHeight * ratio;
                        canvas.getContext('2d').scale(ratio, ratio);
                    },

                    cloneData(data) {
                        return JSON.parse(JSON.stringify(data));
                    },

                    pushUndoState() {
                        this.undoStack.push(this.cloneData(this.instance.toData()));
                        this.redoStack = [];
                    },

                    undo() {
                        if (this.undoStack.length === 0) return;

                        this.redoStack.push(this.cloneData(this.instance.toData()));
                        const previous = this.undoStack.pop();
                        this.instance.fromData(this.cloneData(previous));
                        this.syncValue();
                    },

                    redo() {
                        if (this.redoStack.length === 0) return;

                        this.undoStack.push(this.cloneData(this.instance.toData()));
                        const next = this.redoStack.pop();
                        this.instance.fromData(this.cloneData(next));
                        this.syncValue();
                    },

                    clear() {
                        if (!this.instance.isEmpty()) {
                            this.pushUndoState();
                        }
                        this.instance.clear();
                        this.syncValue();
                    },

                    destroy() {
                        window.removeEventListener('resize', this._resizeHandler);
                        this.instance.off();
                    },
                }">
                    <div
                        {{
                            $attributes
                                ->except("wire:model")
                                ->class([
                                    "border-(length:--border) border-base-300 rounded-field overflow-hidden relative bg-white select-none touch-none block",
                                    "border-error!" => $errors->has($modelName())
                                ])
                        }}
                    >
                        @if ($toolbar === true)
                            <div @class([$toolbarClass])>
                                <c-button x-on:click="undo()" class="btn-sm btn-square disabled:bg-base-200" icon="undo" title="Undo" x-bind:disabled="undoStack.length === 0"/>
                                <c-button x-on:click="redo()" class="btn-sm btn-square disabled:bg-base-200" icon="redo" title="Redo" x-bind:disabled="redoStack.length === 0"/>
                                <div class="flex-1"></div>
                                <c-button class="danger" x-on:click="clear()" class="btn-sm btn-square disabled:bg-base-200" icon="delete" title="Clear" x-bind:disabled="instance?.isEmpty()" />
                            </div>
                        @elseif ($toolbar)
                            <div {{ $toolbar->attributes->merge([]) }}> {{ $toolbar }} </div>
                        @endif
                        {{-- Signature canvas --}}
                        <canvas x-ref="canvas" height="{{ $height }}" class="block w-full select-none touch-none min-h-8" wire:ignore></canvas>
                    </div>
                </div>

                {{-- Validation & description --}}
                <c-validation :for="$validationFor()" 
                    :class="$validationClass" :container-class="$validationReserved ? 'min-h-6' : null"
                    :description="$description" :description-class="$descriptionClass" 
                    :omit="$validationOmit" :first-only="$validationFirst"
                    :dismissible="$validationDismissible" />
            </div>
        BLADE;
    }
}
