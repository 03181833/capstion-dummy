<!DOCTYPE html>
<html>
<head>
    <title>Chat Test</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pusher-js@8.0.1/dist/web/pusher.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3>Chat Test Page</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Test 1: WebSocket Connection</h5>
                        <button class="btn btn-info mb-3" onclick="testWebSocket()">Test WebSocket</button>
                        <div id="ws-result" class="alert alert-secondary"></div>
                    </div>
                    <div class="col-md-6">
                        <h5>Test 2: API Connection</h5>
                        <button class="btn btn-info mb-3" onclick="testAPI()">Test API</button>
                        <div id="api-result" class="alert alert-secondary"></div>
                    </div>
                </div>
                
                <hr>
                
                <h5>Test 3: Send Message</h5>
                <div class="input-group mb-3">
                    <input type="text" id="test-message" class="form-control" placeholder="Type test message">
                    <button class="btn btn-success" onclick="testSend()">Send Test</button>
                </div>
                <div id="send-result" class="alert alert-secondary"></div>
            </div>
        </div>
    </div>
    
    <script>
        const config = {
            appKey: '{{ env("REVERB_APP_KEY") }}',
            host: '{{ env("REVERB_HOST", "127.0.0.1") }}',
            port: {{ env("REVERB_PORT", 8080) }},
            csrfToken: '{{ csrf_token() }}'
        };
        
        function testWebSocket() {
            const result = document.getElementById('ws-result');
            result.innerHTML = 'Testing WebSocket...';
            
            try {
                const pusher = new Pusher(config.appKey, {
                    wsHost: config.host,
                    wsPort: config.port,
                    wssPort: config.port,
                    forceTLS: false,
                    enabledTransports: ['ws', 'wss'],
                    cluster: 'mt1'
                });
                
                pusher.connection.bind('connected', function() {
                    result.innerHTML = '<span class="text-success">✅ WebSocket connected successfully!</span>';
                });
                
                pusher.connection.bind('error', function(err) {
                    result.innerHTML = '<span class="text-danger">❌ WebSocket error: ' + JSON.stringify(err) + '</span>';
                });
                
                setTimeout(() => {
                    if (!pusher.connection.connection) {
                        result.innerHTML = '<span class="text-warning">⏱️ WebSocket connection timeout</span>';
                    }
                }, 5000);
                
            } catch (err) {
                result.innerHTML = '<span class="text-danger">❌ Error: ' + err.message + '</span>';
            }
        }
        
        function testAPI() {
            const result = document.getElementById('api-result');
            result.innerHTML = 'Testing API...';
            
            fetch('/chat/test-api', {
                headers: {
                    'X-CSRF-TOKEN': config.csrfToken
                }
            })
            .then(res => res.json())
            .then(data => {
                result.innerHTML = '<span class="text-success">✅ API working: ' + JSON.stringify(data) + '</span>';
            })
            .catch(err => {
                result.innerHTML = '<span class="text-danger">❌ API error: ' + err.message + '</span>';
            });
        }
        
        function testSend() {
            const message = document.getElementById('test-message').value;
            const result = document.getElementById('send-result');
            
            if (!message) {
                alert('Please enter a message');
                return;
            }
            
            result.innerHTML = 'Sending...';
            
            fetch('/chat/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': config.csrfToken
                },
                body: JSON.stringify({
                    room_id: 1,
                    message: message
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    result.innerHTML = '<span class="text-success">✅ Message sent successfully!</span>';
                    document.getElementById('test-message').value = '';
                } else {
                    result.innerHTML = '<span class="text-danger">❌ Failed: ' + data.message + '</span>';
                }
            })
            .catch(err => {
                result.innerHTML = '<span class="text-danger">❌ Error: ' + err.message + '</span>';
            });
        }
    </script>
</body>
</html>