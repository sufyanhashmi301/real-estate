@extends('layouts.app')

@section('content')

<!--begin::Toolbar-->
<div class="toolbar" id="kt_toolbar">
	<!--begin::Container-->
	<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
		
		<!--begin::Page title-->
		<div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
			<!--begin::Title-->
			<h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Payment Plan</h1>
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
				<li class="breadcrumb-item text-dark">Payment Plan</li>
				<!--end::Item-->
			</ul>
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
			<a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_properties" id="kt_toolbar_primary_button">Create</a>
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
						<h1 class="fs-2hx fw-bolder mb-5">Payment Plan</h1>
					</div>
					<!--end::Heading-->
					<!--begin::Row-->
					<div class="row g-10">
						<!--begin::Col-->
						<div class="col-xl-4">
							<div class="d-flex h-100 align-items-center">
								<!--begin::Option-->
								<div class="w-100 d-flex flex-column flex-center rounded-3 bg-light bg-opacity-75 py-15 px-10">
									<!--begin::Heading-->
									<div class="mb-7 text-center">
										<!--begin::Title-->
										<h1 class="text-dark mb-5 fw-boldest">Startup</h1>
										<!--end::Title-->
										<!--begin::Description-->
										<div class="text-gray-400 fw-bold mb-5">Optimal for 10+ team size
										<br>and new startup</div>
										<!--end::Description-->
										<!--begin::Price-->
										<div class="text-center">
											<span class="mb-2 text-primary">$</span>
											<span class="fs-3x fw-bolder text-primary" data-kt-plan-price-month="39" data-kt-plan-price-annual="399">399</span>
											<span class="fs-7 fw-bold opacity-50">/ 
											<span data-kt-element="period">Mon</span></span>
										</div>
										<!--end::Price-->
									</div>
									<!--end::Heading-->
									<!--begin::Features-->
									<div class="w-100 mb-10">
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Up to 10 Active Users</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Up to 30 Project Integrations</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Analytics Module</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-400 flex-grow-1">Finance Module</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Error-circle.svg-->
											<span class="svg-icon svg-icon-1">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M12.0355339,10.6213203 L14.863961,7.79289322 C15.2544853,7.40236893 15.8876503,7.40236893 16.2781746,7.79289322 C16.6686989,8.18341751 16.6686989,8.81658249 16.2781746,9.20710678 L13.4497475,12.0355339 L16.2781746,14.863961 C16.6686989,15.2544853 16.6686989,15.8876503 16.2781746,16.2781746 C15.8876503,16.6686989 15.2544853,16.6686989 14.863961,16.2781746 L12.0355339,13.4497475 L9.20710678,16.2781746 C8.81658249,16.6686989 8.18341751,16.6686989 7.79289322,16.2781746 C7.40236893,15.8876503 7.40236893,15.2544853 7.79289322,14.863961 L10.6213203,12.0355339 L7.79289322,9.20710678 C7.40236893,8.81658249 7.40236893,8.18341751 7.79289322,7.79289322 C8.18341751,7.40236893 8.81658249,7.40236893 9.20710678,7.79289322 L12.0355339,10.6213203 Z" fill="#000000"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-400 flex-grow-1">Accounting Module</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Error-circle.svg-->
											<span class="svg-icon svg-icon-1">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M12.0355339,10.6213203 L14.863961,7.79289322 C15.2544853,7.40236893 15.8876503,7.40236893 16.2781746,7.79289322 C16.6686989,8.18341751 16.6686989,8.81658249 16.2781746,9.20710678 L13.4497475,12.0355339 L16.2781746,14.863961 C16.6686989,15.2544853 16.6686989,15.8876503 16.2781746,16.2781746 C15.8876503,16.6686989 15.2544853,16.6686989 14.863961,16.2781746 L12.0355339,13.4497475 L9.20710678,16.2781746 C8.81658249,16.6686989 8.18341751,16.6686989 7.79289322,16.2781746 C7.40236893,15.8876503 7.40236893,15.2544853 7.79289322,14.863961 L10.6213203,12.0355339 L7.79289322,9.20710678 C7.40236893,8.81658249 7.40236893,8.18341751 7.79289322,7.79289322 C8.18341751,7.40236893 8.81658249,7.40236893 9.20710678,7.79289322 L12.0355339,10.6213203 Z" fill="#000000"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-400 flex-grow-1">Network Platform</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Error-circle.svg-->
											<span class="svg-icon svg-icon-1">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M12.0355339,10.6213203 L14.863961,7.79289322 C15.2544853,7.40236893 15.8876503,7.40236893 16.2781746,7.79289322 C16.6686989,8.18341751 16.6686989,8.81658249 16.2781746,9.20710678 L13.4497475,12.0355339 L16.2781746,14.863961 C16.6686989,15.2544853 16.6686989,15.8876503 16.2781746,16.2781746 C15.8876503,16.6686989 15.2544853,16.6686989 14.863961,16.2781746 L12.0355339,13.4497475 L9.20710678,16.2781746 C8.81658249,16.6686989 8.18341751,16.6686989 7.79289322,16.2781746 C7.40236893,15.8876503 7.40236893,15.2544853 7.79289322,14.863961 L10.6213203,12.0355339 L7.79289322,9.20710678 C7.40236893,8.81658249 7.40236893,8.18341751 7.79289322,7.79289322 C8.18341751,7.40236893 8.81658249,7.40236893 9.20710678,7.79289322 L12.0355339,10.6213203 Z" fill="#000000"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center">
											<span class="fw-bold fs-6 text-gray-400 flex-grow-1">Unlimited Cloud Space</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Error-circle.svg-->
											<span class="svg-icon svg-icon-1">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M12.0355339,10.6213203 L14.863961,7.79289322 C15.2544853,7.40236893 15.8876503,7.40236893 16.2781746,7.79289322 C16.6686989,8.18341751 16.6686989,8.81658249 16.2781746,9.20710678 L13.4497475,12.0355339 L16.2781746,14.863961 C16.6686989,15.2544853 16.6686989,15.8876503 16.2781746,16.2781746 C15.8876503,16.6686989 15.2544853,16.6686989 14.863961,16.2781746 L12.0355339,13.4497475 L9.20710678,16.2781746 C8.81658249,16.6686989 8.18341751,16.6686989 7.79289322,16.2781746 C7.40236893,15.8876503 7.40236893,15.2544853 7.79289322,14.863961 L10.6213203,12.0355339 L7.79289322,9.20710678 C7.40236893,8.81658249 7.40236893,8.18341751 7.79289322,7.79289322 C8.18341751,7.40236893 8.81658249,7.40236893 9.20710678,7.79289322 L12.0355339,10.6213203 Z" fill="#000000"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
									</div>
									<!--end::Features-->
									<!--begin::Select-->
									<a href="#" class="btn btn-sm btn-primary">Select</a>
									<!--end::Select-->
								</div>
								<!--end::Option-->
							</div>
						</div>
						<!--end::Col-->
						<!--begin::Col-->
						<div class="col-xl-4">
							<div class="d-flex h-100 align-items-center">
								<!--begin::Option-->
								<div class="w-100 d-flex flex-column flex-center rounded-3 bg-light bg-opacity-75 py-20 px-10">
									<!--begin::Heading-->
									<div class="mb-7 text-center">
										<!--begin::Title-->
										<h1 class="text-dark mb-5 fw-boldest">Advanced</h1>
										<!--end::Title-->
										<!--begin::Description-->
										<div class="text-gray-400 fw-bold mb-5">Optimal for 100+ team siz
										<br>e and grown company</div>
										<!--end::Description-->
										<!--begin::Price-->
										<div class="text-center">
											<span class="mb-2 text-primary">$</span>
											<span class="fs-3x fw-bolder text-primary" data-kt-plan-price-month="339" data-kt-plan-price-annual="3399">3399</span>
											<span class="fs-7 fw-bold opacity-50">/ 
											<span data-kt-element="period">Mon</span></span>
										</div>
										<!--end::Price-->
									</div>
									<!--end::Heading-->
									<!--begin::Features-->
									<div class="w-100 mb-10">
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Up to 10 Active Users</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Up to 30 Project Integrations</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Analytics Module</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Finance Module</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Accounting Module</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-400 flex-grow-1">Network Platform</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Error-circle.svg-->
											<span class="svg-icon svg-icon-1">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M12.0355339,10.6213203 L14.863961,7.79289322 C15.2544853,7.40236893 15.8876503,7.40236893 16.2781746,7.79289322 C16.6686989,8.18341751 16.6686989,8.81658249 16.2781746,9.20710678 L13.4497475,12.0355339 L16.2781746,14.863961 C16.6686989,15.2544853 16.6686989,15.8876503 16.2781746,16.2781746 C15.8876503,16.6686989 15.2544853,16.6686989 14.863961,16.2781746 L12.0355339,13.4497475 L9.20710678,16.2781746 C8.81658249,16.6686989 8.18341751,16.6686989 7.79289322,16.2781746 C7.40236893,15.8876503 7.40236893,15.2544853 7.79289322,14.863961 L10.6213203,12.0355339 L7.79289322,9.20710678 C7.40236893,8.81658249 7.40236893,8.18341751 7.79289322,7.79289322 C8.18341751,7.40236893 8.81658249,7.40236893 9.20710678,7.79289322 L12.0355339,10.6213203 Z" fill="#000000"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center">
											<span class="fw-bold fs-6 text-gray-400 flex-grow-1">Unlimited Cloud Space</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Error-circle.svg-->
											<span class="svg-icon svg-icon-1">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M12.0355339,10.6213203 L14.863961,7.79289322 C15.2544853,7.40236893 15.8876503,7.40236893 16.2781746,7.79289322 C16.6686989,8.18341751 16.6686989,8.81658249 16.2781746,9.20710678 L13.4497475,12.0355339 L16.2781746,14.863961 C16.6686989,15.2544853 16.6686989,15.8876503 16.2781746,16.2781746 C15.8876503,16.6686989 15.2544853,16.6686989 14.863961,16.2781746 L12.0355339,13.4497475 L9.20710678,16.2781746 C8.81658249,16.6686989 8.18341751,16.6686989 7.79289322,16.2781746 C7.40236893,15.8876503 7.40236893,15.2544853 7.79289322,14.863961 L10.6213203,12.0355339 L7.79289322,9.20710678 C7.40236893,8.81658249 7.40236893,8.18341751 7.79289322,7.79289322 C8.18341751,7.40236893 8.81658249,7.40236893 9.20710678,7.79289322 L12.0355339,10.6213203 Z" fill="#000000"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
									</div>
									<!--end::Features-->
									<!--begin::Select-->
									<a href="#" class="btn btn-sm btn-primary">Select</a>
									<!--end::Select-->
								</div>
								<!--end::Option-->
							</div>
						</div>
						<!--end::Col-->
						<!--begin::Col-->
						<div class="col-xl-4">
							<div class="d-flex h-100 align-items-center">
								<!--begin::Option-->
								<div class="w-100 d-flex flex-column flex-center rounded-3 bg-light bg-opacity-75 py-15 px-10">
									<!--begin::Heading-->
									<div class="mb-7 text-center">
										<!--begin::Title-->
										<h1 class="text-dark mb-5 fw-boldest">Enterprise</h1>
										<!--end::Title-->
										<!--begin::Description-->
										<div class="text-gray-400 fw-bold mb-5">Optimal for 1000+ team
										<br>and enterpise</div>
										<!--end::Description-->
										<!--begin::Price-->
										<div class="text-center">
											<span class="mb-2 text-primary">$</span>
											<span class="fs-3x fw-bolder text-primary" data-kt-plan-price-month="999" data-kt-plan-price-annual="9999">9999</span>
											<span class="fs-7 fw-bold opacity-50">/ 
											<span data-kt-element="period">Mon</span></span>
										</div>
										<!--end::Price-->
									</div>
									<!--end::Heading-->
									<!--begin::Features-->
									<div class="w-100 mb-10">
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Up to 10 Active Users</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Up to 30 Project Integrations</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Analytics Module</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Finance Module</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Accounting Module</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center mb-5">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Network Platform</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
										<!--begin::Item-->
										<div class="d-flex align-items-center">
											<span class="fw-bold fs-6 text-gray-800 flex-grow-1 pe-3">Unlimited Cloud Space</span>
											<!--begin::Svg Icon | path: icons/duotone/Code/Done-circle.svg-->
											<span class="svg-icon svg-icon-1 svg-icon-success">
												<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"></circle>
													<path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"></path>
												</svg>
											</span>
											<!--end::Svg Icon-->
										</div>
										<!--end::Item-->
									</div>
									<!--end::Features-->
									<!--begin::Select-->
									<a href="#" class="btn btn-sm btn-primary">Select</a>
									<!--end::Select-->
								</div>
								<!--end::Option-->
							</div>
						</div>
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

