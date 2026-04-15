<style>
body {
    display: flex;
    background: #f5f7fb;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, #1e293b, #0f172a);
    box-shadow: 4px 0 20px rgba(0,0,0,0.3);
    padding-top: 20px;
}

/* TITLE */
.sidebar .section-title {
    color: #94a3b8;
    font-size: 12px;
    padding: 10px 20px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* LINK */
.sidebar .nav-link {
    color: #cbd5f5;
    font-weight: 500;
    padding: 12px 20px;
    border-radius: 12px;
    margin: 5px 10px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
}

/* ICON */
.sidebar .nav-link i.icon {
    margin-right: 12px;
    font-size: 1.2rem;
    transition: 0.3s;
}

/* HOVER EFFECT */
.sidebar .nav-link:hover {
    background: rgba(59, 130, 246, 0.2);
    color: #fff;
    transform: translateX(5px);
}

/* ICON HOVER */
.sidebar .nav-link:hover i.icon {
    transform: scale(1.2);
    color: #60a5fa;
}

/* ACTIVE */
.sidebar .nav-link.active {
    background: linear-gradient(90deg, #3b82f6, #2563eb);
    color: #fff;
    box-shadow: 0 4px 15px rgba(59,130,246,0.4);
}

/* CHEVRON */
.sidebar .nav-link .bi-chevron-right {
    margin-left: auto;
    font-size: 0.9rem;
    transition: 0.3s;
}

/* ROTATE SAAT OPEN */
.sidebar .nav-link[aria-expanded="true"] .bi-chevron-right {
    transform: rotate(90deg);
}

/* SUB MENU */
.sidebar .collapse .nav-link {
    padding-left: 50px;
    font-weight: 400;
    font-size: 14px;
    color: #94a3b8;
}

.sidebar .collapse .nav-link:hover {
    color: #fff;
    background: rgba(255,255,255,0.05);
}

/* CONTENT (AMAN - TIDAK DIUBAH STRUKTUR) */
.content {
    margin-left: 260px;
    padding: 20px;
    width: calc(100% - 260px);
    display: flex;
    justify-content: center;
    align-items: flex-start;
}
</style>

<div class="sidebar">
    <div class="section-title">Menu</div>

    <ul class="nav flex-column">

        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="bi bi-layout-sidebar icon"></i> Dashboard
            </a>
        </li>
        @if(auth()->user()->role === 'admin')
            <li class="nav-item">
                <a class="nav-link" href="{{ route('category.index') }}">
                    <i class="bi bi-tags icon"></i> Categories
                </a>
            </li>
        @endif
        <div class="section-title">Items Data</div>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('item.index') }}">
                <i class="bi bi-pie-chart icon"></i> Items
            </a>
        </li>

        @if(auth()->user()->role === 'operator')
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('lendings.index') }}">
                    <i class="bi bi-arrow-repeat icon"></i> Lending
                </a>
            </li>
        @endif
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#usersMenu" role="button">
                <i class="bi bi-person icon"></i> Users
                <i class="bi bi-chevron-right"></i>
            </a>

            <ul class="collapse list-unstyled" id="usersMenu">
                @if(auth()->user()->role === 'admin')
                    <li>
                        <a href="{{ route('users.index') }}" class="nav-link">• Admin</a>
                    </li>
                    <li>
                        <a href="{{ route('users.authoperator') }}" class="nav-link">• Operator</a>
                    </li>
                @endif
                @if(auth()->user()->role === 'operator')
                    <li>
                        <a href="{{ route('users.edit', auth()->user()->id) }}" class="nav-link">• Edit Profile</a>
                    </li>
                @endif
            </ul>
        </li>

    </ul>
</div>