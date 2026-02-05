<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Dashboard</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
<script>
		const storedTheme = localStorage.getItem('theme')
 
		const getPreferredTheme = () => {
			if (storedTheme) {
				return storedTheme
			}
			return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'light'
		}

		const setTheme = function (theme) {
			if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
				document.documentElement.setAttribute('data-bs-theme', 'dark')
			} else {
				document.documentElement.setAttribute('data-bs-theme', theme)
			}
		}

		setTheme(getPreferredTheme())

		window.addEventListener('DOMContentLoaded', () => {
		    var el = document.querySelector('.theme-icon-active');
			if(el != 'undefined' && el != null) {
				const showActiveTheme = theme => {
				const activeThemeIcon = document.querySelector('.theme-icon-active use')
				const btnToActive = document.querySelector(`[data-bs-theme-value="${theme}"]`)
				const svgOfActiveBtn = btnToActive.querySelector('.mode-switch use').getAttribute('href')

				document.querySelectorAll('[data-bs-theme-value]').forEach(element => {
					element.classList.remove('active')
				})

				btnToActive.classList.add('active')
				activeThemeIcon.setAttribute('href', svgOfActiveBtn)
			}

			window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
				if (storedTheme !== 'light' || storedTheme !== 'dark') {
					setTheme(getPreferredTheme())
				}
			})

			showActiveTheme(getPreferredTheme())

			document.querySelectorAll('[data-bs-theme-value]')
				.forEach(toggle => {
					toggle.addEventListener('click', () => {
						const theme = toggle.getAttribute('data-bs-theme-value')
						localStorage.setItem('theme', theme)
						setTheme(theme)
						showActiveTheme(theme)
					})
				})

			}
		})
		
	</script>

	<!-- Favicon -->
	<link rel="shortcut icon" href="assets/images/favicon.ico">

	<!-- Google Font -->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
	<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;700&amp;family=Roboto:wght@400;500;700&amp;display=swap">

  <!-- Favicons -->
  <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('assets/vendor/font-awesome/css/all.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/apexcharts/css/apexcharts.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/glightbox/css/glightbox.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/quill/css/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/stepper/css/bs-stepper.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/choices/css/choices.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <!-- Template Main CSS File -->
    <!-- Add this to your <head> section if SweetAlert is not included -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- jQuery (required for DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

</head>

<body>
    <div>
        <!-- ======= Header ======= -->
         <nav class="navbar sidebar navbar-expand-xl navbar-dark bg-dark">

            <!-- Navbar brand for xl START -->
            <div class="d-flex align-items-center">
              <a class="navbar-brand" href="index.html">
                <img class="navbar-brand-item" src="assets/images/logo-light.svg" alt="">
              </a>
            </div>
            <!-- Navbar brand for xl END -->
            
            <div class="offcanvas offcanvas-start flex-row custom-scrollbar h-100" data-bs-backdrop="true" tabindex="-1" id="offcanvasSidebar">
              <div class="offcanvas-body sidebar-content d-flex flex-column bg-dark">

                <!-- Sidebar menu START -->
                <ul class="navbar-nav flex-column" id="navbar-sidebar">

                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" 
                          class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2 fa-fw me-2"></i>Dashboard
                        </a>
                    </li>

                    <!-- Users Menu -->
                    @php
                        use Illuminate\Support\Facades\Auth;
                    @endphp

                    @if(Auth::check() && Auth::user()->role === 'super_admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.*') ? '' : 'collapsed' }}" 
                          data-bs-toggle="collapse" 
                          href="#collapseUsers" 
                          role="button" 
                          aria-expanded="{{ request()->routeIs('users.*') ? 'true' : 'false' }}" 
                          aria-controls="collapseUsers">
                            <i class="bi bi-people-fill fa-fw me-2"></i>Users
                        </a>
                        <ul class="nav collapse flex-column {{ request()->routeIs('users.*') ? 'show' : '' }}" 
                            id="collapseUsers" data-bs-parent="#navbar-sidebar">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}" 
                                  href="{{ route('users.index') }}">All Active Users</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('users.inactive') ? 'active' : '' }}" 
                                  href="{{ route('users.inactive') }}">Inactive Users</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('users.create') ? 'active' : '' }}" 
                                  href="{{ route('users.create') }}">Add New Users</a>
                            </li>
                        </ul>
                    </li>

                  @elseif(Auth::check() && Auth::user()->role === 'admin')
                  <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('hrs.*') ? '' : 'collapsed' }}" 
                          data-bs-toggle="collapse" 
                          href="#collapseHrs" 
                          role="button" 
                          aria-expanded="{{ request()->routeIs('hrs.*') ? 'true' : 'false' }}" 
                          aria-controls="collapseHrs">
                            <i class="bi bi-people-fill fa-fw me-2"></i>HRS
                        </a>
                        <ul class="nav collapse flex-column {{ request()->routeIs('hrs.*') ? 'show' : '' }}" 
                            id="collapseHrs" data-bs-parent="#navbar-sidebar">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('hrs.index') ? 'active' : '' }}" 
                                  href="{{ route('hrs.index') }}">All Active HRS</a>
                            </li>
                           
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('hrs.create') ? 'active' : '' }}" 
                                  href="{{ route('hrs.create') }}">Add New HRS</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('employees.*') ? '' : 'collapsed' }}" 
                          data-bs-toggle="collapse" 
                          href="#collapseEmp" 
                          role="button" 
                          aria-expanded="{{ request()->routeIs('employees.*') ? 'true' : 'false' }}" 
                          aria-controls="collapseEmp">
                            <i class="bi bi-people-fill fa-fw me-2"></i>EMPLOYEES
                        </a>
                        <ul class="nav collapse flex-column {{ request()->routeIs('employees.*') ? 'show' : '' }}" 
                            id="collapseEmp" data-bs-parent="#navbar-sidebar">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('employees.index') ? 'active' : '' }}" 
                                  href="{{ route('employees.index') }}">All Active Employee</a>
                            </li>
                        </ul>
                    </li>
                    @elseif(Auth::check() && Auth::user()->role === 'hr')
                  <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('employees.*') ? '' : 'collapsed' }}" 
                          data-bs-toggle="collapse" 
                          href="#collapseEmp" 
                          role="button" 
                          aria-expanded="{{ request()->routeIs('employees.*') ? 'true' : 'false' }}" 
                          aria-controls="collapseEmp">
                            <i class="bi bi-people-fill fa-fw me-2"></i>Employees
                        </a>
                        <ul class="nav collapse flex-column {{ request()->routeIs('employees.*') ? 'show' : '' }}" 
                            id="collapseEmp" data-bs-parent="#navbar-sidebar">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('employees.index') ? 'active' : '' }}" 
                                  href="{{ route('employees.index') }}">All Active Employee</a>
                            </li>
                           
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('employees.create') ? 'active' : '' }}" 
                                  href="{{ route('employees.create') }}">Add New Employee</a>
                            </li>
                        </ul>
                    </li>
                  
                    @elseif(Auth::check() && Auth::user()->role === 'company_owner')
                    <li class="nav-item">
                        <a class="" 
                          data-bs-toggle="collapse" 
                          href="#collapseCompanies" 
                          role="button" 
                          aria-expanded="" 
                          aria-controls="collapseCompanies">
                            <i class="bi bi-building fa-fw me-2"></i>our employee
                        </a>
                        <ul class="nav collapse flex-column " 
                            id="collapseCompanies" data-bs-parent="#navbar-sidebar">
                            <li class="nav-item">
                                <a class="nav-link " 
                                  href="">All Employee</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link " 
                                  href="">Add Employee</a>
                            </li>
                        </ul>
                    </li>
                    @elseif(Auth::check() && Auth::user()->role === 'hr')
                    <li class="nav-item">
                        <a class="" 
                          data-bs-toggle="collapse" 
                          href="#collapseCompanies" 
                          role="button" 
                          aria-expanded="" 
                          aria-controls="collapseCompanies">
                            <i class="bi bi-building fa-fw me-2"></i>our employee
                        </a>
                        <ul class="nav collapse flex-column " 
                            id="collapseCompanies" data-bs-parent="#navbar-sidebar">
                            <li class="nav-item">
                                <a class="nav-link " 
                                  href="">All Emaployee</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link " 
                                  href="">Add Emaployee</a>
                            </li>
                        </ul>
                    </li>

                  @elseif(Auth::check() && Auth::user()->role === 'employee')
                  <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('attendances.*') ? '' : 'collapsed' }}" 
                          data-bs-toggle="collapse" 
                          href="#collapseAttendance" 
                          role="button" 
                          aria-expanded="{{ request()->routeIs('attendances.*') ? 'true' : 'false' }}" 
                          aria-controls="collapseAttendance">
                            <i class="bi bi-people-fill fa-fw me-2">Attendaces Details</i>
                        </a>
                        <ul class="nav collapse flex-column {{ request()->routeIs('attendances.*') ? 'show' : '' }}" 
                            id="collapseAttendance" data-bs-parent="#navbar-sidebar">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('attendances.index') ? 'active' : '' }}" 
                                  href="{{ route('attendances.index') }}">Attendaces List</a>
                            </li>
                           
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('attendances.create') ? 'active' : '' }}" 
                                  href="{{ route('attendances.create') }}"></a>
                            </li>
                        </ul>
                    </li>

                     @elseif(Auth::check() && Auth::user()->role === 'teamleader')
                  <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('attendances.*') ? '' : 'collapsed' }}" 
                          data-bs-toggle="collapse" 
                          href="#collapseAttendance" 
                          role="button" 
                          aria-expanded="{{ request()->routeIs('attendances.*') ? 'true' : 'false' }}" 
                          aria-controls="collapseAttendance">
                            <i class="bi bi-people-fill fa-fw me-2"></i>Attendance Details
                        </a>
                        <ul class="nav collapse flex-column {{ request()->routeIs('attendances.*') ? 'show' : '' }}" 
                            id="collapseAttendance" data-bs-parent="#navbar-sidebar">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('attendances.index') ? 'active' : '' }}" 
                                  href="{{ route('attendances.index') }}">Attendance List</a>
                            </li>
                           
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('attendances.create') ? 'active' : '' }}" 
                                  href="{{ route('attendances.create') }}"></a>
                            </li>
                        </ul>
                    </li>

                      @elseif(Auth::check() && Auth::user()->role === 'branch_manager')
                  <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('attendances.*') ? '' : 'collapsed' }}" 
                          data-bs-toggle="collapse" 
                          href="#collapseAttendance" 
                          role="button" 
                          aria-expanded="{{ request()->routeIs('attendances.*') ? 'true' : 'false' }}" 
                          aria-controls="collapseAttendance">
                            <i class="bi bi-people-fill fa-fw me-2"></i>Attendance Details
                        </a>
                        <ul class="nav collapse flex-column {{ request()->routeIs('attendances.*') ? 'show' : '' }}" 
                            id="collapseAttendance" data-bs-parent="#navbar-sidebar">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('attendances.index') ? 'active' : '' }}" 
                                  href="{{ route('attendances.index') }}">Attendance List</a>
                            </li>
                           
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('attendances.create') ? 'active' : '' }}" 
                                  href="{{ route('attendances.create') }}"></a>
                            </li>
                        </ul>
                    </li>
                    @endif


                    <!-- Changelog -->
                    <!-- <li class="nav-item">
                        <a class="nav-link {{ request()->is('docs/changelog') ? 'active' : '' }}" href="docs/changelog.html">
                            <i class="fas fa-sitemap fa-fw me-2"></i>Changelog
                        </a>
                    </li> -->
                    
                </ul>

                <!-- Sidebar menu end -->

                <!-- Sidebar footer START -->
                <div class="px-3 mt-auto pt-3">
                  <div class="d-flex align-items-center justify-content-between text-primary-hover">
                      <a class="h5 mb-0 text-body" href="{{ route('dashboard') }}" data-bs-toggle="tooltip" data-bs-placement="top" title="Settings">
                        <i class="bi bi-gear-fill"></i>
                      </a>
                      <a class="h5 mb-0 text-body" href="{{ route('dashboard') }}" data-bs-toggle="tooltip" data-bs-placement="top" title="Home">
                        <i class="bi bi-globe"></i>
                      </a>
                      <a class="h5 mb-0 text-body" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();" data-bs-toggle="tooltip" data-bs-placement="top" title="Sign out">
                        <i class="bi bi-power"></i>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                  @csrf
                              </form>    
                      </a>
                      
                </div>
                <!-- Sidebar footer END -->
                
              </div>
            </div>
          </nav>
          <div class="page-content">

            <nav class="navbar top-bar navbar-light border-bottom py-0 py-xl-3">
                <div class="container-fluid p-0">
                  <div class="d-flex align-items-center w-100">

                    <!-- Logo START -->
                    <div class="d-flex align-items-center d-xl-none">
                      <a class="navbar-brand" href="index.html">
                        <img class="light-mode-item navbar-brand-item h-30px" src="assets/images/logo-mobile.svg" alt="">
                        <img class="dark-mode-item navbar-brand-item h-30px" src="assets/images/logo-mobile-light.svg" alt="">
                      </a>
                    </div>
                    <!-- Logo END -->

                    <!-- Toggler for sidebar START -->
                    <div class="navbar-expand-xl sidebar-offcanvas-menu">
                      <button class="navbar-toggler me-auto" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar" aria-expanded="false" aria-label="Toggle navigation" data-bs-auto-close="outside">
                        <i class="bi bi-text-right fa-fw h2 lh-0 mb-0 rtl-flip" data-bs-target="#offcanvasMenu"> </i>
                      </button>
                    </div>
                    <!-- Toggler for sidebar END -->
                    
                    <!-- Top bar left -->
                    <div class="navbar-expand-lg ms-auto ms-xl-0">
                      
                      <!-- Toggler for menubar START -->
                      <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTopContent" aria-controls="navbarTopContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-animation">
                          <span></span>
                          <span></span>
                          <span></span>
                        </span>
                      </button>
                      <!-- Toggler for menubar END -->

                      <!-- Topbar menu START -->
                      <div class="collapse navbar-collapse w-100" id="navbarTopContent">
                        <!-- Top search START -->
                        <div class="nav my-3 my-xl-0 flex-nowrap align-items-center">
                          <div class="nav-item w-100">
                            <form class="position-relative">
                              <input class="form-control pe-5 bg-secondary bg-opacity-10 border-0" type="search" placeholder="Search" aria-label="Search">
                              <button class="bg-transparent px-2 py-0 border-0 position-absolute top-50 end-0 translate-middle-y" type="submit"><i class="fas fa-search fs-6 text-primary"></i></button>
                            </form>
                          </div>
                        </div>
                        <!-- Top search END -->
                      </div>
                      <!-- Topbar menu END -->
                    </div>
                    <!-- Top bar left END -->
                    
                    <!-- Top bar right START -->
                    <div class="ms-xl-auto">
                      <ul class="navbar-nav flex-row align-items-center">

                        <!-- Notification dropdown START -->
                        <li class="nav-item ms-2 ms-md-3 dropdown">
                          <!-- Notification button -->
                          <a class="btn btn-light btn-round mb-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                            <i class="bi bi-bell fa-fw"></i>
                          </a>
                          <!-- Notification dote -->
                          <span class="notif-badge animation-blink"></span>

                          <!-- Notification dropdown menu START -->
                         
                          <!-- Notification dropdown menu END -->
                        </li>
                        <!-- Notification dropdown END -->

                        <!-- Profile dropdown START -->
                        <li class="nav-item ms-2 ms-md-3 dropdown">
                          <!-- Avatar -->
                          <a class="avatar avatar-sm p-0" href="#" id="profileDropdown" role="button" data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown" aria-expanded="false">
                            @if(Auth::user()->profile)
                                <img class="avatar-img rounded-circle shadow" src="{{asset( Auth::user()->profile) }}" alt="avatar">                                
                            @else
                              <img class="avatar-img rounded-circle shadow" src="{{ asset('assets/images/avatar/01.jpg') }}" alt="avatar">
                            @endif
                          </a>

                          <!-- Profile dropdown START -->
                          <ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" aria-labelledby="profileDropdown">
                            <!-- Profile info -->
                            <li class="px-3">
                              <div class="d-flex align-items-center">
                                <!-- Avatar -->
                                <div class="avatar me-3 mb-3">
                                @if(Auth::user()->profile)
                                  <img class="avatar-img rounded-circle shadow" src="{{ asset(Auth::user()->profile) }}" alt="avatar">                                
                                @else
                                  <img class="avatar-img rounded-circle shadow"src="{{ asset('assets/images/avatar/01.jpg') }}"alt="avatar">
                                @endif
                                </div>
                                <div>
                                  <a class="h6 mt-2 mt-sm-0" href="#">{{ Auth::user()->name }}</a>
                                  <p class="small m-0">{{ Auth::user()->email }}</p>
                                </div>
                              </div>
                            </li>
                            <li> <hr class="dropdown-divider"></li>
                            <!-- Links -->
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person fa-fw me-2"></i>Edit Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('password.change') }}"><i class="bi bi-lock fa-fw me-2"></i>Change Password</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear fa-fw me-2"></i>Account Settings</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-info-circle fa-fw me-2"></i>Help</a></li>
                            <li><a class="dropdown-item bg-danger-soft-hover" href="{{ route('logout') }}" 
                                  onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="bi bi-power fa-fw me-2"></i>Sign Out</a>
                                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                  @csrf
                              </form>    
                            </li>
                            <li> <hr class="dropdown-divider"></li>

                            <!-- Dark mode options START -->
                            <li>
                              <div class="bg-light dark-mode-switch theme-icon-active d-flex align-items-center p-1 rounded mt-2">
                                <!-- <span>Mode:</span> -->
                                <button type="button" class="btn btn-sm mb-0" data-bs-theme-value="light">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-sun fa-fw mode-switch" viewBox="0 0 16 16">
                                    <path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
                                    <use href="#"></use>
                                  </svg> Light
                                </button>
                                <button type="button" class="btn btn-sm mb-0" data-bs-theme-value="dark">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-moon-stars fa-fw mode-switch" viewBox="0 0 16 16">
                                    <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278zM4.858 1.311A7.269 7.269 0 0 0 1.025 7.71c0 4.02 3.279 7.276 7.319 7.276a7.316 7.316 0 0 0 5.205-2.162c-.337.042-.68.063-1.029.063-4.61 0-8.343-3.714-8.343-8.29 0-1.167.242-2.278.681-3.286z"/>
                                    <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>
                                    <use href="#"></use>
                                  </svg> Dark
                                </button>
                                <button type="button" class="btn btn-sm mb-0 active" data-bs-theme-value="auto">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-circle-half fa-fw mode-switch" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
                                    <use href="#"></use>
                                  </svg> Auto
                                </button>
                              </div>
                            </li> 
                            <!-- Dark mode options END-->
                          </ul>
                          <!-- Profile dropdown END -->
                        </li>
                        <!-- Profile dropdown END -->
                      </ul>
                    </div>
                    <!-- Top bar right END -->
                  </div>
                </div>
              </nav>
              </div>
        <main id="main" class="main">
            @yield('content')
        </main>
    </div>
<div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i></div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/purecounterjs/dist/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('assets/vendor/apexcharts/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/choices/js/choices.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.js') }}"></script>
    <script src="{{ asset('assets/vendor/quill/js/quill.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/stepper/js/bs-stepper.min.js') }}"></script>

    <!-- Template Main JS File -->
    <script src="{{ asset('assets/js/functions.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  </body>

</html>
