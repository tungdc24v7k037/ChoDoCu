<style>
.system-notification {
    position: relative;
}

.system-notification-trigger {
    position: relative;
}

.system-notification-badge {
    position: absolute;
    top: 0;
    right: 0;
    min-width: 20px;
    height: 20px;
    padding: 0 5px;
    border-radius: 20px;
    background: #ef4444;
    color: white;
    font-size: 11px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid white;
}

.system-notification [hidden],
.system-notification-toast[hidden] {
    display: none !important;
}

.system-notification-panel {
    position: absolute;
    right: 0;
    top: 52px;
    width: min(390px, calc(100vw - 24px));
    background: white;
    color: #222;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    box-shadow: 0 10px 35px rgba(0,0,0,.15);
    overflow: hidden;
    z-index: 10001;
}

.system-notification-heading {
    padding: 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #eee;
}

.system-notification-heading strong {
    font-size: 20px;
}

.system-notification-heading button {
    border: 0;
    background: none;
    color: #16a34a;
    cursor: pointer;
    font-size: 12px;
}

.system-notification-list {
    max-height: 480px;
    overflow-y: auto;
}

.system-notification-item {
    display: flex;
    align-items: flex-start;
    width: 100%;
    gap: 12px;
    padding: 16px;
    text-align: left;
    border: 0;
    border-bottom: 1px solid #eee;
    background: white;
    cursor: pointer;
}

.system-notification-item:hover {
    background: #f8fafc;
}

.system-notification-item.unread {
    background: #f0fdf4;
}

.system-notification-icon {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e5e7eb;
    color: #64748b;
    border-radius: 50%;
    font-size: 18px;
}

.system-notification-icon.published {
    background: #dcfce7;
    color: #16a34a;
}

.system-notification-icon.rejected {
    background: #fee2e2;
    color: #dc2626;
}

.system-notification-icon.pending {
    background: #fef3c7;
    color: #d97706;
}

.system-notification-content {
    flex: 1;
    min-width: 0;
    overflow-wrap: anywhere;
}

.system-notification-title {
    font-size: 14px;
    font-weight: 700;
    color: #222;
}

.system-notification-message {
    font-size: 13px;
    line-height: 1.5;
    margin-top: 6px;
    color: #555;
}

.system-notification-reason {
    font-size: 12px;
    color: #dc2626;
    margin-top: 5px;
}

.system-notification-time {
    color: #999;
    font-size: 11px;
    margin-top: 8px;
}

.system-notification-empty {
    padding: 35px 20px;
    text-align: center;
    color: #999;
}

.system-notification-footer {
    display: block;
    padding: 14px;
    text-align: center;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    color: #16a34a;
}

.system-notification-toast {
    position: fixed;
    top: 80px;
    right: 20px;
    max-width: calc(100vw - 40px);
    background: white;
    border: 1px solid #dcfce7;
    border-left: 4px solid #16a34a;
    color: #222;
    padding: 18px;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(0,0,0,.15);
    z-index: 100002;
    cursor: pointer;
}
</style>

<div class="system-notification" id="systemNotification">

    <button type="button"
        class="icon-btn system-notification-trigger"
        id="systemNotificationButton"
        aria-label="Thông báo"
        aria-expanded="false">

        <i class="fa-regular fa-bell"></i>

        <span id="systemNotificationBadge"
            class="system-notification-badge"
            hidden>
            0
        </span>

    </button>

    <div id="systemNotificationPanel"
        class="system-notification-panel"
        hidden>

        <div class="system-notification-heading">

            <strong>Thông báo</strong>

            <button type="button" id="systemReadAll">
                Đọc tất cả
            </button>

        </div>

        <div id="systemNotificationList"
            class="system-notification-list">

            <div class="system-notification-empty">
                Đang tải thông báo...
            </div>

        </div>

        <a href="{{ route('listings.manage') }}"
            class="system-notification-footer">
            Quản lý tin đăng
        </a>

    </div>

</div>

<button type="button"
    id="systemNotificationToast"
    class="system-notification-toast"
    hidden>

    <strong>Có thông báo mới</strong>

    <div style="font-size:13px; margin-top:6px;">
        Bấm để xem kết quả kiểm duyệt tin đăng.
    </div>

</button>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const root = document.getElementById('systemNotification');
    const button = document.getElementById('systemNotificationButton');
    const panel = document.getElementById('systemNotificationPanel');
    const badge = document.getElementById('systemNotificationBadge');
    const list = document.getElementById('systemNotificationList');
    const toast = document.getElementById('systemNotificationToast');
    const readAll = document.getElementById('systemReadAll');

    const userId = @json(auth()->id());
    const csrf = @json(csrf_token());

    const indexUrl = @json(route('notifications.index'));
    const readAllUrl = @json(route('notifications.readAll'));

    const readUrl = @json(
        route('notifications.read', ['id' => '__ID__'])
    );

    const manageUrl = @json(route('listings.manage'));

    let requestNumber = 0;
    let toastTimer;
    let audioContext;

    const icons = {
        published: 'fa-solid fa-check',
        rejected: 'fa-solid fa-xmark',
        pending: 'fa-regular fa-clock',
        hidden: 'fa-solid fa-eye-slash'
    };

    document.addEventListener('pointerdown', function () {
        try {
            audioContext = new (
                window.AudioContext || window.webkitAudioContext
            )();

            audioContext.resume().catch(() => {});
        } catch (error) {}
    }, { once: true });

    function playSound() {
        try {
            if (!audioContext || audioContext.state !== 'running') {
                return;
            }

            const oscillator = audioContext.createOscillator();
            const gain = audioContext.createGain();
            const now = audioContext.currentTime;

            oscillator.frequency.value = 740;

            gain.gain.setValueAtTime(0.08, now);
            gain.gain.exponentialRampToValueAtTime(0.001, now + 0.25);

            oscillator.connect(gain);
            gain.connect(audioContext.destination);

            oscillator.start();
            oscillator.stop(now + 0.25);

        } catch (error) {}
    }

    function showText(text) {
        list.replaceChildren();

        const empty = document.createElement('div');
        empty.className = 'system-notification-empty';
        empty.textContent = text;

        list.appendChild(empty);
    }

    async function loadNotifications() {

        const requestId = ++requestNumber;

        try {

            const response = await fetch(indexUrl, {
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-store'
            });

            if (!response.ok) {
                throw new Error('Không tải được thông báo');
            }

            const result = await response.json();

            if (requestId !== requestNumber) return;

            const count = Number(result.unread_count) || 0;

            badge.textContent = count > 99 ? '99+' : count;
            badge.hidden = count === 0;

            list.replaceChildren();

            if (!result.notifications.length) {
                showText('Bạn chưa có thông báo nào.');
                return;
            }

            result.notifications.forEach(item => {

                const data = item.data;

                const row = document.createElement('button');

                row.type = 'button';

                row.className = 'system-notification-item' +
                    (!item.is_read ? ' unread' : '');

                const icon = document.createElement('div');

                icon.className = 'system-notification-icon';

                if (icons[data.status]) {
                    icon.classList.add(data.status);
                }

                const symbol = document.createElement('i');

                symbol.className = icons[data.status]
                    || 'fa-regular fa-bell';

                icon.appendChild(symbol);

                const content = document.createElement('div');
                content.className = 'system-notification-content';

                const title = document.createElement('div');
                title.className = 'system-notification-title';
                title.textContent = data.title || 'Thông báo';

                const message = document.createElement('div');
                message.className = 'system-notification-message';
                message.textContent = data.message || '';

                content.append(title, message);

                if (data.reason) {

                    const reason = document.createElement('div');

                    reason.className = 'system-notification-reason';

                    reason.textContent = 'Lý do: ' + data.reason;

                    content.appendChild(reason);
                }

                const time = document.createElement('div');

                time.className = 'system-notification-time';

                time.textContent = item.time;

                content.appendChild(time);

                row.append(icon, content);

                row.addEventListener('click', async () => {

                    if (row.disabled) return;

                    row.disabled = true;

                    try {

                        await postRequest(
                            readUrl.replace(
                                '__ID__',
                                encodeURIComponent(item.id)
                            )
                        );

                        window.location.href = manageUrl;

                    } catch (error) {

                        alert('Không thể cập nhật thông báo.');

                        row.disabled = false;
                    }
                });

                list.appendChild(row);
            });

        } catch (error) {

            if (requestId === requestNumber) {
                showText('Không tải được thông báo. Vui lòng thử lại.');
            }

            console.error(error);
        }
    }

    async function postRequest(url) {

        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Yêu cầu thất bại');
        }
    }

    function openPanel() {

        panel.hidden = false;

        button.setAttribute('aria-expanded', 'true');

        loadNotifications();
    }

    function closePanel() {
        panel.hidden = true;
        button.setAttribute('aria-expanded', 'false');
    }

    button.addEventListener('click', function () {
        panel.hidden ? openPanel() : closePanel();
    });

    document.addEventListener('click', function (event) {
        if (!root.contains(event.target) && !toast.contains(event.target)) {
            closePanel();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closePanel();
        }
    });

    readAll.addEventListener('click', async function () {

        readAll.disabled = true;

        try {

            await postRequest(readAllUrl);

            await loadNotifications();

        } catch (error) {

            alert('Không thể đánh dấu thông báo đã đọc.');

        } finally {

            readAll.disabled = false;
        }
    });

    toast.addEventListener('click', function () {
        toast.hidden = true;
        openPanel();
    });

    function showNewNotification() {

        toast.hidden = false;

        playSound();

        clearTimeout(toastTimer);

        toastTimer = setTimeout(function () {
            toast.hidden = true;
        }, 6000);
    }

    // Kết nối Realtime
    if (window.Echo) {

        window.Echo
            .private(`App.Models.User.${userId}`)
            .listen('.listing.status.changed', function () {

                loadNotifications();

                showNewNotification();
            })
            .subscribed(function () {

                loadNotifications();

                console.log('Thông báo hệ thống đã kết nối');
            })
            .error(function (error) {
                console.error('Lỗi Realtime:', error);
            });
    }

    // Đồng bộ lại khi quay về trang
    document.addEventListener('visibilitychange', function () {

        if (document.visibilityState === 'visible') {
            loadNotifications();
        }
    });

    // Dự phòng nếu mất kết nối WebSocket
    setInterval(function () {

        if (document.visibilityState === 'visible') {
            loadNotifications();
        }

    }, 60000);

    loadNotifications();
});
</script>