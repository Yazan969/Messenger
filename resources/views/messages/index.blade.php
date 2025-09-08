<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan - Aplikasi Saya</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
        }
        
        .messages-container {
            max-width: 1200px;
            margin: 2rem auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .messages-sidebar {
            background-color: #f8f9fa;
            border-right: 1px solid #dee2e6;
            height: 100%;
            padding: 0;
        }
        
        .messages-content {
            padding: 0;
        }
        
        .message-item {
            border-bottom: 1px solid #dee2e6;
            padding: 1rem;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .message-item:hover {
            background-color: #f8f9fa;
        }
        
        .message-item.unread {
            background-color: #e8f4ff;
            font-weight: 500;
        }
        
        .message-item.unread:hover {
            background-color: #d9ebff;
        }
        
        .message-preview {
            color: #6c757d;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .message-time {
            font-size: 0.875rem;
            color: #6c757d;
        }
        
        .compose-btn {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #0d6efd;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }
        
        .badge-unread {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }
        
        .conversation-bubble {
            max-width: 70%;
            padding: 1rem;
            border-radius: 1rem;
            margin-bottom: 1rem;
            position: relative;
        }
        
        .conversation-bubble.sent {
            background: #0d6efd;
            color: white;
            margin-left: auto;
        }
        
        .conversation-bubble.received {
            background: #e9ecef;
            color: #212529;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Aplikasi Saya</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}"><i class="fas fa-home"></i> Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('messages.index') }}">
                            <i class="fas fa-envelope"></i> Pesan
                            @if($unreadCount > 0)
                                <span class="badge badge-unread ms-1">{{ $unreadCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-cog"></i> Pengaturan</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('logout') }}" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Keluar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid my-4">
        <div class="row messages-container">
            <!-- Sidebar -->
            <div class="col-md-3 messages-sidebar">
                <div class="p-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Pesan</h4>
                        <span class="badge bg-primary rounded-pill">{{ $unreadCount }}</span>
                    </div>
                </div>
                
                <div class="p-3">
                    <a href="{{ route('messages.create') }}" class="btn btn-primary w-100 mb-3">
                        <i class="fas fa-plus me-2"></i>Pesan Baru
                    </a>
                    
                    <div class="list-group">
                        <a href="{{ route('messages.index') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-inbox me-2"></i>Kotak Masuk
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-paper-plane me-2"></i>Terkirim
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="col-md-9 messages-content">
                <div class="p-3 border-bottom bg-light">
                    <h5 class="mb-0">Kotak Masuk</h5>
                </div>
                
                <div class="messages-list">
                    @forelse($messages as $conversationId => $conversation)
                        @php
                            $latestMessage = $conversation->first();
                            $otherUser = $latestMessage->sender_id === auth()->id() 
                                ? $latestMessage->recipient 
                                : $latestMessage->sender;
                            $unreadMessages = $conversation->where('recipient_id', auth()->id())->where('is_read', false)->count();
                        @endphp
                        
                        <a href="{{ route('messages.show', $latestMessage) }}" class="text-decoration-none">
                            <div class="message-item {{ $unreadMessages > 0 ? 'unread' : '' }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="d-flex align-items-center">
                                        <img src="https://ui-avatars.com/api/?name={{ $otherUser->name }}&background=0d6efd&color=fff&size=40" 
                                            class="rounded-circle me-3" alt="Avatar">
                                        <div>
                                            <h6 class="mb-1">{{ $otherUser->name }}</h6>
                                            <p class="message-preview mb-0 text-dark">
                                                {{ $latestMessage->subject }}
                                            </p>
                                            <small class="text-muted">
                                                {{ Str::limit($latestMessage->body, 60) }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="message-time">
                                            {{ $latestMessage->created_at->diffForHumans() }}
                                        </div>
                                        @if($unreadMessages > 0)
                                            <span class="badge bg-primary rounded-pill">{{ $unreadMessages }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-envelope-open-text fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada pesan</h5>
                            <p class="text-muted">Mulai percakapan dengan mengirim pesan baru</p>
                            <a href="{{ route('messages.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Pesan Baru
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('messages.create') }}" class="compose-btn">
        <i class="fas fa-plus"></i>
    </a>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Aplikasi Saya. Semua hak dilindungi.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>