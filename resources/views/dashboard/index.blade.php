@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Dashboard</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboards</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-4">
        <div class="card overflow-hidden">
            <div class="bg-soft-primary">
                <div class="row">
                    <div class="col-7">
                        <div class="text-primary p-3">
                            <h5 class="text-primary">Welcome Back !</h5>
                            <p>Admin Dashboard</p>
                        </div>
                    </div>
                    <div class="col-5 align-self-end">
                        <img src="{{ asset('assets/images/profile-img.png') }}" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
            <div class="card-body pt-0 dboard_pro_mht" style="background-color: rgba(255, 192, 203, 0.8);">
                <div class="row">
                    <div class="col-sm-4">
                        <div class="avatar-md profile-user-wid mb-4">
                            <img src="{{ asset('assets/images/avatar-1.jpg') }}" alt="" class="img-thumbnail rounded-circle">
                        </div>
                        <h5 class="font-size-15 text-truncate">{{ config('app.name') }}</h5>
                        <p class="text-muted mb-0 text-truncate">Admin</p>
                    </div>
                    <div class="col-sm-8">
                        <div class="pt-4">
                            <div class="row">
                                <div class="col-6">
                                    <a href="{{ route('users.unapproved') }}">
                                        <h5 class="font-size-15">{{ $unapprovedUsers }}</h5>
                                        <p class="text-muted mb-0">Unapproved Users</p>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="{{ route('users.index') }}">
                                        <h5 class="font-size-15">{{ $approvedUsers }}</h5>
                                        <p class="text-muted mb-0">Approved Users</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-8">
        <div class="row">
            <div class="col-md-4">
                <div class="card mini-stats-wid" style="background-color: rgba(0, 128, 255, 0.3);">
                    <a href="{{ route('users.index') }}">
                        <div class="card-body">
                            <div class="media">
                                <div class="media-body">
                                    <p class="font-weight-medium" style="color: #000000;">Total Users</p>
                                    <h4 class="mb-0">{{ $totalUsers }}</h4>
                                </div>
                                <div class="mini-stat-icon avatar-sm rounded-circle bg-primary align-self-center">
                                    <span class="avatar-title">
                                        <i class="bx bx-user font-size-24"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mini-stats-wid" style="background-color: rgba(100, 8, 009, 0.3);">
                    <a href="{{ route('users.index') }}">
                        <div class="card-body">
                            <div class="media">
                                <div class="media-body">
                                    <p class="font-weight-medium" style="color: #000000;">Today Users</p>
                                    <h4 class="mb-0">{{ $todayUsers }}</h4>
                                </div>
                                <div class="mini-stat-icon avatar-sm rounded-circle bg-primary align-self-center">
                                    <span class="avatar-title">
                                        <i class="bx bx-man font-size-24"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mini-stats-wid" style="background-color: rgba(900, 58, 889, 0.3);">
                    <div class="card-body">
                        <div class="media">
                            <div class="media-body">
                                <p class="font-weight-medium" style="color: #000000;">Users Played Today</p>
                                <h4 class="mb-0">{{ $usersPlayedToday }}</h4>
                            </div>
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-primary align-self-center">
                                <span class="avatar-title">
                                    <i class="bx bx-user-square font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mini-stats-wid" style="background-color: rgba(255, 0, 0, 0.3);">
                    <a href="{{ route('games.index') }}">
                        <div class="card-body">
                            <div class="media">
                                <div class="media-body">
                                    <p class="font-weight-medium" style="color: #000000;">Games</p>
                                    <h4 class="mb-0">{{ $totalGames }}</h4>
                                </div>
                                <div class="avatar-sm rounded-circle bg-primary align-self-center mini-stat-icon">
                                    <span class="avatar-title rounded-circle bg-primary">
                                        <i class="bx bx-archive-in font-size-24"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mini-stats-wid" style="background-color: rgba(255, 128, 0, 0.3);">
                    <div class="card-body">
                        <div class="media">
                            <div class="media-body">
                                <p class="font-weight-medium" style="color: #000000;">Bid Amount</p>
                                <h4 class="mb-0">{{ number_format($bidAmount) }}</h4>
                            </div>
                            <div class="avatar-sm rounded-circle bg-primary align-self-center mini-stat-icon">
                                <span class="avatar-title rounded-circle bg-primary">
                                    <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

