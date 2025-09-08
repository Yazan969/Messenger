<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Percakapan - Aplikasi Saya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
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

        .message-time {
            font-size: 0.75rem;
            opacity: 0.8;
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
                        <a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i>
                            Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('messages.index') }}">
                            <i class="fas fa-envelope"></i> Pesan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-cog"></i> Pengaturan</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('logout') }}" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i>
                            Keluar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">{{ $message->subject }}</h5>
                            <div class="d-flex gap-2">
                                <a href="{{ route('messages.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1"></i>Kembali
                                </a>
                                <form action="{{ route('messages.destroy', $message) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="conversation-container">
                            @foreach ($conversation as $msg)
                                <div
                                    class="conversation-bubble {{ $msg->sender_id === auth()->id() ? 'sent' : 'received' }}">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <strong>{{ $msg->sender->name }}</strong>
                                        <span class="message-time">{{ $msg->created_at->format('H:i • d M Y') }}</span>
                                    </div>
                                    <p class="mb-0">{{ $msg->body }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            <form action="{{ route('messages.reply', $message) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="reply" class="form-label">Balas Pesan</label>
                                    <textarea class="form-control" id="reply" name="body" rows="4" placeholder="Ketik balasan Anda..."
                                        required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-reply me-2"></i>Balas
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
