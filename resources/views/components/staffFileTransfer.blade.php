<!-- Staff Interface for File Transfer Tracker -->
<div>
            <li class="nav-item">
                <div class="menu-block {{ Request::is('fileTransferTracker*') ? 'with-bg' : '' }}">
                    <a class="nav-linkhead {{ Request::is('fileTransferTracker*') ? 'active' : 'collapsed' }}"
                        href="#" data-bs-toggle="collapse" data-bs-target="#collapseFileTracker"
                        aria-expanded="{{ Request::is('fileTransferTracker*') ? 'true' : 'false' }}"
                        aria-controls="collapseFileTracker">
                            <i class="bi bi-list-check me-3"></i> (Staff) File Transfer Tracker
                            <div class="ms-auto"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{ Request::is('fileTransferTracker*') ? 'show' : '' }}" id="collapseFileTracker">
                        <ul class="nav flex-column ms-4">
                            <li>
                                <a class="nav-link {{ Request::is('fileTransferTracker/creator/createTransferRequest*') ? 'active' : '' }}"
                                href="{{ url('/fileTransferTracker/creator/createTransferRequest') }}">Create Request</a></li>
                            <li>
                                <a class="nav-link {{ Request::is('fileTransferTracker/viewer/viewRequest*') ? 'active' : '' }}"
                                href="{{ url('/fileTransferTracker/viewer/viewRequest') }}">View Requests</a></li>
                            <li>
                                <a class="nav-link {{ Request::is('') ? 'active' : '' }}"
                                href="{{ url('') }}">Track Current Request</a></li>
                        </ul>
                    </div> 
                </div>
            </li>
</div> 