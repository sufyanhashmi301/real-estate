@extends('layouts.app')

@section('title', __('On Installment'))

@section('content')

<!--begin::Toolbar-->
<div class="toolbar" id="kt_toolbar">
	<!--begin::Container-->
	<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">

		<!--begin::Page title-->
		<div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
			<!--begin::Title-->
			<h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">On Installment</h1>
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
				<li class="breadcrumb-item text-dark">On Installment</li>
				<!--end::Item-->
			</ul>
			<!--end::Title-->
		</div>
		<!--end::Page title-->

		<!--begin::Actions-->
		<div class="d-flex align-items-center py-1">
			<!--begin::Button-->
			<a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal_on_installment" id="kt_toolbar_primary_button">Create</a>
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
						<input type="text" data-kt-customer-table-filter="search" class="form-control form-control-sm form-control-solid w-250px ps-15" placeholder="Search" />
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
							<th class="w-10px pe-2">#</th>
							<th class="min-w-125px">Customer Name</th>
							<th class="min-w-125px">Property</th>
							<th class="min-w-125px">Instalment Plan</th>
							<th class="min-w-125px">Created Date</th>
							<th class="text-end min-w-70px">Actions</th>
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

@include('onInstallment.modal')

@endsection

@section('scripts')

<script src="{{asset('js/installment-step-form.js')}}"></script>
<script>
    $(document).ready(function () {

        // Customer select
        $('#sel_customer').change(function(){

            // Customer Id
            var id = $(this).val();

            // AJAX request
            $.ajax({
                url: 'getCustomer/' + id,
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                type: 'POST',
                dataType: 'json',
                success: function(customer){
                    $("#form input[name~='customer_cnic']").val(customer.customer_nic);
                    $("#form input[name~='customer_address']").val(customer.residential_address);
                }
            });
        });

        // Property select
        $('#sel_property').change(function(){

            // Property Id
            var id = $(this).val();

            var property_price ;

            // AJAX request
            $.ajax({
                url: 'getProperty/' + id,
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                type: 'POST',
                dataType: 'json',
                success: function(property){
                    $("#form input[name~='property_size']").val(property.plot_size_id);
                    $("#form input[name~='property_price']").val(property.property_price);
                }
            });
        });

        // Installment plan select
        $('#sel_plan').change(function(){

            // Plan Id
            var id = $(this).val();

            // AJAX request
            $.ajax({
                url: 'getInstallmentPlan/' + id,
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                type: 'POST',
                dataType: 'json',
                success: function(plan){
                    $("#form input[name~='booking_fee']").val(plan.booking_fee);
                    $("#form input[name~='member_fee']").val(plan.member_fee);
                    $("#form input[name~='down_payment']").val(plan.down_payment);
                    $("#form input[name~='allotment_fee']").val(plan.allotment_fee);
                    $("#form input[name~='registry_fee']").val(plan.registry_fee);
                    $("#form input[name~='annual_charges']").val(plan.annual_charges);
                    $("#form input[name~='total_installments']").val(plan.total_months);

                    //installment calculation
                    var pp=$("#pp").val();
                    $("#booking_fee").val(Number(plan.booking_fee)*Number(pp)/100);
                    $("#member_fee").val(Number(plan.member_fee)*Number(pp)/100);
                    $("#down_payment").val(Number(plan.down_payment)*Number(pp)/100);
                    $("#allotment_fee").val(Number(plan.allotment_fee)*Number(pp)/100);
                    $("#registry_fee").val(Number(plan.registry_fee)*Number(pp)/100);
                    $("#annual_charges").val(Number(plan.annual_charges)*Number(pp)/100);


                    var annual = $("#annual_charges").val();
                    var total_years = Number(plan.total_months)/12;
                    var total_annual = annual*total_years;

                    var booking_fee = $("#booking_fee").val();
                    var member_fee = $("#member_fee").val();
                    var down_payment = $("#down_payment").val();
                    var allotment_fee = $("#allotment_fee").val();
                    var registry_fee = $("#registry_fee").val();
                    var total_months = $("#total_months").val();

                    var total_charges = Number(total_annual)+Number(booking_fee)+Number(member_fee)+Number(down_payment)+Number(allotment_fee)+Number(registry_fee);
                    var remaing_ammount = Number(pp)-Number(total_charges);
                    var monthly_installment = remaing_ammount/total_months;
                    $("#monthly_installment").val(monthly_installment);


                }
            });
        });

    });

    function add_new() {
        $("#form input[name~='id']").val(0);
        document.getElementById("form").reset();
    }
    function save_rec() {
        $.ajax({
            url:"{{ route('on-installment.store') }}",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            type:"POST",
            dataType:"JSON",
            data:$("#form").serialize(),
            success:function (data) {
                $("#form input[name~='id']").val(0);
                toastr.success('Operation Successfully..');
                document.getElementById("form").reset();
                $("#modal_on_installment").modal('hide');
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
    get_data(1);
    function get_data(page){
        $.ajax({
            url:"{{ url('get-on-installment') }}?page="+page,
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            type:"POST",
            dataType:"JSON",
            success:function (data) {
                htmlData='';
                for(i in data.data){
                    htmlData+='<tr id="'+data.data[i].id+'">';
                    htmlData+='<td>'+(Number(i)+1)+'</td>';
                    htmlData+='<td><a href="view.html" class="text-gray-800 text-hover-primary mb-1">'+data.data[i].customer.customer_name+'</a></td>';
                    htmlData+='<td>'+data.data[i].property.property_name+'</td>';
                    htmlData+='<td>'+data.data[i].plan.plan_title+'</td>';
                    htmlData+='<td>'+data.data[i].created_at+'</td>';
                    htmlData+='<td class="text-end">';
                    htmlData+='<a href="on-installment/'+data.data[i].id+'" class="btn btn-icon btn-active-light-primary w-30px h-30px" data-kt-permissions-table-filter="view_row"><i class="bi bi-eye"></i></a>';
                    htmlData+='<a class="btn btn-icon btn-active-light-primary w-30px h-30px" href="javascript:void(0)" onclick="edit('+data.data[i].id+')" data-bs-toggle="modal" data-bs-target="#kt_modal_on_cash"><i class="fa fa-edit"></i></a>';
                    htmlData+='<button type="button" onclick="del_rec(\''+data.data[i].id+'\', \'{{ url('/on-cash/') }}/'+data.data[i].id+'\')" class="btn btn-icon btn-active-light-primary w-30px h-30px deletebtn" data-kt-permissions-table-filter="delete_row"><i class="bi bi-trash"></i></button>';
                    htmlData+='</td>';
                    htmlData+='</tr>';
                }
                $("#get_data").html(htmlData);
                //pagination(data.total, data.per_page, data.current_page, data.to ,get_data);
            }
        })
    }
    function edit(id) {
        $("#modal_on_installment").modal();
        $.ajax({
            url: "{{ url('on-installment') }}/" + id + "/edit",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function (data) {
                $("#form input[name~='id']").val(data.id);
                $("#form input[name~='select_customer_id']").val(data.select_customer_id);
                $("#form input[name~='select_property_id']").val(data.select_property_id);
                $("#form input[name~='select_fileno_id']").val(data.select_fileno_id);
                $("#form input[name~='select_plotno_id']").val(data.select_plotno_id);
                $("#form input[name~='registry_fee']").val(data.registry_fee);
                $("#form input[name~='agents']").val(data.agents);
                $("#form input[name~='target_details']").val(data.target_details);
            }
        })
    }
</script>

@endsection
