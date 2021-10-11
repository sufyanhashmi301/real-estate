		<!--begin::Modal - Invite Friends-->
		<div class="modal fade" id="kt_modal_projects" tabindex="-1" aria-hidden="true">
			<!--begin::Modal dialog-->
			<div class="modal-dialog mw-650px">
				<div class="modal-content rounded">
					<!--begin::Modal header-->
					<div class="modal-header pb-0 border-0 justify-content-end">
						<!--begin::Close-->
						<div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
							<!--begin::Svg Icon | path: icons/duotone/Navigation/Close.svg-->
							<span class="svg-icon svg-icon-1">
								<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
									<g transform="translate(12.000000, 12.000000) rotate(-45.000000) translate(-12.000000, -12.000000) translate(4.000000, 4.000000)" fill="#000000">
										<rect fill="#000000" x="0" y="7" width="16" height="2" rx="1"></rect>
										<rect fill="#000000" opacity="0.5" transform="translate(8.000000, 8.000000) rotate(-270.000000) translate(-8.000000, -8.000000)" x="0" y="7" width="16" height="2" rx="1"></rect>
									</g>
								</svg>
							</span>
							<!--end::Svg Icon-->
						</div>
						<!--end::Close-->
					</div>
					<!--begin::Modal header-->
					<!--begin::Modal body-->
					<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
						<!--begin:Form-->
						<form id="kt_modal_new_target_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" action="#">
							<!--begin::Heading-->
							<div class="mb-13 text-center">
								<!--begin::Title-->
								<h1 class="mb-3">Create New Project</h1>
								<!--end::Title-->
								<!--begin::Description-->
								<div class="text-muted fw-bold fs-5">
                                    Please fill in all the required fields.
								</div>
								<!--end::Description-->
							</div>
							<!--end::Heading-->
							<!--begin::Input group-->
							<div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
								<!--begin::Label-->
                                <label class="required fs-7 fw-bold mb-2">Project Name</label>
								<!--end::Label-->
								<input type="text" class="form-control form-control-sm form-control-solid project_name" placeholder="Enter Project Name">
								<div class="fv-plugins-message-container invalid-feedback"></div>
							</div>
							<!--end::Input group-->
							<!--begin::Input group-->
							<div class="row g-9 mb-8">
								<!--begin::Col-->
								<div class="col-md-6 fv-row">
									<label class="required fs-7 fw-bold mb-2">Project Type</label>
									<select class="form-select form-select-sm form-select-solid project_type" aria-label="Select example">
										<option>Select...</option>
										{!! App\Models\ProjectType::dropdown() !!}
									</select>
								</div>
								<!--end::Col-->
								<!--begin::Col-->
								<div class="col-md-6 fv-row">
									<label class="required fs-7 fw-bold mb-2">Project Location</label>
									<!--begin::Input-->
									<input type="text" class="form-control form-control-sm form-control-solid project_location" placeholder="Enter Project Location">
									<div class="fv-plugins-message-container invalid-feedback"></div>
									<!--end::Input-->
								</div>
								<!--end::Col--><!--begin::Col-->
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-7 fw-bold mb-2">Total Land</label>
                                    <!--begin::Input-->
                                    <input type="text" class="form-control form-control-sm form-control-solid project_land" id="project_land" placeholder="Enter Project Land">
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-7 fw-bold mb-2">Total Value</label>
                                    <!--begin::Input-->
                                    <input type="text" class="form-control form-control-sm form-control-solid project_value" id="project_value" placeholder="Enter Project Value">
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
							</div>
							<!--end::Input group-->
							<!--begin::Input group-->
							<div class="d-flex flex-column mb-8">
								<label class="fs-7 fw-bold mb-2">Project Details</label>
								<textarea class="form-control form-control-sm form-control-solid project_desc" rows="3" placeholder="Type Project Details"></textarea>
							</div>
							<!--end::Input group-->
							<!--begin::Actions-->
							<div class="text-center">
								<button type="reset" id="kt_modal_new_target_cancel" class="btn btn-sm btn-light me-3" data-bs-dismiss="modal">Cancel</button>
								<button type="submit" id="kt_modal_new_target_submit" class="btn btn-sm btn-primary add_project">Submit
								</button>
							</div>
							<!--end::Actions-->
							<div></div>
						</form>
						<!--end:Form-->
					</div>
					<!--end::Modal body-->
				</div>
			</div>
			<!--end::Modal dialog-->
		</div>
		<!--end::Modal - Invite Friend-->

		<!--begin::Modal - Invite Friends-->
		<div class="modal fade" id="edit_project" tabindex="-1" aria-hidden="true">
			<!--begin::Modal dialog-->
			<div class="modal-dialog mw-650px">
				<div class="modal-content rounded">
					<!--begin::Modal header-->
					<div class="modal-header pb-0 border-0 justify-content-end">
						<!--begin::Close-->
						<div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
							<!--begin::Svg Icon | path: icons/duotone/Navigation/Close.svg-->
							<span class="svg-icon svg-icon-1">
								<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
									<g transform="translate(12.000000, 12.000000) rotate(-45.000000) translate(-12.000000, -12.000000) translate(4.000000, 4.000000)" fill="#000000">
										<rect fill="#000000" x="0" y="7" width="16" height="2" rx="1"></rect>
										<rect fill="#000000" opacity="0.5" transform="translate(8.000000, 8.000000) rotate(-270.000000) translate(-8.000000, -8.000000)" x="0" y="7" width="16" height="2" rx="1"></rect>
									</g>
								</svg>
							</span>
							<!--end::Svg Icon-->
						</div>
						<!--end::Close-->
					</div>
					<!--begin::Modal header-->
					<!--begin::Modal body-->
					<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
						<!--begin:Form-->
						<form id="kt_modal_new_target_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" action="">
							<input type="hidden" id="project_id" />
							<!--begin::Heading-->
							<div class="mb-13 text-center">
								<!--begin::Title-->
								<h1 class="mb-3">Edit Project</h1>
								<!--end::Title-->
								<!--begin::Description-->
								<div class="text-muted fw-bold fs-5">
                                    Please fill in all the required fields.
								</div>
								<!--end::Description-->
							</div>
							<!--end::Heading-->
							<!--begin::Input group-->
							<div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
								<!--begin::Label-->
                                <label class="required fs-7 fw-bold mb-2">Project Name</label>
								<!--end::Label-->
								<input type="text" class="form-control form-control-sm form-control-solid" id="project_name" placeholder="Enter Project Name">
								<div class="fv-plugins-message-container invalid-feedback"></div>
							</div>
							<!--end::Input group-->
							<!--begin::Input group-->
							<div class="row g-9 mb-8">
								<!--begin::Col-->
								<div class="col-md-6 fv-row">
									<label class="required fs-7 fw-bold mb-2">Project Type</label>
									<select class="form-select form-select-sm form-select-solid" id="project_type" aria-label="Select example">
										<option>Select...</option>
                                        {!! App\Models\ProjectType::dropdown() !!}
									</select>
								</div>
								<!--end::Col-->
								<!--begin::Col-->
								<div class="col-md-6 fv-row">
									<label class="required fs-7 fw-bold mb-2">Project Location</label>
									<!--begin::Input-->
									<input type="text" class="form-control form-control-sm form-control-solid" id="project_location" placeholder="Enter Project Location">
									<div class="fv-plugins-message-container invalid-feedback"></div>
									<!--end::Input-->
								</div>
								<!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-7 fw-bold mb-2">Total Land</label>
                                    <!--begin::Input-->
                                    <input type="text" class="form-control form-control-sm form-control-solid" id="project_land" placeholder="Enter Project Land">
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-7 fw-bold mb-2">Total Value</label>
                                    <!--begin::Input-->
                                    <input type="text" class="form-control form-control-sm form-control-solid" id="project_value" placeholder="Enter Project Value">
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
							</div>
							<!--end::Input group-->
							<!--begin::Input group-->
							<div class="d-flex flex-column mb-8">
								<label class="fs-7 fw-bold mb-2">Project Details</label>
								<textarea class="form-control form-control-sm form-control-solid" id="project_desc" rows="3" placeholder="Type Project Details"></textarea>
							</div>
							<!--end::Input group-->
							<!--begin::Actions-->
							<div class="text-center">
								<button type="reset" id="kt_modal_new_target_cancel" class="btn btn-sm btn-light me-3" data-bs-dismiss="modal">Cancel</button>
								<button type="submit" id="kt_modal_new_target_submit" class="btn btn-sm btn-primary update_project">Update
								</button>
							</div>
							<!--end::Actions-->
							<div></div>
						</form>
						<!--end:Form-->
					</div>
					<!--end::Modal body-->
				</div>
			</div>
			<!--end::Modal dialog-->
		</div>
		<!--end::Modal - Invite Friend-->

		<div class="modal fade" id="DeleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Delete Project Data</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<h4>Confirm to Delete Data ?</h4>
						<input type="hidden" id="deleteing_id">
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
						<button type="button" class="btn btn-sm btn-primary delete_project">Yes Delete</button>
					</div>
				</div>
			</div>
		</div>
