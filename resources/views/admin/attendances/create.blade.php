@extends('admin.layouts.app')

@section('content')
<div class="page-content">
    <div class="page-content-wrapper border">

        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3">Add Attendance</h1>
            </div>
        </div>

        {{-- Messages --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card bg-transparent">
            <div class="card-body">
                <form id="attendance-form" action="{{ route('attendances.store') }}" method="POST">
                @csrf
                @php
                    $attendance = \App\Models\Attendance::where('user_id', Auth::id())
                                     ->latest()
                                    ->first();
                @endphp

                <input type="hidden" name="current_time" id="current_time">

                @if (!$attendance ||  ( $attendance && $attendance->check_out))
                    <button type="submit" class="btn btn-success" onclick="setCurrentTime('current_time')">Check In</button>
                @elseif (!$attendance->check_out)
                    <button type="button" class="btn btn-danger" id="checkOutBtn">Check Out</button>
                @endif
            </form>
            </div>
        </div>

    </div>
</div>

<script>
   function setCurrentTime(inputId) {
    const now = new Date();
    const time = now.toTimeString().split(' ')[0]; // HH:MM:SS
    document.getElementById(inputId).value = time;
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
                   setCurrentTime('current_time');
                    document.getElementById('attendance-form').submit();
                }
            });
        });
    }
});
   
</script>
@endsection
