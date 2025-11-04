@extends('admin.layout')
@section('content')
<!-- Menu start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4 text-center">
        <div class="col-sm-12 col-xl-4">
            <a href="/admin/add-poll" class="text-decoration-none" style="color:#757575;">
                <div class="bg-light rounded p-4">
                    <i class="fa-solid fa-person-booth fa-3x text-dark mt-3"></i>
                    <div class="ms-3">
                        <p class="mb-3 mt-3 fw-bold fs-5">Add New Poll</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-12 col-xl-4">
            <a href="/admin/view-polls" class="text-decoration-none" style="color:#757575;">
                <div class="bg-light rounded p-4">
                    <i class="fa-solid fa-poll fa-3x text-dark mt-3"></i>
                    <div class="ms-3">
                        <p class="mb-3 mt-3 fw-bold fs-5">View Polls</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
<!-- Menu End -->
@endsection