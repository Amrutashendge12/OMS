@extends('admin.layouts.app')

@section('content')
<div class="page-content">
<div class="page-content-wrapper border">

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Dashboard Of OMS</h1>
              <form id="attendance-form" action="{{ route('attendances.store') }}" method="POST">
                @csrf
                @php
                    
                    $today =  \Carbon\Carbon::now()->toDateString();
                    $attendance = \App\Models\Attendance::where('user_id', Auth::id())
                                    ->where('date', $today)
                                    ->latest()
                                    ->first();
                @endphp

                <input type="hidden" name="current_time" id="current_time">
            @if (now()->toDateString() === $today)
                @if (!$attendance || ($attendance && $attendance->check_out) )
                    <button type="submit" class="btn btn-success" onclick="setCurrentTime('current_time')">Check In</button>
                @elseif ( $attendance && !$attendance->check_out)
                    <button type="button" class="btn btn-danger" id="checkOutBtn">Check Out</button>
               @endif
            @endif
            </form>
        </div>
    </div>
</div>
<script>
function setCurrentTime() {
    const now = new Date();
    const time = now.toTimeString().split(' ')[0]; // HH:MM:SS
    document.getElementById('current_time').value = time;
}

   document.addEventListener('DOMContentLoaded', function () {
    const checkOutBtn = document.getElementById('checkOutBtn');
    if (checkOutBtn) {
        checkOutBtn.addEventListener('click', function () {
            Swal.fire({
                title: 'Are you sure?',
                text: "You want to check out?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, check out!'
            }).then((result) => {
                if (result.isConfirmed) {
                    setCurrentTime();
                    document.getElementById('attendance-form').submit();
                }
            });
        });
    }
});
</script>
<!-- Counter boxes START -->
<div class="row g-4 mb-4">
<!-- Counter item -->
<div class="col-md-6 col-xxl-3">
   <div class="card card-body bg-warning bg-opacity-15 p-4 h-100">
      <div class="d-flex justify-content-between align-items-center">
		<!-- Digit -->
         <div>
            <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="{{$adminCount}}" data-purecounter-end="{{$adminCount}}" data-purecounter-delay="200">{{$adminCount}}</h2>
            <span class="mb-0 h6 fw-light">Company Admin</span>
         </div>
         <!-- Icon -->
         <div class="icon-lg rounded-circle bg-green text-white mb-0"><i class="fas fa-building fa-fw"></i></div>
      </div>
   </div>
</div>

<!-- Counter item -->
<div class="col-md-6 col-xxl-3">
   <div class="card card-body bg-purple bg-opacity-10 p-4 h-100">
      <div class="d-flex justify-content-between align-items-center">
         <!-- Digit -->
         <div>
            <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0" data-purecounter-end="1600"	data-purecounter-delay="200">0</h2>
            <span class="mb-0 h6 fw-light">Total number of company</span>
         </div>
         <!-- Icon -->
         <div class="icon-lg rounded-circle bg-pink text-white mb-0"><i class="fas fa-building fa-fw"></i></div>
      </div>
   </div>
</div>
<!-- Counter boxes START -->
<div class="row g-4 mb-4">
<!-- Counter item -->
<div class="col-md-6 col-xxl-3">
   <div class="card card-body bg-warning bg-opacity-15 p-4 h-100">
      <div class="d-flex justify-content-between align-items-center">
         <div>
            <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="{{$hrCount}}" data-purecounter-end="{{$hrCount}}" data-purecounter-delay="200">{{$hrCount}}</h2>
            <span class="mb-0 h6 fw-light">Total number of hr</span>
         </div>
         <!-- Icon -->
         <div class="icon-lg rounded-circle bg-orange text-white mb-0"><i class="fas fa-user-tie fa-fw"></i></div>
      </div>
   </div>
</div>

<!-- Counter item -->
<div class="col-md-6 col-xxl-3">
   <div class="card card-body bg-purple bg-opacity-10 p-4 h-100">
      <div class="d-flex justify-content-between align-items-center">
         <!-- Digit -->
         <div>
            <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="{{$employeeCount}}" data-purecounter-end="{{$employeeCount}}"	data-purecounter-delay="200">{{$employeeCount}}</h2>
            <span class="mb-0 h6 fw-light">Total number of employee</span>
         </div>
         <!-- Icon -->
         <div class="icon-lg rounded-circle bg-pink text-white mb-0"><i class="fas fa-users fa-fw"></i></div>
      </div>
   </div>
</div>

<!-- Counter item -->
<div class="col-md-6 col-xxl-3">
   <div class="card card-body bg-purple bg-opacity-10 p-4 h-100">
      <div class="d-flex justify-content-between align-items-center">
         <!-- Digit -->
         <div>
			<div class="d-flex">
								<h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0" data-purecounter-end="845"	data-purecounter-delay="200">0</h2>
								<span class="mb-0 h2 ms-1">hrs</span>
							</div>
							<span class="mb-0 h6 fw-light">Total Watch Time</span>
         </div>
         <!-- Icon -->
						<div class="icon-lg rounded-circle bg-success text-white mb-0"><i class="bi bi-stopwatch-fill fa-fw"></i></div>
					</div>
      </div>
   </div>
</div>
<!-- Counter boxes END -->

<!-- Chart and Ticket START -->
<div class="row g-4 mb-4">

   <!-- Chart START -->
   <div class="col-xxl-8">
      <div class="card shadow h-100">

         <!-- Card header -->
         <div class="card-header p-4 border-bottom">
            <h5 class="card-header-title">Earnings</h5>
         </div>

         <!-- Card body -->
         <div class="card-body">
            <!-- Apex chart -->
            <div id="ChartPayout"></div>
         </div>
      </div>
   </div>
   <!-- Chart END -->

   <!-- Ticket START -->
   <div class="col-xxl-4">
      <div class="card shadow h-100">
         <!-- Card header -->
         <div class="card-header border-bottom d-flex justify-content-between align-items-center p-4">
            <h5 class="card-header-title">Admin List</h5>
            <a href="#" class="btn btn-link p-0 mb-0">View all</a>
         </div>

         <!-- Card body START -->
         <div class="card-body p-4">

            <!-- Ticket item START -->
            <div class="d-flex justify-content-between position-relative">
               <div class="d-sm-flex">
                  <!-- Avatar -->
                  <div class="avatar avatar-md flex-shrink-0">
                     <img class="avatar-img rounded-circle" src="assets\images\avatar\download (5).png" alt="avatar">
                  </div>
                  <!-- Info -->
                  <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                     <h6 class="mb-0"><a href="#" class="stretched-link">Shyam</a></h6>
                     <p class="mb-0">Comment from  shyam on ticket #018</p>
                     <span class="small">1 hour ago</span>
                  </div>
               </div>
            </div>
            <!-- Ticket item END -->

						<hr><!-- Divider -->

            <!-- Ticket item START -->
            <div class="d-flex justify-content-between position-relative">
               <div class="d-sm-flex">
                  <!-- Avatar -->
                  <div class="avatar avatar-md flex-shrink-0">
                      <div class="avatar avatar-md flex-shrink-0">
                        <img class="avatar-img rounded-circle" src="assets\images\avatar\download (2).png" alt="avatar">
                      </div>
                  </div>
                  <!-- Info -->
                  <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                     <h6 class="mb-0"><a href="#" class="stretched-link">admin1</a></h6>
                     <p class="mb-0"><b>StackBros</b> assign you a new ticket for <b>Eduport theme</b></p>
                     <span class="small">5 hour ago</span>
                  </div>
               </div>
            </div>
            <!-- Ticket item END -->

            <hr><!-- Divider -->

            <!-- Ticket item START -->
            <div class="d-flex justify-content-between position-relative">
               <div class="d-sm-flex">
                  <!-- Avatar -->
                  <div class="avatar avatar-md flex-shrink-0">
                     <img class="avatar-img rounded-circle" src="assets/images/avatar/04.jpg" alt="avatar">
                  </div>
                  <!-- Info -->
                  <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                     <h6 class="mb-0"><a href="#" class="stretched-link">admin12</a></h6>
                     <p class="mb-0">Thanks for contact us with your issues.</p>
                     <span class="small">9 hour ago</span>
                  </div>
               </div>
            </div>
            <!-- Ticket item END -->

         </div>
         <!-- Card body END -->
      </div>
   </div>
   <!-- Ticket END -->
</div>
<!-- Chart and Ticket END -->

<!-- Top listed Cards START -->
<div class="row g-4">

   <!-- Top instructors START -->
   <div class="col-lg-6 col-xxl-4">
      <div class="card shadow h-100">

         <!-- Card header -->
         <div class="card-header border-bottom d-flex justify-content-between align-items-center p-4">
            <h5 class="card-header-title">Company</h5>
            <a href="#" class="btn btn-link p-0 mb-0">View all</a>
         </div>

         <!-- Card body START -->
         <div class="card-body p-4">

            <!-- Instructor item START -->
            <div class="d-sm-flex justify-content-between align-items-center">
               <!-- Avatar and info -->
               <div class="d-sm-flex align-items-center mb-1 mb-sm-0">
                  <!-- Avatar -->
                  <div class="avatar avatar-md flex-shrink-0">
                     <img class="avatar-img rounded-circle" src="assets/images/avatar/09.jpg" alt="avatar">
                  </div>
                  <!-- Info -->
                  <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                     <h6 class="mb-1">Anjali Deshmukh<i class="bi bi-patch-check-fill text-info small ms-1"></i></h6>
                     <ul class="list-inline mb-0 small">
                        <li class="list-inline-item fw-light me-2 mb-1 mb-sm-0"><i class="fas fa-book text-purple me-1"></i>30 Company</li>
                        <li class="list-inline-item fw-light me-2 mb-1 mb-sm-0"><i class="fas fa-star text-warning me-1"></i>4.5/5.0</li>
                     </ul>
                  </div>
               </div>
               <!-- Button -->
               <a href="#" class="btn btn-sm btn-light mb-0">View</a>
            </div>
            <!-- Instructor item END -->

            <hr><!-- Divider -->

            <!-- Instructor item START -->
            <div class="d-sm-flex justify-content-between align-items-center">
               <!-- Avatar and info -->
               <div class="d-sm-flex align-items-center mb-1 mb-sm-0">
                  <!-- Avatar -->
                  <div class="avatar avatar-md flex-shrink-0">
                     <img class="avatar-img rounded-circle" src="assets/images/avatar/03.jpg" alt="avatar">
                  </div>
                  <!-- Info -->
                  <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                     <h6 class="mb-1">Rohan Mehta</h6>
                     <ul class="list-inline mb-0 small">
                        <li class="list-inline-item fw-light me-2 mb-1 mb-sm-0"><i class="fas fa-book text-purple me-1"></i>18 Company</li>
                        <li class="list-inline-item fw-light me-2 mb-1 mb-sm-0"><i class="fas fa-star text-warning me-1"></i>4.4/5.2</li>
                     </ul>
                  </div>
               </div>
               <!-- Button -->
               <a href="#" class="btn btn-sm btn-light mb-0">View</a>
            </div>
            <!-- Instructor item END -->

            <hr><!-- Divider -->

            <!-- Instructor item START -->
            <div class="d-sm-flex justify-content-between align-items-center">
               <!-- Avatar and info -->
               <div class="d-sm-flex align-items-center mb-1 mb-sm-0">
                  <!-- Avatar -->
                  <div class="avatar avatar-md flex-shrink-0">
                     <img class="avatar-img rounded-circle" src="assets/images/avatar/01.jpg" alt="avatar">
                  </div>
                  <!-- Info -->
                  <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                     <h6 class="mb-1">Sneha Kulkarni<i class="bi bi-patch-check-fill text-info small ms-1"></i></h6>
                     <ul class="list-inline mb-0 small">
                        <li class="list-inline-item fw-light me-2 mb-1 mb-sm-0"><i class="fas fa-book text-purple me-1"></i>21 Company</li>
                        <li class="list-inline-item fw-light me-2 mb-1 mb-sm-0"><i class="fas fa-star text-warning me-1"></i>4.8/5.0</li>
                     </ul>
                  </div>
               </div>
               <!-- Button -->
               <a href="#" class="btn btn-sm btn-light mb-0">View</a>
            </div>
            <!-- Instructor item END -->

            <hr> <!-- Divider -->

            <!-- Instructor item START -->
            <div class="d-sm-flex justify-content-between align-items-center">
               <!-- Avatar and info -->
               <div class="d-sm-flex align-items-center mb-1 mb-sm-0">
                  <!-- Avatar -->
                  <div class="avatar avatar-md flex-shrink-0">
                     <img class="avatar-img rounded-circle" src="assets/images/avatar/04.jpg" alt="avatar">
                  </div>
                  <!-- Info -->
                  <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                     <h6 class="mb-1">Isha Bansal</h6>
                     <ul class="list-inline mb-0 small">
                        <li class="list-inline-item fw-light me-2 mb-1 mb-sm-0"><i class="fas fa-book text-purple me-1"></i>15 Company</li>
                        <li class="list-inline-item fw-light me-2 mb-1 mb-sm-0"><i class="fas fa-star text-warning me-1"></i>4.5/5.0</li>
                     </ul>
                  </div>
               </div>
               <!-- Button -->
               <a href="#" class="btn btn-sm btn-light mb-0">View</a>
            </div>
            <!-- Instructor item END -->

            <hr><!-- Divider -->

            <!-- Instructor item START -->
            <div class="d-sm-flex justify-content-between align-items-center">
               <!-- Avatar and info -->
               <div class="d-sm-flex align-items-center mb-1 mb-sm-0">
                  <!-- Avatar -->
                  <div class="avatar avatar-md flex-shrink-0">
                     <img class="avatar-img rounded-circle" src="assets/images/avatar/05.jpg" alt="avatar">
                  </div>
                  <!-- Info -->
                  <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                     <h6 class="mb-1">Priya Nair<i class="bi bi-patch-check-fill text-info small ms-1"></i></h6>
                     <ul class="list-inline mb-0 small">
                        <li class="list-inline-item fw-light me-2 mb-1 mb-sm-0"><i class="fas fa-book text-purple me-1"></i>29 Company</li>
                        <li class="list-inline-item fw-light me-2 mb-1 mb-sm-0"><i class="fas fa-star text-warning me-1"></i>4.5/5.0</li>
                     </ul>
                  </div>
               </div>
               <!-- Button -->
               <a href="#" class="btn btn-sm btn-light mb-0">View</a>
            </div>
            <!-- Instructor item END -->

         </div>
         <!-- Card body END -->
      </div>
   </div>
   <!-- Top instructors END -->

   <!-- Notice Board START -->
   <div class="col-lg-6 col-xxl-4">
      <div class="card shadow h-100">
         <!-- Card header -->
         <div class="card-header border-bottom d-flex justify-content-between align-items-center p-4">
            <h5 class="card-header-title">Hr List</h5>
            <a href="#" class="btn btn-link p-0 mb-0">View all</a>
         </div>

         <!-- Card body START -->
         <div class="card-body p-4">
            <div class="custom-scrollbar h-300px">

               <!-- Notice Board item START -->
               <div class="d-flex justify-content-between position-relative">
                  <div class="d-sm-flex">
                     <div class="avatar avatar-md flex-shrink-0">
                        <img class="avatar-img rounded-circle" src="assets/images/avatar/04.jpg" alt="avatar">
                     </div>
                     <!-- Info -->
                     <div class="ms-0 ms-sm-3 mt-2 mt-sm-0">
                        <h6 class="mb-0"><a href="#" class="stretched-link">hr1</a></h6>
                        <p class="mb-0">Eternal high-tech</p>

                     </div>
                  </div>
               </div>
               <!-- Notice Board item END -->

               <hr><!-- Divider -->

               <!-- Notice Board item START -->
               <div class="d-flex justify-content-between position-relative">
                  <div class="d-sm-flex">
                     <div class="avatar avatar-md flex-shrink-0">
                        <img class="avatar-img rounded-circle" src="assets\images\avatar\download (2).png" alt="avatar">
                      </div>
                     <!-- Info -->
                     <div class="ms-0 ms-sm-3 mt-2 mt-sm-0">
                        <h6 class="mb-0"><a href="#" class="stretched-link">hr2</a></h6>
                        <p class="mb-0">Infinite Softwares</p>

					</div>
                  </div>
               </div>
               <!-- Notice Board item END -->

               <hr>
               <!-- Divider -->
               <!-- Notice Board item START  -->
               <div class="d-flex justify-content-between position-relative">
                  <div class="d-sm-flex">
                     <div class="avatar avatar-md flex-shrink-0">
                        <img class="avatar-img rounded-circle" src="assets\images\avatar\download (3).png" alt="avatar">
                      </div>
                     <!-- Info -->
                     <div class="ms-0 ms-sm-3 mt-2 mt-sm-0">
                        <h6 class="mb-0"><a href="#" class="stretched-link">hr3</a></h6>
                        <p class="mb-0">QuantumSoft Technologies</p>

                     </div>
                  </div>
               </div>
               <!-- Notice Board item END -->

               <hr>
               <!-- Divider -->
               

               <!-- Card body END -->

               
               <!-- Card footer START -->
            </div>
         </div>
         <!-- Notice Board END -->
         <!-- Traffic sources START -->
         <!-- Traffic sources END -->
      </div>
      <!-- Top listed Cards END -->
   </div>

 <div class="col-lg-6 col-xxl-4">
      <div class="card shadow h-100">
         <!-- Card header -->
         <div class="card-header border-bottom d-flex justify-content-between align-items-center p-4">
            <h5 class="card-header-title">Employee List</h5>
            <a href="#" class="btn btn-link p-0 mb-0">View all</a>
         </div>

         <!-- Card body START -->
         <div class="card-body p-4">
            <div class="custom-scrollbar h-300px">

                <!-- Notice Board item START  -->
               <div class="d-flex justify-content-between position-relative">
                  <div class="d-sm-flex">
                     <div class="avatar avatar-md flex-shrink-0">
                        <img class="avatar-img rounded-circle" src="assets\images\avatar\download (3).png" alt="avatar">
                      </div>
                     <!-- Info -->
                     <div class="ms-0 ms-sm-3 mt-2 mt-sm-0">
                        <h6 class="mb-0"><a href="#" class="stretched-link">emp1</a></h6>
                        <p class="mb-0">Eternal High-tech</p>

                     </div>
                  </div>
               </div>
               <!-- Notice Board item END -->

               <hr>
               <!-- Divider -->
                <!-- Notice Board item START  -->
               <div class="d-flex justify-content-between position-relative">
                  <div class="d-sm-flex">
                     <div class="avatar avatar-md flex-shrink-0">
                        <img class="avatar-img rounded-circle" src="assets\images\avatar\download (2).png" alt="avatar">
                      </div>
                     <!-- Info -->
                     <div class="ms-0 ms-sm-3 mt-2 mt-sm-0">
                        <h6 class="mb-0"><a href="#" class="stretched-link">emp2</a></h6>
                        <p class="mb-0">Qspider Technologies</p>

                     </div>
                  </div>
               </div>
               <!-- Notice Board item END -->

               <hr>
               <!-- Divider -->
                 <!-- Notice Board item START  -->
               <div class="d-flex justify-content-between position-relative">
                  <div class="d-sm-flex">
                     <div class="avatar avatar-md flex-shrink-0">
                        <img class="avatar-img rounded-circle" src="assets\images\avatar\images (3).jpeg"alt="avatar">
                      </div>
                     <!-- Info -->
                     <div class="ms-0 ms-sm-3 mt-2 mt-sm-0">
                        <h6 class="mb-0"><a href="#" class="stretched-link">emp3</a></h6>
                        <p class="mb-0">Wipro</p>

                     </div>
                  </div>
               </div>
               <!-- Notice Board item END -->

               <hr>
               <!-- Divider -->

               <!-- Card body END -->

               
               <!-- Card footer START -->
            </div>
         </div>
         <!-- Notice Board END -->
         <!-- Traffic sources START -->
         <!-- Traffic sources END -->
      </div>
      <!-- Top listed Cards END -->
   </div>
</div>

<!-- Dashboard Analytics Section -->
<div class="row g-4 mb-4>
	<div class="col-lg-6 col-xxl-4">
				<div class="card shadow h-100">

					<!-- Card header -->
					<div class="card-header border-bottom d-flex justify-content-between align-items-center p-4">
						<h5 class="card-header-title">Traffic Sources</h5>
						<a href="#" class="btn btn-link p-0 mb-0">View all</a>
					</div>

					<!-- Card body START -->
					<div class="card-body p-4">
						<!-- Chart -->
						<div class="col-sm-6 mx-auto">
							<div id="ChartTrafficViews"></div>
						</div>

						<!-- Content -->
						<ul class="list-group list-group-borderless mt-3">
							<li class="list-group-item"><i class="text-primary fas fa-circle me-2"></i>Create a Design System in Figma</li>
							<li class="list-group-item"><i class="text-success fas fa-circle me-2"></i>The Complete Digital Marketing Course - 12 Courses in 1</li>
							<li class="list-group-item"><i class="text-warning fas fa-circle me-2"></i>Google Ads Training: Become a PPC Expert</li>
							<li class="list-group-item"><i class="text-danger fas fa-circle me-2"></i>Microsoft Excel - Excel from Beginner to Advanced</li>
						</ul>
					</div>
				</div>
				<!-- Card body END -->
			</div>
			
</div>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/main.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<!-- Calendar Card -->
<div class="row g-4 mb-4 mt-4">
  <div class="col-12">
    <div class="card shadow h-100">

      <!-- Card header -->
      <div class="card-header border-bottom d-flex justify-content-between align-items-center p-4">
        <h5 class="card-header-title mb-0">Attendance Calendar</h5>
      </div>

      <!-- Card body -->
      <div class="card-body p-4">
        <div id="attendanceCalendar"></div>
      </div>

    </div>
  </div>
</div>

<!-- Include FullCalendar -->

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/multimonth@6.1.8/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
   
document.addEventListener('DOMContentLoaded', function () {

    const attendanceData = @json($attendances ?? []);

    // Prepare event list with daily total duration
    const events = attendanceData.map(item => ({
        title: item.total_duration 
            ? `Worked: ${item.total_duration}` 
            : 'No Work',
        start: item.date ?? item.attendance_date,
        allDay: true,
        color: item.total_duration 
            ? (parseFloat(item.total_hours || 0) >= 8 ? '#198754' : '#ffc107')
            : '#F44336',
        textColor: '#fff'
    }));

    const calendarEl = document.getElementById('attendanceCalendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 550,
        headerToolbar: {
            left: 'today',
            center:'prev,title,next',
            right: 'dayGridMonth,timeGridWeek,multiMonthYear'
        },
        views: {
            dayGridMonth: { buttonText: 'Month' },
            timeGridWeek: { buttonText: 'Week' },
            multiMonthYear: {
                type: 'multiMonth',
                duration: { years: 1 },
                buttonText: 'Year'
            }
        },
        selectable: true,
        events: events,
    });

    calendar.render();

   // Add filter button + inline picker
    const toolbarRight = calendarEl.querySelector('.fc-toolbar-chunk:last-child');
    if (toolbarRight) {
        const filterContainer = document.createElement('span');
        filterContainer.style.position = 'relative';
        filterContainer.innerHTML = `
            <button id="Date Range-Wise" class="btn btn-sm btn-primary mx-2">
                Date Range-Wise
            </button>
            <div id="rangePickerContainer" style="
                display: none; 
                position: absolute; 
                top: 40px; 
                right: 0; 
                z-index: 9999; 
                background: #fff; 
                border: 1px solid #ccc; 
                border-radius: 8px; 
                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                padding: 8px;">
                <input id="rangePicker" class="form-control form-control-sm" 
                    placeholder="Select range" readonly style="width: 220px;">
            </div>
        `;
        toolbarRight.appendChild(filterContainer);
    }

    // Flatpickr setup
    let rangePicker = flatpickr("#rangePicker", {
        mode: "range",
        dateFormat: "Y-m-d",
        inline: true,
        onClose: function(selectedDates) {
            if (selectedDates.length === 2) {
                const start = selectedDates[0].toISOString().split('T')[0];
                const end = selectedDates[1].toISOString().split('T')[0];

                // Update button text
                const filterBtn = document.getElementById('Date Range-Wise');
                filterBtn.textContent = `${start} → ${end}`;

                // Filter events in range
                const filtered = events.filter(ev => ev.start >= start && ev.start <= end);
                calendar.removeAllEvents();
                calendar.addEventSource(filtered);

                // Highlight selected range
                const rangeEvents = [];
                const startDate = new Date(start);
                const endDate = new Date(end);
                const currentDate = new Date(startDate);

                while (currentDate <= endDate) {
                    const dateStr = currentDate.toISOString().split('T')[0];
                    let color = '#4a71aaff'; // middle = blue
                    if (dateStr === start) color = '#00ff40ff'; // green start
                    if (dateStr === end) color = '#ff0101ff';   // red end

                    rangeEvents.push({
                        start: dateStr,
                        display: 'background',
                        color: color
                    });

                    currentDate.setDate(currentDate.getDate() + 1);
                }

                calendar.addEventSource(rangeEvents);
                calendar.gotoDate(start);

                // Hide picker after selection
                document.getElementById('rangePickerContainer').style.display = 'none';
            }
        }
    });

    // Toggle picker visibility
    document.addEventListener('click', function(e) {
        const container = document.getElementById('rangePickerContainer');
        if (e.target && e.target.id === 'Date Range-Wise') {
            container.style.display = container.style.display === 'none' ? 'block' : 'none';
        } else if (!container.contains(e.target) && e.target.id !== 'Date Range-Wise') {
            container.style.display = 'none';
        }
    });

});
</script>

@endsection
