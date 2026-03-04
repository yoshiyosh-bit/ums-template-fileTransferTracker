{{-- <div class="sidebar" id="sidebarMenu"> --}}
<div class="sidebar-overlay" id="sidebarOverlay" >

    <div class="sidebar-header text-white text-center py-4">
        <img src="{{ URL('assets/img/new-ust-logo.png') }}" alt="logo" height="100" class="me-2">
        <p></p>
        <h6 class="mb-0 fw-bold">University of Santo Tomas - Legazpi</h6>
    </div>

    <!-- Link CSS -->
    <link rel="stylesheet" href="{{ asset('css/inclayout.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <ul class="nav flex-column mt-3">

        <!-- Core -->
        <li class="sidebar-section">Core</li>
        <li>
            <a class="nav-link dashboard-link d-flex align-items-center {{ Request::is('/') ? 'active' : '' }}"
            href="{{ url('/') }}">
                <i class="bi-house-fill me-3"></i> Dashboard
            </a>
        </li>

        <!-- Interface -->
        <li class="sidebar-section mt-3">Modules</li>

        @if(auth()->check() && auth()->user()->usertype == 2)

            <!-- Enrollment and Staff Interface for File Transfer Tracker -->
            <x-enrollmentSidebar
                title="Enrollment"
                icon="bi bi-list-check me-3">
            </x-enrollmentSidebar>

            <x-staffFileTransfer
                title="File Transfer Tracker"
                icon="bi bi-list-check me-3">
            </x-staffFileTransfer>
            
            @elseif(auth()->check() && auth()->user()->usertype == 3)

            <!-- Enrollment and Department Head Interface for File Transfer Tracker -->
            <x-enrollmentSidebar
                title="Enrollment"
                icon="bi bi-list-check me-3">
            </x-enrollment>

            <x-depHeadFileTransfer
                title="File Transfer Tracker"
                icon="bi bi-list-check me-3">
            </x-depHeadFileTransfer>

        @endif


    </ul>
    
</div>

    