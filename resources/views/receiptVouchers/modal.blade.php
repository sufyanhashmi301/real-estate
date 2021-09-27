		<!--begin::Modal - Invite Friends-->
		<div class="modal fade" id="kt_modal_property_types" tabindex="-1" aria-hidden="true">
			<!--begin::Modal dialog-->
			<div class="modal-dialog modal-xl">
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
						<form id="form" class="form fv-plugins-bootstrap5 fv-plugins-framework" action="#">
							<input type="hidden" name="id" value="0">
							<!--begin::Heading-->
							<div class="mb-13 text-center">
								<!--begin::Title-->
								<h1 class="mb-3">Receipt Vouchers</h1>						
								<!--end::Title-->
							</div>
							<!--end::Heading-->
							<!--begin::Input group-->
							<div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
								<div class="row g-9 mb-8">
								<div class="col-md-3 fv-row">
								    <label class="required fs-6 fw-bold mb-2">Transaction Date</label>
								    <input name="trans_date" class="form-control form-control-solid kt_daterangepicker_3" placeholder="Trans Date">
								</div>
								<div class="col-md-3 fv-row">
								    <label class="required fs-6 fw-bold mb-2">Posting Date</label>
								    <input name="posting_date" class="form-control form-control-solid kt_daterangepicker_3" placeholder="Posting Date">
								</div>
							</div>
							<div class="row g-9 mb-8">
								<div class="col-md-3 fv-row">
									<label class="required fs-6 fw-bold mb-2">Back/Cash</label>
									<select class="form-control form-control-solid" name="payment_in">
										<option value="">Select A/C...</option>
										{!! App\Models\TransactionAccount::dropdown() !!}
									</select>
								</div>
								<div class="col-md-3 fv-row">
									<label class="required fs-6 fw-bold mb-2">Payment Type</label>
									<select class="form-control form-control-solid" name="payment_type">
										<option value="">Select Payment Type...</option>
										{!! App\Helpers\Account::payment_type() !!}
									</select>
								</div>
								<div class="col-md-3 fv-row">
									<label class="required fs-6 fw-bold mb-2">Payment To</label>
									<select class="form-control form-control-solid" name="payment_from">
										<option value="">Select Payment To...</option>
										{!! App\Models\TransactionAccount::dropdown() !!}
									</select>
								</div>
								<div class="col-md-3 fv-row">
									<label class="required fs-6 fw-bold mb-2">Amount</label>
									<input type="text" class="form-control form-control-solid" placeholder="Amount" name="amount">
								</div>
								<!-- <div class="col-md-4 fv-row">
									<label class="required fs-6 fw-bold mb-2">Invoices List</label>
									<select class="form-control form-control-solid">
										<option value="">Select Invoice...</option>
									</select>
								</div> -->
								<div class="fv-row">
									<label class="required fs-6 fw-bold mb-2">Particulars</label>
									<textarea type="text" rows="3" class="form-control form-control-solid" placeholder="Particulars" name="narration"></textarea>
								</div>
							</div>
								
							</div>
							<!--end::Input group-->

							<!--begin::Actions-->
							<div class="text-center">
								<button type="reset" id="kt_modal_new_target_cancel" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</button>
								<button type="button" onclick="save_rec()" id="kt_modal_new_target_submit" class="btn btn-primary">
								<span class="indicator-label">Submit</span>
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