@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center min-h-screen bg-gray-100 p-4">
    <!-- Purple Box -->
    <div class="bg-purple-600 text-white rounded-xl shadow-lg p-10 max-w-sm w-full text-center z-10">
        <h1 class="text-3xl font-bold mb-3">Jilean S. Ballespin</h1>
        <p>BS Information Technology</p>
        <p>Major in Networking</p>
    </div>

    <!-- Back Button Outside Purple Box -->
    <a href="{{ route('login') }}" 
       class="mt-6 bg-gray-800 text-white px-6 py-2 rounded hover:bg-gray-700 transition">
        Back
    </a>
</div>
@endsection
