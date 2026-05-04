document.addEventListener('DOMContentLoaded', () => {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const adminSidebar = document.getElementById('adminSidebar');
    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', () => adminSidebar.classList.toggle('show'));
    }

    document.querySelectorAll('.confirm-delete').forEach(link => {
        link.addEventListener('click', e => {
            if (typeof Swal === 'undefined') {
                if (!confirm('Are you sure?')) e.preventDefault();
                return;
            }
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, continue',
                confirmButtonColor: '#e95f86'
            }).then(result => {
                if (result.isConfirmed) window.location.href = link.href;
            });
        });
    });

    // Admin live notification polling every 5 seconds.
    let lastId = Number(localStorage.getItem('miniCircleLastNotifId') || 0);
    async function pollNotifications() {
        if (!window.ADMIN_NOTIF_URL) return;
        try {
            const res = await fetch(window.ADMIN_NOTIF_URL + '?last_id=' + lastId, {credentials:'same-origin'});
            const data = await res.json();
            const badge = document.getElementById('notifBadge');
            if (badge) badge.textContent = data.unread ?? 0;
            if (data.items && data.items.length) {
                lastId = Math.max(...data.items.map(i => Number(i.id)));
                localStorage.setItem('miniCircleLastNotifId', String(lastId));
                const latest = data.items[0];
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast:true,
                        position:'top-end',
                        icon:'info',
                        title:'New notification',
                        text: latest.message,
                        showConfirmButton:false,
                        timer:3500
                    });
                }
            }
        } catch(e) { /* ignore offline/admin login page */ }
    }
    if (window.ADMIN_NOTIF_URL) {
        setInterval(pollNotifications, 5000);
    }
});
