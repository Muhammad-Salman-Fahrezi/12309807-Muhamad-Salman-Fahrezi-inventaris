@extends('inventaris.app')

@section('content')

<style>
    body {
        background: #f1f5f9;
    }

    /* HEADER */
    .header {
        width: 100%;
        height: 230px;
        background: url('{{ asset("storage/assets/images/bg.jpeg") }}') no-repeat center center;
        background-size: cover;
        position: relative;
        color: white;
        padding: 25px 30px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    }

    /* OVERLAY (FIX Z-INDEX) */
    .header-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(0,0,0,0.6), rgba(30,64,175,0.6));
        backdrop-filter: blur(4px);
        z-index: 1;
    }

    .header-content {
        position: relative;
        z-index: 2;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    /* TOP HEADER */
    .top-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .menu-icon {
        font-size: 26px;
        cursor: pointer;
        transition: 0.3s;
    }

    .menu-icon:hover {
        transform: scale(1.2);
    }

    .logo {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .date {
        font-size: 14px;
        opacity: 0.9;
    }

    /* TEXT */
    .welcome-text h4 {
        margin: 0;
        font-weight: 600;
    }

    .welcome-text p {
        margin: 0;
        opacity: 0.8;
        font-size: 14px;
    }

    /* HEADER BOTTOM */
    .header-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .info-text {
        background: rgba(255,255,255,0.15);
        padding: 10px 15px;
        border-radius: 10px;
        backdrop-filter: blur(8px);
        font-size: 14px;
    }

    /* PROFILE */
    .profile-box {
        position: relative;
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 10px;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(8px);
        transition: 0.3s;
        z-index: 5;
    }

    .profile-box:hover {
        background: rgba(255,255,255,0.25);
    }

    /* DROPDOWN FIX */
    .dropdown-custom {
        position: absolute;
        right: 0;
        top: 60px;
        background: white;
        border-radius: 12px;
        width: 190px;
        box-shadow: 0 15px 30px rgba(0,0,0,0.25);
        display: none;
        overflow: hidden;
        z-index: 999;
        border: 1px solid #e5e7eb;
        animation: fadeIn 0.2s ease;
    }

    /* ARROW */
    .dropdown-custom::before {
        content: "";
        position: absolute;
        top: -8px;
        right: 20px;
        border-width: 8px;
        border-style: solid;
        border-color: transparent transparent white transparent;
    }

    /* BUTTON */
    .dropdown-custom button {
        width: 100%;
        text-align: left;
        border: none;
        background: white;
        cursor: pointer;
        padding: 12px 15px;
        color: #1e293b;
        font-weight: 500;
        transition: 0.2s;
    }

    .dropdown-custom button:hover {
        background: #f1f5f9;
        color: #3b82f6;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* CONTENT */
    .container {
        margin-top: 20px;
    }
</style>

<!-- HEADER -->
<div class="header">
    <div class="header-overlay"></div>

    <div class="header-content">

        <!-- TOP -->
        <div class="top-header">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-list menu-icon"></i>

                <div class="logo">
                    <i class="bi bi-box text-dark"></i>
                </div>

                <div class="welcome-text">
                    <h4>Welcome Back 👋</h4>
                    <p>{{ auth()->user()->name }} Account</p>
                </div>
            </div>

            <div class="date fw-semibold">
                {{ date('d F Y') }}
            </div>
        </div>

        <!-- BOTTOM -->
        <div class="header-info">

            <div class="info-text">
                📌 Check menu in sidebar
            </div>

            <div class="profile-box" onclick="toggleDropdown()" style="position: relative; top: -55px;">
                <i class="bi bi-person-circle"></i>
                <span class="ms-2">{{ auth()->user()->name }}</span>
                <i class="bi bi-chevron-down ms-1"></i>

                <div class="dropdown-custom" id="dropdownMenu">
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- CONTENT -->
<div class="container">
    <div class="table-data">
        <h4>Categores Table</h4>
        <span>Add,delete,update .Item</span>
        <div class="text-end">
            <a href="{{ route('lendings.export') }}" class="btn btn-sm btn-success">Export Excel</a>
            <a href="{{ route('lendings.create') }}" class="btn btn-sm btn-primary">Add</a>
        </div>
           <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Name</th>
                        <th>Ket.</th>
                        <th>Date</th>
                        <th>Returned</th>
                        <th>Edited By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lendings as $lending)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $lending->item->name }}</td>
                            <td>{{ $lending->total }}</td>
                            <td>{{ $lending->name }}</td>
                            <td>{{ $lending->keterangan }}</td>
                            
                            <td>{{ \Carbon\Carbon::parse($lending->date)->format('d F, Y') }}</td>
                            
                            <td>
                                @if($lending->returned)
                                    <span style="border: 1px solid #20c997; color: #20c997; padding: 4px 10px; border-radius: 4px; font-size: 0.85rem; font-weight: 500;">
                                        {{ \Carbon\Carbon::parse($lending->returned_date)->format('d F, Y') }}
                                    </span>
                                @else
                                    <span style="border: 1px solid #ffc107; color: #ffc107; padding: 4px 10px; border-radius: 4px; font-size: 0.85rem; font-weight: 500;">
                                        not returned
                                    </span>
                                @endif
                            </td>
                            
                            <td>{{ $lending->edited_by }}</td>
                            
                            <td>
                                @if(!$lending->returned)
                                    <form action="{{ route('lendings.return', $lending->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-warning text-dark fw-medium" style="background-color: #ffc107; border: none; padding: 5px 15px;" onclick="return confirm('Konfirmasi pengembalian barang?')">
                                            Returned
                                        </button>
                                    </form>
                                @endif
        
                                <form action="{{ route('lendings.destroy', $lending->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
    </div>
</div>

<script>
    function toggleDropdown() {
        let dropdown = document.getElementById("dropdownMenu");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }

    document.addEventListener("click", function(e) {
        let dropdown = document.getElementById("dropdownMenu");
        let profile = document.querySelector(".profile-box");

        if (!profile.contains(e.target)) {
            dropdown.style.display = "none";
        }
    });
</script>

@endsection