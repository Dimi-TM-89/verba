{{--
    Course: Config > "Notification Components" (copied from the course).
    Toasts + one confirmation modal, driven by Alpine (resources/js/notifications.js).
    Included ONCE in the layout, before @fluxScripts. Livewire components trigger it
    through the App\Concerns\WithNotifications trait (toastSuccess(), confirmDanger(), ...).
--}}
@once
    <style>
        @keyframes toast-progress {
            from {
                width: 100%;
            }
            to {
                width: 0%;
            }
        }

        .animate-toast-progress {
            animation-name: toast-progress;
            animation-timing-function: linear;
            animation-fill-mode: forwards;
        }
    </style>
@endonce

{{-- ──────────────────────────────────────────────────────── --}}
{{-- Toast                                                     --}}
{{-- ──────────────────────────────────────────────────────── --}}
<div x-data="toastManager" x-on:toast.window="add($event.detail)">

    <template x-for="[position, classes] in Object.entries(positions)" :key="position">
        <div
            aria-live="assertive"
            class="fixed z-[1000] flex flex-col gap-3 pointer-events-none p-4 max-w-sm w-full"
            :class="classes"
        >
            <template x-for="toast in toasts.filter(t => t.position === position)" :key="toast.id">
                <div
                    x-show="toast.visible"
                    x-on:mouseenter="pause(toast)"
                    x-on:mouseleave="resume(toast)"
                    x-transition:enter="transition ease-out duration-300 transform"
                    x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                    x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="pointer-events-auto relative w-full overflow-hidden rounded-lg border shadow-lg"
                    :class="{
                        'border-emerald-200 dark:border-emerald-700 bg-emerald-50 dark:bg-emerald-900/50 text-emerald-800 dark:text-emerald-100': toast.variant === 'success',
                        'border-red-200     dark:border-red-700     bg-red-50    dark:bg-red-900/50     text-red-800    dark:text-red-100':    toast.variant === 'danger',
                        'border-yellow-200  dark:border-yellow-700  bg-yellow-50 dark:bg-yellow-900/50  text-yellow-800 dark:text-yellow-100': toast.variant === 'warning',
                        'border-blue-200    dark:border-blue-700    bg-blue-50   dark:bg-blue-900/50    text-blue-800   dark:text-blue-100':   toast.variant === 'info',
                        'border-zinc-200    dark:border-zinc-700    bg-white     dark:bg-zinc-800        text-zinc-800   dark:text-zinc-100':   toast.variant === 'primary',
                    }"
                >
                    <div class="flex gap-3 p-4">

                        <div class="shrink-0 mt-0.5" x-show="toast.icon">
                            <flux:icon name="check-circle" class="size-5" x-show="toast.variant === 'success'"/>
                            <flux:icon name="exclamation-circle" class="size-5" x-show="toast.variant === 'danger'"/>
                            <flux:icon name="exclamation-triangle" class="size-5" x-show="toast.variant === 'warning'"/>
                            <flux:icon name="information-circle" class="size-5" x-show="toast.variant === 'info'"/>
                            <flux:icon name="check" class="size-5" x-show="toast.variant === 'primary'"/>
                        </div>

                        <div class="flex-1 min-w-0">
                            <p x-show="toast.heading" x-html="toast.heading"
                               class="text-sm font-bold leading-none mb-1"></p>
                            <p x-html="toast.message" class="text-sm font-normal"></p>
                        </div>

                        <button
                            @click="remove(toast.id)"
                            class="shrink-0 -mt-1 -mr-1 p-1 opacity-60 hover:opacity-100 transition-opacity"
                            aria-label="Sluiten"
                        >
                            <flux:icon name="x-mark" variant="micro"/>
                        </button>

                    </div>

                    <div
                        x-show="toast.duration > 0"
                        class="absolute bottom-0 left-0 h-1 z-10 animate-toast-progress"
                        :class="{
                            'bg-emerald-500': toast.variant === 'success',
                            'bg-red-500':     toast.variant === 'danger',
                            'bg-yellow-500':  toast.variant === 'warning',
                            'bg-blue-500':    toast.variant === 'info',
                            'bg-zinc-500':    toast.variant === 'primary',
                        }"
                        :style="`animation-duration: ${toast.duration}ms; animation-play-state: ${toast.paused ? 'paused' : 'running'}`"
                    ></div>
                </div>
            </template>
        </div>
    </template>

</div>

{{-- ──────────────────────────────────────────────────────── --}}
{{-- Confirm                                                   --}}
{{-- ──────────────────────────────────────────────────────── --}}
<div
    x-data="confirmManager"
    x-on:confirm.window="show($event.detail, $event.target)"
>
    <flux:modal name="itf-confirm-modal" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg" x-text="title"></flux:heading>
                <flux:text class="mt-2" x-html="message"></flux:text>
            </div>

            <div class="flex gap-2">
                <flux:spacer/>

                <flux:modal.close>
                    <flux:button variant="ghost">
                        <span x-text="closeText"></span>
                    </flux:button>
                </flux:modal.close>

                <flux:button x-show="confirmVariant === 'primary'"
                             variant="primary"
                             x-on:click="confirm()">
                    <span x-text="confirmText"></span>
                </flux:button>

                <flux:button x-show="confirmVariant === 'danger'"
                             variant="danger"
                             x-on:click="confirm()">
                    <span x-text="confirmText"></span>
                </flux:button>

                <flux:button x-show="confirmVariant === 'success'"
                             variant="primary" color="green"
                             x-on:click="confirm()">
                    <span x-text="confirmText"></span>
                </flux:button>

                <flux:button x-show="confirmVariant === 'warning'"
                             variant="primary" color="yellow"
                             x-on:click="confirm()">
                    <span x-text="confirmText"></span>
                </flux:button>

                <flux:button x-show="confirmVariant === 'info'"
                             variant="primary" color="sky"
                             x-on:click="confirm()">
                    <span x-text="confirmText"></span>
                </flux:button>

                <flux:button x-show="!['primary','danger','success','warning','info'].includes(confirmVariant)"
                             variant="danger"
                             x-on:click="confirm()">
                    <span x-text="confirmText"></span>
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>
