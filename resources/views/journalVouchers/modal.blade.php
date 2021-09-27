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
						<form id="kt_modal_new_target_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" action="#">
							<!--begin::Heading-->
							<div class="mb-13 text-center">
								<!--begin::Title-->
								<h1 class="mb-3">Journal Vouchers</h1>
								<!--end::Title-->
								<!--begin::Description-->
								<!-- <div class="text-muted fw-bold fs-5">If you need more info, please check 
									<a href="#" class="fw-bolder link-primary">Project Guidelines</a>.
								</div> -->
								<!--end::Description-->
							</div>
							<!--end::Heading-->
							<!--begin::Input group-->
							<!--begin::Input group-->
							<div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
								<div class="row g-9 mb-8">
								<div class="col-md-4 fv-row">
								    <label class="required fs-6 fw-bold mb-2">Transaction Date</label>
								    <input class="form-control form-control-solid kt_daterangepicker_3" placeholder="Pick date rage">
								</div>
								<div class="col-md-4 fv-row">
								    <label class="required fs-6 fw-bold mb-2">Posting Date</label>
								    <input class="form-control form-control-solid kt_daterangepicker_3" placeholder="Pick date rage">
								</div>
								<div class="col-md-4 fv-row">
								<div class="col-md-3 fv-row">
								    <label class="required fs-6 fw-bold mb-2">Transaction Date</label>
								    <input class="form-control form-control-solid kt_daterangepicker_3" placeholder="Pick date rage">
								</div>
								<div class="col-md-3 fv-row">
								    <label class="required fs-6 fw-bold mb-2">Posting Date</label>
								    <input class="form-control form-control-solid kt_daterangepicker_3" placeholder="Pick date rage">
								</div>
							</div>
							<div class="row g-9 mb-8">
								<!-- <div class="col-md-4 fv-row">
									<label class="required fs-6 fw-bold mb-2">Branch</label>
									<select class="form-control form-control-solid">
										<option value="">Select Branch...</option>
										<option value="head-branch">Head Office Branch</option>
										<option value="Lahore-branch">Lahore Branch</option>
									</select>
								</div>
								<div class="col-md-4 fv-row">
								</div> -->
								<div class="col-md-3 fv-row">
									<label class="required fs-6 fw-bold mb-2">Back/Cash</label>
									<select class="form-control form-control-solid">
										<option value="">Select A/C...</option>
										<option value="CashInHand">Cash in Hand</option>
										<option value="ABL">Allied Bank</option>
										<option value="MB">Meezan Bank</option>
										<option value="MCB">MCB</option>
										<option value="HBL">HBL</option>
										<option value="UBL">UBL</option>
									</select>
								</div>
								<div class="col-md-4 fv-row">
									<label class="required fs-6 fw-bold mb-2">Payment Type</label>
									<select class="form-control form-control-solid">
										<option value="">Select Payment Type...</option>
										<option value="cash">Cash</option>
										<option value="cheque">Cheque</option>
										<option value="online">Online</option>
										<option value="other">Other</option>
									</select>
								</div>
								<div class="col-md-4 fv-row">
									<label class="required fs-6 fw-bold mb-2">Transaction A/C</label>
									<select class="form-control form-control-solid">
										<option value="">Select Transaction A/C...</option>
=======
								<div class="col-md-3 fv-row">
									<label class="required fs-6 fw-bold mb-2">Payment To</label>
									<select class="form-control form-control-solid">
										<option value="">Select Payment To...</option>
										<option value="landbuilding">Land and Building</option>
										<option value="furniture">Furniture and Fixtures</option>
									</select>
								</div>
								<div class="col-md-4 fv-row">
									<label class="required fs-6 fw-bold mb-2">Amount</label>
									<input type="text" class="form-control form-control-solid" placeholder="Amount" name="receive-amount">
								</div>
								<!-- <div class="col-md-4 fv-row">
									<label class="required fs-6 fw-bold mb-2">Invoices List</label>
									<select class="form-control form-control-solid">
										<option value="">Select Invoice...</option>
									</select>
								</div>
								<div class="col-md-8 fv-row">
									<label class="required fs-6 fw-bold mb-2">Narration</label>
									<input type="text" class="form-control form-control-solid" placeholder="Narration" name="narration ">
								</div>
								<div class="col-md-4 fv-row">
									<label class="required fs-6 fw-bold mb-2">Dr Amount</label>
									<input type="text" class="form-control form-control-solid" placeholder="Dr Amount" name="drAmmount">
								</div>
								<div class="col-md-4 fv-row">
									<label class="required fs-6 fw-bold mb-2">Cr Amount</label>
									<input type="text" class="form-control form-control-solid" placeholder="Cr Amount" name="crAmmount">
								</div>
								<div class="col-md-4 fv-row">
									<label class="required fs-6 fw-bold mb-2">Total Dr</label>
									<input type="text" class="form-control form-control-solid" placeholder="Total Dr" name="totalDr">
								</div>
								<div class="col-md-4 fv-row">
									<label class="required fs-6 fw-bold mb-2">Total Cr</label>
									<input type="text" class="form-control form-control-solid" placeholder="Total Dr" name="totalCr">
								</div>
								<div class="col-md-4 fv-row">
									<label class="fs-6 fw-bold mb-2">Cheque No.</label>
									<input type="text" class="form-control form-control-solid" placeholder="Cheque No." name="chequeNo">
								</div>
								<div class="col-md-4 fv-row">
								</div> -->
								<div class="fv-row">
									<label class="required fs-6 fw-bold mb-2">Particulars</label>
									<textarea type="text" rows="3" class="form-control form-control-solid" placeholder="Particulars" name="particulars"></textarea>
								</div>
								<!-- <div class="col-md-4 fv-row">
									<label class="fs-6 fw-bold mb-2">Balance</label>
									<input type="text" class="form-control form-control-solid" placeholder="Balance" name="balance">
								</div> -->
								
								<!-- <div class="col-md-4 fv-row">
									<label class="fs-6 fw-bold mb-2">Cheque No.</label>
									<input type="text" class="form-control form-control-solid" placeholder="Cheque No." name="chequeNo">
								</div> -->
								<!-- <div class="col-md-4 fv-row">
>>>>>>> 8d5fe30246ccd1677b127c1e9100fd2d502505d9
									<label class="fs-6 fw-bold mb-2">Currency Type</label>
									<select class="form-control form-control-solid">
										<option value="">Select Currency Type...</option>
										<option value="us">US Dollar</option>
										<option value="euro">Euro</option>
										<option value="saudi">Saudi Riyal</option>
										<option value="uae">UAE Dirham</option>
									</select>
<<<<<<< HEAD
								</div>
								<div class="col-md-4 fv-row">
=======
								</div> -->
								<!-- <div class="col-md-4 fv-row">
>>>>>>> 8d5fe30246ccd1677b127c1e9100fd2d502505d9
									<label class="fs-6 fw-bold mb-2">Conversion Rate</label>
									<input type="text" class="form-control form-control-solid" placeholder="Conversion Rate" name="ConversionRate">
								</div>
								<div class="col-md-4 fv-row">
<<<<<<< HEAD
									<label class="fs-6 fw-bold mb-2">Manaul Jv No</label>
									<input type="text" class="form-control form-control-solid" placeholder="Manaul Jv No" name="manualJvNo">
								</div>
=======
									<label class="fs-6 fw-bold mb-2">Manual Receipt</label>
									<input type="text" class="form-control form-control-solid" placeholder="Manual Receipt No" name="manualReceiptNo">
								</div> -->
							</div>
								
							</div>
							<!--end::Input group-->

							<!--begin::Actions-->
							<div class="text-center">
								<button type="reset" id="kt_modal_new_target_cancel" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</button>
								<button type="submit" id="kt_modal_new_target_submit" class="btn btn-primary">
								<span class="indicator-label">Submit</span>
								<span class="indicator-progress">Please wait... 
								<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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