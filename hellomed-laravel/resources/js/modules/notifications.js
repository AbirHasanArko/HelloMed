/**
 * notifications.js
 *
 * Polls the /api/notifications endpoint and renders notifications
 * in the nav dropdown using Axios (already configured in bootstrap.js
 * with the X-Requested-With header and CSRF token).
 *
 * Initialised only for authenticated users via app.js.
 *
 * @param {object} options
 * @param {number} [options.pollIntervalMs=60000] - How often to poll (ms)
 */
export function initNotifications({ pollIntervalMs = 60000 } = {}) {
    const badge      = document.getElementById('notificationBadge');
    const list       = document.getElementById('notificationList');
    const markAllBtn = document.getElementById('markAllReadBtn');
    const toggleBtn  = document.getElementById('notificationToggle');
    const dropdown   = document.getElementById('notificationDropdown');

    // Elements only exist for logged-in users
    if (!badge || !list || !markAllBtn || !toggleBtn || !dropdown) return;

    // ── Dropdown Toggle ───────────────────────────────────────────────────────
    
    toggleBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdown.classList.toggle('active');
    });

    document.addEventListener('click', (e) => {
        if (!dropdown.contains(e.target) && !toggleBtn.contains(e.target)) {
            dropdown.classList.remove('active');
        }
    });

    // ── Helpers ──────────────────────────────────────────────────────────────

    function timeSince(dateStr) {
        const seconds = Math.floor((new Date() - new Date(dateStr)) / 1000);
        if (seconds < 60)  return 'just now';
        if (seconds < 3600)  return Math.floor(seconds / 60) + 'm ago';
        if (seconds < 86400) return Math.floor(seconds / 3600) + 'h ago';
        return Math.floor(seconds / 86400) + 'd ago';
    }

    function renderNotifications(notifications) {
        if (!notifications || notifications.length === 0) {
            list.innerHTML = '<div style="padding:16px;color:var(--muted);text-align:center;">No notifications</div>';
            markAllBtn.style.display = 'none';
            return;
        }

        let html = '';
        notifications.forEach(n => {
            const data     = n.data;
            const isUnread = n.read_at === null;
            html += `
                <div class="notification-item ${isUnread ? 'unread' : ''}" data-id="${n.id}" data-url="${data.action_url || ''}">
                    <div class="notification-indicator ${data.level || 'normal'}"></div>
                    <div class="notification-content">
                        <div class="notification-title">${data.title || 'Notification'}</div>
                        <div class="notification-message">${data.message || ''}</div>
                        <span class="notification-time">${timeSince(n.created_at)}</span>
                    </div>
                </div>
            `;
        });
        list.innerHTML = html;

        // Bind click → mark as read then navigate
        list.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', async function () {
                const id  = this.getAttribute('data-id');
                const url = this.getAttribute('data-url');

                if (this.classList.contains('unread')) {
                    await window.axios.post(`/api/notifications/${id}/read`);
                }

                if (url) window.location.href = url;
            });
        });
    }

    // ── Fetch ─────────────────────────────────────────────────────────────────

    function fetchNotifications() {
        window.axios.get('/api/notifications')
            .then(({ data }) => {
                const unreadCount = data.unread_count;

                if (unreadCount > 0) {
                    badge.innerText     = unreadCount > 99 ? '99+' : unreadCount;
                    badge.style.display = 'grid';
                    markAllBtn.style.display = 'block';
                } else {
                    badge.style.display  = 'none';
                    markAllBtn.style.display = 'none';
                }

                renderNotifications(data.notifications);
            })
            .catch(err => console.error('[Notifications] fetch failed:', err));
    }

    // ── Mark all as read ──────────────────────────────────────────────────────

    markAllBtn.addEventListener('click', () => {
        window.axios.post('/api/notifications/read-all')
            .then(() => fetchNotifications())
            .catch(err => console.error('[Notifications] mark-all failed:', err));
    });

    // ── Init ──────────────────────────────────────────────────────────────────

    fetchNotifications();
    setInterval(fetchNotifications, pollIntervalMs);
}
