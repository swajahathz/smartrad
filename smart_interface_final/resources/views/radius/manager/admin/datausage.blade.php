@extends('layouts.master')

@section('styles')

  
          <!-- SWEETALERTS CSS -->
          <link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">


        <!-- DATA TABLES CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.0/css/buttons.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.0/css/buttons.dataTables.min.css"> <!-- important -->
        <link rel="stylesheet" href="https://cdn.datatables.net/select/1.7.0/css/select.dataTables.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/colreorder/1.7.0/css/colReorder.dataTables.min.css"/>
<style>
    .dt-button.dropdown-item.buttons-columnVisibility.active {
    background: var(--primary-color) !important;
}

div.dt-button-collection .dt-button:not(.dt-btn-split-drop) {
    min-width: auto !important;   /* ya unset bhi use kar sakte ho */
    width: auto !important;       /* taake apni content ke hisaab se chale */
}
</style>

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
                        <h1 class="page-title fw-semibold fs-18 mb-0">Data Usage</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Data usage</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                    <!-- Page Header Close -->
                   

                <!-- Start::row-1 -->
                <div class="row">
                    
                    <div class="col-xl-12">
                        <div class="card custom-card">
                   
                          
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Username</th>
                                                <th>Owner / Hierarchy</th>
                                                <th>Status</th>
                                                <th>Per Day Allow</th>
                                                <th>Today</th>
                                                <th>Yesterday</th>
                                                <th>This Weak</th>
                                                <th>This Month</th>
                                                <th>Last Month</th>
                                                <th>Last Update</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                   
                                        </tbody>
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
                <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.bootstrap5.min.js"></script>
                <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
                <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
                <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.colVis.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.6/pdfmake.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
                <script src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>
                <script type="text/javascript" src="https://cdn.datatables.net/colreorder/1.7.0/js/dataTables.colReorder.min.js"></script>
        

<script>
let encrypt = '{{ $token }}';
let baseUrl = "{{ config('app.api_base_url') }}";

function usageEscape(value) {
    return String(value == null ? '' : value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}


$('#datatable-basic').on('click', '.update', function() {
    $('#update_modal').modal('show');
    $('#updateloadingBtn').show();
    $('#updateBtn').hide();

    

    let id = $(this).data("id");

            $.ajax({
            url: '/update_nas_modal/'+id, // Your API endpoint
            method: 'GET', // Use GET since the route is defined with Route::get
        
            success: function(response) {
                $("#update_modal_body").html(response);
            },
            error: function() {
                Swal.fire("Error!", "An unexpected error occurred.", "error");
            },
            complete: function () {
                // Hide the Loading button and show the Submit button again

                // $('#nas_form input, #nas_form button').prop('disabled', false);
                $('#updateloadingBtn').hide();
                $('#updateBtn').show();
                 }
        });
});

// DELETE FUNCTION
$('#datatable-basic').on('click', '.alert-confirm', function() {
   
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then(e => {
            if (e.isConfirmed) {
                // Perform AJAX request here

                let id = $(this).data("id");
                $.ajax({
                    url: baseUrl+'/subscriberdelete/'+id, // replace with your API URL
                    method: 'POST',
                    data: {
                        // Add any necessary data here
                    },
                    contentType: 'application/json',
                    headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
                    success: function(response) {
                        if (response.status === 1) { // Check if status is 1
                            Swal.fire("Deleted!", "Your data has been deleted successfully.", "success");
                            load_datatable();
                        } else {
                            Swal.fire("Error!", "There was an issue deleting the data.", "error");
                        }
                    },
                    error: function() {
                        Swal.fire("Error!", "An unexpected error occurred.", "error");
                    }
                });
            }
        });
    
});

$("#searchBtn").on('click',function(){
    
    let manager = $("#manager").val();
    let status = $("#status").val();
    let subscriber = $("#subscriber").val();
    let service = $("#service").val();
    
    load_datatable(manager,status,subscriber,service);
    
});

    load_datatable();
              function load_datatable(){
// Destroy the existing DataTable instance (if exists)
                if ($.fn.dataTable.isDataTable('#datatable-basic')) {
                    $('#datatable-basic').DataTable().clear().destroy();
                }
                // basic datatable
                        $('#datatable-basic').DataTable({
    processing: true,
    serverSide: true,
    pageLength: 10,
     colReorder: true,
    "stateSave": true,
    stateSaveParams: function (settings, data) {
        data.columnVersion = 2;
    },
    stateLoadParams: function (settings, data) {
        if (data.columnVersion !== 2) {
            return false;
        }
    },
     dom: 'Bfrtip',  
    buttons: [   
        "copy", "excel",
        {
            extend: "colvis",
            className: "btn btn-primary"
        },
        {
            text: 'Page Length',
            className: "btn btn-primary",
            extend: 'collection',
            buttons: [
                {
                    text: '10 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(10).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                },
                {
                    text: '25 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(25).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                },
                {
                    text: '50 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(50).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                },
                {
                    text: '500 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(500).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                },
                {
                    text: '1000 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(1000).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                }
            ]
        }
    ],
    ajax: {
        url: baseUrl+"/datausageuserlist",
        type: "POST",
        beforeSend: function(xhr) {
            xhr.setRequestHeader("Authorization", "Bearer "+encrypt);
        }
    },
    columns: [
  
          { 
            data: null,
            orderable: false, // serial pe sorting nahi hogi
            render: function (data, type, row, meta) {
                // meta.row = current row index (0 se start hota hai)
                // meta.settings._iDisplayStart = current page ka start index
                return meta.row + 1 + meta.settings._iDisplayStart;
            }
        },
        { data: "username"},
        {
    data: "owner_name",
    orderable: false,
    className: "text-wrap",
    render: function (data, type, row) {
        const owner = row.owner_name || '-';
        const role = row.owner_role ? ' (' + row.owner_role + ')' : '';
        const franchise = row.franchise_name || '-';
        const dealer = row.dealer_name || '-';
        const subdealer = row.subdealer_name || '-';
        const junior = row.juniordealer_name || '-';

        if (type !== 'display') {
            return 'Owner: ' + owner + role
                + ' | Franchise: ' + franchise
                + ' | Dealer: ' + dealer
                + ' | Sub Dealer: ' + subdealer
                + ' | Junior: ' + junior;
        }

        const line = function (label, value) {
            return '<div class="text-muted" style="font-size:11px;line-height:1.35"><span class="fw-semibold">' + label + ':</span> ' + usageEscape(value) + '</div>';
        };

        return '<div style="min-width:210px;white-space:normal">'
            + '<div class="fw-semibold">' + usageEscape(owner)
            + (row.owner_role ? ' <span class="badge bg-primary-transparent">' + usageEscape(row.owner_role) + '</span>' : '')
            + '</div>'
            + line('Franchise', franchise)
            + line('Dealer', dealer)
            + line('Sub Dealer', subdealer)
            + line('Junior', junior)
            + '</div>';
    }
},
        {
    data: "status",
    render: function (data) {
        if (data == 0) return '<button class="btn btn-warning-light btn-sm">Limit Avaliable</button>';
        if (data == 1) return '<button class="btn btn-danger-light btn-sm">Limit Full</button>';

        
    }
},
{
    data: "allow",
    render: function (data) {
        if (!data) return '<button class="btn btn-warning-light btn-sm">No Limit</button>';

        let gb = data / 1024; // MB to GB
        return '<button class="btn btn-success-light btn-sm">'+gb.toFixed(2) + ' GB <span class="text-success"><i class="ti ti-trending-up me-1 align-middle d-inline-block"></i></span></button>';
    }
},
      {
    data: "today",
    render: function (data) {
        if (!data) return '0.00 GB';

        let gb = data / 1024; // MB to GB
        return '<button class="btn btn-success-light btn-sm">'+gb.toFixed(2) + ' GB <span class="text-success"><i class="ti ti-trending-up me-1 align-middle d-inline-block"></i></span></button>';
    }
},
      {
    data: "yesterday",
    render: function (data) {
        if (!data) return '0.00 GB';

        let gb = data / 1024; // MB to GB
        return '<button class="btn btn-success-light btn-sm">'+gb.toFixed(2) + ' GB <span class="text-success"><i class="ti ti-trending-up me-1 align-middle d-inline-block"></i></span></button>';
    }
},
       {
    data: "thisweak",
    render: function (data) {
        if (!data) return "0.00 GB";

        let gb = data / 1024; // MB to GB
        return gb.toFixed(2) + " GB";
    }
},
    {
    data: "thismonth",
    render: function (data) {
        if (!data) return "0.00 GB";

        let gb = data / 1024; // MB to GB
        return gb.toFixed(2) + " GB";
    }
},
          {
    data: "lastmonth",
    render: function (data) {
        if (!data) return "0.00 GB";

        let gb = data / 1024; // MB to GB
        return gb.toFixed(2) + " GB";
    }
},
        { 
    data: "updated_at",
    render: function (data) {
        if (!data) return '';

        let d = new Date(data);

        let day = String(d.getDate()).padStart(2, '0');
        let month = String(d.getMonth() + 1).padStart(2, '0');
        let year = d.getFullYear();

        let hours = d.getHours();
        let minutes = String(d.getMinutes()).padStart(2, '0');

        let ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12;

        return `${day}-${month}-${year} ${hours}:${minutes} ${ampm}`;
    }
}
    ]
});
              }
              
              
  
          
    
</script>
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
        
@endsection
