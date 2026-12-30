
            <aside class="app-sidebar sticky" id="sidebar">

                <div class="main-sidebar-header">
                    <a href="{{ url('manager') }}" class="header-logos">
                        {!! $domainSettings['logo'] !!}
                    </a>
                </div>

                <div class="main-sidebar" id="sidebar-scroll">
                    <nav class="main-menu-container nav nav-pills flex-column sub-open">
                        <div class="slide-left" id="slide-left">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                                <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                            </svg>
                        </div>
                        <ul class="main-menu">
                            <li class="slide__category"><span class="category-name">Superadmin</span></li>

                            <li class="slide">
                                <a href="{{ url('manager') }}" class="side-menu__item">
                                    <i class="bx bx-list-ul side-menu__icon"></i>
                                    <span class="side-menu__label">Manager List</span>
                                </a>
                            </li>

                            <li class="slide">
                                <a href="{{ url('manager/add') }}" class="side-menu__item">
                                    <i class="bx bx-user-plus side-menu__icon"></i>
                                    <span class="side-menu__label">Add Manager</span>
                                </a>
                            </li>

                            <li class="slide">
                                <a href="{{ url('domain-theme') }}" class="side-menu__item">
                                    <i class="bx bx-palette side-menu__icon"></i>
                                    <span class="side-menu__label">Domain Theme</span>
                                </a>
                            </li>

                            <li class="slide">
                                <a href="{{ url('services') }}" class="side-menu__item">
                                    <i class="bx bx-server side-menu__icon"></i>
                                    <span class="side-menu__label">Services</span>
                                </a>
                            </li>

                            <li class="slide">
                                <a href="javascript:void(0);" class="side-menu__item superadmin-own-password">
                                    <i class="bx bx-lock side-menu__icon"></i>
                                    <span class="side-menu__label">Change Password</span>
                                </a>
                            </li>

                            <li class="slide has-sub">
                                <a href="javascript:void(0);" class="side-menu__item">
                                    <i class="bx bx-cloud side-menu__icon"></i>
                                    <span class="side-menu__label">Backup</span>
                                    <i class="fe fe-chevron-right side-menu__angle"></i>
                                </a>
                                <ul class="slide-menu child1">
                                    <li class="slide">
                                        <a href="{{ url('backup') }}" class="side-menu__item">Google Drive</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{ url('backup/sync') }}" class="side-menu__item">Server Sync</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{ url('backup/restore') }}" class="side-menu__item">Restore</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                        <div class="slide-right" id="slide-right">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                                <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                            </svg>
                        </div>
                    </nav>
                </div>

            </aside>
