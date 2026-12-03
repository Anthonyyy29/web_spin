<li class="nav-item {{ $navmenu === 'History' ? 'active' : '' }}">
    <a href="/dashboard/absensi/history" class="nav-link {{ $navmenu === 'History' ? 'active' : '' }}">
        <i class="nav-icon bi bi-clock-history"></i>
        <p>
            History
        </p>
    </a>
</li>
<li class="nav-item {{ in_array($navmenu, ['Crew', 'Crew RFID'], true) ? 'active' : '' }}">
    <a href="/dashboard/absensi/crew" class="nav-link {{ in_array($navmenu, ['Crew', 'Crew RFID'], true) ? 'active' : '' }}">
        <i class="nav-icon bi bi-people"></i>
        <p>
            Crew
        </p>
    </a>
</li>

<li class="nav-item {{ in_array($navmenu, ['Podcast', 'Episode'], true) ? 'active' : '' }}">
    <a href="/dashboard/podcast" class="nav-link {{ in_array($navmenu, ['Podcast', 'Episode'], true) ? 'active' : '' }}">
        <i class="nav-icon bi bi-broadcast"></i>
        <p>
            Program
        </p>
    </a>
</li>

<li class="nav-item {{ $navmenu === 'Sesi' ? 'active' : '' }}">
    <a href="/dashboard/absensi/sesi" class="nav-link {{ $navmenu === 'Sesi' ? 'active' : '' }}">
        <i class="nav-icon bi bi-calendar-event"></i>
        <p>
            Sesi
        </p>
    </a>
</li>
