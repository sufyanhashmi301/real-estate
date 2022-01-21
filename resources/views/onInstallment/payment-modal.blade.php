<!--begin::Modal - Create App-->
<div class="modal fade" id="payment-modal" tabindex="-1" aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-900px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header">
                <!--begin::Modal title-->
                <h2>Installment Details</h2>
                <!--end::Modal title-->
                <!--begin::Close-->

                <!--end::Close-->
            </div>
            <!--end::Modal header-->
            <!--begin::Modal body-->
            <div class="modal-body py-lg-10 px-lg-10">
                <!--begin::Stepper-->
                <div class="stepper stepper-pills stepper-column d-flex flex-column flex-xl-row flex-row-fluid" id="modal_on_installment_stepper">
                    <!--begin::Aside-->
                    <!--begin::Content-->
                    <div class="flex-row-fluid py-lg-5 px-lg-15">
                        <!--begin::Form-->
                        <form id="form" class="form" novalidate="novalidate">
                            <input type="hidden" name="id" value="0">
                            <input type="hidden" name="customer_id" value="0">
                            <!--begin::Step 1-->
                            <div style="display: inherit;" class="current" data-kt-stepper-element="content">
                                    <!--begin::Input group-->
                                    <div class="row">
                                    <div class="col-md-4 fv-row mb-8">
                                        <label class="required fs-6 fw-bold mb-2">Due Date</label>
                                        <input type="text" readonly class="form-control form-control-sm form-control-solid kt_daterangepicker_3" placeholder="Due Date" name="due_date">
                                    </div>
                                    <div class="col-md-4 fv-row mb-8">
                                        <label class="required fs-6 fw-bold mb-2">Due Payment</label>
                                        <input type="text" readonly class="form-control form-control-sm form-control-solid" placeholder="Due Payment" name="due_payment">
                                    </div>
                                    <div class="col-md-4 fv-row mb-8">
                                        <label class="required fs-6 fw-bold mb-2">Status</label>
                                        <select class="form-control form-control-sm form-control-solid" name="status">
                                            <option value="1">Paid</option>
                                            <option value="2">Unpaid</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!--end::Step 1-->
                            <!--begin::Actions-->
                            <div class="d-flex flex-stack pt-10">
                                <!--begin::Wrapper-->
                                <div class="me-2">
                                    <button type="button" class="btn btn-light-primary me-3" data-kt-stepper-action="previous">
                                        <i class="bi bi-arrow-left-short fs-2"></i>
                                        Back
                                    </button>
                                </div>
                                <!--end::Wrapper-->
                                <!--begin::Wrapper-->
                                <div>
                                    <button type="button" onclick="installment_paid()" class="btn btn-primary" data-kt-stepper-action="next">
                                        Save
                                    </button>
                                </div>
                                <!--end::Wrapper-->
                            </div>
                            <!--end::Actions-->
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Stepper-->
            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
<!--end::Modal - Create App-->


