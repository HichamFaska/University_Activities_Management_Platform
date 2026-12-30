import './echo';

const authUserId = document.querySelector('meta[name="auth-user-id"]')?.content;

if (authUserId && window.Echo) {
    window.Echo.private(`App.Models.User.${authUserId}`)
        .notification((notification) => {
            window.Livewire.dispatch('notification-received', { notification });
        });
}
