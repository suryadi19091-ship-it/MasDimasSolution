<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col" style="height: calc(100vh - 140px);">
    <!-- Header -->
    <div class="px-5 py-3 border-b border-slate-100 flex items-center justify-between flex-shrink-0">
        <div class="flex items-center gap-3">
            <a href="/admin/request/<?= $request['id'] ?>" class="text-slate-400 hover:text-slate-600"><i
                    class="bi bi-arrow-left text-lg"></i></a>
            <div>
                <h5 class="font-semibold text-sm m-0">Chat - #<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?></h5>
                <span class="text-xs text-slate-400"><?= $request['customer_name'] ?> •
                    <?= $request['service_name'] ?></span>
            </div>
        </div>
        <div class="w-2 h-2 bg-green-400 rounded-full"></div>
    </div>

    <!-- Messages -->
    <div id="chatMessages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50">
        <?php if (!empty($messages)): ?>
            <?php foreach ($messages as $msg): ?>
                <?php $isMe = ($msg['sender_id'] == session()->get('user_id')); ?>
                <div class="flex <?= $isMe ? 'justify-end' : 'justify-start' ?>">
                    <div
                        class="max-w-[75%] <?= $isMe ? 'bg-primary text-white' : 'bg-white shadow-sm' ?> rounded-2xl px-4 py-2.5 <?= $isMe ? 'rounded-br-md' : 'rounded-bl-md' ?>">
                        <?php if (!$isMe): ?>
                            <div class="text-xs font-semibold text-primary mb-1"><?= $msg['sender_name'] ?? 'Customer' ?></div>
                        <?php endif; ?>
                        <?php if (!empty($msg['attachment'])): ?>
                            <img src="<?= base_url('writable/' . $msg['attachment']) ?>" alt="Attachment"
                                class="max-h-48 rounded-lg mb-2 cursor-pointer" onclick="window.open(this.src,'_blank')">
                        <?php endif; ?>
                        <p class="text-sm m-0"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                        <div class="text-[10px] mt-1 <?= $isMe ? 'text-white/60' : 'text-slate-400' ?> text-right">
                            <?= date('H:i', strtotime($msg['created_at'])) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-10"><i class="bi bi-chat-dots text-slate-300 text-4xl"></i>
                <p class="text-slate-400 text-sm mt-2">Belum ada pesan.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Input -->
    <div class="p-3 border-t border-slate-100 flex-shrink-0 bg-white">
        <form action="/admin/chat/<?= $request['id'] ?>/send" method="POST" enctype="multipart/form-data"
            class="flex items-end gap-2">
            <?= csrf_field() ?>
            <label class="cursor-pointer text-slate-400 hover:text-primary p-2"><i
                    class="bi bi-paperclip text-lg"></i><input type="file" name="attachment" accept="image/*"
                    class="hidden"
                    onchange="this.form.querySelector('.file-name').textContent=this.files[0]?.name||''"></label>
            <div class="flex-1">
                <div class="flex-1">
                    <span id="fileName" class="text-xs text-primary block truncate max-w-[150px]"></span>
                    <input type="text" id="messageInput" name="message" placeholder="Tulis pesan..." required
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary outline-none">
                </div>
                <button type="submit" id="sendBtn"
                    class="bg-primary hover:bg-primary-dark text-white p-2.5 rounded-xl transition-colors"><i
                        class="bi bi-send"></i></button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const chatContainer = document.getElementById('chatMessages');
    const chatForm = document.querySelector('form');
    const sendBtn = document.getElementById('sendBtn');
    const messageInput = document.getElementById('messageInput');
    const fileInput = document.querySelector('input[type="file"]');
    const fileNameDisplay = document.getElementById('fileName');
    const requestId = <?= $request['id'] ?>;

    // Auto scroll to bottom initially
    if (chatContainer) chatContainer.scrollTop = chatContainer.scrollHeight;

    // Track the highest message ID we've displayed
    let lastMessageId = <?= !empty($messages) ? max(array_column($messages, 'id')) : 0 ?>;

    // Fetch new messages periodically
    function pollMessages() {
        fetch(`/api/chat/${requestId}/new-messages?last_id=${lastMessageId}`)
            .then(res => res.json())
            .then(data => {
                if (data.success && data.messages.length > 0) {
                    // Remove "no messages" placeholder if it exists
                    const emptyState = chatContainer.querySelector('.text-center.py-10');
                    if (emptyState) {
                        emptyState.remove();
                    }

                    let shouldScroll = chatContainer.scrollHeight - chatContainer.scrollTop <= chatContainer.clientHeight + 50;

                    const newMessagesHtml = data.messages.map(msg => buildMessageHtml(msg)).join('');
                    chatContainer.insertAdjacentHTML('beforeend', newMessagesHtml);

                    // Update last message ID tracking
                    const maxId = Math.max(...data.messages.map(m => parseInt(m.id)));
                    if (maxId > lastMessageId) {
                        lastMessageId = maxId;
                    }

                    if (shouldScroll) {
                        chatContainer.scrollTop = chatContainer.scrollHeight;
                    }
                }
            })
            .catch(err => console.error('Error polling messages:', err))
            .finally(() => {
                setTimeout(pollMessages, 3000);
            });
    }

    // Start polling
    setTimeout(pollMessages, 3000);

    // Handle AJAX Form Submission
    chatForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const submitUrl = form.getAttribute('action');

        // Optimistic UI - disable input during send
        messageInput.disabled = true;
        sendBtn.disabled = true;
        sendBtn.innerHTML = '<i class="bi bi-hourglass-split"></i>';

        fetch(submitUrl, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Clear input
                    messageInput.value = '';
                    fileInput.value = '';
                    fileNameDisplay.textContent = '';

                    // Immediately pull new messages
                    pollMessages();
                } else {
                    alert(data.message || 'Gagal mengirim pesan');
                }
            })
            .catch(err => {
                console.error('Submit error:', err);
                alert('Terjadi kesalahan koneksi.');
            })
            .finally(() => {
                messageInput.disabled = false;
                sendBtn.disabled = false;
                sendBtn.innerHTML = '<i class="bi bi-send"></i>';
                setTimeout(() => messageInput.focus(), 50); // Small delay to avoid mobile keyboard blip
            });
    });

    // Helper to format incoming JSON into HTML chat bubble
    function buildMessageHtml(msg) {
        const isMe = msg.is_mine;
        const alignmentClass = isMe ? 'justify-end' : 'justify-start';
        const bubbleClass = isMe ? 'bg-primary text-white rounded-br-md' : 'bg-white shadow-sm rounded-bl-md';
        const senderNameHtml = !isMe ? `<div class="text-xs font-semibold text-primary mb-1">${msg.sender_name || 'Customer'}</div>` : '';
        const attachmentHtml = msg.attachment
            ? `<img src="/writable/uploads/chat/${msg.attachment.split('/').pop()}" alt="Attachment" class="max-h-48 rounded-lg mb-2 cursor-pointer" onclick="window.open(this.src,'_blank')">`
            : '';
        const timeClass = isMe ? 'text-white/60' : 'text-slate-400';

        // Escape message content safely
        const tempDiv = document.createElement('div');
        tempDiv.textContent = msg.message;
        const safeMessage = tempDiv.innerHTML.replace(/\n/g, '<br>');

        return `
            <div class="flex ${alignmentClass} mb-3">
                <div class="max-w-[75%] ${bubbleClass} rounded-2xl px-4 py-2.5">
                    ${senderNameHtml}
                    ${attachmentHtml}
                    <p class="text-sm m-0">${safeMessage}</p>
                    <div class="text-[10px] mt-1 text-right ${timeClass}">
                        ${msg.time_formatted}
                    </div>
                </div>
            </div>
        `;
    }

    // Update filename display safely
    fileInput.addEventListener('change', function () {
        fileNameDisplay.textContent = this.files[0]?.name || '';
    });
</script>
<?= $this->endSection() ?>