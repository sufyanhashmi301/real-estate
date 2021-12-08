<!--begin::Modal - Invite Friends-->
<div class="modal fade" id="add-installment" tabindex="-1" aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-md">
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
                    <div class="mb-10 text-center">
                        <!--begin::Title-->
                        <h1 class="mb-3">Pay Installment</h1>
                        <!--end::Title-->
                    </div>
                    <!--end::Heading-->
                    <!--begin::Input group-->
                    <div class="d-flex flex-column fv-row fv-plugins-icon-container">
                        <div class="row g-9 mb-5">
                            <div class="col-md-12 fv-row">
                                <label class="required fs-7 fw-bold mb-2">Installment Amount</label>
                                <input type="text" class="form-control form-control-sm form-control-solid" placeholder="25,300" readonly>
                            </div>
                            <div class="col-md-12 fv-row">
                                <label class="required fs-7 fw-bold mb-2">Other Amount</label>
                                <div class="mb-5">
                                    <div class="form-check form-check-custom form-check-solid me-10">
                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckbox30">
                                        <label class="form-check-label" for="flexCheckbox30">Annual charges</label>
                                    </div>
                                </div>
                                <div class="mb-5">
                                    <div class="form-check form-check-custom form-check-solid me-10">
                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckbox40">
                                        <label class="form-check-label" for="flexCheckbox40">Allotment charges</label>
                                    </div>
                                </div>
                                <div class="mb-5">
                                    <div class="form-check form-check-custom form-check-solid me-10">
                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckbox50">
                                        <label class="form-check-label" for="flexCheckbox50">Registry charges</label>
                                    </div>
                                </div>
                            </div>
                        </div>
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
</div>
