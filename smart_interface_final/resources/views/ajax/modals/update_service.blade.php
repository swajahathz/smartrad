@php
    $isPunjabTax = str_contains((string) config('app.api_base_url'), 'smartradapi.alburakinternet.net.pk');
    $srbTaxLabel = $isPunjabTax ? 'Punjab Tax' : 'Srb. Tax';
    $srbPctLabel = $isPunjabTax ? 'Punjab %' : 'Srb %';
@endphp
<div class="modal-body">
                                            <div class="alert-container"></div>
                                                <form id="service_form">
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Service Name</label>
                                                        <input type="text" id="update_srvname" class="form-control form-control-sm" value="{{ $srvname }}" placeholder="Type Service Name" required>
                                                        <input type="hidden" id="token" value="{{ $token }}"/>
                                                        <input type="hidden" id="update_id" value="{{ $srvid }}"/>
                                                    </div>
                                                    
                                                  

                                                    <div class="mb-3">
                                                        <label for="recipient-name"
                                                            class="col-form-label">IP POOL</label>
                                                            <select class="form-select" data-trigger name="update_ippool" id="update_ippool">
                                                                <option value="{{ $pool_id }}">{{ $pool_name }}</option>
                                                                 @if(is_array($pool) && count($pool) > 0)
                                                                            @foreach($pool as $item)
                                                                                <option value="{{ $item['pool_id'] }}">{{ $item['name'] }}</option>
                                                                            @endforeach
                                                                        @else
                                                                            <p>No pools available.</p>
                                                                        @endif
                                                            </select>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label for="recipient-name"
                                                            class="col-form-label">POLICY</label>
                                                            <select class="form-select" data-trigger name="update_policy" id="update_policy">
                                                                <option value="{{ $policy_id }}">{{ $policy_name }}</option>
                                                                @if(is_array($policy) && count($policy) > 0)
                                                                            @foreach($policy as $item)
                                                                                <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                                                                                
                                                                                
                                                                            @endforeach
                                                                        @else
                                                                            <option value="0">No Policy</option>
                                                                        @endif
                                                                        <option value="0">No Policy</option>
                                                            </select>
                                                    </div>

                                            

                                                    <div class="input-group mb-3">
                                                            <button type="button" class="btn btn-success">Download Speed</button>
                                                            <button type="button"
                                                                class="btn btn-success dropdown-toggle dropdown-toggle-split"
                                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                                <span class="visually-hidden">Toggle Dropdown</span>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                            @for ($value = 1; $value <= 100; $value += ($value < 10 ? 9 : 10))
                                                                <li class="dropdown-item" style="cursor:pointer;" data-speed="{{ $value }}" onclick="downspeed()">{{ $value }} MB</li>
                                                                <hr class="dropdown-divider">
                                                            @endfor

                                                            </ul>
                                                            <input type="number" name="update_downspeed" id="update_downspeed"  value="{{ $downrate }}" class="form-control downspeed" placeholder="Type custom speed in KB"
                                                                aria-label="Text input with segmented dropdown button" required>
                                                        </div>
                                                        
                                                      
                                                    

                                                    <div class="input-group mb-3">
                                                        <button type="button" class="btn btn-danger">Upload Speed</button>
                                                        <button type="button"
                                                            class="btn btn-danger dropdown-toggle dropdown-toggle-split"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                            <span class="visually-hidden">Toggle Dropdown</span>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                        @for ($value = 1; $value <= 100; $value += ($value < 10 ? 9 : 10))
                                                        <li class="dropdown-item" style="cursor:pointer;" data-speed="{{ $value }}" onclick="upspeed()">{{ $value }} MB</li>
                                                            <hr class="dropdown-divider">
                                                        @endfor

                                                        </ul>
                                                        <input type="number" name="update_upspeed" id="update_upspeed" value="{{ $uprate }}" class="form-control upspeed" placeholder="Type custom speed in KB"
                                                            aria-label="Text input with segmented dropdown button" required>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="mb-3 col-8">
                                                            <label for="recipient-name"
                                                                class="col-form-label">Package Type</label>
                                                                <select class="form-select" data-trigger name="update_recharge_type" id="update_recharge_type">
                                                                            <option value="{{ $recharge_type }}" selected>
    @if ($recharge_type == 0)
        Add Month (Fix Price)
    @elseif ($recharge_type == 1)
        Add Days (Fix Price)
    @elseif ($recharge_type == 2)
        Add Month (Per Day Price)
    @elseif ($recharge_type == 4)
          Billing Cycle (Fix Date) 
    @endif
</option>

                                                                                    <option value="0">Add Month (Fix Price)</option>
                                                                            <option value="1">Add Days (Fix Price)</option>
                                                                            <option value="2">Add Month (Per Day Price)</option>
                                                                            <option value="4">Billing Cycle (Fix Date)</option>
                                                                </select>
                                                        </div>
                                                        <div class="mb-2  col-4">
                                                        <label for="recipient-name"
                                                            class="col-form-label billing_qty" id="">    @if ($recharge_type == 0)
        Qty
    @elseif ($recharge_type == 1)
       Qty
    @elseif ($recharge_type == 2)
        Qty
    @elseif ($recharge_type == 4)
        Date (1 to 28)
    @endif</label>
                                                        <input type="number" name="update_qty" id="update_qty" class="form-control form-control" value="{{ $qty }}">
                                                       
                                                    </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="col-form-label">Expire time (24h)</label><br>
                                                        <input type="radio" name="update_exp_time_enable" value="1"
                                                            @if(($exp_time_enable ?? 1) == 1) checked @endif
                                                        /> Enable
                                                        <input type="radio" name="update_exp_time_enable" value="0"
                                                            @if(($exp_time_enable ?? 1) == 0) checked @endif
                                                        /> Disable
                                                    </div>
                                                    <div class="mb-3" id="update_exp_time_wrap">
                                                        <label for="update_exp_time" class="col-form-label">Time</label>
                                                        <input type="time" step="60" name="exp_time" id="update_exp_time"
                                                            class="form-control form-control-sm" value="{{ $exp_time }}">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="update_exp_expire_action" class="col-form-label">On Expire</label>
                                                        <select class="form-select form-control-sm" name="update_exp_expire_action" id="update_exp_expire_action">
                                                            <option value="disconnect" {{ empty($exp_pool_id) ? 'selected' : '' }}>Disconnect</option>
                                                            <option value="expire_pool" {{ !empty($exp_pool_id) ? 'selected' : '' }}>Expire Pool</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3" id="update_exp_pool_wrap" style="{{ !empty($exp_pool_id) ? '' : 'display:none;' }}">
                                                        <label for="update_exp_pool_id" class="col-form-label">Expire IP Pool</label>
                                                        <select class="form-select form-control-sm" name="update_exp_pool_id" id="update_exp_pool_id">
                                                            <option value="">Select IP POOL</option>
                                                            @if(is_array($pool) && count($pool) > 0)
                                                                @foreach($pool as $item)
                                                                    <option value="{{ $item['pool_id'] }}" {{ (string)($exp_pool_id ?? '') === (string)$item['pool_id'] ? 'selected' : '' }}>{{ $item['name'] }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                    
                                                   
                                                                                        
                                                       <div class="row g-2 mb-2">
                                                    <div class="col-12">
                                                        <label for="update_price" class="col-form-label">Price</label>
                                                        <input type="number" step="0.01" min="0" name="update_price" id="update_price" class="form-control form-control-sm" placeholder="Service Price" value="{{ $basePrice }}">
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="update_srb_pct" class="col-form-label">{{ $srbPctLabel }}</label>
                                                        <div class="input-group input-group-sm">
                                                            <input type="number" step="0.01" min="0" id="update_srb_pct" class="form-control form-control-sm" placeholder="%" value="0.00" autocomplete="off">
                                                            <span class="input-group-text">%</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="update_srb" class="col-form-label">{{ $srbTaxLabel }}</label>
                                                        <input type="number" step="0.01" min="0" name="update_srb" id="update_srb" class="form-control form-control-sm" placeholder="Tax amount." value="{{ $srbTax }}">
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="update_adv_pct" class="col-form-label">Adv %</label>
                                                        <div class="input-group input-group-sm">
                                                            <input type="number" step="0.01" min="0" id="update_adv_pct" class="form-control form-control-sm" placeholder="%" value="0.00" autocomplete="off">
                                                            <span class="input-group-text">%</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="update_adv" class="col-form-label">Adv. Tax</label>
                                                        <input type="number" step="0.01" min="0" name="update_adv" id="update_adv" class="form-control form-control-sm" placeholder="Tax amount." value="{{ $advTax }}">
                                                    </div>
                                                    </div>
                                                    
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Description</label>
                                                        <input type="text" name="desc" id="update_desc"  value="{{ $descr }}" class="form-control form-control-sm" placeholder="Type Description" required>
                                                    </div>
                                                    
                                                    
                                                      <div style="background-color:#f3f3f3; padding:5px;">
                                                        
                                                    
                                                    
                                                            <div class="mb-2">
                                                                <label for="recipient-name"
                                                                    class="col-form-label">Qouta Policy</label><br>
                                                                <input type="radio" name="qouta_enable" value="1"
                                                                        @if($qouta_enable == 1)
                                                                            checked
                                                                        @endif
                                                                    /> Enable
                                                                    
                                                                    <input type="radio" name="qouta_enable" value="0"
                                                                        @if($qouta_enable == 0)
                                                                            checked
                                                                        @endif
                                                                    /> Disable
                                                                
                                                               
                                                            </div>
                                                            <div class="d-flex" style="justify-content: space-between;">
                                                              
                                                                
                                                                 <div class="mb-2">
                                                                    <label for="recipient-name"
                                                                        class="col-form-label">Limit in GB</label>
                                                                            <input type="number" name="qouta_limit" id="update_qouta_limit" class="form-control form-control-sm" placeholder="Type limit in GB" value="{{ floor($qouta_limit / 1024) }}">
                                                                   
                                                                 </div>
                                                    
                                                                 <div class="mb-2">
                                                                    <label for="recipient-name"
                                                                        class="col-form-label">Action</label>
                                                                    <select class="form-select form-control-sm" id="update_quota_type">
                                                                        <option value="{{ $quota_type }}">{{ $quota_type == 1 ? 'Disconnect' : ($quota_type == 2 ? 'Change Policy' : 'Other') }}
</option>
                                                                        <option value="1">Disconnect</option>
                                                                        <option value="2">Change Policy</option>
                                                                    </select>
                                                                   
                                                                </div>
                                                                 <div class="mb-2">
                                                                    <label for="recipient-name"
                                                                        class="col-form-label">Policy</label>
                                                                    <select class="form-select" data-trigger name="update_quota_policy" id="update_quota_policy">
                                                                <option value="{{ $quota_policy }}">{{ $quota_policy_name }}</option>
                                                                @if(is_array($policy) && count($policy) > 0)
                                                                            @foreach($policy as $item)
                                                                                <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                                                                                
                                                                                
                                                                            @endforeach
                                                                        @else
                                                                            <option value="0">No Policy</option>
                                                                        @endif
                                                                        <option value="0">No Policy</option>
                                                            </select>
                                                                   
                                                                </div>
                                                            </div>
                                                            
                                                            <!--<div class="mb-2">-->
                                                            <!--    <label for="recipient-name"-->
                                                            <!--        class="col-form-label">Limit</label>-->
                                                            <!--    <input type="number" name="update_srb" id="update_qouta_limit" class="form-control form-control-sm" placeholder="Type limit in MB" value="{{ $srbTax }}">-->
                                                               
                                                            <!--</div>-->
                                                                                        
                                                    </div>
                                                    
                                                    <div style="background-color:#f3f3f3; padding:5px;">
                                                        
                                                    <div class="mb-2">
                                                                <label for="recipient-name"
                                                                    class="col-form-label">Qouta Policy Perday</label> ( Value 0 = Unlimited )
                                                                
                                                                
                                                               
                                                            </div>
                                                   
                                                            <div class="d-flex" style="justify-content: left;">
                                                              
                                                                
                                                                 <div class="mb-2">
                                                                    <label for="recipient-name"
                                                                        class="col-form-label">Limit in GB</label>
                                                                            <input type="number" name="qouta_limit_perday" id="update_qouta_limit_perday" class="form-control form-control-sm" placeholder="Type limit in GB" value="{{ floor($qouta_limit_perday / 1024) }}">
                                                                   
                                                                 </div>
                                                                 <div class="mb-2">
                                                                    <label for="recipient-name"
                                                                        class="col-form-label">Policy</label>
                                                                    <select class="form-select" data-trigger name="update_qouta_perday_policy" id="update_qouta_perday_policy">
                                                                <option value="{{ $qouta_perday_policy }}">{{ $qouta_perday_policy_name }}</option>
                                                                @if(is_array($policy) && count($policy) > 0)
                                                                            @foreach($policy as $item)
                                                                                <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                                                                                
                                                                                
                                                                            @endforeach
                                                                        @else
                                                                            <option value="0">No Policy</option>
                                                                        @endif
                                                                        <option value="0">No Policy</option>
                                                            </select>
                                                                   
                                                                </div>
                                                            </div>
                                                            
                                                            <!--<div class="mb-2">-->
                                                            <!--    <label for="recipient-name"-->
                                                            <!--        class="col-form-label">Limit</label>-->
                                                            <!--    <input type="number" name="update_srb" id="update_qouta_limit" class="form-control form-control-sm" placeholder="Type limit in MB" value="{{ $srbTax }}">-->
                                                               
                                                            <!--</div>-->
                                                                                        
                                                    </div>
                                            </div>