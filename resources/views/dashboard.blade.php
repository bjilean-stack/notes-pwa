<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notes Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    background-color: #89c8d5; 
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding-top: 30px;
}

.glass {
    width: 100%;
    max-width: 420px;
    margin: 16px;
    padding: 20px;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.18);
    backdrop-filter: blur(14px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow: 0 8px 32px rgba(0,0,0,.2);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.note-card {
    background: rgba(255,255,255,0.2);
    border-radius: 14px;
    padding: 14px;
    margin-bottom: 12px;
}

.note-title {
    font-size: 0.95rem;
    font-weight: 600;
}

.note-content {
    font-size: 0.8rem;
    opacity: 0.85;
}

.empty-message {
    color: #fff;
    text-align: center;
    opacity: 0.8;
    margin-top: 20px;
}

.add-note-card {
    background: rgba(255,255,255,0.25);
    border-radius: 14px;
    padding: 14px;
    margin-bottom: 12px;
}

.add-note-card input,
.add-note-card textarea {
    background: rgba(255,255,255,0.15);
    border: none;
    color: #fff;
}

.add-note-card button {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    background-color: #5aa4c3;
    color: #fff;
}

.note-card form button {
    margin-top: 10px;
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    background-color: #cd594f;
    color: #fff;
}
</style>
</head>
<body>

<div class="glass">

    <!-- Header -->
    <div class="header">
        <div></div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-secondary">Logout</button>
        </form>
    </div>

    <!-- Greeting -->
    <h6>
        @php $user = auth()->user(); @endphp
        @if($user->role == 1)
            Hello, {{ $user->name }}, these are all the notes and their authors
        @else
            Hello, {{ $user->name }}
        @endif
    </h6>

    <!-- Add Note -->
    <div class="add-note-card">
        <form method="POST" action="/notes">
            @csrf
            <input type="text" name="title" class="form-control mb-2" placeholder="Title" required>
            <textarea name="content" class="form-control mb-2" rows="3" placeholder="Content" required></textarea>
            <button type="submit">Add Note</button>
        </form>
    </div>

    <!-- Notes -->
    @if(isset($notes) && count($notes) > 0)
        @foreach($notes as $note)
            <div class="note-card">
                <div class="note-title">{{ $note->title }}</div>
                <div class="note-content">{{ $note->content }}</div>

                <!-- ✅ Author (admin only) -->
                @if(auth()->user()->role == 1)
                    <small class="text-dark">
                        <strong>Author:</strong> {{ $note->user->name }}
                    </small>
                @endif

                <form method="POST" action="/notes/{{ $note->id }}">
                    @csrf
                    @method('DELETE')
                    <button>Delete</button>
                </form>
            </div>
        @endforeach
    @else
        <div class="empty-message">No notes yet.</div>
    @endif

</div>

</body>
</html>