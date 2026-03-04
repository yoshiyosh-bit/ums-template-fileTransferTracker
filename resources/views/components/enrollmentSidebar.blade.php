<!-- Enrollment -->
            <li class="nav-item">
                <div class="menu-block {{ Request::is('enrollment*') ? 'with-bg' : '' }}">
                    <a class="nav-linkhead {{ Request::is('enrollment*') ? 'active' : 'collapsed' }}"
                        href="#" data-bs-toggle="collapse" data-bs-target="#collapseEnrollment"
                        aria-expanded="{{ Request::is('enrollment*') ? 'true' : 'false' }}"
                        aria-controls="collapseEnrollment">
                            <i class="bi bi-list-check me-3"></i> Enrollment
                            <div class="ms-auto"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{ Request::is('enrollment*') ? 'show' : '' }}" id="collapseEnrollment">
                        <ul class="nav flex-column ms-4">
                            <li>
                                <a class="nav-link {{ Request::is('enrollment/subjectmanager*') ? 'active' : '' }}"
                                href="{{ url('/enrollment/subjectmanager') }}">Subject Management</a></li>
                            <li>
                                <a class="nav-link {{ Request::is('enrollment/curriculum*') ? 'active' : '' }}"
                                href="{{ url('/enrollment/curriculum') }}">Curriculum Management</a></li>
                        </ul>
                    </div> 
                </div>
            </li>