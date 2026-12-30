@extends('layouts.master')

@php($isUltraquick = request()->getHost() === 'partner.qrtel.pk')

@section('styles')
 
 <style>
     .shimmer {
  background: linear-gradient(
    to right,
    #f6f7f8 0%,
    #edeef1 20%,
    #f6f7f8 40%,
    #f6f7f8 100%
  );
  background-size: 800px 104px;
  position: relative;
  animation: shimmer 1.5s infinite linear;
  color: transparent;
  border-radius: 4px;
}

@keyframes shimmer {
  0% {
    background-position: -800px 0;
  }
  100% {
    background-position: 800px 0;
  }
}

.main-content{
    background-color: {{ $isUltraquick ? '#e8eef6' : '#E5F1FE' }};
}
@if($isUltraquick)
.uq-dash .custom-card {
    border: 1px solid rgba(1, 28, 59, 0.08);
    border-radius: 16px;
    background: #fff;
}
.uq-dash .uq-stat {
    position: relative;
    overflow: hidden;
    border: 0;
    box-shadow: 0 16px 28px -20px rgba(1, 28, 59, 0.7) !important;
}
.uq-dash .uq-stat::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 5px;
    background: linear-gradient(180deg, #021035, #011C3B);
}
.uq-dash .uq-stat .card-body {
    padding: 14px 16px 12px 18px !important;
}
.uq-dash .uq-stat .card-body > .d-flex > .flex-fill > .d-flex:first-of-type {
    align-items: center;
    justify-content: flex-start !important;
    gap: 14px;
}
.uq-dash .uq-stat .card-body > .d-flex > .flex-fill > .d-flex:first-of-type > i.side-menu__icon {
    width: 52px;
    height: 52px;
    margin: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    background: #f3f6fb;
    font-size: 26px !important;
    flex: 0 0 52px;
}
.uq-dash .uq-stat h4 {
    float: none !important;
    margin: 2px 0 0 !important;
    font-size: 28px !important;
    line-height: 1;
    color: #011C3B;
}
.uq-dash .uq-stat .text-muted {
    text-transform: uppercase;
    letter-spacing: .06em;
    font-size: 11px;
    font-weight: 600;
}
.uq-dash .uq-stat hr {
    margin: 12px 0 8px;
    border: 0;
    height: 1px;
    background: #e6ebf3;
    opacity: 1;
}
.uq-dash .uq-stat a.fs-11 {
    display: inline-flex;
    align-items: center;
    background: #f3f6fb;
    color: #011C3B !important;
    border-radius: 999px;
    padding: 3px 10px;
}
@endif

 </style>
      
@endsection

@section('content')

                <div class="container-fluid {{ $isUltraquick ? 'uq-dash' : '' }}" style="background-color:{{ $isUltraquick ? '#e8eef6' : '#E5F1FE' }};">

                    <!-- Start::page-header -->

                    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                        <!--<div>-->
                        <!--    <p class="fw-semibold fs-18 mb-0">Welcome back, {{ $firstname.' '.$lastname }} !</p>-->
                        <!--    <span class="fs-semibold text-muted">Track your subscriber activity here.</span>-->
                        <!--</div>-->
                        <!--<div class="btn-list mt-md-0 mt-2">-->
                            <!--<button type="button"  class="btn btn-primary btn-wave">-->
                            <!--    <div id="wallet_balance" style="display:none;margin:0;"></div><span class="spinner-border spinner-border-sm align-middle balance_loading" role="status" aria-hidden="true"></span>-->
                            <!--</button>-->
                        <!--    <button type="button" class="btn btn-outline-secondary btn-wave" id="pending_commission" onclick="window.location.href='commission'">-->
                        <!--        <span class="spinner-border spinner-border-sm align-middle balance_loading" role="status" aria-hidden="true"></span>-->
                        <!--    </button>-->
                        <!--</div>-->
                    </div>

                    <!-- End::page-header -->

                    <!-- Start::row-1 -->
                    <div class="row">
                        <div class="col-xxl-12 col-xl-12">
                            <div class="row">
                             
                                <div class="col-xl-12">
                                    <div class="row">
                                  
                                        
                                        <div class="col-xxl-3 col-lg-3 col-md-3">
                                            <div class="card custom-card overflow-hidden {{ $isUltraquick ? 'uq-stat' : '' }}" style="box-shadow: 0 6px 10px -4px rgb(106 106 106 / 35%);">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                            <div class="d-flex" style="justify-content: space-between;">
                                                                 <i class="bx bx-universal-access side-menu__icon" style="font-size: 40px;
    color: {{ $isUltraquick ? '#011C3B' : '#126ccb' }};"></i>
                                                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                    <div>
                                                                        <p class="text-muted mb-0">Total Users</p>
                                                                        <h4 id="totalValue" class="fw-semibold mt-1 fs-20" style="float: right;">0</h4>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
                                                            <hr>
                                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                                <div>
                                                                    <a class="text-primary fs-11" href="subscriber">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>
                                                                </div>
                                                                <div class="text-end">
                                                                    <p  id="percentageValue" class="mb-0 text-primary fw-semibold">100%</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="col-xxl-2 col-lg-2 col-md-2">
                                            <div class="card custom-card overflow-hidden {{ $isUltraquick ? 'uq-stat' : '' }}" style="box-shadow: 0 6px 10px -4px rgb(106 106 106 / 35%);">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                            <div class="d-flex" style="justify-content: space-between;">
                                                                 <i class="bx bx-plus side-menu__icon" style="font-size: 40px;
    color: {{ $isUltraquick ? '#011C3B' : '#126ccb' }};"></i>
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                <div>
                                                                    <p class="text-muted mb-0">New</p>
                                                                    <h4 id="newValue" class="fw-semibold mt-1 fs-20 shimmer">0</h4>
                                                                </div>
                                                            </div>
                                                            </div>
                                                            <hr>
                                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                                <div>
                                                                    <a class="text-primary fs-11" href="subscriber/new/list">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>
                                                                </div>
                                                                <div class="text-end">
                                                                    <p class="mb-0 text-success fw-semibold fs-11">30 Days</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="col-xxl-2 col-lg-2 col-md-2">
                                            <div class="card custom-card overflow-hidden {{ $isUltraquick ? 'uq-stat' : '' }}" style="box-shadow: 0 6px 10px -4px rgb(106 106 106 / 35%);">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                            <div class="d-flex" style="justify-content: space-between;">
                                                                 <i class="bx bx-universal-access side-menu__icon" style="font-size: 40px;
    color: #ff7171;"></i>
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                <div>
                                                                    <p class="text-muted mb-0">Expire</p>
                                                                    <h4 id="expireValue" class="fw-semibold mt-1 fs-20 shimmer">0</h4>
                                                                </div>
                                                            </div>
                                                            </div>
                                                            <hr>
                                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                                <div>
                                                                    <a class="text-primary fs-11" href="/subscriber/expire/list">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>
                                                                </div>
                                                                <div class="text-end">
                                                                    <p class="mb-0 text-success fw-semibold expire_percnet">0%</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="col-xxl-2 col-lg-2 col-md-2">
                                            <div class="card custom-card overflow-hidden {{ $isUltraquick ? 'uq-stat' : '' }}" style="box-shadow: 0 6px 10px -4px rgb(106 106 106 / 35%);">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                            <div class="d-flex" style="justify-content: space-between;">
                                                                 <i class="bx bx-universal-access side-menu__icon" style="font-size: 40px;
    color: rgba(var(--primary-rgb), 0.37);"></i>
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                <div>
                                                                    <p class="text-muted mb-0">Active</p>
                                                                    <h4 id="activeValue" class="fw-semibold mt-1 fs-20 shimmer">0</h4>
                                                                </div>
                                                            </div>
                                                            </div>
                                                            <hr>
                                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                                <div>
                                                                    <a class="text-primary fs-11" href="/subscriber/active/list">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>
                                                                </div>
                                                                <div class="text-end">
                                                                    <p class="mb-0 text-success fw-semibold active_percnet">0%</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       
                                        
                                         <div class="col-xxl-3 col-lg-3 col-md-3">
                                            <div class="card custom-card overflow-hidden {{ $isUltraquick ? 'uq-stat' : '' }}" style="box-shadow: 0 6px 10px -4px rgb(106 106 106 / 35%);">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                
                                                            <div class="d-flex" style="justify-content: space-between;">
                                                                 <i class="bx bx-world bx-flashing side-menu__icon" style="font-size: 40px;
    color: #84ffde;"></i>
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                <div>
                                                                    <p class="text-muted mb-0">Online Users</p>
                                                                    <h4 class="fw-semibold mt-1 fs-20 totalOnline" style="float:right;">0</h4>
                                                                </div>
                                                            </div>
                                                            </div>
                                                            <hr>
                                                            
                                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                                <div>
                                                                    <a class="text-primary fs-11" href="subscriber/online">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>
                                                                </div>
                                                                <div class="text-end d-flex">
                                                                    <p class="mb-0 text-danger fw-semibold" style="margin-right:5px;">Offline </p><p class="mb-0 text-danger fw-semibold totalOffline">0</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        
                                        
                                        <div class="col-xxl-12 col-lg-12 col-md-12">
                                            <div class="row">
                                            <div class="col-xxl-5 col-lg-5 col-md-5">
                                                1
                                            </div>
                                            <div class="col-xxl-7 col-lg-7 col-md-7">
                                                 <div class="card custom-card overflow-hidden {{ $isUltraquick ? 'uq-stat' : '' }}" style="box-shadow: 0 6px 10px -4px rgb(106 106 106 / 35%);">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                          
                                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                                <div>
                                                                    <a class="text-primary fs-11" href="subscriber">Total Users</a>
                                                                    
                                                                </div>
                                                                <div class="text-end">
                                                                    <p  id="percentageValue" class="mb-0 text-primary fw-semibold">100%</p>
                                                                </div>
                                                            </div>
                                                            <div class="progress mb-2" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"> <div class="progress-bar progress-bar-striped bg-info" style="width: 100%"> </div> </div>
                                                        </div>
                                                        
                                                    </div>
                                                    
                                                   
                                                    
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                          
                                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                                <div>
                                                                    <a class="text-primary fs-11" href="/subscriber/active/list">Active Users</a>
                                                                    
                                                                </div>
                                                                <div class="text-end">
                                                                    <p  id="percentageValue" class="mb-0 text-primary fw-semibold active_percnet"></p>
                                                                </div>
                                                            </div>
                                                            <div class="progress mb-2" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"> <div class="progress-bar progress-bar-striped" style="width: 75%; background-color: rgba(var(--primary-rgb), 0.37);"> </div> </div>
                                                        </div>
                                                        
                                                    </div>
                                                    
                                                     <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                          
                                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                                <div>
                                                                    <a class="text-primary fs-11" href="/subscriber/expire/list">Expire Users</a>
                                                                    
                                                                </div>
                                                                <div class="text-end">
                                                                    <p  id="percentageValue" class="mb-0 text-primary fw-semibold expire_percnet"></p>
                                                                </div>
                                                            </div>
                                                            <div class="progress mb-2" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"> <div class="progress-bar progress-bar-striped" style="width: 33%; background-color:#ffc8bf;"> </div> </div>
                                                        </div>
                                                        
                                                    </div>
                                                    
                                                     <div class="d-flex align-items-top">
                                                        
                                                        <div class="flex-fill">
                                                          
                                                            <div class="d-flex align-items-center mt-1">
                                                                <div style="height: 44px;
                                                                            width: 44px;
                                                                            background: {{ $isUltraquick ? 'linear-gradient(182deg, #021035 0%, #011C3B 100%)' : '#4ea0f7' }};
                                                                            border-radius: 5px;
                                                                            display: flex;
                                                                            justify-content: center;
                                                                            align-items: center;
                                                                            box-shadow: 1px 2px #888888b3;
                                                                            float: left;">
                                                                        
                                                                                          <span style="color: white;
                                                                            font-weight: 600;"><i class="bx bx-world bx-flashing side-menu__icon" style="font-size: 20px;"></i></span>
                                                                        
                                                                                    </div>
                                                                <div style="padding-right: 5px;padding-left: 5px;">
                                                                    <p class="totalOnline mb-0"></p>
                                                                    <a class="text-primary fs-13" href="/subscriber/online">Online</a>
                                                                    
                                                                </div>
                                                                <div style="    border-left: 1px solid #8080804d;padding-left: 5px;padding-right: 5px;">
                                                                    <p class="totalActive mb-0"></p>
                                                                    <a class="text-primary fs-13" href="/subscriber/active/list">Active</a>
                                                                </div>
                                                                <div style="    border-left: 1px solid #8080804d;padding-left: 5px;padding-right: 5px;">
                                                                   <p class="totalExpire mb-0"></p>
                                                                    <a class="text-primary fs-13" href="/subscriber/expire/list">Expire</a>
                                                                </div>
                                                                <div style="    border-left: 1px solid #8080804d;padding-left: 5px;padding-right: 5px;">
                                                                   <p class="totalDisable mb-0"></p>
                                                                    <a class="text-primary fs-13" href="/subscriber/disable/list">Disable</a>
                                                                </div>
                                                                <div style="    border-left: 1px solid #8080804d;padding-left: 5px;padding-right: 5px;">
                                                                   <p class="totalOffline mb-0"></p>
                                                                    <a class="text-primary fs-13" href="/subscriber/online?status=offline">Offline</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                                
                                            </div>
                                            
                                            
                                            </div>
                                            </div>
                                        </div>
                                        
                                         <div class="col-xxl-6 col-lg-6 col-md-6">
                                            <div class="card custom-card overflow-hidden">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                <div>
                                                                    <p class="text-muted mb-0">Expire in 3 Days</p>
                                                                    <h4 id="expire3Value" class="fw-semibold mt-1 fs-20">0</h4>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                                <div>
                                                                    <a class="text-primary fs-11" href="/subscriber/upcomingexpire/list?type=1">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>
                                                                </div>
                                                                <div class="text-end">
                                                                    <p  id="3daysamount" class="mb-0 text-primary fw-semibold">0</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="col-xxl-6 col-lg-6 col-md-6">
                                            <div class="card custom-card overflow-hidden">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                <div>
                                                                    <p class="text-muted mb-0">Expire in 5 Days</p>
                                                                    <h4 id="expire5Value" class="fw-semibold mt-1 fs-20">0</h4>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                                <div>
                                                                    <a class="text-primary fs-11" href="/subscriber/upcomingexpire/list?type=2">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>
                                                                </div>
                                                                <div class="text-end">
                                                                    <p id="5daysamount" class="mb-0 text-primary fw-semibold">0</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                          <div class="col-xxl-6 col-lg-6 col-md-6">
                                            <div class="card custom-card overflow-hidden">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        <div>
                                                            <span class="avatar avatar-md avatar-rounded bg-success">
                                                                <i class="ti ti-wallet fs-16"></i>
                                                            </span>
                                                        </div>
                                                        <div class="flex-fill ms-3">
                                                            <div class="d-flex  justify-content-between flex-wrap">
                                                                <div>
                                                                    <p class="text-muted mb-0">This Month</p>
                                                                    <h4 id="thismonthtopuprec" class="fw-semibold mt-1 fs-20">0</h4>
                                                                  
                                                                    <p class="text-muted mb-0 fs-10">Last Month</p>
                                                                    <h4 id="lastmonthtopuprec" class="fw-semibold mt-1 fs-12">0</h4>
                                                                    
                                                                   
                                                                </div>
                                                                <div>
                                                                    <div><p class="badge rounded-pill bg-success mb-0 fs-12">Topup Recevied</p></div>
                                                                    <a class="text-success fs-11" href="/topup/invoices" style="    float: right;
    margin-top: 5px;">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-lg-6 col-md-6">
                                            <div class="card custom-card overflow-hidden">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        <div>
                                                            <span class="avatar avatar-md avatar-rounded bg-danger">
                                                                <i class="ti ti-wallet fs-16"></i>
                                                            </span>
                                                        </div>
                                                        <div class="flex-fill ms-3">
                                                            <div class="d-flex justify-content-between flex-wrap">
                                                                <div>
                                                                    <p class="text-muted mb-0">This Month</p>
                                                                    <h4 id="thismonthtopup" class="fw-semibold mt-1 fs-20">0</h4>
                                                                    <p class="text-muted mb-0 fs-10">Last Month</p>
                                                                    <h4 id="lastmonthtopup" class="fw-semibold mt-1 fs-12">0</h4>
                                                                </div>
                                                                <div>
                                                                    <div><p class="badge rounded-pill bg-danger mb-0 fs-12">Topup Send</p></div>
                                                                    <a class="text-danger fs-11" href="/topup/invoices" style="    float: right;
    margin-top: 5px;">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <!--</div>-->
                                        <!--<div class="col-xxl-6 col-lg-6 col-md-6">-->
                                        <!--    <div class="card custom-card overflow-hidden">-->
                                        <!--        <div class="card-body">-->
                                        <!--            <div class="d-flex align-items-top justify-content-between">-->
                                        <!--                <div>-->
                                        <!--                    <span class="avatar avatar-md avatar-rounded bg-primary">-->
                                        <!--                        <i class="ti ti-wallet fs-16"></i>-->
                                        <!--                    </span>-->
                                        <!--                </div>-->
                                        <!--                <div class="flex-fill ms-3">-->
                                        <!--                    <div class="d-flex align-items-center justify-content-between flex-wrap">-->
                                        <!--                        <div>-->
                                        <!--                            <p class="text-muted mb-0">Topup Send</p>-->
                                        <!--                            <h4 id="thismonthtopup" class="fw-semibold mt-1 fs-16">0</h4>-->
                                        <!--                        </div>-->
                                        <!--                        <div>-->
                                        <!--                            <a class="text-primary fs-11" href="/topup/invoices">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>-->
                                        <!--                        </div>-->
                                        <!--                    </div>-->
                                        <!--                </div>-->
                                        <!--            </div>-->
                                        <!--        </div>-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                        <!--<div class="col-xxl-6 col-lg-6 col-md-6">-->
                                        <!--    <div class="card custom-card overflow-hidden">-->
                                        <!--        <div class="card-body">-->
                                        <!--            <div class="d-flex align-items-top justify-content-between">-->
                                        <!--                <div>-->
                                        <!--                    <span class="avatar avatar-md avatar-rounded bg-secondary">-->
                                        <!--                        <i class="ti ti-wallet fs-16"></i>-->
                                        <!--                    </span>-->
                                        <!--                </div>-->
                                        <!--                <div class="flex-fill ms-3">-->
                                        <!--                    <div class="d-flex align-items-center justify-content-between flex-wrap">-->
                                        <!--                        <div>-->
                                        <!--                            <p class="text-muted mb-0">Last Month</p>-->
                                        <!--                            <h4 id="lastmonthtopup" class="fw-semibold mt-1 fs-16">0</h4>-->
                                        <!--                        </div>-->
                                        <!--                        <div>-->
                                        <!--                            <a class="text-primary fs-11" href="/topup/invoices">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>-->
                                        <!--                        </div>-->
                                        <!--                    </div>-->
                                        <!--                </div>-->
                                        <!--            </div>-->
                                        <!--        </div>-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                        <!--<div class="col-xl-12">-->
                                        <!--    <div class="card custom-card">-->
                                        <!--        <div class="card-header justify-content-between">-->
                                        <!--            <div class="card-title">-->
                                        <!--                Revenue Analytics-->
                                        <!--            </div>-->
                                                    <!--<div class="dropdown">-->
                                                    <!--    <a href="javascript:void(0);" class="p-2 fs-12 text-muted" data-bs-toggle="dropdown"-->
                                                    <!--        aria-expanded="false">-->
                                                    <!--        View All<i class="ri-arrow-down-s-line align-middle ms-1 d-inline-block"></i>-->
                                                    <!--    </a>-->
                                                    <!--    <ul class="dropdown-menu" role="menu">-->
                                                    <!--        <li><a class="dropdown-item" href="javascript:void(0);">Today</a></li>-->
                                                    <!--        <li><a class="dropdown-item" href="javascript:void(0);">This Week</a></li>-->
                                                    <!--        <li><a class="dropdown-item" href="javascript:void(0);">Last Week</a></li>-->
                                                    <!--    </ul>-->
                                                    <!--</div>-->
                                        <!--        </div>-->
                                        <!--        <div class="card-body">-->
                                        <!--            <div class="content-wrapper">-->
                                        <!--                <div id="crm-revenue-analytics"></div>-->
                                        <!--            </div>-->
                                        <!--        </div>-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--<div class="col-xxl-3 col-xl-3">-->
                        <!--    <div class="row">-->
                        <!--        <div class="col-xxl-12 col-xl-12">-->
                        <!--            <div class="row">-->
                                        
                        <!--                    <div class="col-xl-12 col-xl-6">-->
                        <!--                        <div class="card custom-card">-->
                        <!--                            <div class="card-header justify-content-between">-->
                        <!--                                <div class="card-title">-->
                        <!--                                    Online Subscribers-->
                        <!--                                </div>-->
                        <!--                                <div class="dropdown">-->
                        <!--                                    <a aria-label="anchor" href="javascript:void(0);" class="btn btn-icon btn-sm btn-light refresh">-->
                        <!--                                        <i class="bx bx-refresh fs-15"></i>-->
                        <!--                                    </a>-->
                                                            <!--<ul class="dropdown-menu">-->
                                                            <!--    <li><a class="dropdown-item" href="javascript:void(0);">Week</a></li>-->
                                                            <!--    <li><a class="dropdown-item" href="javascript:void(0);">Month</a></li>-->
                                                            <!--    <li><a class="dropdown-item" href="javascript:void(0);">Year</a></li>-->
                                                            <!--</ul>-->
                        <!--                                </div>-->
                        <!--                            </div>-->
                        <!--                            <div class="card-body p-0 overflow-hidden">-->
                        <!--                                <div class="leads-source-chart d-flex align-items-center justify-content-center">-->
                        <!--                                    <canvas id="leads-source2" class="chartjs-chart w-100 p-4"></canvas>-->
                        <!--                                    <div class="lead-source-value">-->
                        <!--                                        <span class="spinner-border spinner-border-md align-middle spinner1" role="status" aria-hidden="true"></span>-->
                        <!--                                        <div class="online_area1" style="display:none;">-->
                        <!--                                        <span class="d-block fs-14">Total</span>-->
                        <!--                                        <span id="totalOnline" class="d-block fs-25 fw-bold">0</span>-->
                        <!--                                        </div>-->
                        <!--                                    </div>-->
                        <!--                                </div>-->
                        <!--                                <a href="/subscriber/online">-->
                        <!--                                    <div class="row row-cols-12 border-top border-block-start-dashed">-->
                        <!--                                    <div class="col p-0">-->
                        <!--                                        <div class="ps-4 py-3 pe-3 text-center border-end border-inline-end-dashed">-->
                        <!--                                            <span class="text-muted fs-11 mb-1 crm-lead-legend mobile d-inline-block">Active-->
                        <!--                                            </span>-->
                        <!--                                            <span class="spinner-border spinner-border-sm align-middle spinner" role="status" aria-hidden="true"></span>-->
                        <!--                                            <div class="online_area" style="display:none;"><span  id="totalActive" class="fs-14 fw-semibold">1,624</span>-->
                        <!--                                            </div>-->
                        <!--                                        </div>-->
                        <!--                                    </div>-->
                        <!--                                    <div class="col p-0">-->
                        <!--                                        <div class="p-3 text-center border-end border-inline-end-dashed">-->
                        <!--                                            <span class="text-muted fs-11 mb-1 crm-lead-legend desktop d-inline-block">Expire-->
                        <!--                                            </span>-->
                        <!--                                            <span class="spinner-border spinner-border-sm align-middle spinner" role="status" aria-hidden="true"></span>-->
                        <!--                                            <div class="online_area" style="display:none;"><span  id="totalExpire" class="fs-14 fw-semibold">1,267</span></div>-->
                        <!--                                        </div>-->
                        <!--                                    </div>-->
                        <!--                                    <div class="col p-0">-->
                        <!--                                        <div class="p-3 text-center border-end border-inline-end-dashed">-->
                        <!--                                            <span class="text-muted fs-11 mb-1 crm-lead-legend laptop d-inline-block">Disable-->
                        <!--                                            </span>-->
                        <!--                                            <span class="spinner-border spinner-border-sm align-middle spinner" role="status" aria-hidden="true"></span>-->
                        <!--                                            <div class="online_area" style="display:none;"><span  id="totalDisable" class="fs-14 fw-semibold">1,153</span>-->
                        <!--                                            </div>-->
                        <!--                                        </div>-->
                        <!--                                    </div>-->
                        <!--                                    <div class="col p-0">-->
                        <!--                                        <div class="p-3 text-center">-->
                        <!--                                            <span class="text-muted fs-11 mb-1 crm-lead-legend tablet d-inline-block">Offline-->
                        <!--                                            </span>-->
                        <!--                                            <span class="spinner-border spinner-border-sm align-middle spinner" role="status" aria-hidden="true"></span>-->
                        <!--                                            <div class="online_area" style="display:none;"><span  id="totalOffline" class="fs-14 fw-semibold">679</span></div>-->
                        <!--                                        </div>-->
                        <!--                                    </div>-->
                        <!--                                </div>-->
                        <!--                                </a>-->
                        <!--                            </div>-->
                        <!--                        </div>-->
                        <!--                    </div>-->
                                        
                        <!--                <div class="col-xxl-12 col-xl-6">-->
                        <!--                    <div class="card custom-card">-->
                        <!--                        <div class="card-header justify-content-between">-->
                        <!--                            <div class="card-title">-->
                        <!--                                Service Wise Subscriber-->
                        <!--                            </div>-->
                                                    <!--<div class="dropdown">-->
                                                        <!--<a href="javascript:void(0);" class="p-2 fs-12 text-muted" data-bs-toggle="dropdown" aria-expanded="false">-->
                                                        <!--    View All<i class="ri-arrow-down-s-line align-middle ms-1 d-inline-block"></i>-->
                                                        <!--</a>-->
                                                        <!--<ul class="dropdown-menu" role="menu">-->
                                                        <!--    <li><a class="dropdown-item" href="javascript:void(0);">Today</a></li>-->
                                                        <!--    <li><a class="dropdown-item" href="javascript:void(0);">This Week</a></li>-->
                                                        <!--    <li><a class="dropdown-item" href="javascript:void(0);">Last Week</a></li>-->
                                                        <!--</ul>-->
                                                    <!--</div>-->
                        <!--                        </div>-->
                                                <!--<div class="card-body">-->
                                                <!--    <div class="d-flex align-items-center mb-3">-->
                                                <!--        <h4 class="fw-bold mb-0">4,289</h4>-->
                                                <!--        <div class="ms-2">-->
                                                <!--            <span class="text-muted ms-1">Total Active subscriber</span>-->
                                                <!--        </div>-->
                                                <!--    </div>-->
                                                <!--    <div class="progress-stacked progress-animate progress-xs mb-4">-->
                                                <!--        <div class="progress-bar" role="progressbar" style="width: 21%" aria-valuenow="21" aria-valuemin="0" aria-valuemax="100"></div>-->
                                                <!--        <div class="progress-bar bg-info" role="progressbar" style="width: 26%" aria-valuenow="26" aria-valuemin="0" aria-valuemax="100"></div>-->
                                                <!--        <div class="progress-bar bg-warning" role="progressbar" style="width: 35%" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>-->
                                                <!--        <div class="progress-bar bg-success" role="progressbar" style="width: 18%" aria-valuenow="18" aria-valuemin="0" aria-valuemax="100"></div>-->
                                                <!--    </div>-->
                                                <!--    <ul class="list-unstyled mb-0 pt-2 crm-deals-status">-->
                                                <!--        <li class="primary">-->
                                                <!--            <div class="d-flex align-items-center justify-content-between">-->
                                                <!--                <div>10 Mbps</div>-->
                                                <!--                <div class="fs-12 text-muted">987 active</div>-->
                                                <!--            </div>-->
                                                <!--        </li>-->
                                                <!--    </ul>-->
                                                <!--</div>-->
                        <!--                    </div>-->
                        <!--                </div>-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->
                    </div>
                    <!-- End::row-1 -->

                </div>

@endsection

@section('scripts')
            <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
            
              <!-- APEX CHARTS JS -->
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

        <!-- CHARTJS CHART JS -->
        <script src="{{asset('build/assets/libs/chart.js/chart.min.js')}}"></script>

        <script>
        // let encrypt = "";
        var encrypt = 'Bearer ' + '{{$token}}';
        let baseUrl = "{{ config('app.api_base_url') }}";
        let id = "{{ $user_id }}";
        let roles_id = "{{ $roles_id }}";
        
       

         $.ajax({
                    url: baseUrl+'/dashboardinfo/'+roles_id,
                    method: 'GET',
                    headers: {
                        'Authorization': encrypt
                    },
                    beforeSend: function() {
                        // Show shimmer
                        $('#totalValue').addClass('shimmer').text('Loading...');
                        $('#activeValue').addClass('shimmer').text('Loading...');
                        $('#expireValue').addClass('shimmer').text('Loading...');
                        $('#disableValue').addClass('shimmer').text('Loading...');
                        $('#thismonthtopup').addClass('shimmer').text('Loading...');
                        $('#lastmonthtopup').addClass('shimmer').text('Loading...');
                         $('#thismonthtopuprec').addClass('shimmer').text('Loading...');
                        $('#lastmonthtopuprec').addClass('shimmer').text('Loading...');
                        $('#expire3Value').addClass('shimmer').text('Loading...');
                        $('#expire5Value').addClass('shimmer').text('Loading...');
                        
                        
                    },
                    success: function(response) {
                        
                        $(".balance_loading").hide();
                        $('#wallet_balance').show();
                        // Remove shimmer and update values
                        $('#totalValue').removeClass('shimmer').text(response.total_users);      // e.g. "1,02,890"
                        $('#activeValue').removeClass('shimmer').text(response.active_users);
                        $('#expireValue').removeClass('shimmer').text(response.expired_users);
                        $('#disableValue').removeClass('shimmer').text(response.disabled_users);
                         $('#newValue').removeClass('shimmer').text(response.new_users);
                         $('#thismonthtopup')
    .removeClass('shimmer')
    .text(Number(response.thismonthtopup).toLocaleString('en-US', { minimumFractionDigits: 2 })+" PKR");

$('#lastmonthtopup')
    .removeClass('shimmer')
    .text(Number(response.lastmonthtopup).toLocaleString('en-US', { minimumFractionDigits: 2 })+" PKR"); 
    
    $('#thismonthtopuprec')
    .removeClass('shimmer')
    .text(Number(response.thismonthtopuprec).toLocaleString('en-US', { minimumFractionDigits: 2 })+" PKR");

$('#lastmonthtopuprec')
    .removeClass('shimmer')
    .text(Number(response.lastmonthtopuprec).toLocaleString('en-US', { minimumFractionDigits: 2 })+" PKR");
                        $('#wallet_balance').removeClass('shimmer').text("Wallet "+response.balance);
                        $('#pending_commission').removeClass('shimmer').text("Commission "+response.commission);
                        $('#expire3Value').removeClass('shimmer').text(response.upcomingexpire3days);
                        $('#expire5Value').removeClass('shimmer').text(response.upcomingexpire5days);
                        $('#3daysamount').removeClass('shimmer').text(response.upcomingExpire3Days_amount);
                        $('#5daysamount').removeClass('shimmer').text(response.upcomingExpire5Days_amount);
                        
                    },
                    error: function(xhr, status, error) {
                                    console.error('AJAX Error:', {
                                        status: status,
                                        error: error,
                                        responseText: xhr.responseText
                                    });
                                
                                    // You can also show it on screen or log it for debugging
                                    $('#totalValue').removeClass('shimmer').text('Error: ' + error);
                                    $('#activeValue').removeClass('shimmer').text('');
                                    $('#expireValue').removeClass('shimmer').text('');
                                    $('#disableValue').removeClass('shimmer').text('');
                                    $('#thismonthtopup').removeClass('shimmer').text('');
                                    $('#lastmonthtopup').removeClass('shimmer').text('');
                                    $('#thismonthtopuprec').removeClass('shimmer').text('');
                                    $('#lastmonthtopuprec').removeClass('shimmer').text('');
                                }
                });
                
                
                
                
                
                function animateCount(el, start, end, duration) {
                        let range = end - start;
                        let current = start;
                        let increment = range / (duration / 20); // change every 20ms
                        let timer = setInterval(function () {
                            current += increment;
                            if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
                                current = end;
                                clearInterval(timer);
                            }
                            el.textContent = Math.floor(current);
                        }, 20);
                    }
                    
              
                
                

                function updateValueViaAjax() {
                    
                      let currentValue = 0; // initial value shown
                    
                            $.ajax({
                            url: baseUrl+'/subscriber_online_count_main_total/'+id+'/'+roles_id,
                            method: 'GET',
                            headers: {
                                'Authorization': encrypt
                            },
                            beforeSend: function() {
                                $('.spinner').show();
                                $('.online_area').hide();
                                
                                $('.spinner1').show();
                                $('.online_area1').hide();
                                // Show shimmer
                                // $('#totalValue').addClass('shimmer').text('Loading...');
                            },
                            success: function(response) {
                                // Remove shimmer and update values
                                $('.spinner').hide();
                                $('.online_area').show();
                                $('.spinner1').hide();
                                $('.online_area1').show();
                                document.querySelectorAll('.totalOnline').forEach(el => {
                                                animateCount(
                                                    el,
                                                    currentValue,
                                                    response.total_online.total_online,
                                                    1000
                                                );
                                            });
                                animateCount(document.querySelector('.totalActive'), currentValue, response.total_online.active_users, 1000);
                                animateCount(document.querySelector('.totalExpire'), currentValue, response.total_online.expire_users, 1000);
                                animateCount(document.querySelector('.totalDisable'), currentValue, response.total_online.disabled_users, 1000);
                                document.querySelectorAll('.totalOffline').forEach(el => {
    animateCount(
        el,
        currentValue,
        response.total_online.offline_users,
        1000
    );
});
                                
                                
                                 var total = response.total_online.active_users;
                                 var offline = response.total_online.offline_users;
                                 var expire = response.total_online.expire_users;
                                 var disable = response.total_online.disabled_users;
                        
                        
                                 graph(total,expire,disable,offline);
                            },
                            error: function() {
                                $('.online_area').text('Error');
                                 $('.online_area1').text('Error');
                            }
                        });
                }
                
               
                
                updateValueViaAjax();
                
                
                 
                
        
                
                
                $(".refresh").on('click',function(){
                    updateValueViaAjax();
                });
                
                
                
                $.ajax({
                    url: baseUrl+'/manager/last5invoice/'+id,
                    method: 'POST',
                    headers: {
                        'Authorization': encrypt // Replace `encrypt` with your actual token variable
                    },
                    beforeSend: function() {
                        $('#recent-topups-list').html('<li>Loading...</li>');
                    },
                    success: function(response) {
                        
                        let html = '';
                        response.forEach(function(item) {
                            
                           let amount =  Number(item.amount).toLocaleString('en-US', { minimumFractionDigits: 2 });
                            html += `
                                <li>
                                    <div class="d-flex align-items-top" style="justify-content: space-between;">
                                        
                                        <div class="d-flex">
                                            <div class="me-2">
                                                <span class="avatar avatar-sm fw-semibold">
                                                  
                                                    <img style="height:auto;" src="/build/assets/images/${item.payment_type == 'JazzCash' 
                ? 'jazzcash' 
                : item.payment_type == '1Bill' 
                    ? '1bill' 
                    : 'cash'}.png">
                                                </span>
                                            </div>
                                            <div>
                                                <p class="fw-semibold mb-0">${item.recevierName}</p>
                                                <span class="text-muted fs-12">Remarks: ${item.remarks}</span><br>
                                                <span class="text-muted fs-10">${item.datetime}</span>
                                            </div>
                                            
                                        </div>
                                        <div>
                                        <div class="fw-semibold fs-15">${amount}</div>
                                        <div><span class="text-muted fs-10  text-${item.Invtype == 'Topup' ? 'success' : 'danger'}" style="float: right;">${item.Invtype}</span></div>
                                        </div>
                                    </div>
                                        
                                   
                                </li>
                            `;
                        });
                        $('#recent-topups-list').html(html);
                    },
                    error: function(xhr) {
                        $('#recent-topups-list').html('<li>Error loading data.</li>');
                    }
                });
                
                
                function graph(total,active,expire,disable){
                    
                     var ctx = document.getElementById('leads-source2');
      
      
                              var primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--primary-color').trim();
                
                                var myChart = new Chart(ctx, {
                                    type: 'doughnut', // ya bar, line
                                    data: {
                                        datasets: [{
                                            data: [total, active, expire, disable],
                                            backgroundColor: [primaryColor, "#23B7E5", "#FFB11F", "#00CE94"]
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        cutout: '90%'
                                    }
                });
                    
                }
                
                
     
                

        </script>

      

      


       

    
@endsection