/*
 * Course: Config > "Notification Components" (copied from the course, only the
 * default button texts are translated to Dutch: Bevestigen / Annuleren).
 * - toastManager   : list of toasts (auto close, pause on hover)
 * - confirmManager : confirmation modal, calls the PHP method on the Livewire component
 * - $confirmData() : reads the data-confirm-* attributes of a button
 */
export const toastManager = () => ({
    positions: {
        'top-left': 'top-0 left-0',
        'top-center': 'top-0 left-1/2 -translate-x-1/2 items-center',
        'top-right': 'top-0 right-0',
        'bottom-left': 'bottom-0 left-0',
        'bottom-center': 'bottom-0 left-1/2 -translate-x-1/2 items-center',
        'bottom-right': 'bottom-0 right-0',
    },

    toasts: [],

    add(detail) {
        if (typeof detail === 'string') detail = {message: detail};
        else if (Array.isArray(detail)) detail = detail[0];

        const id = Date.now();
        const duration = detail.duration ?? 3000;

        this.toasts.push({
            id,
            heading: detail.heading || '',
            message: detail.message || '',
            variant: detail.variant || 'primary',
            position: detail.position || 'top-right',
            icon: detail.icon ?? true,
            duration,
            visible: false,
            paused: false,
            remaining: duration,
            startedAt: Date.now(),
            timeout: null,
        });

        this.$nextTick(() => {
            const toast = this.toasts.find(t => t.id === id);
            if (!toast) return;

            toast.visible = true;

            if (duration > 0) {
                toast.timeout = setTimeout(() => this.remove(id), duration);
            }
        });
    },

    pause(toast) {
        if (toast.duration <= 0 || toast.paused) return;
        toast.paused = true;
        toast.remaining -= (Date.now() - toast.startedAt);
        clearTimeout(toast.timeout);
    },

    resume(toast) {
        if (toast.duration <= 0 || !toast.paused) return;
        toast.paused = false;
        toast.startedAt = Date.now();
        toast.timeout = setTimeout(() => this.remove(toast.id), Math.max(0, toast.remaining));
    },

    remove(id) {
        const toast = this.toasts.find(t => t.id === id);
        if (!toast) return;

        toast.visible = false;
        clearTimeout(toast.timeout);

        setTimeout(() => {
            this.toasts = this.toasts.filter(t => t.id !== id);
        }, 300);
    },
});

export const confirmManager = () => ({
    title: null,
    message: '',
    confirmText: 'Bevestigen',
    closeText: 'Annuleren',
    confirmVariant: 'danger',
    action: 'delete',
    params: [],
    componentId: null,

    show(detail, target) {
        if (typeof detail === 'string') detail = {message: detail};
        else if (Array.isArray(detail)) detail = detail[0];

        this.title = detail.title ?? this.title;
        this.message = detail.message ?? detail.body ?? this.message;
        this.action = detail.action ?? this.action;
        this.params = detail.params ?? this.params;
        this.confirmText = detail.confirmText ?? this.confirmText;
        this.closeText = detail.closeText ?? this.closeText;
        this.confirmVariant = detail.confirmVariant ?? this.confirmVariant;

        const lwComponent = target?.closest('[wire\\:id]');
        this.componentId = lwComponent?.getAttribute('wire:id') ?? null;

        window.Flux.modal('itf-confirm-modal').show();
    },

    confirm() {
        if (!this.action) return;

        const component = this.componentId ? Livewire.find(this.componentId) : null;

        if (component) {
            component.call(this.action, ...this.params);
        } else {
            console.warn(`Confirm: No Livewire component found to call "${this.action}"`);
        }
        window.Flux.modal('itf-confirm-modal').close();
    },
});

export const registerNotificationMagics = () => {
    Alpine.magic('confirmData', (el) => {
        return () => ({
            action:         el.dataset.confirmAction   ?? null,
            params:         el.dataset.confirmParam !== undefined
                ? [isNaN(el.dataset.confirmParam) ? el.dataset.confirmParam : Number(el.dataset.confirmParam)]
                : [],
            title:          el.dataset.confirmTitle    ?? null,
            message:        el.dataset.confirmMessage  ?? null,
            confirmText:    el.dataset.confirmText     ?? 'Bevestigen',
            closeText:      el.dataset.confirmClose    ?? 'Annuleren',
            confirmVariant: el.dataset.confirmVariant  ?? 'danger',
        });
    });
};
