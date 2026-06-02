<div style="position:relative;">
                @php 
                    $unread = auth()->check() ? auth()->user()->unreadNotifications : collect(); 
                @endphp
                
                <button class="notification-bell" id="notificationBell" onclick="toggleNotifications()">
                    <i class="fa-solid fa-bell"></i>
                    @if($unread->count() > 0)
                        <span class="notification-badge" id="notificationCount">{{ $unread->count() }}</span>
                    @endif
                </button>
                
                <div class="notification-dropdown" id="notificationDropdown">
                    <div class="notification-dropdown-header">
                        Notifications 
                        @if($unread->count() > 0)
                            <a href="#" style="float:right; font-size:12px; color:#5c2d2b; font-weight:normal;">Mark all read</a>
                        @endif
                    </div>
                    
                    @forelse($unread as $notification)
                        <div class="notification-item">
                            <div class="notification-item-title">{{ $notification->data['title'] }}</div>
                            <div class="notification-item-text">{{ $notification->data['message'] }}</div>
                            <div class="notification-item-time">{{ $notification->created_at->diffForHumans() }}</div>
                        </div>
                    @empty
                        <div class="notification-item">
                            <div class="notification-item-text">You have no new notifications.</div>
                        </div>
                    @endforelse
                </div>
            </div>