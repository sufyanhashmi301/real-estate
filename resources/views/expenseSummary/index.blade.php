@extends('layouts.app')

@section('content')

<!--begin::Toolbar-->
<div class="toolbar" id="kt_toolbar">
	<!--begin::Container-->
	<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
		
		<!--begin::Page title-->
		<div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
			<!--begin::Title-->
			<h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Expense Summary</h1>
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
				<li class="breadcrumb-item text-dark">Expense Summary</li>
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
				<form id="form" action="{{ url('Reports/expense_summary') }}" method="post" target="_blank">
					@CSRF
					<div class="row px-2 mx-4 mb-8">

						<div class="col-md-3 fv-row">
						<input class="form-control form-control-solid kt_daterangepicker_3" placeholder="Pick date rage">
						</div>
						<div class="col-md-3 fv-row">
						    <input class="form-control form-control-solid kt_daterangepicker_3" placeholder="Pick date rage">
						</div>
						<!--begin::Col-->
						<div class="col-md-4 fv-row">
							<select class="form-select form-select-solid" aria-label="Select example">
								<option>Select...</option>
								<option value="1">One</option>
								<option value="2">Two</option>
								<option value="3">Three</option>
							</select>
						</div>
						<div class="col-md-2 fv-row text-end">
							<button type="submit" class="btn btn-light-primary float-start me-4" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" data-kt-menu-flip="top-end"><i class="bi bi-search fs-3"></i> Search</button>
						</div>
						<!--end::Col-->
					</div>
				</form>
			</div>
			<!--end::Card header-->
		</div>
		<!--end::Card-->
	</div>
	
</div>
<!--end::Post-->

@include('projects.modal')
<script type="text/javascript">
	function get_data() {
		$.ajax({
			url:"{{ url('Reports/get_expense_summary') }}",
			type:"POST",
			data:$("#form").serialize(),
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
			success:function (data) {
				
            }
		});
    }
</script>
@endsection

