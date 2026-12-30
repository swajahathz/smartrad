
            <footer class="footer mt-auto py-3 bg-white">
                <div class="container d-flex"  style="justify-content:space-between;">
                    <div>
                        <span class="text-muted"> v1.3.1
                        </span>
                    </div>
                   @php
                        $host = request()->getHost();
                        $hideFooterBranding = in_array($host, [
                            'billing.glownet.net.pk',
                            'partner.falconbroadband.net.pk',
                            'billing.macnet.net.pk',
                            'billing.hyperstream.net.pk',
                            'billing.fiberish.net.pk',
                            'ebilling.hashtagbb.net',
                            'ebilling.translink.live', 
                            'billing.qrtel.pk',
                            'billing.abnetwork.pk',
                            'billing.aerovision.pk',
                            'partner.core.net.pk',
                            'bill.t3s.com.pk'
                        ]);
                    @endphp

                    @if (!$hideFooterBranding)
                        @if (in_array($host, ['cloudradius.alburakinternet.net.pk', 'partnerz.alburakinternet.net.pk']))
                        <div>
                            <span class="text-muted"> Copyright © <span id="year"></span>
                            <a href="https://sblinknetwork.com" target="_blank" class="text-dark fw-semibold">S.B Link</a>.
                        </div>
                        @elseif (in_array($host, ['partner.fiber-beam.net']))
                        <div>
                            <span class="text-muted"> Created By
                            <span class="text-dark fw-semibold">FiberBeam</span>.
                            </span>
                        </div>
                        @elseif (in_array($host, ['partner.qrtel.pk']))
                        <div>
                            <span class="text-muted"> Created By
                            <span class="text-dark fw-semibold">Qrtel</span>.
                            </span>
                        </div>
                        @elseif (in_array($host, ['billing.fastnet.com.pk']))
                        <div>
                            <span class="text-muted"> Created By
                            <span class="text-dark fw-semibold">Fastnet</span>.
                            </span>
                        </div>
                        @else
                        <div>
                            <span class="text-muted"> Created By
                            <a href="https://www.facebook.com/profile.php?id=61574720728847" target="_blank" class="text-dark fw-semibold">SmartRad</a>.
                            </span>
                        </div>
                        @endif
                    @endif
                    
                </div>
            </footer>
             <!-- JQUERY JS -->
        <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
               <script>
                                $(document).ajaxError(function(event, xhr) {
                                    if (xhr && xhr.status === 401) {
                                        window.location.href = "{{ url('logout') }}";
                                    }
                                });

                                $('.jump_back').on('click', function(){
                                    
                                    
                                   
                 
                                        
                                         
                                             $.ajax({
                                                    url: '/jump_back',
                                                    method: 'POST',
                                                    success: function(response) {
                                                        console.log(response);
                                                      if(response === "1"){
                                                           $(".loadingGif").show(); // Make sure this ID exists in your HTML
                                    
                                                                // Wait for 1 second, then redirect
                                                                setTimeout(function() {
                                                                    window.location.href = "/dashboard";
                                                                }, 1000);
                                                      }
                                                      else if(response === "2"){
                                                          alert("Incorrect Password");
                                                      }
                                                    },
                                                    error: function(xhr) {
                                                        console.error(xhr.responseText);
                                                    }
                                                });
                                     });
                                     
                                     
                                           var encrypts = 'Bearer ' + '{{$token}}';
        let baseUrls2 = "{{ config('app.api_base_url') }}";
        let ids = "{{ $user_id }}";
        let roles_ids = "{{ $roles_id }}";
        
        @if(session('login_type') !== 'HRM')

            $.ajax({
                    url: baseUrls2+'/dashboard/wallet/'+roles_ids,
                    method: 'GET',
                    headers: {
                        'Authorization': encrypts
                    },
                    beforeSend: function() {
                        
                        
                    },
                    success: function(response) {
                        
                        $(".balance_loading").hide();
                        $('#wallet_balance').show();

                        $('#wallet_balance').removeClass('shimmer').text(response.balance+" PKR");
                        $('#pending_commission').removeClass('shimmer').text("Commission "+response.commission);
                        

                       
                           
                        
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
                                }
                });
        @endif

        @if ((int) $roles_id === 1)
            $(document).on('click', '.superadmin-own-password', function (e) {
                e.preventDefault();
                if (typeof Swal === 'undefined') {
                    return;
                }
                Swal.fire({
                    title: 'Reset My Password',
                    input: 'text',
                    inputPlaceholder: 'Minimum 8 characters',
                    showCancelButton: true,
                    confirmButtonText: 'Save',
                    confirmButtonColor: '#3085d6',
                    inputValidator: function (value) {
                        if (!value || String(value).trim().length < 8) {
                            return 'Password must be at least 8 characters';
                        }
                    }
                }).then(function (result) {
                    if (!result.isConfirmed) {
                        return;
                    }
                    $.ajax({
                        url: baseUrls2 + '/managerpasswordupdate',
                        type: 'POST',
                        data: { password: result.value },
                        headers: {
                            'Authorization': encrypts,
                            'Accept': 'application/json'
                        },
                        success: function (response) {
                            if (response.status === 1) {
                                Swal.fire('Saved', response.message || 'Password updated.', 'success').then(function () {
                                    if (response.force_logout) {
                                        window.location.href = "{{ url('logout') }}";
                                    }
                                });
                            } else {
                                Swal.fire('Error', response.message || 'Could not update password.', 'error');
                            }
                        },
                        error: function (xhr) {
                            let msg = xhr.responseJSON && xhr.responseJSON.message
                                ? xhr.responseJSON.message
                                : 'Could not update password.';
                            if (xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.token) {
                                msg = xhr.responseJSON.errors.token[0];
                            }
                            Swal.fire('Error', msg, 'error');
                        }
                    });
                });
            });
        @endif
                
                            </script>