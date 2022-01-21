@extends('layouts.app')

@section('title', __('Invoice'))

@section('content')
<!--begin::Toolbar-->
<div class="toolbar" id="kt_toolbar">
	<!--begin::Container-->
	<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">

		<!--begin::Page title-->
		<div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
			<!--begin::Title-->
			<h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Invoice</h1>
			<!--end::Title-->
			<!--begin::Separator-->
			<span class="h-20px border-gray-200 border-start mx-4"></span>
			<!--end::Separator-->
			<!--begin::Breadcrumb-->
			<ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
				<!--begin::Item-->
				<li class="breadcrumb-item text-muted">
					<a href="{{ url('home') }}" class="text-muted text-hover-primary">Home</a>
				</li>
				<!--end::Item-->
				<!--begin::Item-->
				<li class="breadcrumb-item">
					<span class="bullet bg-gray-200 w-5px h-2px"></span>
				</li>
				<!--end::Item-->
				<!--begin::Item-->
				<li class="breadcrumb-item text-dark">Invoice</li>
				<!--end::Item-->
			</ul>
			<!--end::Title-->
		</div>
		<!--end::Page title-->
	</div>
	<!--end::Container-->
</div>
<!--end::Toolbar-->


<!--begin::Post-->
<div class="post d-flex flex-column-fluid" id="kt_post">
	<!--begin::Container-->
	<div id="kt_content_container" class="container">
		<!--begin::Card-->
		<div class="card">
			<!--begin::Card body-->
            <div class="card-body p-lg-20">
                <!--begin::Layout-->
                <div class="d-flex flex-column flex-xl-row">
                    <!--begin::Content-->
                    <div class="flex-lg-row-fluid mb-10 mb-xl-0">
                        <!--begin::Invoice 2 content-->
                        <div class="mt-n1">
                            <!--begin::Top-->
                            {{--<div class="d-flex justify-content-between flex-column flex-sm-row pb-19 border-bottom">--}}
                                {{--<h4 class="fw-boldest text-gray-800 fs-2qx pe-5 pb-7">INVOICE</h4>--}}
                                {{--<!--end::Logo-->--}}
                                {{--<div class="text-sm-end">--}}
                                    {{--<!--begin::Logo-->--}}
                                    {{--<a href="#">--}}
                                    {{--<img alt="Logo" src="/metronic8/demo1/assets/media/svg/brand-logos/duolingo.svg">--}}
                                    {{--</a>--}}
                                    {{--<!--end::Logo-->--}}
                                    {{--<!--begin::Text-->--}}
                                    {{--<div class="text-sm-end fw-bold fs-5 text-muted mt-7">--}}
                                        {{--<div>Test project DHA Lahore</div>--}}
                                        {{--<div>0300-1234567</div>--}}
                                    {{--</div>--}}
                                    {{--<!--end::Text-->--}}
                                {{--</div>--}}
                            {{--</div>--}}
                            <!--end::Top-->
                            <!--begin::Wrapper-->
                            <div class="m-0">
                                <!--begin::Row-->
                                <div class="row g-5 mb-15">
                                    <!--end::Col-->
                                    <div class="col-sm-6">
                                        <!--end::Label-->
                                        <div class="fw-bold fs-6 text-gray-600 mb-1">Customer Details:</div>
                                        <!--end::Label-->
                                        <!--end::Text-->
                                        <div class="fw-bolder fs-5 text-gray-800">{{ ucfirst($result->customer->customer_name) }}</div>
                                        <!--end::Text-->
                                        <!--end::Description-->
                                        <div class="fw-bold fs-6 text-gray-600">
                                            <i class="fas fa-phone me-1 my-1"></i>
                                            {{ $result->customer->cell_no }}
                                        </div>
                                        <div class="fw-bold fs-6 text-gray-600">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            {{ $result->customer->residential_address }}
                                        </div>
                                        <!--end::Description-->
                                    </div>
                                    <!--end::Col-->
                                    <!--end::Col-->
                                    <div class="col-sm-6">
                                        <!--end::Label-->
                                        <div class="fw-bold fs-6 text-gray-600 mb-1">Property Details:</div>
                                        <!--end::Label-->
                                        <!--end::Text-->
                                        <div class="fw-bolder fs-5 text-gray-800">{{ $result->property->property_name }}</div>
                                        <!--end::Text-->
                                        <!--end::Description-->
                                        <div class="fw-bold fs-6 text-gray-600">
                                            Total Amount: <span class="text-dark fw-bolder">Rs. {{ number_format(($result->monthly_installment)*($result->total_installments),2) }}</span>
                                        </div>
                                        <div class="fw-bold fs-6 text-gray-600">
                                            Remaining Amount: <span class="text-dark fw-bolder">Rs. 1450000</span>
                                        </div>
                                        <!--end::Description-->
                                    </div>
                                    <!--end::Col-->
                                </div>
                                <!--end::Row-->
                                <!--begin::Content-->
                                <div class="flex-grow-1">
                                    <!--begin::Table-->
                                    <div class="table-responsive border-bottom mb-9">
                                        <table class="table mb-3">
                                            <thead>
                                            <tr class="border-bottom fs-6 fw-bolder text-muted">
                                                <th class="min-w-175px pb-2">#</th>
                                                <th class="min-w-70px text-end pb-2">Status</th>
                                                <th class="min-w-70px text-end pb-2">Date</th>
                                                <th class="min-w-100px text-end pb-2">Amount</th>
                                                <th class="min-w-100px text-end pb-2">Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($installment as $item)
                                            <tr class="fw-bolder text-gray-700 fs-6 text-end">
                                                <td class="d-flex align-items-center pt-6">
                                                    1. Installment
                                                </td>
                                                <td class="pt-5">{{ $item->status==1?'Paid':'Pending' }}</td>
                                                <td class="pt-5">{{ $item->due_date }}</td>
                                                <td class="pt-5">{{ number_format($item->monthly_installment,2) }}</td>
                                                <td class="text-end">
                                                    <a href="javascript:void(0)" onclick="installment_view({{ $item->id }})" class="btn btn-icon btn-active-light-primary w-30px h-30px" data-kt-permissions-table-filter="view_row"
                                                       data-bs-toggle="modal" data-bs-target="#payment-modal" id="kt_toolbar_primary_button"><i class="bi bi-eye"></i></a>
                                                </td>
                                            </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <!--end::Table-->
                                    <!--begin::Container-->
                                    <div class="d-flex justify-content-end">
                                        <!--begin::Section-->
                                        <div class="mw-300px">
                                            <!--begin::Item-->
                                            <div class="d-flex flex-stack">
                                                <!--begin::Code-->
                                                <div class="fw-bolder pe-0 text-gray-600 fs-7">Total</div>
                                                <!--end::Code-->
                                                <!--begin::Label-->
                                                <div class="text-end fw-boldest fs-6 text-gray-800">Rs. 20,600.00</div>
                                                <!--end::Label-->
                                            </div>
                                            <!--end::Item-->
                                        </div>
                                        <!--end::Section-->
                                    </div>
                                    <!--end::Container-->
                                </div>
                                <!--end::Content-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Invoice 2 content-->
                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Layout-->
            </div>
            <!--end::Card body-->
		</div>
		<!--end::Card-->
	</div>

</div>
<!--end::Post-->
@include('onInstallment.payment-modal')
    <script>
        function installment_view(id) {
            $.ajax({
                url: "{{ url('installment_view') }}/"+id,
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                type: 'GET',
                dataType: 'json',
                success: function(data){
                    $("#form input[name~='id']").val(data.id);
                    $("#form input[name~='due_date']").val(data.due_date);
                    $("#form input[name~='due_payment']").val(data.monthly_installment);
                    $("#form input[name~='customer_id']").val(data.customer_id);
                }
            });
        }
        function installment_paid() {
            $.ajax({
                url: "{{ url('installment_paid') }}",
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                type:"POST",
                dataType:"JSON",
                data:$("#form").serialize(),
                success:function (data) {
                    $("#form input[name~='id']").val(0);
                    toastr.success('Operation Successfully..');
                    document.getElementById("form").reset();
                    get_data();
                },error:function(ajaxcontent) {
                    vali=ajaxcontent.responseJSON.errors;
                    var errors='';
                    $.each(vali, function( index, value ) {
                        $("#form input[name~='" + index + "']").css('border', '1px solid red');
                        toastr.error(value);
                    });
                }
            })
        }
    </script>
@endsection
