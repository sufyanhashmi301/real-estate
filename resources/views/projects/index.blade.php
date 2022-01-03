@extends('layouts.app')

@section('title', __('Projects'))

@section('content')

<!--begin::Toolbar-->
<div class="toolbar" id="kt_toolbar">
	<!--begin::Container-->
	<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">

		<!--begin::Page title-->
		<div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
			<!--begin::Title-->
			<h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Projects</h1>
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
				<li class="breadcrumb-item text-dark">Projects</li>
				<!--end::Item-->
			</ul>
			<!--end::Title-->
		</div>
		<!--end::Page title-->

		<!--begin::Actions-->
		<div class="d-flex align-items-center py-1">
			<!--begin::Button-->
			<a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_projects" id="kt_toolbar_primary_button">Create</a>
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
						<input type="text" data-kt-customer-table-filter="search" class="form-control form-control-sm form-control-solid w-250px ps-15" placeholder="Search Projects" />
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
							<th class="min-w-125px">Project Name</th>
							<th class="min-w-125px">Project Type</th>
							<th class="min-w-125px">Location</th>
                            <th class="min-w-125px">Project Land</th>
                            <th class="min-w-125px">Project Value</th>
							<th class="min-w-125px">Created Date</th>
							<th class="text-end min-w-70px">Actions</th>
						</tr>
						<!--end::Table row-->
					</thead>
					<!--end::Table head-->
					<!--begin::Table body-->
					<tbody class="fw-bold text-gray-600">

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

@section('scripts')

<script>
    $(document).ready(function () {

        fetchproject();

        function fetchproject() {
            $.ajax({
                type: "GET",
                url: "fetch-projects",
                dataType: "json",
                success: function (response) {
                    // console.log(response);
                    $('tbody').html("");
                    $.each(response.projects, function (key, item) {
                        $('tbody').append('<tr>\
                            <td>' + item.project_name + '</td>\
                            <td>' + item.project_type + '</td>\
                            <td>' + item.project_location + '</td>\
                            <td>' + item.project_land + '</td>\
                            <td>' + item.project_value + '</td>\
                            <td>' + item.created_at + '</td>\
                            <td class="text-end"><button type="button" value="' + item.id + '" class="btn btn-icon btn-active-light-primary w-30px h-30px editbtn" data-kt-permissions-table-filter="edit_row"><i class="bi bi-eye"></i></button><button type="button" value="' + item.id + '" class="btn btn-icon btn-active-light-primary w-30px h-30px editbtn" data-kt-permissions-table-filter="edit_row"><i class="bi bi-pencil-square"></i></button><button type="button" value="' + item.id + '" class="btn btn-icon btn-active-light-primary w-30px h-30px deletebtn" data-kt-permissions-table-filter="delete_row"><i class="bi bi-trash"></i></button></td>\
                        \</tr>');
                    });
                }
            });
        }

		$(document).on('click', '.add_project', function (e) {
            e.preventDefault();

            $(this).text('Sending..');

            var data = {
                'project_name': $('.project_name').val(),
                'project_type': $('.project_type').val(),
                'project_location': $('.project_location').val(),
                'project_land': $('.project_land').val(),
                'project_value': $('.project_value').val(),
                'project_desc': $('.project_desc').val(),
            }

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: "projects",
                data: data,
                dataType: "json",
                success: function (response) {
                    // console.log(response);
                    if (response.status == 400) {
                        $('#save_msgList').html("");
                        $('#save_msgList').addClass('alert alert-danger');
                        $.each(response.errors, function (key, err_value) {
                            $('#save_msgList').append('<li>' + err_value + '</li>');
                        });
                        $('.add_project').text('Save');
                    } else {
                        $('#save_msgList').html("");
                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('#kt_modal_projects').find('input').val('');
                        $('.add_project').text('Save');
                        $('#kt_modal_projects').modal('hide');
                        fetchproject();
                    }
                }
            });

        });

        $(document).on('click', '.editbtn', function (e) {
            e.preventDefault();
            var project_id = $(this).val();
            // alert(project_id);
            $('#edit_project').modal('show');
            $.ajax({
                type: "GET",
                url: "edit-project/" + project_id,
                success: function (response) {
                    if (response.status == 404) {
                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('#edit_project').modal('hide');
                    } else {
                        // console.log(response.project.name);
                        $('#project_name').val(response.project.project_name);
                        $('#project_type').val(response.project.project_type);
                        $('#project_location').val(response.project.project_location);
                        $('#project_desc').val(response.project.project_desc);
                        $('#project_id').val(project_id);
                    }
                }
            });
            $('.btn-close').find('input').val('');

        });

        $(document).on('click', '.update_project', function (e) {
            e.preventDefault();

            $(this).text('Updating..');
            var id = $('#project_id').val();
            // alert(id);

            var data = {
                'project_name': $('#project_name').val(),
                'project_type': $('#project_type').val(),
                'project_location': $('#project_location').val(),
                'project_land': $('#project_land').val(),
                'project_value': $('#project_value').val(),
                'project_desc': $('#project_desc').val(),
            }

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "PUT",
                url: "update-project/" + id,
                data: data,
                dataType: "json",
                success: function (response) {
                    // console.log(response);
                    if (response.status == 400) {
                        $('#update_msgList').html("");
                        $('#update_msgList').addClass('alert alert-danger');
                        $.each(response.errors, function (key, err_value) {
                            $('#update_msgList').append('<li>' + err_value +
                                '</li>');
                        });
                        $('.update_project').text('Update');
                    } else {
                        $('#update_msgList').html("");

                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('#edit_project').find('input').val('');
                        $('.update_project').text('Update');
                        $('#edit_project').modal('hide');
                        fetchproject();
                    }
                }
            });

        });


        $(document).on('click', '.deletebtn', function () {
            var project_id = $(this).val();
            $('#DeleteModal').modal('show');
            $('#deleteing_id').val(project_id);
        });

        $(document).on('click', '.delete_project', function (e) {
            e.preventDefault();

            $(this).text('Deleting..');
            var id = $('#deleteing_id').val();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "DELETE",
                url: "delete-project/" + id,
                dataType: "json",
                success: function (response) {
                    // console.log(response);
                    if (response.status == 404) {
                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('.delete_project').text('Yes Delete');
                    } else {
                        $('#success_message').html("");
                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('.delete_project').text('Yes Delete');
                        $('#DeleteModal').modal('hide');
                        fetchproject();
                    }
                }
            });
        });

	});
</script>

@endsection
