@extends('layouts.app')

@section('content')
<style type="text/css">
	.property-bx:after {
      background-image: url(assets/images/home.png);
  	}
</style>
<!--begin::Toolbar-->
<div class="toolbar" id="kt_toolbar">
	<!--begin::Container-->
	<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
		
		<!--begin::Page title-->
		<div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
			<!--begin::Title-->
			<h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Home
			<!--begin::Separator-->
			<span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
			<!--end::Separator-->
			<!--begin::Description-->
			<small class="text-muted fs-7 fw-bold my-1 ms-1">#XRS-45670 </small>
			<!--end::Description--></h1>
			<!--end::Title-->
		</div>
		<!--end::Page title-->								

		<!--begin::Actions-->
		<div class="d-flex align-items-center py-1">
			<!--begin::Wrapper-->
			<div class="me-4">
				<!--begin::Menu-->
				<a href="#" class="btn btn-sm btn-flex btn-light btn-active-primary fw-bolder" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" data-kt-menu-flip="top-end">
				<!--begin::Svg Icon | path: icons/duotone/Text/Filter.svg-->
				<span class="svg-icon svg-icon-5 svg-icon-gray-500 me-1">
					<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
						<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
							<rect x="0" y="0" width="24" height="24" />
							<path d="M5,4 L19,4 C19.2761424,4 19.5,4.22385763 19.5,4.5 C19.5,4.60818511 19.4649111,4.71345191 19.4,4.8 L14,12 L14,20.190983 C14,20.4671254 13.7761424,20.690983 13.5,20.690983 C13.4223775,20.690983 13.3458209,20.6729105 13.2763932,20.6381966 L10,19 L10,12 L4.6,4.8 C4.43431458,4.5790861 4.4790861,4.26568542 4.7,4.1 C4.78654809,4.03508894 4.89181489,4 5,4 Z" fill="#000000" />
						</g>
					</svg>
				</span>
				<!--end::Svg Icon-->Filter</a>
				
				<!--begin::Menu 1-->
				<div class="menu menu-sub menu-sub-dropdown w-250px w-md-300px" data-kt-menu="true">
					<!--begin::Header-->
					<div class="px-7 py-5">
						<div class="fs-5 text-dark fw-bolder">Filter Options</div>
					</div>
					<!--end::Header-->
					<!--begin::Menu separator-->
					<div class="separator border-gray-200"></div>
					<!--end::Menu separator-->
					<!--begin::Form-->
					<div class="px-7 py-5">
						<!--begin::Input group-->
						<div class="mb-10">
							<!--begin::Label-->
							<label class="form-label fw-bold">Status:</label>
							<!--end::Label-->
							<!--begin::Input-->
							<div>
								<select class="form-select form-select-solid" data-kt-select2="true" data-placeholder="Select option" data-allow-clear="true">
									<option></option>
									<option value="1">Approved</option>
									<option value="2">Pending</option>
									<option value="2">In Process</option>
									<option value="2">Rejected</option>
								</select>
							</div>
							<!--end::Input-->
						</div>
						<!--end::Input group-->
						<!--begin::Input group-->
						<div class="mb-10">
							<!--begin::Label-->
							<label class="form-label fw-bold">Member Type:</label>
							<!--end::Label-->
							<!--begin::Options-->
							<div class="d-flex">
								<!--begin::Options-->
								<label class="form-check form-check-sm form-check-custom form-check-solid me-5">
									<input class="form-check-input" type="checkbox" value="1" />
									<span class="form-check-label">Author</span>
								</label>
								<!--end::Options-->
								<!--begin::Options-->
								<label class="form-check form-check-sm form-check-custom form-check-solid">
									<input class="form-check-input" type="checkbox" value="2" checked="checked" />
									<span class="form-check-label">Customer</span>
								</label>
								<!--end::Options-->
							</div>
							<!--end::Options-->
						</div>
						<!--end::Input group-->
						<!--begin::Input group-->
						<div class="mb-10">
							<!--begin::Label-->
							<label class="form-label fw-bold">Notifications:</label>
							<!--end::Label-->
							<!--begin::Switch-->
							<div class="form-check form-switch form-switch-sm form-check-custom form-check-solid">
								<input class="form-check-input" type="checkbox" value="" name="notifications" checked="checked" />
								<label class="form-check-label">Enabled</label>
							</div>
							<!--end::Switch-->
						</div>
						<!--end::Input group-->
						<!--begin::Actions-->
						<div class="d-flex justify-content-end">
							<button type="reset" class="btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true">Reset</button>
							<button type="submit" class="btn btn-sm btn-primary" data-kt-menu-dismiss="true">Apply</button>
						</div>
						<!--end::Actions-->
					</div>
					<!--end::Form-->
				</div>
				<!--end::Menu 1-->
				
				<!--end::Menu-->
			</div>
			<!--end::Wrapper-->
			<!--begin::Button-->
			<a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_create_installment" id="kt_toolbar_primary_button">Create</a>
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
	    <div class="row">
			<div class="col-xl-12">
				<div class="card bg-danger property-bx text-white rounded-0">
					<div class="card-body">
						<div class="media d-sm-flex d-block align-items-center">
							<span class="me-4 d-block mb-sm-0 mb-3">
								<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 80 80" width="80" height="80">
									<path fill="white" d="M 31.8333 79.1667 H 4.16659 C 2.33325 79.1667 0.833252 77.6667 0.833252 75.8333 V 29.8333 C 0.833252 29 1.16659 28 1.83325 27.5 L 29.4999 1.66667 C 30.4999 0.833332 31.8333 0.499999 32.9999 0.999999 C 34.3333 1.66667 34.9999 2.83333 34.9999 4.16667 V 76 C 34.9999 77.6667 33.4999 79.1667 31.8333 79.1667 Z M 7.33325 72.6667 H 28.4999 V 11.6667 L 7.33325 31.3333 V 72.6667 Z" />
									<path fill="white" d="M 75.8333 79.1667 H 31.6666 C 29.8333 79.1667 28.3333 77.6667 28.3333 75.8334 V 36.6667 C 28.3333 34.8334 29.8333 33.3334 31.6666 33.3334 H 75.8333 C 77.6666 33.3334 79.1666 34.8334 79.1666 36.6667 V 76 C 79.1666 77.6667 77.6666 79.1667 75.8333 79.1667 Z M 34.9999 72.6667 H 72.6666 V 39.8334 H 34.9999 V 72.6667 Z" />
									<path fill="white" d="M 60.1665 79.1667 H 47.3332 C 45.4999 79.1667 43.9999 77.6667 43.9999 75.8334 V 55.5 C 43.9999 53.6667 45.4999 52.1667 47.3332 52.1667 H 60.1665 C 61.9999 52.1667 63.4999 53.6667 63.4999 55.5 V 75.8334 C 63.4999 77.6667 61.9999 79.1667 60.1665 79.1667 Z M 50.6665 72.6667 H 56.9999 V 58.8334 H 50.6665 V 72.6667 Z" />
								</svg>
							</span>
							<div class="media-body mb-sm-0 mb-3 me-5">
								<h4 class="fs-22 text-white">Total Properties</h4>
								<div class="progress mt-3 mb-2" style="height:8px;">
									<div class="progress-bar bg-white progress-animated" role="progressbar" style="width: 86%; height:8px;">
										<span class="sr-only">86% Complete</span>
									</div>
								</div>
								<span class="fs-14">431 more to break last month record</span>
							</div>
							<span class="fs-46 font-w500">4,562</span>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-12 col-md-6">
				<div class="card mb-5">
					<div class="card-body">
						<div class="media align-items-center">
							<div class="media-body mr-3">
								<h2 class="fs-36 text-black font-w600">2,356</h2>
								<p class="fs-18 mb-0 text-black font-w500">Sold Properties</p>
								<span class="fs-13">Target 3k/month</span>
							</div>
							<div class="flex-grow-1" style="width: 1%">
								<div class="mixed-widget-4-chart" data-kt-chart-color="primary" style="height: 160px"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-12 col-md-6">
				<div class="card mb-5">
					<div class="card-body">
						<div class="media align-items-center">
							<div class="media-body mr-3">
								<h2 class="fs-36 text-black font-w600">2,356</h2>
								<p class="fs-18 mb-0 text-black font-w500">Available Properties</p>
								<span class="fs-13">Target 3k/month</span>
							</div>
							<div class="flex-grow-1" style="width: 1%">
								<div class="mixed-widget-4-chart" data-kt-chart-color="success" style="height: 160px"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-12">
				<div class="card card-xxl-stretch-50 mb-5 mb-xl-8">
					<!--begin::Body-->
					<div class="card-body p-0 d-flex justify-content-between flex-column overflow-hidden">
						<!--begin::Hidden-->
						<div class="d-flex flex-stack flex-wrap flex-grow-1 px-9 pt-9 pb-3">
							<div class="me-2">
								<span class="fw-bolder text-gray-800 d-block fs-20">Total Revenue</span>
								<span class="text-gray-400 fw-bold">Oct 8 - Oct 26 21</span>
							</div>
							<div class="fs-36 font-w600 text-primary">$15,300</div>
						</div>
						<!--end::Hidden-->
						<!--begin::Chart-->
						<div class="mixed-widget-10-chart" data-kt-color="primary" style="height: 175px"></div>
						<!--end::Chart-->
					</div>
				</div>
			</div>
		</div>
	</div>
	
</div>
<!--end::Post-->

@include('modal')
@endsection

