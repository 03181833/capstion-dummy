<div class="container-fluid py-4">
    <div class="row">
        <!-- Users Sidebar -->
        <div class="col-md-4 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-people-fill me-2 text-primary"></i>
                        Contacts
                        <span class="badge bg-primary ms-2" id="online-count">0</span>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <!-- Online Users Section -->
                    <div class="p-3 border-bottom">
                        <h6 class="text-success mb-3">
                            <i class="bi bi-circle-fill me-2" style="font-size: 10px;"></i>
                            Online
                        </h6>
                        <div id="online-users-list" class="users-list">
                            <div class="text-muted text-center py-3">Loading...</div>
                        </div>
                    </div>
                    
                    <!-- Offline Users Section -->
                    <div class="p-3">
                        <h6 class="text-secondary mb-3">
                            <i class="bi bi-circle me-2" style="font-size: 10px;"></i>
                            Offline
                        </h6>
                        <div id="offline-users-list" class="users-list">
                            <div class="text-muted text-center py-3">Loading...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Chat Area -->
        <div class="col-md-8 col-lg-9">
            <div class="card shadow-sm">
                <!-- Chat Header -->
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0" id="chat-with">
                            <i class="bi bi-chat-dots-fill me-2 text-primary"></i>
                            Select a user to chat
                        </h5>
                        <small class="text-muted" id="connection-status">Connecting...</small>
                    </div>
                    <div>
                        <span class="badge bg-light text-dark p-2">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ Auth::user()->name }}
                        </span>
                    </div>
                </div>
                
                <!-- Messages Container -->
                <div class="card-body" style="height: 500px; overflow-y: auto; background: #f8f9fa;" id="messages-container">
                    <div class="text-center text-muted py-5" id="no-chat-selected">
                        <i class="bi bi-chat-square-text" style="font-size: 48px;"></i>
                        <h5 class="mt-3">No conversation selected</h5>
                        <p class="mb-0">Click on a user from the sidebar to start chatting</p>
                    </div>
                </div>
                
                <!-- Message Input (hidden until user selected) -->
                <div class="card-footer bg-white" id="message-input-area" style="display: none;">
                    <form id="message-form">
                        @csrf
                        <input type="hidden" id="receiver-id" value="">
                        <div class="input-group">
                            <input type="text" 
                                   class="form-control form-control-lg" 
                                   id="message-input" 
                                   placeholder="Type your message..." 
                                   autocomplete="off">
                            <button class="btn btn-primary px-4" type="submit" id="send-button">
                                <i class="bi bi-send-fill me-2"></i>Send
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.users-list {
    max-height: 250px;
    overflow-y: auto;
}

.user-item {
    display: flex;
    align-items: center;
    padding: 10px 12px;
    margin-bottom: 5px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
    background: white;
    border: 1px solid #e9ecef;
    position: relative;
}

.user-item:hover {
    background: #f8f9fa;
    transform: translateX(3px);
    border-color: #0d6efd;
}

.user-item.active {
    background: #e7f1ff;
    border-color: #0d6efd;
}

.user-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #0d6efd;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 10px;
    font-weight: bold;
    font-size: 14px;
}

.user-status {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    margin-left: 5px;
}

.status-online {
    background: #198754;
    box-shadow: 0 0 0 2px rgba(25, 135, 84, 0.2);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

.status-offline {
    background: #6c757d;
}

.message-bubble {
    max-width: 70%;
    margin-bottom: 10px;
    padding: 10px 14px;
    border-radius: 12px;
    position: relative;
    word-wrap: break-word;
}

.message-own {
    background: #0d6efd;
    color: white;
    margin-left: auto;
    border-bottom-right-radius: 4px;
}

.message-other {
    background: white;
    border: 1px solid #e9ecef;
    margin-right: auto;
    border-bottom-left-radius: 4px;
}

.message-time {
    font-size: 10px;
    margin-top: 4px;
    opacity: 0.7;
}

.message-own .message-time {
    color: rgba(255,255,255,0.8);
}

.message-other .message-time {
    color: #6c757d;
}

.unread-badge {
    background: #dc3545;
    color: white;
    border-radius: 50%;
    min-width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    font-weight: bold;
    margin-left: auto;
    padding: 0 4px;
}

::-webkit-scrollbar {
    width: 5px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: #0d6efd;
    border-radius: 10px;
}

.typing-indicator {
    font-size: 12px;
    color: #6c757d;
    font-style: italic;
    margin-left: 45px;
}
</style>

<!-- Add Bootstrap Icons if not already in your layout -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/pusher-js@8.0.1/dist/web/pusher.min.js"></script>
<script>
    // Configuration
    const config = {
        appKey: '{{ env("REVERB_APP_KEY") }}',
        host: '{{ env("REVERB_HOST", "127.0.0.1") }}',
        port: {{ env("REVERB_PORT", 8080) }},
        currentUserId: {{ Auth::id() }},
        currentUserName: '{{ Auth::user()->name }}',
        csrfToken: '{{ csrf_token() }}',
        selectedUserId: null
    };
    
    console.log('✅ Chat initialized', config);
    
    let pusher = null;
    let privateChannel = null;
    let isConnected = false;
    let pingInterval = null;
    
    // Initialize WebSocket
    function initWebSocket() {
        try {
            pusher = new Pusher(config.appKey, {
                wsHost: config.host,
                wsPort: config.port,
                wssPort: config.port,
                forceTLS: false,
                enabledTransports: ['ws', 'wss'],
                cluster: 'mt1',
                disableStats: true,
                authEndpoint: '/broadcasting/auth',
                auth: {
                    headers: {
                        'X-CSRF-TOKEN': config.csrfToken
                    }
                }
            });
            
            pusher.connection.bind('connected', function() {
                console.log('✅ WebSocket connected');
                isConnected = true;
                document.getElementById('connection-status').innerHTML = 'Connected';
                document.getElementById('connection-status').style.color = '#198754';
                
                // Subscribe to private channel for current user
                privateChannel = pusher.subscribe('private.user.' + config.currentUserId);
                
                privateChannel.bind('private.message', function(data) {
                    console.log('📩 Private message received:', data);
                    
                    // If message is from currently selected user, display it
                    if (config.selectedUserId == data.sender.id) {
                        displayMessage(data);
                        
                        // Mark as read
                        fetch('/chat/mark-read', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': config.csrfToken
                            },
                            body: JSON.stringify({
                                sender_id: data.sender.id
                            })
                        });
                    } else {
                        // Update unread count
                        updateUnreadCount(data.sender.id);
                        
                        // Show browser notification
                        showNotification(data.sender.name, data.message);
                    }
                });
                
                // Load users
                loadUsers();
                
                // Start ping interval
                startPingInterval();
            });
            
            pusher.connection.bind('error', function(error) {
                console.error('❌ WebSocket error:', error);
                document.getElementById('connection-status').innerHTML = 'Connection failed';
                document.getElementById('connection-status').style.color = '#dc3545';
            });
            
            pusher.connection.bind('disconnected', function() {
                console.log('⚠️ WebSocket disconnected');
                isConnected = false;
                document.getElementById('connection-status').innerHTML = 'Disconnected';
                document.getElementById('connection-status').style.color = '#dc3545';
                stopPingInterval();
            });
            
        } catch (error) {
            console.error('❌ Failed to initialize:', error);
        }
    }
    
    // Load all users
    function loadUsers() {
        fetch('/chat/users')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderUsers(data.online, data.offline);
                    document.getElementById('online-count').textContent = data.online.length;
                }
            })
            .catch(error => console.error('Error loading users:', error));
    }
    
    // Render users in sidebar
    function renderUsers(online, offline) {
        const onlineList = document.getElementById('online-users-list');
        const offlineList = document.getElementById('offline-users-list');
        
        // Online users
        if (online.length > 0) {
            onlineList.innerHTML = online.map(user => {
                const unreadBadge = user.unread_count > 0 ? 
                    `<span class="unread-badge">${user.unread_count}</span>` : '';
                
                return `
                    <div class="user-item" onclick="selectUser(${user.id}, '${user.name}', this)">
                        <div class="user-avatar">${user.name.charAt(0).toUpperCase()}</div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center">
                                <strong>${user.name}</strong>
                                <span class="user-status status-online"></span>
                            </div>
                        </div>
                        ${unreadBadge}
                    </div>
                `;
            }).join('');
        } else {
            onlineList.innerHTML = '<div class="text-muted text-center py-3">No users online</div>';
        }
        
        // Offline users
        if (offline.length > 0) {
            offlineList.innerHTML = offline.map(user => {
                const unreadBadge = user.unread_count > 0 ? 
                    `<span class="unread-badge">${user.unread_count}</span>` : '';
                
                return `
                    <div class="user-item" onclick="selectUser(${user.id}, '${user.name}', this)">
                        <div class="user-avatar">${user.name.charAt(0).toUpperCase()}</div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center">
                                <strong>${user.name}</strong>
                                <span class="user-status status-offline"></span>
                            </div>
                        </div>
                        ${unreadBadge}
                    </div>
                `;
            }).join('');
        } else {
            offlineList.innerHTML = '<div class="text-muted text-center py-3">No offline users</div>';
        }
    }
    
    // Select user to chat
    function selectUser(userId, userName, element) {
        config.selectedUserId = userId;
        
        // Update chat header
        document.getElementById('chat-with').innerHTML = `
            <i class="bi bi-person-circle me-2 text-primary"></i>
            Chat with ${userName}
        `;
        
        // Show input area
        document.getElementById('message-input-area').style.display = 'block';
        document.getElementById('no-chat-selected').style.display = 'none';
        document.getElementById('receiver-id').value = userId;
        document.getElementById('message-input').focus();
        
        // Remove active class from all users
        document.querySelectorAll('.user-item').forEach(item => {
            item.classList.remove('active');
        });
        
        // Add active class to selected user
        if (element) {
            element.classList.add('active');
        }
        
        // Hide unread badge for this user
        if (element) {
            const badge = element.querySelector('.unread-badge');
            if (badge) badge.style.display = 'none';
        }
        
        // Load conversation
        loadConversation(userId);
        
        // Mark messages as read
        fetch('/chat/mark-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': config.csrfToken
            },
            body: JSON.stringify({
                sender_id: userId
            })
        });
    }
    
    // Load conversation
    function loadConversation(userId) {
        fetch(`/chat/conversation/${userId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const container = document.getElementById('messages-container');
                    container.innerHTML = '';
                    
                    if (data.messages.length === 0) {
                        container.innerHTML = `
                            <div class="text-center text-muted py-5">
                                <i class="bi bi-chat" style="font-size: 48px;"></i>
                                <h5 class="mt-3">No messages yet</h5>
                                <p>Send a message to start the conversation</p>
                            </div>
                        `;
                    } else {
                        data.messages.forEach(message => {
                            displayMessage(message);
                        });
                    }
                    
                    scrollToBottom();
                }
            })
            .catch(error => console.error('Error loading conversation:', error));
    }
    
    // Display message
    // Display message
function displayMessage(data) {
    const container = document.getElementById('messages-container');
    
    // Handle both formats (from send or from receive)
    let senderId, senderName, messageText, messageTime;
    
    if (data.sender) {
        // From receive event
        senderId = data.sender.id;
        senderName = data.sender.name;
        messageText = data.message;
        messageTime = data.time;
    } else if (data.sender_id) {
        // From conversation load
        senderId = data.sender_id;
        senderName = data.sender ? data.sender.name : (data.sender_id == config.currentUserId ? config.currentUserName : 'Unknown');
        messageText = data.message;
        messageTime = data.time;
    } else {
        console.error('Unknown message format:', data);
        return;
    }
    
    const isOwn = senderId == config.currentUserId;
    
    // Remove empty state if it exists
    const emptyState = container.querySelector('.text-center.py-5');
    if (emptyState) emptyState.remove();
    
    const messageHtml = `
        <div class="d-flex ${isOwn ? 'justify-content-end' : 'justify-content-start'}">
            <div class="message-bubble ${isOwn ? 'message-own' : 'message-other'}">
                ${!isOwn ? `<div><small><strong>${senderName}</strong></small></div>` : ''}
                <div>${messageText}</div>
                <div class="message-time text-end">${messageTime}</div>
            </div>
        </div>
    `; 
    
    container.insertAdjacentHTML('beforeend', messageHtml);
    scrollToBottom();
}  
    
    // Update unread count
    function updateUnreadCount(senderId) {
        const userItems = document.querySelectorAll('.user-item');
        userItems.forEach(item => {
            const nameElement = item.querySelector('strong');
            if (nameElement && nameElement.textContent.includes(senderId.toString())) {
                let badge = item.querySelector('.unread-badge');
                if (badge) {
                    const currentCount = parseInt(badge.textContent) || 0;
                    badge.textContent = currentCount + 1;
                    badge.style.display = 'flex';
                }
            }
        });
    }
    
    // Show browser notification
    function showNotification(senderName, message) {
        if (Notification.permission === 'granted') {
            new Notification('New Message', {
                body: `${senderName}: ${message.substring(0, 50)}${message.length > 50 ? '...' : ''}`,
                icon: '/favicon.ico'
            });
        } else if (Notification.permission !== 'denied') {
            Notification.requestPermission();
        }
    }
    
    // Send private message
    document.getElementById('message-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const input = document.getElementById('message-input');
        const message = input.value.trim();
        const receiverId = document.getElementById('receiver-id').value;
        
        if (!message) {
            alert('Please enter a message');
            return;
        }
        
        if (!receiverId) {
            alert('Please select a user to chat with');
            return;
        }
        
        if (!isConnected) {
            alert('Not connected to chat server. Please wait...');
            return;
        }
        
        console.log('Sending to:', receiverId, 'Message:', message);
        
        fetch('/chat/private/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': config.csrfToken
            },
            body: JSON.stringify({
                receiver_id: receiverId,
                message: message
            })
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Send response:', data);
            if (data.success) {
                input.value = '';
                // Display own message immediately
                displayMessage({
                    sender_id: config.currentUserId,
                    message: message,
                    time: data.message.time || new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                    sender: {
                        id: config.currentUserId,
                        name: config.currentUserName
                    }
                });
            } else {
                alert('Failed to send: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Send error:', error);
            alert('Failed to send message. Check console.');
        });
    });
    
    // Start ping interval
    function startPingInterval() {
        pingInterval = setInterval(() => {
            if (isConnected) {
                fetch('/chat/ping', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken
                    },
                    body: JSON.stringify({
                        room_id: 1 // Default room
                    })
                })
                .then(response => response.json())
                .then(data => {
                    console.log('🏓 Ping sent');
                })
                .catch(error => {
                    console.error('Ping error:', error);
                });
            }
        }, 30000); // Every 30 seconds
    }
    
    function stopPingInterval() {
        if (pingInterval) {
            clearInterval(pingInterval);
            pingInterval = null;
        }
    }
    
    // Scroll to bottom
    function scrollToBottom() {
        const container = document.getElementById('messages-container');
        container.scrollTop = container.scrollHeight;
    }
    
    // Request notification permission
    if (Notification.permission !== 'granted' && Notification.permission !== 'denied') {
        Notification.requestPermission();
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        console.log('🚀 Page loaded, initializing chat...');
        initWebSocket();
        
        // Load users every 30 seconds
        setInterval(loadUsers, 30000);
    });
</script>