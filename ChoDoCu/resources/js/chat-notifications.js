function initChatNotifications() {

    const config = window.ChatConfig;

    if (!config || !window.Echo) {
        return;
    }

    if (window.chatNotificationsInitialized) {
        return;
    }

    window.chatNotificationsInitialized = true;

    const badge = document.getElementById('chatUnreadBadge');

    const container = document.getElementById(
        'chatToastContainer'
    );

    const receivedMessages = new Set();

    let audioContext = null;
    let countRequest = 0;

    // Cho phép âm thanh sau khi người dùng tương tác
    document.addEventListener('pointerdown', () => {

        try {
            const AudioContextClass =
                window.AudioContext ||
                window.webkitAudioContext;

            if (!AudioContextClass) return;

            audioContext ??= new AudioContextClass();

            audioContext.resume().catch(() => {});

        } catch (error) {
            console.error(error);
        }

    }, { once: true });

    function playSound() {

        if (!audioContext ||
            audioContext.state !== 'running') {
            return;
        }

        try {

            const oscillator = audioContext.createOscillator();

            const gain = audioContext.createGain();

            oscillator.type = 'sine';

            oscillator.frequency.setValueAtTime(
                880,
                audioContext.currentTime
            );

            gain.gain.setValueAtTime(
                0.12,
                audioContext.currentTime
            );

            gain.gain.exponentialRampToValueAtTime(
                0.001,
                audioContext.currentTime + 0.25
            );

            oscillator.connect(gain);

            gain.connect(audioContext.destination);

            oscillator.start();

            oscillator.stop(
                audioContext.currentTime + 0.25
            );

        } catch (error) {
            console.error(error);
        }
    }

    // Lấy số lượng tin chưa đọc từ database
    async function refreshUnreadCount() {

        const requestId = ++countRequest;

        try {

            const response = await fetch(config.unreadUrl, {
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-store'
            });

            if (!response.ok) return;

            const data = await response.json();

            if (requestId !== countRequest) return;

            const count = Number(data.count) || 0;

            if (badge) {

                badge.textContent =
                    count > 99 ? '99+' : String(count);

                badge.hidden = count <= 0;
            }

        } catch (error) {
            console.error('Lỗi đếm tin nhắn:', error);
        }
    }

    // Kiểm tra người dùng có đang xem đoạn chat này không
    function isViewingConversation(message) {

        const currentPath =
            window.location.pathname.replace(/\/$/, '');

        const chatPath = new URL(
            message.chat_url,
            window.location.origin
        ).pathname.replace(/\/$/, '');

        return currentPath === chatPath &&
            document.visibilityState === 'visible';
    }

    // Hiển thị thông báo nổi
    function showToast(message) {

        if (!container) return;

        const toast = document.createElement('div');

        toast.className = 'chat-toast';

        const avatar = document.createElement('img');

        avatar.className = 'chat-toast-avatar';

        avatar.src =
            message.sender_avatar || config.defaultAvatar;

        avatar.alt = '';

        avatar.onerror = function () {
            this.onerror = null;
            this.src = config.defaultAvatar;
        };

        const content = document.createElement('div');

        content.className = 'chat-toast-content';

        const title = document.createElement('div');

        title.className = 'chat-toast-title';

        title.textContent = 'Bạn có tin nhắn mới';

        const name = document.createElement('div');

        name.className = 'chat-toast-name';

        name.textContent =
            message.sender_name || 'Người dùng';

        const text = document.createElement('div');

        text.className = 'chat-toast-message';

        text.textContent = message.text;

        const close = document.createElement('button');

        close.type = 'button';

        close.className = 'chat-toast-close';

        close.textContent = '×';

        close.setAttribute('aria-label', 'Đóng thông báo');

        close.addEventListener('click', event => {

            event.stopPropagation();

            toast.remove();
        });

        content.append(title, name, text);

        toast.append(avatar, content, close);

        toast.addEventListener('click', () => {

            const url = new URL(
                message.chat_url,
                window.location.origin
            );

            if (url.origin === window.location.origin) {
                window.location.href = url.href;
            }
        });

        container.prepend(toast);

        // Tối đa 4 thông báo cùng lúc
        while (container.children.length > 4) {
            container.lastElementChild.remove();
        }

        setTimeout(() => toast.remove(), 6000);
    }

    // Nhận sự kiện trên kênh cá nhân
    window.Echo.private(
        `App.Models.User.${config.userId}`
    )
    .listen('.message.sent', message => {

        if (String(message.sender_id) ===
            String(config.userId)) {
            return;
        }

        const messageId = String(message.id);

        if (receivedMessages.has(messageId)) {
            return;
        }

        receivedMessages.add(messageId);

        if (receivedMessages.size > 1000) {
            receivedMessages.delete(
                receivedMessages.values().next().value
            );
        }

        refreshUnreadCount();

        // Phát sự kiện cho trang danh sách chat
        document.dispatchEvent(
            new CustomEvent('chat:new-message', {
                detail: message
            })
        );

        if (!isViewingConversation(message)) {

            showToast(message);

            playSound();
        }
    })
    .subscribed(() => {

        console.log('Đã kết nối thông báo Realtime');

        refreshUnreadCount();
    })
    .error(error => {

        console.error(
            'Lỗi kết nối thông báo Realtime:',
            error
        );
    });

    document.addEventListener(
        'chat:read',
        refreshUnreadCount
    );

    document.addEventListener('visibilitychange', () => {

        if (document.visibilityState === 'visible') {
            refreshUnreadCount();
        }
    });

    window.Echo.connector.pusher.connection.bind(
        'connected',
        refreshUnreadCount
    );

    refreshUnreadCount();
}

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initChatNotifications
    );

} else {

    initChatNotifications();
}