<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-theme-mode="light" data-header-styles="light" data-menu-styles="dark" data-toggled="close">

    <head>

        <!-- META DATA -->
		<meta charset="UTF-8">
        <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=no'>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
       <meta name="description" content="{{ $domainSettings['description'] }}">


<meta name="author" content="SmartISPsolutions Team">
<meta name="keywords" content="radius billing system, ISP billing software, smartISPsolutions, free radius manager, internet billing system, PPPoE billing, broadband billing software, ISP management system, bandwidth manager, freeradius laravel, mikrotik billing, ISP automation, radius server GUI, smart isp, hotspot billing system, internet plan management">

        
        <!-- TITLE -->
		<title>{{ $domainSettings['title'] }}</title>

        <!-- FAVICON -->
        <link rel="icon" href="{{ $domainSettings['fav'] }}" type="image/png">

        <!-- BOOTSTRAP CSS -->
	    <link  id="style" href="{{asset('build/assets/libs/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">

        <!-- ICONS CSS -->
        <link href="{{asset('build/assets/icon-fonts/icons.css')}}" rel="stylesheet">
        
        <!-- APP SCSS -->
        @vite(['resources/sass/app.scss'])


        @include('layouts.components.styles')

        <!-- MAIN JS -->
        <script src="{{asset('build/assets/main.js')}}"></script>

        @yield('styles')
        
     

	</head>

	<body>

<div class="card custom-card" id="invoice_area" style="width:70%;margin:auto;">
    
                                <div class="card-header d-md-flex d-block">
                                    
                                    @php
                                        $apiUrll = config('app.api_base_url');
                                        $mynetPrintDealerIds = [142, 143];
                                        $showMynetPrintDetails = $apiUrll !== 'https://mynetapi.smartispsolutions.net/api'
                                            || in_array((int) ($subscriber_info[0]['dealerId'] ?? 0), $mynetPrintDealerIds, true)
                                            || in_array((int) ($subscriber_info[0]['owner_id'] ?? 0), $mynetPrintDealerIds, true);
                                    @endphp
                                    
                                    @if ($showMynetPrintDetails)
                                            {!! $domainSettings['logo'] !!}
                                    @endif
                                </div>
                                <div class="card-body">
                                    <div class="row gy-3">
                                        <div class="col-xl-12">
                                            <div class="row">
                                                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                                   
                                                    <p class="text-muted mb-2">
                                                        Billing From :
                                                    </p>
                                                    @php
                                                        $companyName = trim(($billing_from['firstname'] ?? '') . ' ' . ($billing_from['lastname'] ?? ''));
                                                        if ($companyName === '') {
                                                            $companyName = $admin_info['com_name'] ?? '';
                                                        }
                                                        $companyAddress = $billing_from['address'] ?? ($admin_info['com_address'] ?? '');
                                                        $companyNtn = $billing_from['cnic'] ?? '';
                                                    @endphp
                                                     @if ($showMynetPrintDetails)
                                                      <p class="fw-bold mb-1">
                                                        {{ $companyName }}
                                                        </p>
                                                        <p class="mb-1 text-muted">
                                                            {{ $companyAddress }}
                                                        </p>
                                                        @if(!empty($companyNtn))
                                                        <p class="mb-1 text-muted">
                                                            NTN : {{ $companyNtn }}
                                                        </p>
                                                        @endif
                                                    @endif
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 ms-auto mt-sm-0 mt-3">
                                                    
                                                    <p class="text-muted mb-2">
                                                        Billing To : 
                                                    </p>
                                                    <p class="fw-bold mb-1">
                                                       {{$subscriber_info[0]['firstname']}} {{$subscriber_info[0]['lastname']}} ({{$invoice_info['username']}})
                                                    </p>
                                                    <p class="mb-1">
                                                       {{$subscriber_info[0]['address']}}
                                                    </p>
                                                    @if(!empty($subscriber_info[0]['cnic']))
                                                    <p class="mb-1">
                                                       CNIC : {{$subscriber_info[0]['cnic']}}
                                                    </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <p class="fw-semibold text-muted mb-1">Invoice ID :</p>
                                            <p class="fs-15 mb-1">#{{ $tranId }}</p>
                                        </div>
                                        <div class="col-3">
                                            <p class="fw-semibold text-muted mb-1">Renew DateTime :</p>
                                            <p class="fs-15 mb-1">{{$invoice_info['renewDate']}}</p>
                                        </div>
                                        <div class="col-3">
                                            <p class="fw-semibold text-muted mb-1">New Expiration :</p>
                                            <p class="fs-15 mb-1">{{$invoice_info['newExpirationDate']}}</p>
                                        </div>
                                        <div class="col-3">
                                            <p class="fw-semibold text-muted mb-1">Amount :</p>
                                            <p class="fs-16 mb-1 fw-semibold">{{$invoice_info['ownerPrice']}}</p>
                                        </div>
                                        <div class="col-xl-12">
                                            <div class="table-responsive">
                                                <table class="table nowrap text-nowrap border mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th>DESCRIPTION</th>
                                                            <th>NEXT EXPIRATION</th>
                                                            <th class="text-center">MONTH</th>
                                                            <th class="text-end">PRICE</th>
                                                            <th class="text-end">TOTAL</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($invoice_ledger_info as $item)
                                                        
                                                        <tr>
                                                            <td>
                                                                <div class="fw-semibold">
                                                                                    {{ Str::replaceFirst('Create Invoice | ', '', $item['particular']) }}

                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="text-muted">
                                                                        {{ \Carbon\Carbon::parse($invoice_info['newExpirationDate'])->format('d M Y') }}
                                                                    </div>
                                                            </td>
                                                            <td class="product-quantity-container text-center">
                                                               1
                                                            </td>
                                                            <td class="text-end">
                                                                 {{ number_format((float)$item['credit'], 2) }}
                                                            </td>
                                                            <td class="text-end">
                                                                {{ number_format((float)$item['credit'], 2) }}
                                                            </td>
                                                        </tr>
                                                         @endforeach
                                                        @php
                                                            $invoiceValue = (float)($invoice_info['basePrice'] ?? 0);
                                                            $srbTax = (float)($invoice_info['srbTax'] ?? 0);
                                                            $advTax = (float)($invoice_info['advTax'] ?? 0);
                                                            $hasTax = $srbTax > 0 || $advTax > 0;
                                                            $subtotalWithSrb = $invoiceValue + $srbTax;
                                                            $totalAmount = $hasTax
                                                                ? ($subtotalWithSrb + $advTax)
                                                                : (float)($invoice_info['ownerPrice'] ?? $invoiceValue);
                                                            $srbPct = $invoiceValue > 0 ? round(($srbTax / $invoiceValue) * 100, 2) : 0;
                                                            $advPct = $subtotalWithSrb > 0 ? round(($advTax / $subtotalWithSrb) * 100, 2) : 0;
                                                            $srbTaxLabel = str_contains((string) config('app.api_base_url'), 'smartradapi.alburakinternet.net.pk')
                                                                ? 'Punjab Tax'
                                                                : 'Srb. Tax';
                                                        @endphp
                                                        @if($hasTax)
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0 pt-3">Invoice Value:</td>
                                                            <td colspan="2" class="text-end border-0 pt-3">{{ number_format($invoiceValue, 2) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0">{{ $srbTaxLabel }} ({{ $srbPct }}% of Invoice Value):</td>
                                                            <td colspan="2" class="text-end border-0">{{ number_format($srbTax, 2) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0">Subtotal (Invoice Value + {{ $srbTaxLabel }}):</td>
                                                            <td colspan="2" class="text-end border-0">{{ number_format($subtotalWithSrb, 2) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0">Adv. Tax (15.00% of Invoice Value + {{ $srbTaxLabel }}):</td>
                                                            <td colspan="2" class="text-end border-0">{{ number_format($advTax, 2) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0 fw-bold" style="border-top: 1px dashed #000 !important;">TOTAL AMOUNT (PKR)</td>
                                                            <td colspan="2" class="text-end border-0 fw-bold" style="border-top: 1px dashed #000 !important;">{{ number_format($totalAmount, 2) }}</td>
                                                        </tr>
                                                        @elseif((int) ($invoice_info['print_tax_included'] ?? 0) === 1 && empty($invoice_info['custom_tax']))
                                                        @php
                                                            // Total is tax inclusive: take 1% of the total, then SRB = 1% x 14.18956, Adv = 1% x 13.04348.
                                                            $onePct = $totalAmount / 100;
                                                            $inclSrbTax = round($onePct * 14.18956, 2);
                                                            $inclAdvTax = round($onePct * 13.04348, 2);
                                                            $inclNetValue = round($totalAmount - $inclSrbTax - $inclAdvTax, 2);
                                                        @endphp
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0 pt-3">Invoice Value (Excl. Tax):</td>
                                                            <td colspan="2" class="text-end border-0 pt-3">{{ number_format($inclNetValue, 2) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0">{{ $srbTaxLabel }} (19.5%):</td>
                                                            <td colspan="2" class="text-end border-0">{{ number_format($inclSrbTax, 2) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0">Adv. Tax (15%):</td>
                                                            <td colspan="2" class="text-end border-0">{{ number_format($inclAdvTax, 2) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0 fw-bold" style="border-top: 1px dashed #000 !important;">TOTAL AMOUNT (Tax Included)</td>
                                                            <td colspan="2" class="text-end border-0 fw-bold text-success" style="border-top: 1px dashed #000 !important;">{{ number_format($totalAmount, 2) }}</td>
                                                        </tr>
                                                        @else
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0 fw-bold pt-3">Total :</td>
                                                            <td colspan="2" class="text-end border-0 fw-bold pt-3 text-success">{{ number_format($totalAmount, 2) }}</td>
                                                        </tr>
                                                        @endif
                                                        @php
                                                            $customTax = $invoice_info['custom_tax'] ?? null;
                                                        @endphp
                                                        @if(is_array($customTax))
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0 pt-3">Service value excluding taxes:</td>
                                                            <td colspan="2" class="text-end border-0 pt-3">{{ number_format((float) ($customTax['service_value'] ?? 0), 2) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0">PRA 19.5%:</td>
                                                            <td colspan="2" class="text-end border-0">{{ number_format((float) ($customTax['pra_tax'] ?? 0), 2) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0">FBR 15% on PRA-inclusive subtotal:</td>
                                                            <td colspan="2" class="text-end border-0">{{ number_format((float) ($customTax['fbr_tax'] ?? 0), 2) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-end border-0 fw-bold" style="border-top: 1px dashed #000 !important;">Customer Invoice (PKR)</td>
                                                            <td colspan="2" class="text-end border-0 fw-bold" style="border-top: 1px dashed #000 !important;">{{ number_format((float) ($customTax['total'] ?? 0), 2) }}</td>
                                                        </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-xl-12">
                                            <div>
                                                <textarea class="form-control form-control-light" id="invoice-note" rows="3">Note: This is a system generated invoice and does not require any signatures.
</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn btn-sm btn-secondary me-1" onclick="printDiv('invoice_area')">Print<i class="ri-printer-line ms-1 align-middle d-inline-block"></i></button>
                                </div>
                            </div>

	</body>
	<script>
	    function printDiv(divId) {
    var printContents = document.getElementById(divId).innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;

    window.print();

    document.body.innerHTML = originalContents;
    location.reload(); // Optional: reload to reset JS and state
}
	</script>
</html>


