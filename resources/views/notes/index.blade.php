@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-4">
    <!-- Notes App Title -->
    <h1 class="text-2xl font-bold mb-4">Notes App</h1>
  <a href="{{ route('notes.home') }}"> 
   <class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
    Home
</a>
<br><br>
    <!-- Add Note Form -->
    <form method="POST" action="/notes" class="mb-6 space-y-2">
        @csrf
        <input type="text" name="title" placeholder="Title"
            class="w-full border p-2 rounded" required>
        <textarea name="content" placeholder="Content"
            class="w-full border p-2 rounded" required></textarea>
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Add Note
        </button>
    </form>

    <!-- Notes List -->
    @foreach($notes as $note)
        <div class="bg-white p-4 rounded shadow mb-3">
            <h2 class="font-bold text-lg">{{ $note->title }}</h2>
            <p class="mt-1">{{ $note->content }}</p>

            <form method="POST" action="/notes/{{ $note->id }}" class="mt-2">
                @csrf
                @method('DELETE')
                <button class="text-red-500 text-sm hover:underline">
                    Delete
                </button>
            </form>
        </div>
    @endforeach

</div>
@endsection
