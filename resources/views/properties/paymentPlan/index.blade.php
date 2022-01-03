@extends('layouts.app')

@section('title', __('Installment Plans'))

@section('content')

<!--begin::Toolbar-->
<div class="toolbar" id="kt_toolbar">
	<!--begin::Container-->
	<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">

		<!--begin::Page title-->
		<div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
			<!--begin::Title-->
			<h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Installment Plans</h1>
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
				<li class="breadcrumb-item text-dark">Installment Plans</li>
				<!--end::Item-->
			</ul>
			<!--end::Title-->
		</div>
		<!--end::Page title-->

		<!--begin::Actions-->
		<div class="d-flex align-items-center py-1">
			<!--begin::Button-->
			<a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#new_plan" id="kt_toolbar_primary_button">Create</a>
			<!--end::Button-->
		</div>
		<!--end::Actions-->
	</div>
	<!--end::Container-->
</div>
<!--end::Toolbar-->


<!--begin::Post-->
<div class="post d-flex flex-column-fluid" id="kt_post">
	<!--begin::Container-->
	<div id="kt_content_container" class="container">
		<!--begin::Pricing card-->
		<div class="card" id="kt_pricing">
			<!--begin::Card body-->
			<div class="card-body p-lg-17">
				<!--begin::Plans-->
				<div class="d-flex flex-column">
					<!--begin::Heading-->
					<div class="mb-13 text-center">
						<h1 class="fs-2hx fw-bolder mb-5">Installment Plans</h1>
					</div>
					<!--end::Heading-->
					<!--begin::Row-->
					<div class="row g-10">
						<!--begin::Col-->
                        @foreach ($paymentPlans as $paymentPlan)
						<div class="col-xl-4">
							<div class="d-flex h-100 align-items-center">
								<!--begin::Option-->
								<div class="w-100 d-flex flex-column flex-center rounded-3 bg-light bg-opacity-75 py-15 px-10">
									<!--begin::Heading-->
									<div class="mb-7 text-center">
										<!--begin::Title-->
										<h1 class="text-dark mb-5 fw-boldest">{{ $paymentPlan->plan_title }}</h1>
										<!--end::Title-->
										<!--begin::Description-->
										<div class="text-gray-400 fw-bold mb-5">
                                            {{ $paymentPlan->plan_details }}
                                        </div>
									</div>
									<!--end::Heading-->
									<!--begin::Features-->
									<div class="w-100">
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">
                                                Booking Fee
                                            </span>
											<span>{{ $paymentPlan->booking_fee }} &#37;</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
                                        <!--begin::Item-->
                                        <div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">
                                                Member Fee
                                            </span>
                                            <span>{{ $paymentPlan->member_fee }} &#37;</span>
                                        </div>
                                        <!--end::Item-->
                                        <!--begin::Item-->
                                        <div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">
                                                Down Payment
                                            </span>
                                            <span>{{ $paymentPlan->down_payment }} &#37;</span>
                                        </div>
                                        <!--end::Item-->
                                        <!--begin::Item-->
                                        <div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">
                                                Allotment Fee
                                            </span>
                                            <span>{{ $paymentPlan->allotment_fee }} &#37;</span>
                                        </div>
                                        <!--end::Item-->
                                        <!--begin::Item-->
                                        <div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">
                                                Registry Fee
                                            </span>
                                            <span>{{ $paymentPlan->registry_fee }} &#37;</span>
                                        </div>
                                        <!--end::Item-->
                                        <!--begin::Item-->
                                        <div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">
                                                Annual Charges
                                            </span>
                                            <span>{{ $paymentPlan->annual_charges }} &#37;</span>
                                        </div>
                                        <!--end::Item-->
                                        <!--begin::Item-->
                                        <div class="d-flex align-items-center">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">
                                                Total Months
                                            </span>
                                            <span>{{ $paymentPlan->total_months }}</span>
                                        </div>
                                        <!--end::Item-->
									</div>
									<!--end::Features-->
								</div>
								<!--end::Option-->
							</div>
						</div>
                        @endforeach
						<!--end::Col-->
					</div>
					<!--end::Row-->
				</div>
				<!--end::Plans-->
			</div>
			<!--end::Card body-->
		</div>
		<!--end::Pricing card-->
	</div>
	<!--end::Container-->
</div>
<!--end::Post-->


@include('properties.paymentPlan.modal')

@endsection

