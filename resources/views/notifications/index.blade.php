@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Notifications</h6>
                    <div>
                        <a href="{{ route('notifications.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> New Notification
                        </a>
                        <form action="{{ route('notifications.markAllAsRead') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-check-double"></i> Mark All as Read
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @forelse($notifications as $notification)
                        <a href="#" class="list-group-item list-group-item-action flex-column align-items-start" 
                           data-toggle="modal" data-target="#notificationModal{{ $notification->id }}">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">{{ $notification->title }}</h5>
                                <small>{{ $notification->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-1">{{ Str::limit($notification->message, 100) }}</p>
                            <small class="text-muted">
                                Type: {{ ucfirst(str_replace('_', ' ', $notification->type)) }}
                                @if($notification->status === 'unread')
                                <span class="badge badge-primary ml-2">New</span>
                                @endif
                            </small>
                        </a>

                        <!-- Notification Modal -->
                        <div class="modal fade" id="notificationModal{{ $notification->id }}" tabindex="-1" role="dialog" aria-labelledby="notificationModalLabel{{ $notification->id }}" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="notificationModalLabel{{ $notification->id }}">{{ $notification->title }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>From:</strong> {{ $notification->sender->name ?? 'System' }}</p>
                                        <p><strong>Type:</strong> {{ ucfirst(str_replace('_', ' ', $notification->type)) }}</p>
                                        <p><strong>Sent:</strong> {{ $notification->created_at->format('M j, Y \a\t g:i A') }}</p>
                                        <p><strong>Message:</strong></p>
                                        <p>{{ $notification->message }}</p>
                                        @if($notification->url)
                                        <p><strong>Link:</strong> <a href="{{ $notification->url }}">{{ $notification->url }}</a></p>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        @if($notification->url)
                                        <a href="{{ $notification->url }}" class="btn btn-primary">View Details</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="list-group-item">
                            <p class="mb-0">You have no notifications.</p>
                        </div>
                        @endforelse
                    </div>
                    
                    <div class="mt-3">
                        {{ $notifications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection