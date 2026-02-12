<div class="app-menu navbar-menu">
    <div class="navbar-brand-box">
        <a href="index.html" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset('admin/images/main-logo.png') }}" alt="" height="30" />
            </span>
            <span class="logo-lg">
                <img src="{{ asset('admin/images/main-logo.png') }}" alt="" height="40" />
            </span>
        </a>
        <a href="index.html" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset('admin/images/main-logo.png') }}" alt="" height="30" />
            </span>
            <span class="logo-lg">
                <img src="{{ asset('admin/images/main-logo.png') }}" alt="" height="40" />
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title" style="border-top: 1px solid #868686;"></li>
                <li class="nav-item">
                    <a class="nav-link menu-link {{ Route::currentRouteName() == 'admin.dashboard' ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="mdi mdi-home"></i></i> <span data-key="dashboard">Dashboards</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link {{ Route::currentRouteName() == 'admin.header' ? 'active' : '' }}" href="{{ route('admin.header') }}">
                        <i class="mdi mdi-page-layout-header"></i></i> <span data-key="header">Header</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link {{ Route::currentRouteName() == 'admin.footer' ? 'active' : '' }}" href="{{ route('admin.footer') }}">
                        <i class="mdi mdi-page-layout-footer"></i></i> <span data-key="footer">Footer</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#sidebarhomePage" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarhomePage">
                        <i class="mdi mdi-folder-image"></i></i>
                        <span data-key="t-homePage">Home Page</span>
                    </a>
                    <div class="menu-dropdown collapse" id="sidebarhomePage">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('admin.homePageBanner') }}" class="nav-link {{ Route::currentRouteName() == 'admin.homePageBanner' ? 'active' : '' }}" data-key="t-homePageBanner"> Home Page Banner </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.homePageContent') }}" class="nav-link {{ Route::currentRouteName() == 'admin.homePageContent' ? 'active' : '' }}" data-key="t-homePageContent"> Home Page Content </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#sidebarGallery" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarGallery">
                        <i class="mdi mdi-folder-multiple-image"></i>
                        <span data-key="t-landing">Gallery</span>
                    </a>
                    <div class="menu-dropdown collapse" id="sidebarGallery">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('admin.gallery') }}" class="nav-link {{ Route::currentRouteName() == 'admin.gallery' ? 'active' : '' }}" data-key="t-gallery"> Gallery </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.gallery-page-content') }}" class="nav-link {{ Route::currentRouteName() == 'admin.gallery-page-content' ? 'active' : '' }}" data-key="t-galleryPageContent"> Gallery Page Content </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#contactUsList" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="contactUsList">
                        <i class="mdi mdi-contacts-outline"></i>
                        <span data-key="t-landing">Contact Us</span>
                    </a>
                    <div class="menu-dropdown collapse" id="contactUsList">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('admin.contact-us') }}" class="nav-link {{ Route::currentRouteName() == 'admin.contact-us' ? 'active' : '' }}" data-key="contactUs">
                                    Contact Us
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.contact-page-content') }}" class="nav-link {{ Route::currentRouteName() == 'admin.contact-page-content' ? 'active' : '' }}" data-key="t-contactPageContent">
                                    Contact Page Content
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#sidebarSchedule" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarSchedule">
                        <i class="mdi mdi-panorama-outline"></i>
                        <span data-key="t-schedule">Schedule</span>
                    </a>
                    <div class="menu-dropdown collapse" id="sidebarSchedule">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('admin.schedule') }}" class="nav-link {{ Route::currentRouteName() == 'admin.schedule' ? 'active' : '' }}" data-key="t-scheduleList"> Schedule List </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.schedule-page-content') }}" class="nav-link {{ Route::currentRouteName() == 'admin.schedule-page-content' ? 'active' : '' }}" data-key="t-schedulePageContent"> Schedule Page Content </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.schedule.register-list') }}" class="nav-link {{ Route::currentRouteName() == 'admin.schedule.register-list' ? 'active' : '' }}" data-key="t-registrationList"> Registration List </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link {{ Route::currentRouteName() == 'admin.newsletter' ? 'active' : '' }}" href="{{ route('admin.newsletter') }}">
                        <i class="mdi mdi-email-newsletter"></i></i> <span data-key="newsletter">Newsletter</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link {{ Route::currentRouteName() == 'admin.city' ? 'active' : '' }}" href="{{ route('admin.city') }}">
                        <i class="mdi mdi-city"></i></i> <span data-key="cities">Cities</span>
                    </a>
                </li>

                <form method="POST" action="{{ route('logout') }}">
                @csrf
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                            <i class="mdi mdi-logout"></i></i> <span data-key="t-logout">Logout</span>
                        </a>
                    </li>
                </form>
            </ul>
        </div>
    </div>
    <div class="sidebar-background"></div>
</div>
<div class="vertical-overlay"></div>