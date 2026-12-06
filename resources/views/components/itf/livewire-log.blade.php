{{-- Livewire debug log (course: Config > "Debugging Livewire components", copied from the Vinyl Shop).
     Add <x-itf.livewire-log /> at the bottom of a Livewire view: the red bug button shows all public
     and computed properties. Only rendered when APP_DEBUG=true, so never visible on a live site. --}}
@php
    $onlyDebugMode = true;

    if (!config('app.debug') && $onlyDebugMode) return;

    $output = [];

    $prefixes = ['__', 'app', 'errors', 'attributes', 'slot', 'output', 'prefixes', 'show',
                 'onlyDebugMode', 'sidebar', 'console', 'consoleJson', 'errorMessages'];

    $vars = get_defined_vars();

    foreach ($vars as $key => $value) {
        $ignore = false;
        foreach ($prefixes as $prefix) {
            if (str_starts_with($key, $prefix)) {
                $ignore = true;
                break;
            }
        }

        if (!$ignore) {
            if ($key === '_instance') {
                // --- Public properties ---
                $reflection  = new ReflectionClass($value);
                $publicProps = [];

                foreach ($reflection->getProperties(ReflectionProperty::IS_PUBLIC) as $prop) {
                    if ($prop->isStatic()) continue;
                    if (str_starts_with($prop->getName(), '__')) continue;

                    $propName = $prop->getName();
                    $publicProps[$propName] = $value->$propName;
                }

                if (!empty($publicProps)) {
                    $output['public properties'] = $publicProps;
                }

                // --- Computed properties ---
                $computedProps = [];

                foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                    if (empty($method->getAttributes(\Livewire\Attributes\Computed::class))) continue;
                    if ($method->getNumberOfRequiredParameters() > 0) continue;

                    $name = $method->getName();
                    try {
                        $computedProps[$name] = $value->$name();
                    } catch (\Throwable $e) {
                        $computedProps[$name] = '⚠ ' . $e->getMessage();
                    }
                }

                if (!empty($computedProps)) {
                    $output['computed properties'] = $computedProps;
                }

                // --- Render data ---
                try {
                    $renderResult = $value->render();

                    if ($renderResult instanceof \Illuminate\Contracts\View\View) {
                        $skipKeys = ['_instance', 'errors', 'slot', 'attributes', '__env', 'app', 'component'];

                        $viewData = collect($renderResult->getData())
                            ->except($skipKeys)
                            ->all();

                        if (!empty($viewData)) {
                            $output['render data'] = $viewData;
                        }
                    }
                } catch (\Throwable $e) {
                    // Silently skip — render() is unavailable for some component types (e.g. Volt anonymous classes)
                }

            } else {
                $output[$key] = $value;
            }
        }
    }

    $expandableSections = ['render data', 'computed properties', 'public properties', 'validation errors'];

    // --- Validation errors (added last so array_reverse puts them first) ---
    if (isset($vars['errors']) && $vars['errors'] instanceof \Illuminate\Support\ViewErrorBag && $vars['errors']->any()) {
        $errorMessages = [];
        foreach ($vars['errors']->getBags() as $messageBag) {
            foreach ($messageBag->messages() as $field => $messages) {
                $messages = array_values(array_unique($messages));
                $errorMessages[$field] = count($messages) === 1 ? $messages[0] : $messages;
            }
        }
        $output['validation errors'] = $errorMessages;
    }
@endphp

<div class="fixed top-2 right-2 z-1000">
    <flux:modal.trigger name="livewire-log">
        <flux:button icon="bug-ant" size="xs" variant="danger"/>
    </flux:modal.trigger>

    <flux:modal name="livewire-log" variant="flyout" class="w-[500px] bg-white/75 dark:bg-zinc-800/75 backdrop-blur-sm">
        <flux:heading size="lg">Livewire properties</flux:heading>
        <div class="overflow-auto">
            @foreach(array_reverse($output) as $key => $value)
                <div x-data="{show: false}" x-cloak>
                    <hr class="my-2 border-slate-500">

                    {{-- Section toggle --}}
                    <button @click="show = !show" class="w-full flex items-center cursor-pointer gap-2">
                        <span class="text-xl transition-all block" :class="show ? 'rotate-45' : ''">+</span>
                        <p class="text-sm italic {{ $key === 'validation errors' ? 'text-red-500 font-semibold' : '' }}">{{ $key }}</p>
                    </button>

                    <div x-show="show" x-transition>
                        @if(in_array($key, $expandableSections) && is_array($value))
                            @foreach($value as $entityKey => $entityValue)
                                @php
                                    $isPaginator          = $entityValue instanceof \Illuminate\Contracts\Pagination\Paginator;
                                    $isEloquentCollection = !$isPaginator && $entityValue instanceof \Illuminate\Database\Eloquent\Collection;
                                    $isSupportCollection  = !$isPaginator && !$isEloquentCollection && $entityValue instanceof \Illuminate\Support\Collection;
                                    $isAnyCollection      = $isEloquentCollection || $isSupportCollection;
                                    $isEloquentModel      = $entityValue instanceof \Illuminate\Database\Eloquent\Model;
                                    $isPlainList          = is_array($entityValue) && array_is_list($entityValue);
                                    $isPlainAssoc         = is_array($entityValue) && !array_is_list($entityValue);

                                    $isCollection = $isAnyCollection || $isPlainList || $isPaginator;
                                    $isObject     = $isEloquentModel || $isPlainAssoc
                                                 || (is_object($entityValue) && !$isAnyCollection && !$isPaginator);
                                    $isScalar     = is_null($entityValue) || is_scalar($entityValue);

                                    if ($isPaginator) {
                                        $items           = $entityValue->items();
                                        $count           = $entityValue->total();
                                        $perPage         = $entityValue->perPage();
                                        $currentPage     = $entityValue->currentPage();
                                        $lastPage        = method_exists($entityValue, 'lastPage') ? $entityValue->lastPage() : '?';
                                        $nextPageUrl     = $entityValue->nextPageUrl();
                                        $prevPageUrl     = $entityValue->previousPageUrl();
                                        $from            = $entityValue->firstItem();
                                        $to              = $entityValue->lastItem();
                                        $path            = $entityValue->path();
                                        $paginatorMeta   = [
                                            'current_page'    => $currentPage,
                                            'last_page'       => $lastPage,
                                            'total'           => $count,
                                            'per_page'        => $perPage,
                                            'from'            => $from,
                                            'to'              => $to,
                                            'path'            => $path,
                                            'next_page_url'   => $nextPageUrl,
                                            'prev_page_url'   => $prevPageUrl,
                                        ];
                                    } elseif ($isAnyCollection) {
                                        $items = $entityValue;
                                        $count = $entityValue->count();
                                    } elseif ($isPlainList) {
                                        $items = $entityValue;
                                        $count = count($entityValue);
                                    } else {
                                        $items = [];
                                        $count = null;
                                    }

                                    if ($isPaginator) {
                                        $typeLabel = 'Paginator';
                                    } elseif ($isEloquentCollection || $isSupportCollection) {
                                        $typeLabel = 'Collection';
                                    } elseif ($isPlainList || $isPlainAssoc) {
                                        $typeLabel = 'array';
                                    } elseif ($isEloquentModel) {
                                        $typeLabel = 'Model: ' . class_basename($entityValue);
                                    } elseif (is_object($entityValue)) {
                                        $typeLabel = class_basename($entityValue);
                                    } else {
                                        $typeLabel = null;
                                    }
                                @endphp

                                <div class="ml-3 mt-1">
                                    @if($key === 'validation errors')
                                        {{-- Validation error: two-line red format --}}
                                        <div class="py-1">
                                            <div class="text-xs font-mono font-semibold ">
                                                {{ $entityKey }}: <span class="font-normal text-red-400">({{ is_array($entityValue) ? 'array' : gettype($entityValue) }})</span>
                                            </div>
                                            @if(is_array($entityValue))
                                                @foreach($entityValue as $msg)
                                                    <div class="text-xs text-red-500 mt-0.5">{{ $msg }}</div>
                                                @endforeach
                                            @else
                                                <div class="text-xs text-red-500 mt-0.5">{{ $entityValue }}</div>
                                            @endif
                                        </div>
                                    @elseif($isScalar)
                                        {{-- Scalar: inline with type hint --}}
                                        <div class="flex items-center gap-2 py-0.5">
                                            <span
                                                class="text-xs font-mono font-semibold text-slate-700 dark:text-slate-300">{{ $entityKey }}</span>
                                            <span class="text-xs text-slate-400">:</span>
                                            <span class="text-xs font-mono
                                                @if(is_null($entityValue))
                                                    text-slate-400 italic
                                                @elseif(is_bool($entityValue))
                                                    text-purple-500
                                                @elseif(is_numeric($entityValue))
                                                    text-blue-500
                                                @else
                                                    text-green-600 dark:text-green-400
                                                @endif">
                                                @if(is_null($entityValue))
                                                    null
                                                @elseif(is_bool($entityValue))
                                                    {{ $entityValue ? 'true' : 'false' }}
                                                @else
                                                    {{ $entityValue }}
                                                @endif
                                            </span>
                                            <span class="text-xs text-slate-400">
                                                @if(is_null($entityValue))
                                                    (null)
                                                @elseif(is_bool($entityValue))
                                                    (bool)
                                                @elseif(is_int($entityValue))
                                                    (int)
                                                @elseif(is_float($entityValue))
                                                    (float)
                                                @else
                                                    (string)
                                                @endif
                                            </span>
                                        </div>
                                    @else
                                        {{-- Collection, paginator or object: collapsible --}}
                                        <div x-data="{showEntity: false}">
                                            <button @click="showEntity = !showEntity"
                                                    class="w-full flex items-center gap-2 cursor-pointer text-left">
                                                <span class="transition-all text-base"
                                                      :class="showEntity ? 'rotate-45' : ''">+</span>
                                                <span
                                                    class="text-xs font-mono font-semibold text-slate-700 dark:text-slate-300">
                                                    {{ $entityKey }}
                                                </span>
                                                <span class="text-xs text-slate-400">
                                                    @if($isPaginator)
                                                        ({{ $typeLabel }}, items {{ $from }}–{{ $to }} of {{ $count }}, page {{ $currentPage }}/{{ $lastPage }}, {{ $perPage }} per page)
                                                    @elseif($isCollection)
                                                        ({{ $typeLabel }}
                                                        , {{ $count }} {{ Str::plural('item', $count) }})
                                                    @elseif($typeLabel)
                                                        ({{ $typeLabel }})
                                                    @endif
                                                </span>
                                            </button>

                                            <div x-show="showEntity" x-transition class="ml-3 mt-1">
                                                @if($isPaginator)
                                                    <div x-data="{showMeta: false}" class="mb-2 text-xs font-mono">
                                                        <button @click="showMeta = !showMeta"
                                                                class="flex items-center gap-1 cursor-pointer text-blue-700 dark:text-blue-300 font-semibold mb-1">
                                                            <span class="transition-all text-sm" :class="showMeta ? 'rotate-45' : ''">+</span>
                                                            Pagination metadata
                                                        </button>
                                                        <div x-show="showMeta" x-transition class="rounded bg-blue-50 dark:bg-blue-900/30 p-2">
                                                            @foreach($paginatorMeta as $metaKey => $metaValue)
                                                                <div class="flex gap-2 py-0.5">
                                                                    <span class="text-slate-500 dark:text-slate-400 w-32 shrink-0">{{ $metaKey }}</span>
                                                                    <span class="
                                                                        @if(is_null($metaValue)) text-slate-400 italic
                                                                        @elseif(is_bool($metaValue)) text-purple-500
                                                                        @elseif(is_numeric($metaValue)) text-blue-500
                                                                        @else text-green-600 dark:text-green-400
                                                                        @endif">
                                                                        @if(is_null($metaValue))
                                                                            null
                                                                        @elseif(is_bool($metaValue))
                                                                            {{ $metaValue ? 'true' : 'false' }}
                                                                        @else
                                                                            {{ $metaValue }}
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                                @if($isCollection || $isPaginator)
                                                    @foreach($items as $index => $item)
                                                        @php
                                                            $itemArray = is_object($item) && method_exists($item, 'toArray') ? $item->toArray() : (array) $item;
                                                        @endphp
                                                        <div x-data="{showItem: false}" class="ml-2 mt-1">
                                                            <button @click="showItem = !showItem"
                                                                    class="w-full flex items-center gap-2 cursor-pointer text-left">
                                                                <span class="transition-all text-sm"
                                                                      :class="showItem ? 'rotate-45' : ''">+</span>
                                                                <span class="text-xs font-mono text-slate-500">
                                                                    @if(isset($itemArray['id']))
                                                                        #{{ $itemArray['id'] }}
                                                                        @if(isset($itemArray['name']))
                                                                            - {{ $itemArray['name'] }}
                                                                        @elseif(isset($itemArray['artist']))
                                                                            - {{ $itemArray['artist'] }}
                                                                        @elseif(isset($itemArray['title']))
                                                                            - {{ $itemArray['title'] }}
                                                                        @endif
                                                                    @else
                                                                        [{{ $index }}]
                                                                    @endif
                                                                </span>
                                                            </button>
                                                            <pre
                                                                class="text-xs overflow-x-auto bg-slate-100 dark:bg-slate-600 p-2 rounded mt-1"
                                                                x-show="showItem"
                                                                x-transition>{{ json_encode($itemArray, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) }}</pre>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    @php
                                                        $entityArray = is_object($entityValue) && method_exists($entityValue, 'toArray') ? $entityValue->toArray() : (array) $entityValue;
                                                    @endphp
                                                    <pre
                                                        class="text-xs overflow-x-auto bg-slate-100 dark:bg-slate-600 p-2 rounded">{{ json_encode($entityArray, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) }}</pre>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <pre
                                class="text-sm overflow-x-auto bg-slate-100 dark:bg-slate-600 p-2 rounded">{{ json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) }}</pre>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </flux:modal>
</div>
