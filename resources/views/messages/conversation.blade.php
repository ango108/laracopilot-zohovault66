@extends('layouts.app')
@section('title', 'Chat with ' . $otherUser->name . ' | NepalGhar')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <!-- Header -->
        <div class="bg-gray-900 text-white p-4 flex items-center">
            <a href="{{ route('messages.inbox') }}" class="text-gray-400 hover:text-white mr-4"><i class="fas fa-arrow-left"></i></a>
            <div class="w-10 h-10 bg-red-700 rounded-full flex items-center justify-center mr-3">
                <span class="font-bold">{{ strtoupper(substr($otherUser->name, 0, 1)) }}</span>
            </div>
            <div>
                <p class="font-semibold">{{ $otherUser->name }}</p>
                <p class="text-xs text-gray-400">{{ ucfirst($otherUser->role) }}</p>
            </div>
        </div>

        <!-- Messages -->
        <div class="p-6 space-y-4 min-h-96 max-h-128 overflow-y-auto" id="chatMessages">
            @forelse($messages as $msg)
            <div class="flex {{ $msg->sender_id === Auth::id() ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-sm">
                    @if($msg->listing)
                    <div class="text-xs text-gray-400 mb-1 {{ $msg->sender_id === Auth::id() ? 'text-right' : '' }}">
                        <i class="fas fa-home mr-1"></i>Re: {{ Str::limit($msg->listing->title, 35) }}
                    </div>
                    @endif
                    <div class="px-4 py-3 rounded-2xl text-sm {{ $msg->sender_id === Auth::id() ? 'bg-red-600 text-white rounded-br-sm' : 'bg-gray-100 text-gray-800 rounded-bl-sm' }}">
                        {{ $msg->body }}
                    </div>
                    <p class="text-xs text-gray-400 mt-1 {{ $msg->sender_id === Auth::id() ? 'text-right' : '' }}">{{ $msg->created_at->format('d M, h:i A') }}</p>
                </div>
            </div>
            @empty
            <p class="text-center text-gray-400 py-8">No messages yet. Say hello!</p>
            @endforelse
        </div>

        <!-- Reply Form -->
        <div class="border-t p-4">
            <form action="{{ route('messages.send') }}" method="POST" class="flex gap-3">
                @csrf
                <input type="hidden" name="receiver_id" value="{{ $otherUser->id }}">
                <input type="text" name="body" placeholder="Type your message..." class="flex-1 px-4 py-3 border rounded-lg focus:outline-none focus:border-red-400" required>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg transition-colors">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>document.getElementById('chatMessages').scrollTop = document.getElementById('chatMessages').scrollHeight;</script>
@endsection
