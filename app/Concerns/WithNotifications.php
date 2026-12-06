<?php

namespace App\Concerns;

/**
 * Course: Config > "Notification Components" (copied from the course; only the
 * default button texts of the confirm modal are Dutch: Annuleren / Bevestigen).
 *
 * A trait = a set of methods you can "paste" into any class with `use WithNotifications;`.
 * A Livewire component already extends Component, so it can't extend a second class,
 * but it can use as many traits as it wants.
 *
 * Every method dispatches a browser event ('toast' or 'confirm') that the
 * <x-itf.notifications/> component in the layout listens for.
 */
trait WithNotifications
{
    // ──────────────────────────────────────────────
    // Toast
    // ──────────────────────────────────────────────

    public function toast(string $variant, string $message, array $options = []): void
    {
        $this->dispatch('toast', [
            'variant' => $variant,
            'message' => $message,
            'heading' => $options['heading'] ?? null,
            'position' => $options['position'] ?? 'top-right',
            'duration' => $options['duration'] ?? 3000,
            'icon' => $options['icon'] ?? true,
        ]);
    }

    public function toastSuccess(string $message, array $options = []): void
    {
        $this->toast('success', $message, $options);
    }

    public function toastDanger(string $message, array $options = []): void
    {
        $this->toast('danger', $message, $options);
    }

    public function toastError(string $message, array $options = []): void
    {
        $this->toast('danger', $message, $options);
    }

    public function toastWarning(string $message, array $options = []): void
    {
        $this->toast('warning', $message, $options);
    }

    public function toastInfo(string $message, array $options = []): void
    {
        $this->toast('info', $message, $options);
    }

    public function toastPrimary(string $message, array $options = []): void
    {
        $this->toast('primary', $message, $options);
    }

    // ──────────────────────────────────────────────
    // Confirm
    // ──────────────────────────────────────────────

    public function confirm(array $options): void
    {
        $this->dispatch('confirm', [
            'title' => $options['title'] ?? null,
            'message' => $options['message'] ?? '',
            'closeText' => $options['closeText'] ?? 'Annuleren',
            'confirmText' => $options['confirmText'] ?? 'Bevestigen',
            'confirmVariant' => $options['confirmVariant'] ?? 'danger',
            'action' => $options['action'] ?? 'delete',
            'params' => $options['params'] ?? [],
        ]);
    }

    public function confirmPrimary(array $options): void
    {
        $this->confirm(array_merge($options, ['confirmVariant' => 'primary']));
    }

    public function confirmDanger(array $options): void
    {
        $this->confirm(array_merge($options, ['confirmVariant' => 'danger']));
    }

    public function confirmSuccess(array $options): void
    {
        $this->confirm(array_merge($options, ['confirmVariant' => 'success']));
    }

    public function confirmWarning(array $options): void
    {
        $this->confirm(array_merge($options, ['confirmVariant' => 'warning']));
    }

    public function confirmInfo(array $options): void
    {
        $this->confirm(array_merge($options, ['confirmVariant' => 'info']));
    }
}
