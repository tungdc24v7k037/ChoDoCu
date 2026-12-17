<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chat</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f5f5f5;
    }

    .chat-layout {
        height: 100vh;
        display: grid;
        grid-template-columns: 380px 1fr;
    }

    /* SIDEBAR */

    .chat-sidebar {
        background: #fff;
        border-right: 1px solid #e5e5e5;
        overflow-y: auto;
    }

    .chat-header {
        padding: 20px;
        border-bottom: 1px solid #eee;
    }

    .chat-header h2 {
        margin: 0 0 15px;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 10px;

        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 12px;
    }

    .search-box input {
        width: 100%;
        border: 0;
        outline: none;
    }

    .filters {
        display: flex;
        gap: 8px;

        padding: 15px 20px;
        border-bottom: 1px solid #eee;
    }

    .filters button {
        background: #fff;
        border: 1px solid #ddd;

        padding: 7px 12px;
        border-radius: 20px;
        cursor: pointer;
    }

    .conversation-item {
        display: flex;
        gap: 12px;

        padding: 14px 18px;

        color: #111;
        text-decoration: none;

        border-bottom: 1px solid #f2f2f2;
    }

    .conversation-item:hover,
    .conversation-item.active {
        background: #f3f3f3;
    }

    .conversation-avatar {
        width: 50px;
        height: 50px;

        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
    }

    .conversation-info {
        min-width: 0;
        flex: 1;
    }

    .conversation-info strong {
        display: block;
        margin-bottom: 5px;
    }

    .conversation-info p {
        margin: 0;

        color: #777;
        font-size: 13px;

        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* MAIN CHAT */

    .chat-main {
        min-height: 0;
        background: #fff;

        display: flex;
        flex-direction: column;

        min-width: 0;
    }

    .chat-topbar {
        height: 72px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        padding: 0 22px;
        border-bottom: 1px solid #eee;
    }

    .chat-user {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .chat-user img {
        width: 44px;
        height: 44px;

        border-radius: 50%;
        object-fit: cover;
    }

    .chat-user-name {
        font-weight: 700;
    }

    .online {
        margin-top: 3px;
        font-size: 12px;
        color: #16a34a;
    }

    /* PRODUCT INFO */

    .chat-product {
        display: flex;
        align-items: center;
        gap: 12px;

        padding: 12px 20px;

        background: #fafafa;
        border-bottom: 1px solid #eee;
    }

    .chat-product img {
        width: 60px;
        height: 60px;

        object-fit: cover;
        border-radius: 8px;
    }

    .product-title {
        font-weight: 600;
    }

    .product-price {
        margin-top: 5px;
        color: #f5223b;
        font-weight: 700;
    }

    /* MESSAGE AREA */

    .messages {
        min-height: 0;
        flex: 1;

        padding: 24px;

        overflow-y: auto;
        background: #f7f7f7;
    }

    .message-row {
        display: flex;
        margin-bottom: 12px;
    }

    .message-row.mine {
        justify-content: flex-end;
    }

    .message-row.theirs {
        justify-content: flex-start;
    }

    .bubble {
        max-width: 65%;

        padding: 10px 14px;
        border-radius: 16px;

        line-height: 1.4;
        word-break: break-word;
    }

    .mine .bubble {
        background: #ffd400;
        color: #111;

        border-bottom-right-radius: 4px;
    }

    .theirs .bubble {
        background: #fff;
        border: 1px solid #ddd;

        border-bottom-left-radius: 4px;
    }

    .message-time {
        margin-top: 5px;
        font-size: 11px;
        color: #999;
    }

    /* INPUT */

    .message-form {
        display: flex;
        align-items: center;
        gap: 10px;

        padding: 14px 18px;

        border-top: 1px solid #eee;
        background: #fff;
    }

    .message-form textarea {
        flex: 1;

        height: 48px;
        max-height: 120px;

        resize: none;

        border: 1px solid #ddd;
        border-radius: 24px;

        padding: 13px 18px;
        outline: none;

        font-family: inherit;
    }

    .message-form button {
        width: 48px;
        height: 48px;

        border: 0;
        border-radius: 50%;

        background: #ffd400;
        cursor: pointer;

        font-size: 18px;
    }

    @media (max-width: 800px) {
        .chat-layout {
            grid-template-columns: 1fr;
        }

        .chat-sidebar {
            display: none;
        }
    }
    .trade-box {
    padding: 14px 20px;
    background: white;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

.trade-box p {
    margin: 8px 0;
    line-height: 1.5;
}

.trade-box.trade-pending {
    background: #fffbeb;
    color: #92400e;
}

.trade-box.trade-success {
    background: #f0fdf4;
    color: #15803d;
}

.trade-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}

.trade-btn {
    padding: 11px 18px;
    border-radius: 9px;
    border: none;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
}

.trade-btn-green {
    background: #16a34a;
    color: white;
}

.trade-btn-gray {
    background: #e5e7eb;
    color: #444;
}

.trade-btn:disabled {
    opacity: .5;
    cursor: wait;
}

.trade-input {
    display: block;
    width: 100%;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 10px;
    margin: 8px 0;
    box-sizing: border-box;
    background: white;
}

.trade-rating-result {
    color: #eab308;
    font-size: 19px;
    margin-top: 10px;
}

.trade-comment {
    color: #374151;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.trade-box summary {
    cursor: pointer;
    font-weight: 600;
    margin-top: 10px;
}
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/js/app.js')
</head>


<body>

    @php
    $otherUser =
    $conversation->buyer_id == auth()->id()
    ? $conversation->seller
    : $conversation->buyer;
    @endphp

    <div class="chat-layout">

        {{-- SIDEBAR --}}
        <aside class="chat-sidebar">

            <div class="chat-header">
                <h2>Chat</h2>

                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input type="text" placeholder="Tìm cuộc trò chuyện...">
                </div>
            </div>

            <div class="filters">
                <button>Tất cả</button>
                <button>Chưa đọc</button>
                <button>Tin rác / Bỏ qua</button>
            </div>

            @foreach($conversations as $item)

            @php
            $person =
            $item->buyer_id == auth()->id()
            ? $item->seller
            : $item->buyer;
            @endphp

            <a data-conversation-id="{{ $item->id }}" href="{{ route('chat.show', $item) }}" class="conversation-item
                {{ $item->id === $conversation->id ? 'active' : '' }}">

                <img src="{{ $item->listing->primaryImage->image_path ?? asset('img/avatar-default.png') }}"
                    class="conversation-avatar" alt="">

                <div class="conversation-info">

                    <strong>
                        {{ $person->name ?? 'Người dùng' }}
                    </strong>

                    <p>
                        {{ $item->lastMessage?->message ?? $item->listing->title }}
                    </p>

                </div>

            </a>

            @endforeach

        </aside>


        {{-- MAIN CHAT --}}
        <main class="chat-main">

            <div class="chat-topbar">

                <div class="chat-user">

                    <img src="{{ asset('img/avatar-default.png') }}" alt="">

                    <div>
                        <div class="chat-user-name">
                            {{ $otherUser->name ?? 'Người dùng' }}
                        </div>

                        <div class="online" id="chatConnection">
                            Đang kết nối chat...
                        </div>
                    </div>

                </div>

                <a href="{{ route('home') }}">
                    <i class="fa-solid fa-house"></i>
                </a>

            </div>


            {{-- SẢN PHẨM ĐANG CHAT --}}
            <div class="chat-product">

                @if($conversation->listing->primaryImage)
                <img src="{{ $conversation->listing->primaryImage->image_path }}"
                    alt="{{ $conversation->listing->title }}">
                @endif

                <div>
                    <div class="product-title">
                        {{ $conversation->listing->title }}
                    </div>

                    <div class="product-price">
                        {{ number_format(
                        $conversation->listing->price,
                        0,
                        ',',
                        '.'
                    ) }} đ
                    </div>
                </div>

            </div>


            {{-- MESSAGE LIST --}}
            <div id="tradePanel"></div>
            <div class="messages" id="messages">

                @foreach($conversation->messages->sortBy('id') as $message)

                <div data-message-id="{{ $message->id }}" class="message-row
            {{ $message->sender_id == auth()->id()
                ? 'mine'
                : 'theirs' }}
        ">

                    <div class="bubble">

                        {{ $message->message }}

                        <div class="message-time">
                            {{ $message->created_at->format('H:i') }}
                        </div>

                    </div>

                </div>

                @endforeach

            </div>

            <form id="messageForm" action="{{ route('chat.send', $conversation) }}" method="POST" class="message-form">
                @csrf

                <textarea id="messageInput" name="message" maxlength="2000" placeholder="Nhập tin nhắn..." required></textarea>

                <button type="submit">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>

        </main>

    </div>


    

<script type="module">
const form = document.getElementById('messageForm');
const input = document.getElementById('messageInput');
const messages = document.getElementById('messages');
const status = document.getElementById('chatConnection');
const userId = @json(auth()->id());
const conversationId = @json($conversation->id);
const conversationIds = @json($conversations->pluck('id')->values());
const readUrl = {{ Illuminate\Support\Js::from(route('chat.read', $conversation)) }};
const token = form.querySelector('[name="_token"]').value;
const seen = new Set([...messages.querySelectorAll('[data-message-id]')].map(el => String(el.dataset.messageId)));
let sending = false;
function scrollBottom() { messages.scrollTop = messages.scrollHeight; }
function updateSidebar(m) {
    const item = document.querySelector(`[data-conversation-id="${Number(m.conversation_id)}"]`);
    if (!item) return;
    item.querySelector('.conversation-info p').textContent = m.text;
    const first = item.parentElement.querySelector('.conversation-item');
    if (first !== item) first.before(item);
}
function append(m) {
    if (seen.has(String(m.id))) return;
    seen.add(String(m.id));
    const row = document.createElement('div');
    row.dataset.messageId = m.id;
    row.className = 'message-row ' + (String(m.sender_id) === String(userId) ? 'mine' : 'theirs');
    const bubble = document.createElement('div'); bubble.className = 'bubble';
    const text = document.createElement('div'); text.textContent = m.text;
    const time = document.createElement('div'); time.className = 'message-time'; time.textContent = m.time;
    bubble.append(text, time); row.append(bubble); messages.append(row); scrollBottom();
}
async function markRead() {

    if (document.visibilityState !== 'visible') {
        return;
    }

    try {

        const response = await fetch(readUrl, {

            method: 'POST',

            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            }
        });

        if (response.ok) {

            document.dispatchEvent(
                new Event('chat:read')
            );
        }

    } catch (error) {

        console.error(error);
    }
}
form.addEventListener('submit', async e => {
    e.preventDefault(); const text = input.value.trim(); if (!text || sending) return;
    sending = true; const button = form.querySelector('button'); button.disabled = true;
    try {
        const headers = {'X-CSRF-TOKEN':token,'Accept':'application/json','Content-Type':'application/json'};
        const socket = window.Echo?.socketId(); if (socket) headers['X-Socket-ID'] = socket;
        const response = await fetch(form.action,{method:'POST',headers,body:JSON.stringify({message:text})});
        const data = await response.json(); if (!response.ok) throw new Error(data.message || 'Không gửi được tin nhắn');
        append(data.message); updateSidebar(data.message); if(input.value.trim() === text) input.value = ''; input.focus();
    } catch(e) { alert(e.message); } finally { sending = false; button.disabled = false; }
});
input.addEventListener('keydown', e => { if(e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); form.requestSubmit(); } });
scrollBottom();
if (window.Echo) {
    for (const id of conversationIds) {
        const channel = window.Echo.private(`chat.${id}`);
        channel.listen('.message.sent', m => {
            updateSidebar(m);
            if (String(m.conversation_id) === String(conversationId)) {
                append(m); if (String(m.sender_id) !== String(userId)) markRead();
            }
        });
        if (String(id) === String(conversationId)) {
            channel.subscribed(() => { status.textContent = '● Chat realtime đã kết nối'; });
            channel.error(e => { status.textContent = 'Không thể kết nối chat'; console.error(e); });
        }
    }
    window.Echo.connector.pusher.connection.bind('state_change', ({current}) => {
        if(current !== 'connected') status.textContent = 'Chat realtime: mất kết nối / đang kết nối';
    });
} else { status.textContent = 'Chưa tải Laravel Echo'; }
document.addEventListener('visibilitychange', markRead);
// XÁC NHẬN GIAO DỊCH

const tradePanel = document.getElementById('tradePanel');

const tradePanelUrl = @json(
    route('trades.panel', $conversation->id)
);

let tradeProcessing = false;
let tradeRequestNumber = 0;

async function loadTradePanel(force = false) {

    if (tradeProcessing) return;

    // Không làm mất nội dung người mua đang nhập đánh giá
    if (!force && tradePanel.querySelector('details[open]')) {
        return;
    }

    const requestId = ++tradeRequestNumber;

    try {

        const response = await fetch(tradePanelUrl, {

            headers: {
                'Accept': 'text/html',
                'X-Requested-With': 'XMLHttpRequest'
            },

            cache: 'no-store'
        });

        if (!response.ok) return;

        const html = await response.text();

        if (requestId === tradeRequestNumber) {

            tradePanel.innerHTML = html;
        }

    } catch (error) {

        console.error('Lỗi tải giao dịch:', error);
    }
}

tradePanel.addEventListener('submit', async function (event) {

    event.preventDefault();

    if (tradeProcessing) return;

    const tradeForm = event.target;

    const formData = new FormData(tradeForm);

    // Lấy giá trị từ nút xác nhận hoặc hủy
    if (event.submitter?.name) {

        formData.set(
            event.submitter.name,
            event.submitter.value
        );
    }

    if (formData.get('status') === 'confirmed') {

        if (!confirm(
            'Bạn xác nhận đã hoàn tất giao dịch này?'
        )) return;
    }

    tradeProcessing = true;

    // Hủy hiệu lực những phản hồi tải cũ
    tradeRequestNumber++;

    const buttons = tradeForm.querySelectorAll('button');

    buttons.forEach(button => button.disabled = true);

    let completed = false;

    try {

        const response = await fetch(tradeForm.action, {

            method: 'POST',

            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },

            body: formData
        });

        const result = await response.json();

        if (!response.ok || !result.success) {

            throw new Error(
                result.message || 'Không thể xử lý giao dịch.'
            );
        }

        completed = true;

    } catch (error) {

        alert(error.message);

    } finally {

        tradeProcessing = false;

        buttons.forEach(button => button.disabled = false);
    }

    if (completed) {

        await loadTradePanel(true);
    }
});

// Nhận thay đổi giao dịch từ người bên kia
if (window.Echo) {

    window.Echo.private(`chat.${conversationId}`)
        .listen('.trade.changed', function () {

            loadTradePanel();

        })
        .subscribed(function () {

            loadTradePanel();
        });
}

// Đồng bộ lại khi quay vào cuộc trò chuyện
document.addEventListener('visibilitychange', function () {

    if (document.visibilityState === 'visible') {

        loadTradePanel();
    }
});

// Dự phòng khi WebSocket mất kết nối
setInterval(function () {

    if (document.visibilityState === 'visible') {

        loadTradePanel();
    }

}, 30000);

loadTradePanel();
</script>
</body>

</html>