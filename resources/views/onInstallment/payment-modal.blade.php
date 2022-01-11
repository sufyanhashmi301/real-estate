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
                        <form class="form" novalidate="novalidate" id="form">
                            <!--begin::Step 1-->

                            <div style="display: inherit;" class="current" data-kt-stepper-element="content">
                                <input type="hidden" name="id" value="0">
                                
                                    <!--begin::Input group-->
                                    <div class="row">
                                    <div class="col-md-4 fv-row mb-8">
                                        <label class="required fs-6 fw-bold mb-2">Due Date</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid date" placeholder="Due Date" name="due_date">
                                    </div>
                                    <div class="col-md-4 fv-row mb-8">
                                        <label class="required fs-6 fw-bold mb-2">Due Payment</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid" placeholder="Due Payment" name="due_payment">
                                    </div>
                                    <div class="col-md-4 fv-row mb-8">
                                        <label class="required fs-6 fw-bold mb-2">Status</label>
                                        <select class="form-control form-control-sm form-control-solid" name="status">
                                            <option>Choose...</option>
                                            <option value="1">Paid</option>
                                            <option value="2">Unpaid</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!--end::Step 1-->
                            <!--begin::Step 2-->
                            <div data-kt-stepper-element="content">
                                <div class="w-100">
                                    <!--begin::Input group-->
                                    <div class="fv-row mb-8">
                                        <label class="required fs-6 fw-bold mb-2">Select Property</label>
                                        <select class="form-select form-select-sm form-select-solid" id="sel_property" name="property_id" data-control="select2" data-placeholder="Select property">
                                            <option></option>
                                            {!! App\Models\Property::dropdown() !!}
                                        </select>
                                    </div>
                                    <div class="row g-9 mb-8">
                                        <!--begin::Col-->
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2">Property Size</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" placeholder="Property Size" name="property_size" readonly>
                                        </div>
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2">Property Price</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" id="pp" placeholder="Property Price" name="property_price" readonly>
                                        </div>
                                    </div>
                                    <div class="row g-9 mb-8">
                                        <!--begin::Col-->
                                        <div class="col-md-6 fv-row">
                                            <label class="required fs-6 fw-bold mb-2">Plot No.</label>
                                            <select class="form-select form-select-sm form-select-solid" name="fileno_id" data-control="select2" data-placeholder="Select Plot No.">
                                                <option></option>
                                                {!! App\Models\PlotNumber::dropdown() !!}
                                            </select>
                                        </div>
                                        <div class="col-md-6 fv-row">
                                            <label class="required fs-6 fw-bold mb-2">File No.</label>
                                            <select class="form-select form-select-sm form-select-solid" name="plotno_id" data-control="select2" data-placeholder="Select File No.">
                                                <option></option>
                                                {!! App\Models\FileNumber::dropdown() !!}
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Step 2-->
                            <!--begin::Step 3-->
                            <div data-kt-stepper-element="content">
                                <div class="w-100">
                                    <div class="fv-row mb-8">
                                        <label class="required fs-6 fw-bold mb-2">Installment Plan</label>
                                        <select class="form-select form-select-sm form-select-solid" id="sel_plan" name="installment_plan_id" data-control="select2" data-placeholder="Select installment plan">
                                            <option></option>
                                            {!! App\Models\PaymentPlan::dropdown() !!}
                                        </select>
                                    </div>
                                    <div class="row g-9 mb-8">
                                        <!--begin::Col-->
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2">Booking Fee</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" placeholder="Booking Fee" id="booking_fee" name="booking_fee" readonly>
                                        </div>
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2">Member Fee</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" placeholder="Member Fee" id="member_fee" name="member_fee" readonly>
                                        </div>
                                    </div>
                                    <div class="row g-9 mb-8">
                                        <!--begin::Col-->
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2">Down Payment</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" placeholder="Down Payment" id="down_payment" name="down_payment" readonly>
                                        </div>
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2">Allotment Fee</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" placeholder="Allotment Fee" id="allotment_fee" name="allotment_fee" readonly>
                                        </div>
                                    </div>
                                    <div class="row g-9 mb-8">
                                        <!--begin::Col-->
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2">Registry Fee</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" placeholder="Registry Fee" id="registry_fee" name="registry_fee" readonly>
                                        </div>
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2">Annual Charges</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" placeholder="Annual Charges" id="annual_charges" name="annual_charges" readonly>
                                        </div>
                                    </div>
                                    <div class="row g-9 mb-8">
                                        <!--begin::Col-->
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2">Total Months</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" placeholder="Total Months" id="total_months" name="total_installments" readonly>
                                        </div>
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2">Monthly Installment</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" placeholder="Monthly Installment" id="monthly_installment" name="monthly_installment" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Step 3-->
                            <!--begin::Step 4-->
                            <div data-kt-stepper-element="content">
                                <div class="w-100">
                                    <div class="fv-row mb-8">
                                        <label class="fs-6 fw-bold mb-2">Select Agent</label>
                                        <select class="form-select form-select-sm form-select-solid" name="agent_id" data-control="select2" data-placeholder="Select Agent">
                                            <option></option>
                                            {!! App\Models\Agent::dropdown() !!}
                                        </select>
                                    </div>
                                    <div class="row g-9 mb-8">
                                        <!--begin::Col-->
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2">Commission</label>
                                            <select class="form-select form-select-sm form-select-solid" name="agent_commission" aria-label="Select example">
                                                <option value="">Select...</option>
                                                @for ($i = 0; $i <= 10; $i++)
                                                    <option value="{{ $i }}">{{ $i }}%</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2">Commission Schedule</label>
                                            <select class="form-select form-select-sm form-select-solid" name="commission_schedule" aria-label="Select example">
                                                <option value="">Select...</option>
                                                <option value="1">On Booking</option>
                                                <option value="2">Installment Wise</option>
                                                <option value="3">After 3 Months</option>
                                                <option value="4">After 6 Months</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Step 4-->
                            <!--begin::Step 5-->
                            <div data-kt-stepper-element="content">
                                <div class="w-100 text-center">
                                    <!--begin::Heading-->
                                    <h1 class="fw-bolder text-dark mb-3">Release!</h1>
                                    <!--end::Heading-->
                                    <!--begin::Description-->
                                    <div class="text-muted fw-bold fs-3">Submit your app to kickstart your project.</div>
                                    <!--end::Description-->
                                    <!--begin::Illustration-->
                                    <div class="text-center px-4 py-15">
                                        <img src="../../assets/media/illustrations/todo.png" alt="" class="mw-100 mh-150px" />
                                    </div>
                                    <!--end::Illustration-->
                                </div>
                            </div>
                            <!--end::Step 5-->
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
                                    <button type="button" class="btn btn-primary" onclick="save_rec()" data-kt-stepper-action="submit">
                                        Submit
                                        <i class="bi bi-arrow-right-short fs-2"></i>
                                    </button>
                                    <button type="button" class="btn btn-primary" data-kt-stepper-action="next">
                                        Continue
                                        <i class="bi bi-arrow-right-short fs-2"></i>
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


