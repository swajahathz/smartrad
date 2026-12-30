@extends('layouts.master')

@section('styles')

  
          <!-- SWEETALERTS CSS -->
          <link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">


        <!-- DATA TABLES CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css">

@endsection

@section('content')
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="dangerToast" class="toast colored-toast bg-danger-transparent" role="alert" aria-live="assertive" aria-atomic="true">
        <div id="backToast" class="toast-header bg-danger text-white">
           <strong class="me-auto header">Ynex</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            Your toast message here.
        </div>
    </div>
</div>

                <div class="container-fluid">

                    <!-- Page Header -->
                    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                        <h1 class="page-title fw-semibold fs-18 mb-0">TOPUP REPORT BY MANAGERS</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Topup Report By Manager</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                    <!-- Page Header Close -->
                   

                <!-- Start::row-1 -->
                <div class="row">
                    
                    @php
                        use Carbon\Carbon;
                    
                        $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
                        $endDate = Carbon::now()->format('Y-m-d');
                    @endphp
                    
                    <div class="col-xl-12">
                        <div class="card custom-card">
                            <div class="card-header">
                                <div class="card-titles" style="width: 100%;">
                                    <div class="row">
                                               <div class="col-sm-12 col-md-3 col-xl-3 mb-3 d-flex" style="">
                                                   <div><label class="form-control">Start</label></div>
                                                    <div style="width:100%"><input type="date" id="sd" class="form-control" value="{{ $startDate }}" /></div>
                                                </div>
                                                <div class="col-sm-12 col-md-3 col-xl-3 mb-3 mb-3 d-flex">
                                                        <div><label class="form-control">End</label></div>
                                                             <div  style="width:100%"><input type="date" id="ed" value="{{ $endDate }}" class="form-control"/></div>
                                                </div>
                                                
                                               <div class="col-sm-12 col-md-4 col-xl-4 mb-3 d-flex">
                                                   <div><label class="form-control">Send From</label></div>
                                                    <div  style="margin-right:1rem;">
                                                        <select id="manager" class="form-control">
                                                           <option value="{{$user_id}}">Admin</option>
                                                            @if(is_array($manager) && count($manager) > 0)
                                                                    @foreach($manager as $item)
                                                                        <option value="{{ $item['user_id'] }}">{{ $item['managername'] }}</b></option>
                                                                    @endforeach
                                                                @else
                                                                    <p>No Manager available.</p>
                                                                @endif
                                                                 
                                                        </select>
                                                    </div>
                                                </div>
                                              
                                                <div class="col-sm-12 col-md-2 col-xl-2 mb-3 mb-3">
                                                    <div><button id="searchBtn" class="btn btn-md btn-primary w-100">Search</button></div>
                                                    <div>
                                        
                                                     </div>
                                                </div>
                                    </div>
                                    
                                
                                </div>
                          
                                
                                
                            </div>
                            <div class="card-body" id="report_table" style="display:none;">
                                <div class="table-responsive">
                                    <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                        <thead>
                                            <tr>
                                                
                                                <th>Managername</th>
                                                <th>City</th>
                                                <th>Send</th>
                                                <th>Refund</th>
                                                <th>Total Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th></th>
                                                <th class="bg-primary text-white"><div style="text-align:center;">Total</div></th>
                                                <th id="f_send" class="bg-primary-transparent"></th>
                                                <th id="f_refund" class="bg-primary-transparent"></th>
                                                <th id="f_total" class="bg-primary-transparent"></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End::row-1 -->


                </div>

@endsection

@section('scripts')

        <!-- JQUERY JS -->
        <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>

       
        <!-- SWEETALERTS JS -->
        <script src="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>
        <!-- @vite('resources/assets/js/sweet-alerts.js') -->

           <!-- DATATABLES CDN JS -->
           <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.6/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        

<script>
let encrypt = "{{$token}}";
let baseUrl = "{{ config('app.api_base_url') }}";
let id = "{{ $user_id }}";



$("#searchBtn").on('click',function(){
    
    let sd = $("#sd").val();
    let ed = $("#ed").val();
    let type = $("#type").val();
    let manager = $("#manager").val();
    
    $("#report_table").show();
    
    load_datatable(sd,ed,type,manager);
});


    
    
    
    
              function load_datatable(sd,ed,type,manager){
                  
                  
    // Destroy the existing DataTable instance (if exists)
                if ($.fn.dataTable.isDataTable('#datatable-basic')) {
                    $('#datatable-basic').DataTable().clear().destroy();
                }
                // basic datatable
              $('#datatable-basic').DataTable({
                                                     dom: `
                                <'d-flex justify-content-between align-items-center mb-3'
                                    <'d-flex align-items-center gap-2'lB>
                                    f
                                >
                                rt
                                <'d-flex justify-content-between align-items-center mt-2'
                                    i
                                    p
                                >
                            `, // 'l' is for entries (length menu)
                              buttons: [
        { extend: 'copy', footer: true },
        { extend: 'csv', footer: true },
        { extend: 'excel', footer: true },
        { extend: 'pdf', footer: true },
        { extend: 'print', footer: true },
        'colvis'
    ],
                                                        language: {
                                                            searchPlaceholder: 'Search...',
                                                            sSearch: '',
                                                        },
                            lengthMenu: [[100, 250, 500, 1000], [100, 250, 500, 1000]],
                            pageLength: 100, // optional: sets default to 100 rows
                            "ajax": {
                                "url": baseUrl+"/report/topupmanagerwise", // Replace with your API URL
                                "type": "POST",
                                "data": {
                                        renewDate_start: sd,       // start date
                                        renewDate_end: ed,       // end date
                                        type: type,
                                        managerid: manager
                                    },
                                "dataSrc": function(json) {
        console.log("API Response:", json);     // full response
        console.log("Table Data:", json.data);  // sirf data array
        return json.data; // DataTable ko data return karega
    },
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                }
                            },
                            "columns": [
                                
                                { "data": "name" },
                                { "data": "city_name" },
                                { "data": "sent" },
                                { "data": "refund" },
                                { "data": "balance" }
                            ],
                            "order": [[0, 'asc']],
                            
    /*** ⭐ FOOTER TOTALS ⭐ ***/
    footerCallback: function (row, data, start, end, display) {

        function sumCol(key) {
            return data.reduce((sum, row) =>
                sum + (parseFloat(row[key]) || 0), 0
            );
        }

        let send = sumCol("sent");
        let refund = sumCol("refund");
        let balance = sumCol("balance");

        $("#f_send").html(send);
        $("#f_refund").html(refund.toFixed(2));
        $("#f_total").html(balance.toFixed(2));
    }
                });
              }


    
</script>
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
        
@endsection
