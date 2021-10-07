		<!--begin::Modal - Invite Friends-->
		<div class="modal fade" id="new_property" tabindex="-1" aria-hidden="true">
			<!--begin::Modal dialog-->
			<div class="modal-dialog mw-650px">
				<div class="modal-content rounded">
					<!--begin::Modal header-->
					<div class="modal-header pt-2 pb-0 border-0 justify-content-end">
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
						<form id="form" class="form fv-plugins-bootstrap5 fv-plugins-framework">
                            <input type="hidden" name="id" value="0">
							<!--begin::Heading-->
							<div class="mb-13 text-center">
								<!--begin::Title-->
								<h1 class="mb-3">Property</h1>
								<!--end::Title-->
								<!--begin::Description-->
								<div class="text-muted fw-bold fs-5">
                                    Please fill in all the required fields.
								</div>
								<!--end::Description-->
							</div>
							<!--end::Heading-->
                            <!--begin::Input group-->
                            <div class="row g-9 mb-8">
                                <div class="col-md-12 fv-row">
                                    <!--begin::Label-->
                                    <label class="required fs-7 fw-bold mb-2">Property Name</label>
                                    <!--end::Label-->
                                    <input type="text" class="form-control form-control-sm form-control-solid" placeholder="Enter Property Name" name="property_name">
                                </div>
                            </div>
                            <!--end::Input group-->
							<!--begin::Input group-->
							<div class="row g-9 mb-8">
								<!--begin::Col-->
								<div class="col-md-6 fv-row">
									<label class="required fs-7 fw-bold mb-2">Project Name</label>
									<select class="form-select form-select-sm form-select-solid" aria-label="Select example" name="project_id">
										<option>Select...</option>
										{!! App\Models\Project::dropdown() !!}
									</select>
								</div>
								<!--end::Col--><!--begin::Col-->
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-7 fw-bold mb-2">Property Type</label>
                                    <select class="form-select form-select-sm form-select-solid" aria-label="Select example" name="property_type_id">
                                        <option>Select...</option>
                                        {!! App\Models\PropertyType::dropdown() !!}
                                    </select>
                                </div>
                                <!--end::Col-->
							</div>
							<!--begin::Input group-->
							<div class="row g-9 mb-8">
								<!--begin::Col-->
								<div class="col-md-6 fv-row">
									<label class="required fs-7 fw-bold mb-2">Property Block</label>
									<select class="form-select form-select-sm form-select-solid" aria-label="Select example" name="property_block_id">
										<option>Select...</option>
										{!! App\Models\Block::dropdown() !!}
									</select>
								</div>
								<!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-7 fw-bold mb-2">Plot Size</label>
                                    <select class="form-select form-select-sm form-select-solid" aria-label="Select example" name="plot_size_id">
                                        <option>Select...</option>
                                        {!! App\Models\PlotSize::dropdown() !!}
                                    </select>
                                </div>
                                <!--end::Col-->
							</div>
							<!--end::Input group-->
							<!--begin::Input group-->
							<div class="row g-9 mb-8">
								<!--begin::Col-->
								<div class="col-md-6 fv-row">
									<label class="required fs-7 fw-bold mb-2">Qty</label>
									<input type="text" class="form-control form-control-sm form-control-solid" placeholder="Enter Property Qty" name="qty">
								</div>
								<!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-7 fw-bold mb-2">Property Price</label>
                                    <input type="text" class="form-control form-control-sm form-control-solid" placeholder="Enter Property Price" name="property_price">
                                </div>
                                <!--end::Col-->
							</div>
							<!--end::Input group-->
							<!--begin::Input group-->
							<div class="d-flex flex-column mb-8">
								<label class="fs-7 fw-bold mb-2">Property Details</label>
								<textarea class="form-control form-control-sm form-control-solid" rows="3" name="property_desc" placeholder="Type Project Details"></textarea>
							</div>
							<!--end::Input group-->
							<!--begin::Actions-->
							<div class="text-center">
								<button type="reset" id="kt_modal_new_target_cancel" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" onclick="save_rec()">Submit</button>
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
