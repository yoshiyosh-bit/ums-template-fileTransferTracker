 <!-- Department Head Interface for File Transfer Tracker -->
<div>
            <li class="nav-item">
                <div class="menu-block {{ Request::is('fileTransferTracker*') ? 'with-bg' : '' }}">
                    <a class="nav-linkhead {{ Request::is('fileTransferTracker*') ? 'active' : 'collapsed' }}"
                        href="#" data-bs-toggle="collapse" data-bs-target="#collapseFileTransferTracker"
                        aria-expanded="{{ Request::is('fileTransferTracker*') ? 'true' : 'false' }}"
                        aria-controls="">
                            <i class="bi bi-list-check me-3"></i> (Department Head) File Transfer Tracker
                            <div class="ms-auto"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{ Request::is('*') ? 'show' : '' }}" id="collapseFileTransferTracker">
                        <ul class="nav flex-column ms-4">
                            <li>
                                <a class="nav-link {{ Request::is('fileTransferTracker/viewer/depheadview') ? 'active' : '' }}"
                                href="{{ url('fileTransferTracker/viewer/depheadview') }}">View Requests</a></li>

                            <li>
                                <a class="nav-link {{ Request::is('') ? 'active' : '' }}"
                                href="{{ url('') }}">View Received Files</a></li>
                        </ul>
                    </div> 
                </div>
            </li>
</div>