@extends('layouts.app')

@section('title', __('Customers'))

@section('content')

<!--begin::Toolbar-->
<div class="toolbar" id="kt_toolbar">
	<!--begin::Container-->
	<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">

		<!--begin::Page title-->
		<div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
			<!--begin::Title-->
			<h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Customers</h1>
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
				<li class="breadcrumb-item text-dark">Customers</li>
				<!--end::Item-->
			</ul>
			<!--end::Title-->
		</div>
		<!--end::Page title-->

		<!--begin::Actions-->
		<div class="d-flex align-items-center py-1">
			<!--begin::Button-->
			<a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#new_customer" id="kt_toolbar_primary_button">Create</a>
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
						<input type="text" data-kt-customer-table-filter="search" class="form-control form-control-sm form-control-solid w-250px ps-15" placeholder="Search Customers" />
					</div>
					<!--end::Search-->
				</div>
				<!--begin::Card title-->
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
                            <th>&#35;</th>
							<th class="min-w-125px">Name</th>
							<th class="min-w-125px">CNIC</th>
							<th class="min-w-125px">Phone Number</th>
							<th class="min-w-125px">Address</th>
							<th class="min-w-125px">Created Date</th>
                            <th class="text-end min-w-70px"></th>
						</tr>
						<!--end::Table row-->
					</thead>
					<!--end::Table head-->
					<!--begin::Table body-->
                    <tbody class="fw-bold text-gray-600" id="get_data"></tbody>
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

@include('customer.modal')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script>
    function add_new() {
        $("#form input[name~='id']").val(0);
        document.getElementById("form").reset();
    }
    function save_rec() {
        $.ajax({
            url:"{{ route('customers.store') }}",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            type:"POST",
            dataType:"JSON",
            data:$("#form").serialize(),
            success:function (data) {
                $("#form input[name~='id']").val(0);
                toastr.success('Operation Successfully..');
                document.getElementById("form").reset();
                $("#new_customer").modal('hide');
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
    get_data();
    function get_data(page){
        $.ajax({
            url:"{{ url('get_customer') }}?page="+page,
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            type:"POST",
            dataType:"JSON",
            success:function (data) {
                htmlData='';
                for(i in data.data){
                    htmlData+='<tr id="'+data.data[i].id+'">';
                    htmlData+='<td>'+(Number(i)+1)+'</td>';
                    htmlData+='<td><a href="" class="text-gray-800 text-hover-primary mb-1">'+data.data[i].customer_name+'</a></td>';
                    htmlData+='<td>'+data.data[i].customer_nic+'</td>';
                    htmlData+='<td>'+data.data[i].home_phone_no+'</td>';
                    htmlData+='<td>'+data.data[i].residential_address+'</td>';
                    htmlData+='<td>'+data.data[i].created_at+'</td>';
                    htmlData+='<td class="text-end">';
                    htmlData+='<a class="btn btn-icon btn-active-light-primary w-30px h-30px" href="javascript:void(0)" onclick="edit('+data.data[i].id+')" data-bs-toggle="modal" data-bs-target="#new_customer"><i class="fa fa-edit"></i></a>';
                    htmlData+='<button type="button" onclick="del_rec(\''+data.data[i].id+'\', \'{{ url('/customers/') }}/'+data.data[i].id+'\')" class="btn btn-icon btn-active-light-primary w-30px h-30px deletebtn" data-kt-permissions-table-filter="delete_row"><i class="bi bi-trash"></i></button>';
                    htmlData+='</td>';
                    htmlData+='</tr>';
                }
                $("#get_data").html(htmlData);
                pagination(data.total, data.per_page, data.current_page, data.to ,get_data);
            }
        })
    }
    function edit(id) {
        $("#new_customer").modal();
        $.ajax({
            url: "{{ url('customers') }}/" + id + "/edit",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function (data) {
                $("#form input[name~='id']").val(data.id);
                $("#form input[name~='customer_name']").val(data.customer_name);
                $("#form input[name~='father_name']").val(data.father_name);
                $("#form input[name~='customer_nic']").val(data.customer_nic);
                $("#form input[name~='home_phone_no']").val(data.home_phone_no);
                $("#form input[name~='office_phone_no']").val(data.office_phone_no);
                $("#form input[name~='cell_no']").val(data.cell_no);
                $("#form input[name~='residential_address']").val(data.residential_address);
                $("#form input[name~='postal_address']").val(data.postal_address);
                $("#form input[name~='nextOfKin_name']").val(data.nextOfKin_name);
                $("#form input[name~='nextOfKin_relation']").val(data.nextOfKin_relation);
                $("#form input[name~='nextOfKin_nic']").val(data.nextOfKin_nic);
                $("#form input[name~='nextOfKin_home_phone_no']").val(data.nextOfKin_home_phone_no);
                $("#form input[name~='nextOfKin_office_phone_no']").val(data.nextOfKin_office_phone_no);
                $("#form input[name~='nextOfKin_cell_no']").val(data.nextOfKin_cell_no);
                $("#form input[name~='nextOfKin_permanent_address']").val(data.nextOfKin_permanent_address);
            }
        })
    }
</script>
@endsection
