@extends('layouts.app')

@section('content')

<!--begin::Toolbar-->
<div class="toolbar" id="kt_toolbar">
	<!--begin::Container-->
	<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
		
		<!--begin::Page title-->
		<div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
			<!--begin::Title-->
			<h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Profit & Loss</h1>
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
				<li class="breadcrumb-item text-dark">Profit & Loss</li>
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
			<!--begin::Card header-->
			<div class="border-0 pt-6">
				<form>
					<div class="row px-2 mx-4 mb-8">

						<div class="col-md-3 fv-row">
						<input class="form-control form-control-solid kt_daterangepicker_3" placeholder="Pick date rage">
						</div>
						<div class="col-md-3 fv-row">
						    <input class="form-control form-control-solid kt_daterangepicker_3" placeholder="Pick date rage">
						</div>
						<!--begin::Col-->
						<div class="col-md-3 fv-row">
							<select class="form-select form-select-solid" aria-label="Select example">
								<option>Select...</option>
								<option value="1">One</option>
								<option value="2">Two</option>
								<option value="3">Three</option>
							</select>
						</div>
						<div class="col-md-3 fv-row text-end">
							<a href="#" class="btn btn-light-primary float-start me-4" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" data-kt-menu-flip="top-end"><i class="bi bi-search fs-3"></i> Search</a>
							<a href="#" class="btn btn-light-primary px-3 float-start me-4" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" data-kt-menu-flip="top-end"><i class="bi bi-printer fs-3"></i></a>
							<a href="#" class="btn btn-light-primary px-3 float-start" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" data-kt-menu-flip="top-end"><i class="bi bi-file-earmark-excel fs-3"></i></a>
						</div>
						<!--end::Col-->
					</div>
				</form>
			</div>
			<!--end::Card header-->
			<!--begin::Card body-->
			<div class="card-body pt-0">
				<!--begin::Table-->
				<table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_customers_table">
					<!--begin::Table head-->
					<thead>
						<!--begin::Table row-->
						<tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
							<th class="w-10px pe-2">
								<div class="form-check form-check-sm form-check-custom form-check-solid me-3">
									<input class="form-check-input" type="checkbox" data-kt-check="true" data-kt-check-target="#kt_customers_table .form-check-input" value="1" />
								</div>
							</th>
							<th class="min-w-125px">Date</th>
							<th class="min-w-125px">Voucher</th>
							<th class="min-w-125px">Description</th>
							<th class="min-w-125px">Dr</th>
							<th class="min-w-125px">Cr</th>
							<th class="text-end min-w-70px">Balance</th>
						</tr>
						<!--end::Table row-->
					</thead>
					<!--end::Table head-->
					<!--begin::Table body-->
					<tbody class="fw-bold text-gray-600">
						<tr>
							<!--begin::Checkbox-->
							<td>
								<div class="form-check form-check-sm form-check-custom form-check-solid">
									<input class="form-check-input" type="checkbox" value="1" />
								</div>
							</td>
							<!--end::Checkbox-->
							<!--begin::Name=-->
							<td>
								<a href="view.html" class="text-gray-800 text-hover-primary mb-1">14 Dec 2020</a>
							</td>
							<!--end::Name=-->
							<!--begin::Email=-->
							<td>
								<a href="#" class="text-gray-600 text-hover-primary mb-1">Voucher</a>
							</td>
							<!--end::Email=-->
							<!--begin::Payment method=-->
							<td>Description here</td>
							<!--end::Payment method=-->
							<!--begin::Date=-->
							<td>12345</td>
							<!--end::Date=-->
							<!--begin::Action=-->
							<td>123456</td>
							<!--end::Action=-->
							<td class="text-end">25000</td>
						</tr>
						<tr>
							<!--begin::Checkbox-->
							<td>
								<div class="form-check form-check-sm form-check-custom form-check-solid">
									<input class="form-check-input" type="checkbox" value="1" />
								</div>
							</td>
							<!--end::Checkbox-->
							<!--begin::Name=-->
							<td>
								<a href="view.html" class="text-gray-800 text-hover-primary mb-1">14 Dec 2020</a>
							</td>
							<!--end::Name=-->
							<!--begin::Email=-->
							<td>
								<a href="#" class="text-gray-600 text-hover-primary mb-1">Voucher</a>
							</td>
							<!--end::Email=-->
							<!--begin::Payment method=-->
							<td>Description here</td>
							<!--end::Payment method=-->
							<!--begin::Date=-->
							<td>12345</td>
							<!--end::Date=-->
							<!--begin::Action=-->
							<td>123456</td>
							<!--end::Action=-->
							<td class="text-end">25000</td>
						</tr>
						<tr>
							<!--begin::Checkbox-->
							<td>
								<div class="form-check form-check-sm form-check-custom form-check-solid">
									<input class="form-check-input" type="checkbox" value="1" />
								</div>
							</td>
							<!--end::Checkbox-->
							<!--begin::Name=-->
							<td>
								<a href="view.html" class="text-gray-800 text-hover-primary mb-1">14 Dec 2020</a>
							</td>
							<!--end::Name=-->
							<!--begin::Email=-->
							<td>
								<a href="#" class="text-gray-600 text-hover-primary mb-1">Voucher</a>
							</td>
							<!--end::Email=-->
							<!--begin::Payment method=-->
							<td>Description here</td>
							<!--end::Payment method=-->
							<!--begin::Date=-->
							<td>12345</td>
							<!--end::Date=-->
							<!--begin::Action=-->
							<td>123456</td>
							<!--end::Action=-->
							<td class="text-end">25000</td>
						</tr>
					</tbody>
					<!--end::Table body-->
				</table>
				<!--end::Table-->
			</div>
			<!--end::Card body-->
		</div>
		<!--end::Card-->
	</div>
	
</div>
<!--end::Post-->

@include('projects.modal')

@endsection

