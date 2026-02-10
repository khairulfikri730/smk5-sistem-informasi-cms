<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="toggle-container">
        <button id="sidebarToggle" aria-label="Toggle Sidebar">
            <i class="bi bi-chevron-left"></i>
        </button>
    </div>
    
    <div class="navbar-content ms-auto">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <i class="bi bi-three-dots-vertical text-white"></i>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto align-items-center">
                @if(Auth::check())
                    <!-- Notifications Dropdown -->
                    <li class="nav-item dropdown me-2">
                        <a class="nav-link position-relative notification-bell" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell fs-5"></i>
                            <span id="unreadCountBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display: none; font-size: 0.65rem; padding: 0.25em 0.4em;">0</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow notification-dropdown" aria-labelledby="notificationDropdown" style="width: 300px; max-height: 400px; overflow-y: auto;">
                            <li class="dropdown-header d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Notifikasi</span>
                                <a href="{{ route('admin.notifications.mark-all-read') }}" class="small text-decoration-none">Tandai semua dibaca</a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <div id="notificationList">
                                <li class="dropdown-item text-center text-muted py-3">Tidak ada notifikasi baru</li>
                            </div>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a class="dropdown-item text-center small fw-bold text-primary" href="{{ route('admin.notifications.index') }}">Lihat Semua</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-dropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i><span>{{ Auth::user()->nama }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="javascript:void(0)" onclick="document.getElementById('logoutForm').submit();">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="bi bi-person-circle me-1"></i> Login
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let lastNotificationCount = 0;
        let isFirstLoad = true;

        function fetchNotifications() {
            fetch('{{ route("admin.notifications.latest") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('unreadCountBadge');
                    const list = document.getElementById('notificationList');
                    
                    // Update badge
                    if (data.unread_count > 0) {
                        badge.innerText = data.unread_count;
                        badge.style.display = 'block';
                    } else {
                        badge.style.display = 'none';
                    }

                    // Show Toast if new notification arrives
                    if (!isFirstLoad && data.unread_count > lastNotificationCount) {
                        const newNotif = data.notifications[0];
                        if (newNotif) {
                            Swal.fire({
                                title: newNotif.title,
                                text: newNotif.message,
                                icon: 'info',
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 5000,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.addEventListener('mouseenter', Swal.stopTimer)
                                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                                    toast.onclick = () => window.location.href = newNotif.url;
                                }
                            });
                        }
                    }

                    // Update dropdown list
                    if (data.notifications.length > 0) {
                        list.innerHTML = data.notifications.map(n => `
                            <li>
                                <a class="dropdown-item py-2 ${n.read ? '' : 'bg-light fw-bold'}" href="/admin/notifications/${n.id}/read">
                                    <div class="small">${n.title}</div>
                                    <div class="small text-muted text-wrap" style="font-weight: normal;">${n.message}</div>
                                    <div class="text-end" style="font-size: 0.7rem; font-weight: normal;">${n.created_at}</div>
                                </a>
                            </li>
                        `).join('') + '<li><hr class="dropdown-divider my-1"></li>';
                    } else {
                        list.innerHTML = '<li class="dropdown-item text-center text-muted py-3">Tidak ada notifikasi baru</li>';
                    }

                    lastNotificationCount = data.unread_count;
                    isFirstLoad = false;
                })
                .catch(error => console.error('Error fetching notifications:', error));
        }

        // Fetch notifications on load and every 30 seconds
        fetchNotifications();
        setInterval(fetchNotifications, 30000);
    });
</script>