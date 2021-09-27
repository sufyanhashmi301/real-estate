@extends('layouts.app')

@section('content')

<!--begin::Toolbar-->
<div class="toolbar" id="kt_toolbar">
	<!--begin::Container-->
	<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
		
		<!--begin::Page title-->
		<div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
			<!--begin::Title-->
			<h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Receipt Vouchers</h1>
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
				<li class="breadcrumb-item text-dark">Receipt Vouchers</li>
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
			<a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_property_types" id="kt_toolbar_primary_button">Create</a>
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
		<!--begin::Card-->
		<div class="card">
			<!--begin::Card header-->
			<div class="card-header border-0 pt-6">
				<!--begin::Card title-->
				<div class="card-title">
					<!--begin::Search-->
					<div class="d-flex align-items-center position-relative my-1">
						<!--begin::Svg Icon | path: icons/duotone/General/Search.svg-->
						<span class="svg-icon svg-icon-1 position-absolute ms-6">
							<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
								<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
									<rect x="0" y="0" width="24" height="24" />
									<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
									<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero" />
								</g>
							</svg>
						</span>
						<!--end::Svg Icon-->
						<input type="text" data-kt-customer-table-filter="search" class="form-control form-control-solid w-250px ps-15" placeholder="Search Receipt Vouchers" />
					</div>
					<!--end::Search-->
				</div>
				<!--begin::Card title-->
				<!--begin::Card toolbar-->
				<div class="card-toolbar">
					<!--begin::Toolbar-->
					<div class="d-flex justify-content-end" data-kt-customer-table-toolbar="base">
						<!--begin::Filter-->
						<button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" data-kt-menu-flip="top-end">
						<!--begin::Svg Icon | path: icons/duotone/Text/Filter.svg-->
						<span class="svg-icon svg-icon-2">
							<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
								<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
									<rect x="0" y="0" width="24" height="24" />
									<path d="M5,4 L19,4 C19.2761424,4 19.5,4.22385763 19.5,4.5 C19.5,4.60818511 19.4649111,4.71345191 19.4,4.8 L14,12 L14,20.190983 C14,20.4671254 13.7761424,20.690983 13.5,20.690983 C13.4223775,20.690983 13.3458209,20.6729105 13.2763932,20.6381966 L10,19 L10,12 L4.6,4.8 C4.43431458,4.5790861 4.4790861,4.26568542 4.7,4.1 C4.78654809,4.03508894 4.89181489,4 5,4 Z" fill="#000000" />
								</g>
							</svg>
						</span>
						<!--end::Svg Icon-->Filter</button>
						<!--begin::Menu 1-->
						<div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true">
							<!--begin::Header-->
							<div class="px-7 py-5">
								<div class="fs-4 text-dark fw-bolder">Filter Options</div>
							</div>
							<!--end::Header-->
							<!--begin::Separator-->
							<div class="separator border-gray-200"></div>
							<!--end::Separator-->
							<!--begin::Content-->
							<div class="px-7 py-5">
								<!--begin::Input group-->
								<div class="mb-10">
									<!--begin::Label-->
									<label class="form-label fs-5 fw-bold mb-3">Month:</label>
									<!--end::Label-->
									<!--begin::Input-->
									<select class="form-select form-select-solid fw-bolder" data-kt-select2="true" data-placeholder="Select option" data-allow-clear="true" data-kt-customer-table-filter="month">
										<option></option>
										<option value="aug">August</option>
										<option value="sep">September</option>
										<option value="oct">October</option>
										<option value="nov">November</option>
										<option value="dec">December</option>
									</select>
									<!--end::Input-->
								</div>
								<!--end::Input group-->
								<!--begin::Input group-->
								<div class="mb-10">
									<!--begin::Label-->
									<label class="form-label fs-5 fw-bold mb-3">Payment Type:</label>
									<!--end::Label-->
									<!--begin::Options-->
									<div class="d-flex flex-column flex-wrap fw-bold" data-kt-customer-table-filter="payment_type">
										<!--begin::Option-->
										<label class="form-check form-check-sm form-check-custom form-check-solid mb-3 me-5">
											<input class="form-check-input" type="radio" name="payment_type" value="all" checked="checked" />
											<span class="form-check-label text-gray-600">All</span>
										</label>
										<!--end::Option-->
										<!--begin::Option-->
										<label class="form-check form-check-sm form-check-custom form-check-solid mb-3 me-5">
											<input class="form-check-input" type="radio" name="payment_type" value="visa" />
											<span class="form-check-label text-gray-600">Visa</span>
										</label>
										<!--end::Option-->
										<!--begin::Option-->
										<label class="form-check form-check-sm form-check-custom form-check-solid mb-3">
											<input class="form-check-input" type="radio" name="payment_type" value="mastercard" />
											<span class="form-check-label text-gray-600">Mastercard</span>
										</label>
										<!--end::Option-->
										<!--begin::Option-->
										<label class="form-check form-check-sm form-check-custom form-check-solid">
											<input class="form-check-input" type="radio" name="payment_type" value="american_express" />
											<span class="form-check-label text-gray-600">American Express</span>
										</label>
										<!--end::Option-->
									</div>
									<!--end::Options-->
								</div>
								<!--end::Input group-->
								<!--begin::Actions-->
								<div class="d-flex justify-content-end">
									<button type="reset" class="btn btn-white btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-customer-table-filter="reset">Reset</button>
									<button type="submit" class="btn btn-primary" data-kt-menu-dismiss="true" data-kt-customer-table-filter="filter">Apply</button>
								</div>
								<!--end::Actions-->
							</div>
							<!--end::Content-->
						</div>
						<!--end::Menu 1-->
						<!--end::Filter-->
					</div>
					<!--end::Toolbar-->
					<!--begin::Group actions-->
					<div class="d-flex justify-content-end align-items-center d-none" data-kt-customer-table-toolbar="selected">
						<div class="fw-bolder me-5">
						<span class="me-2" data-kt-customer-table-select="selected_count"></span>Selected</div>
						<button type="button" class="btn btn-danger" data-kt-customer-table-select="delete_selected">Delete Selected</button>
					</div>
					<!--end::Group actions-->
				</div>
				<!--end::Card toolbar-->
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
							<th class="min-w-125px">Transaction Date</th>
							<th class="min-w-125px">Description</th>
							<th class="min-w-125px">Amount</th>
							<th class="text-end min-w-70px">Actions</th>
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
								<a href="view.html" class="text-gray-800 text-hover-primary mb-1">30-12-2020</a>
							</td>
							<!--end::Name=-->
							<!--begin::Name=-->
							<td>
								<a href="view.html" class="text-gray-800 text-hover-primary mb-1">Payment Received from........</a>
							</td>
							<!--end::Name=-->
							<!--begin::Date=-->
							<td>1,100,000</td>
							<!--end::Date=-->
							<!--begin::Action=-->
							<td class="text-end">
								<button type="button" value="" class="btn btn-icon btn-active-light-primary w-30px h-30px" data-kt-permissions-table-filter="view_row">
									<i class="bi bi-eye"></i>
								</button>
								<button type="button" value="" class="btn btn-icon btn-active-light-primary w-30px h-30px editbtn" data-kt-permissions-table-filter="edit_row">
									<i class="bi bi-pencil-square"></i>
								</button>
								<button type="button" value="" class="btn btn-icon btn-active-light-primary w-30px h-30px deletebtn" data-kt-permissions-table-filter="delete_row">
									<i class="bi bi-trash"></i>
								</button>
							</td>
							<!--end::Action=-->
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
								<a href="view.html" class="text-gray-800 text-hover-primary mb-1">30-12-2020</a>
							</td>
							<!--end::Name=-->
							<!--begin::Name=-->
							<td>
								<a href="view.html" class="text-gray-800 text-hover-primary mb-1">Payment Received from........</a>
							</td>
							<!--end::Name=-->
							<!--begin::Date=-->
							<td>1,100,000</td>
							<!--end::Date=-->
							<!--begin::Action=-->
							<td class="text-end">
								<button type="button" value="" class="btn btn-icon btn-active-light-primary w-30px h-30px" data-kt-permissions-table-filter="view_row">
									<i class="bi bi-eye"></i>
								</button>
								<button type="button" value="" class="btn btn-icon btn-active-light-primary w-30px h-30px editbtn" data-kt-permissions-table-filter="edit_row">
									<i class="bi bi-pencil-square"></i>
								</button>
								<button type="button" value="" class="btn btn-icon btn-active-light-primary w-30px h-30px deletebtn" data-kt-permissions-table-filter="delete_row">
									<i class="bi bi-trash"></i>
								</button>
							</td>
							<!--end::Action=-->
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
								<a href="view.html" class="text-gray-800 text-hover-primary mb-1">30-12-2020</a>
							</td>
							<!--end::Name=-->
							<!--begin::Name=-->
							<td>
								<a href="view.html" class="text-gray-800 text-hover-primary mb-1">Payment Received from........</a>
							</td>
							<!--end::Name=-->
							<!--begin::Date=-->
							<td>1,100,000</td>
							<!--end::Date=-->
							<!--begin::Action=-->
							<td class="text-end">
								<button type="button" value="" class="btn btn-icon btn-active-light-primary w-30px h-30px" data-kt-permissions-table-filter="view_row">
									<i class="bi bi-eye"></i>
								</button>
								<button type="button" value="" class="btn btn-icon btn-active-light-primary w-30px h-30px editbtn" data-kt-permissions-table-filter="edit_row">
									<i class="bi bi-pencil-square"></i>
								</button>
								<button type="button" value="" class="btn btn-icon btn-active-light-primary w-30px h-30px deletebtn" data-kt-permissions-table-filter="delete_row">
									<i class="bi bi-trash"></i>
								</button>
							</td>
							<!--end::Action=-->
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

@include('receiptVouchers.modal')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script>
    function add_new() {
        $("#form input[name~='id']").val(0);
        document.getElementById("form").reset();
    }
    function save_rec() {
        $.ajax({
            url:"{{ route('receipt-vouchers.store') }}",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            type:"POST",
            dataType:"JSON",
            data:$("#form").serialize(),
            success:function (data) {
                $("#form input[name~='id']").val(0);
                toastr.success('Operation Successfully..');
                document.getElementById("form").reset();
                $("#new").modal('hide');
                get_data();
            },error:function(ajaxcontent) {
                vali=ajaxcontent.responseJSON.errors;
                var errors='';
                $.each(vali, function( index, value ) {
                    $("#form input[name~='" + index + "']").css('border', '1px solid red');
                    $("#form select[name~='" + index + "']").css('border', '1px solid red');
                    toastr.error(value);
                });
            }
        })
    }
    get_data();
    function get_data(page){
        $.ajax({
            url:"{{ url('get_head_account') }}?page="+page,
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            type:"POST",
            dataType:"JSON",
            success:function (data) {
                htmlData='';
                for(i in data.data){
                    htmlData+='<tr id="'+data.data[i].id+'">';
                    htmlData+='<td>'+(Number(i)+1)+'</td>';
                    htmlData+='<td>'+data.data[i].name+'</td>';
                    htmlData+='<td>'+data.data[i].root.name+'</td>';
                    htmlData+='<td>'+(data.data[i].created_at.split('T'))[0]+'</td>';
                    htmlData+='<td>';
                    htmlData+='<a class="btn btn-icon btn-active-light-primary w-30px h-30px" href="javascript:void(0)" onclick="edit('+data.data[i].id+')" data-bs-toggle="modal" data-bs-target="#new"><i class="fa fa-edit"></i></a>';
                    htmlData+=' <button type="button" onclick="del_rec(\''+data.data[i].id+'\', \'{{ url('/head-account/') }}/'+data.data[i].id+'\')" class="btn btn-icon btn-active-light-primary w-30px h-30px deletebtn" data-kt-permissions-table-filter="delete_row"><i class="bi bi-trash"></i></button>';
                    htmlData+='</td>';
                    htmlData+='</tr>';
                }
                $("#get_data").html(htmlData);
                pagination(data.total, data.per_page, data.current_page, data.to ,get_data);
            }
        })
    }
    function edit(id) {
        $("#new").modal();
        $.ajax({
            url: "{{ url('head-account') }}/" + id + "/edit",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function (data) {
                $("#form input[name~='id']").val(data.id);
                $("#form input[name~='name']").val(data.name);
                $("#form select[name~='RID']").val(data.RID);
            }
        })
    }
</script>
@endsection

