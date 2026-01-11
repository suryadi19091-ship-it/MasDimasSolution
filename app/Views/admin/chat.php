<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0"><i class="bi bi-chat-dots me-2"></i>Chat - Permintaan #<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?></h5>
                    <small class="text-muted">Pelanggan: <?= $request['customer_name'] ?></small>
                </div>
                <a href="/admin/request/<?= $request['id'] ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            
            <div class="card-body chat-container" id="chatContainer">
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $msg): ?>
                        <div class="chat-message <?= $msg['sender_id'] == session()->get('user_id') ? 'sent' : 'received' ?>">
                            <div class="message-bubble">
                                <div class="message-sender"><?= $msg['sender_name'] ?> <span class="badge bg-<?= $msg['sender_role'] === 'admin' ? 'primary' : 'secondary' ?> ms-1"><?= ucfirst($msg['sender_role']) ?></span></div>
                                <div class="message-text"><?= nl2br(htmlspecialchars($msg['message'])) ?></div>
                                <div class="message-time"><?= date('d M Y, H:i', strtotime($msg['created_at'])) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5" id="noMessages">
                        <i class="bi bi-chat-dots text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">Belum ada pesan. Mulai percakapan dengan pelanggan.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="card-footer bg-white">
                <form id="chatForm" class="d-flex gap-2">
                    <?= csrf_field() ?>
                    <input type="text" class="form-control" id="messageInput" name="message" placeholder="Ketik pesan..." autocomplete="off" required>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .chat-container {
        height: 400px;
        overflow-y: auto;
        padding: 1rem;
        background: #f8fafc;
    }
    
    .chat-message {
        margin-bottom: 1rem;
        display: flex;
    }
    
    .chat-message.sent {
        justify-content: flex-end;
    }
    
    .chat-message.received {
        justify-content: flex-start;
    }
    
    .message-bubble {
        max-width: 70%;
        padding: 0.75rem 1rem;
        border-radius: 1rem;
    }
    
    .chat-message.sent .message-bubble {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        border-bottom-right-radius: 0.25rem;
    }
    
    .chat-message.received .message-bubble {
        background: white;
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 0.25rem;
    }
    
    .message-sender {
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    
    .chat-message.sent .message-sender {
        color: rgba(255,255,255,0.8);
    }
    
    .chat-message.received .message-sender {
        color: #64748b;
    }
    
    .message-time {
        font-size: 0.7rem;
        margin-top: 0.25rem;
    }
    
    .chat-message.sent .message-time {
        color: rgba(255,255,255,0.6);
    }
    
    .chat-message.received .message-time {
        color: #94a3b8;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const chatContainer = document.getElementById('chatContainer');
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    
    // Scroll to bottom
    chatContainer.scrollTop = chatContainer.scrollHeight;
    
    // Send message
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const message = messageInput.value.trim();
        if (!message) return;
        
        fetch('/admin/chat/<?= $request['id'] ?>/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new URLSearchParams({
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>',
                'message': message
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove no messages placeholder
                const noMessages = document.getElementById('noMessages');
                if (noMessages) noMessages.remove();
                
                // Add message to chat
                const msgDiv = document.createElement('div');
                msgDiv.className = 'chat-message sent';
                msgDiv.innerHTML = `
                    <div class="message-bubble">
                        <div class="message-sender"><?= session()->get('user_name') ?> <span class="badge bg-primary ms-1">Admin</span></div>
                        <div class="message-text">${message.replace(/\n/g, '<br>')}</div>
                        <div class="message-time">Baru saja</div>
                    </div>
                `;
                chatContainer.appendChild(msgDiv);
                
                // Clear input and scroll
                messageInput.value = '';
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        });
    });
</script>
<?= $this->endSection() ?>
