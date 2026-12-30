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
<div class="modal fade" id="userInvoice" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="modal-title">User Invoices</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <table id="userInvoiceTable" class="table table-bordered table-striped w-100">
          <thead>
            <tr>
              <th>TranID</th>
              <th>Username</th>
              <th>Service</th>
              <th>Date</th>
              <th>Price</th>
              <th>Commission</th>
              <th>Addons</th>
              <th>Total</th>
            </tr>
          </thead>
        </table>
      </div>

    </div>
  </div>
</div>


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
                        <h1 class="page-title fw-semibold fs-18 mb-0">RECHARGE REPORT MANAGERS WISE</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Recharge Report Manager WISE</li>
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
                                                <div class="col-sm-12 col-md-2 col-xl-2 mb-3 mb-3 d-flex">
                                                    <div><label class="form-control">Invoice</label></div>
                                                            <div  style="width:100%"><select id="type" class="form-select"><option value="1">Franchise Price</option><option value="2">Dealer Price</option><option value="3">Subdealer Price</option><option value="4">Invoice Price</option></select></div>
                                                </div>
                                                <div class="col-sm-12 col-md-2 col-xl-2 mb-3 mb-3 d-flex">
                                                    <div><label class="form-control">Manager</label></div>
                                                            <div  style="width:100%">
                                                                <select id="manager" class="form-select">
                                                                     <option value="{{$user_id}}">All</option>
                                                                @if(is_array($manager) && count($manager) > 0)
                                                                        @foreach($manager as $item)
                                                                            <option value="{{ $item['user_id'] }}">{{ $item['managername'] }} | {{ $item['actype'] }}</b></option>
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
                                                <th>Role</th>
                                                <th>Total Inv.</th>
                                                <th>Service Price</th>
                                                <th>Commission</th>
                                                <th>Addons</th>
                                                <th>Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                
                                                <th colspan="2" class="bg-primary text-white"><div style="text-align:center;">Total Recharge Info</div></th>
                                                <th id="f_invoices" class="bg-primary-transparent"></th>

                                                <th id="f_price" class="bg-primary-transparent"></th>
                                                <th id="f_comm" class="bg-primary-transparent"></th>
                                                <th id="f_addon" class="bg-primary-transparent"></th>
                                                <th id="f_owner" class="bg-primary-transparent"></th>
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
let hrmUserId = "{{ Session::get('login_type') === 'HRM' ? Session::get('hrm_user_id') : '' }}";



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
                                "url": baseUrl+"/report/rechargeinvoice", // Replace with your API URL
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
                                    if (hrmUserId) {
                                        xhr.setRequestHeader("X-HRM-USER-ID", hrmUserId);
                                    }
                                }
                            },
                            "columns": [
                                
                                { "data": "name" },
                                { "data": "role_name" },
                                 {
        "data": "total_invoices",
        "render": function (data, type, row) {
            
            console.log(data);
            return `
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span>${data}</span>
                    <button class="btn btn-sm btn-primary-light btn-icon userInvoice" data-id="${row.ownerId}" data-name="${row.name}">
                        <i class="ri-eye-line"></i>
                    </button>
                </div>
            `;
        }
    },
                                { "data": "price" },
                                { "data": "Commission" },
                                { "data": "addon_price" },
                                { "data": "total_owner_price" }
                            ],
                            "order": [[0, 'asc']],
                            
    /*** ⭐ FOOTER TOTALS ⭐ ***/
    footerCallback: function (row, data, start, end, display) {

        function sumCol(key) {
            return data.reduce((sum, row) =>
                sum + (parseFloat(row[key]) || 0), 0
            );
        }

        let invoices = sumCol("total_invoices");
        let price = sumCol("price");
        let commission = sumCol("Commission");
        let addon = sumCol("addon_price");
        let owner = sumCol("total_owner_price");

        $("#f_invoices").html(invoices);
        $("#f_price").html(price.toFixed(2));
        $("#f_comm").html(commission.toFixed(2));
        $("#f_addon").html(addon.toFixed(2));
        $("#f_owner").html(owner.toFixed(2));
    }
                });
              }

  $(document).on("click", ".userInvoice", function () {

            let userId = $(this).data('id'); 
            let name = $(this).data('name');
            name = name.charAt(0).toUpperCase() + name.slice(1);
            let sd = $("#sd").val();
            let ed = $("#ed").val();
     
 
     $("#modal-title").html("User Invoices <span class='text-primary-light fs-12'>"+sd+ " To " +ed+"<span>");
        
            $("#userInvoice").modal("show");
        
            loadUserInvoices(userId,sd,ed);
        });


    let userInvoiceTable;

function loadUserInvoices(userId,sd,ed) {

    let apiUrl = baseUrl+`/rechargeinvoice/${userId}/${sd}/${ed}`;

    // agar table pehle se bani hui hai to destroy karo
    if ($.fn.DataTable.isDataTable('#userInvoiceTable')) {
        userInvoiceTable.destroy();
    }

    userInvoiceTable = $('#userInvoiceTable').DataTable({
        processing: true,
        serverSide: false,
        
    dom: `
        <'d-flex justify-content-between align-items-center mb-2'
            <'d-flex align-items-center gap-2'lB>
            f
        >
        rt
        <'d-flex justify-content-between align-items-center mt-2'
            i
            p
        >
    `,

    buttons: [
        { extend: 'copy', className: 'btn btn-sm btn-light' },
        { extend: 'excel', className: 'btn btn-sm btn-light'  },
        { extend: 'print', className: 'btn btn-sm btn-light' }
    ],

    lengthMenu: [10, 25, 50, 100], // 👈 row limit options

        ajax: {
            url: apiUrl,
            type: "GET",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + encrypt);
                if (hrmUserId) {
                    xhr.setRequestHeader("X-HRM-USER-ID", hrmUserId);
                }
            },
            dataSrc: function (json) {
                return json.data ?? json;
            }
        },
        columns: [
            { data: 'tranID' },
              { 
                    data: 'username',
                    render: function(data, type, row) {
                        // Example: link opens modal or navigates to user profile
                        return `<a href="/subscriber_info/${row.username}" class="text-primary">${data}</a>`;
                    }
                },
            { data: 'srvname' },
            { data: 'renewDate' },
            { data: 'adminPrice' },
            { data: 'adminCommission' },
            { data: 'addons' },
            { 
        data: null, // null because we will calculate sum
        render: function(data, type, row) {
            let dealer = parseFloat(row.franchisePrice) || 0;
            let addons = parseFloat(row.addons) || 0;
            return (dealer + addons).toFixed(2); // 2 decimal places
        }
    }
        ]
    });
}
    
</script>
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
        
@endsection
