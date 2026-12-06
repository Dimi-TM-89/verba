/*
 * Course: Config > "Notification Components".
 * Registers the toast and confirm managers (resources/js/notifications.js) as named
 * Alpine components, plus the $confirmData() magic used by data-confirm-* buttons.
 * Alpine itself is shipped with Livewire, so it is not imported here.
 */
import { toastManager, confirmManager, registerNotificationMagics } from './notifications';

Alpine.data('toastManager',   toastManager);
Alpine.data('confirmManager', confirmManager);
registerNotificationMagics();

window.Alpine = Alpine;
