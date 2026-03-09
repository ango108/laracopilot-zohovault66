@extends('layouts.app')
@section('title', 'Inbox | NepalGhar')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Inbox</h1>
            @if($unreadCount > 0)
            <p class="text-red-600 text-sm mt-1"><i class="fas fa-circle text-xs mr-1"></i>{{ $unreadCount }} unread message{{ $unreadCount > 1 ? 's' : '' }}</p>
            @endif
        </div>
    </div>

    @if($conversations->isEmpty())
    <div class="text-center py-16 bg-white rounded-xl shadow">
        <i class="fas fa-envelope-open text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-bold text-gray-600">No messages yet</h3>
        <p class="text-gray-400 mt-2">Contact a seller from a listing to start a conversation.</p>
    </div>
    @else
    <div class="bg-white rounded-xl shadow overflow-hidden">
        @foreach($conversations as $otherId => $msg)
        @php $other = $msg->sender_id === Auth::id() ? $msg->receiver : $msg->sender; @endphp
        <a href="{{ route('messages.conversation', $other->id) }}" class="flex items-center p-5 border-b hover:bg-gray-50 transition-colors">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                <span class="text-red-700 font-bold text-lg">{{ strtoupper(substr($other->name, 0, 1)) }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between">
                    <p class="font-semibold text-gray-800">{{ $other->name }}</p>
                    <span class="text-xs text-gray-400">{{ $msg->created_at->diffForHumans() }}</span>
                </div>
                @if($msg->listing)
                <p class="text-xs text-red-500 mb-1"><i class="fas fa-home mr-1"></i>{{ Str::limit($msg->listing->title, 40) }}</p>
                @endif
                <p class="text-sm text-gray-500 truncate">{{ $msg->sender_id === Auth::id() ? 'You: ' : '' }}{{ $msg->body }}</p>
            </div>
            @if(!$msg->is_read && $msg->receiver_id === Auth::id())
            <div class="w-3 h-3 bg-red-600 rounded-full ml-3 flex-shrink-0"></div>
            @endif
        </a>
        @endforeach
    </div>
    @endif
</div>
@endsection
