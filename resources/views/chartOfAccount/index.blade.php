@extends('layouts.app') @section('content')
<!--begin::Toolbar-->
<div class="toolbar" id="kt_toolbar">
  <!--begin::Container-->
  <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
    <!--begin::Page title-->
    <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
      <!--begin::Title-->
      <h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Chart of Account</h1>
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
        <li class="breadcrumb-item text-dark">Chart of Account</li>
        <!--end::Item-->
      </ul>
      <!--end::Title-->
    </div>
    <!--end::Page title-->
  </div>
  <!--end::Container-->
</div>
<!--end::Toolbar-->
<!--begin::Post-->
<div class="post d-flex flex-column-fluid" id="kt_post">
  <!--begin::Container-->
  <div id="kt_content_container" class="container">
    <div class="py-5">
      <div class="rounded border p-5">
        <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
          <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_pane_1">Chart of Accounts</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_2">Control Account</a>
          </li>
        </ul>
        <div class="tab-content" id="myTabContent">
          <div class="tab-pane fade active show" id="kt_tab_pane_1" role="tabpanel">
            <div class="py-5">
              <div class="rounded border">
                <!--begin::Accordion-->
                <div class="accordion" id="kt_accordion_1">
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="kt_accordion_1_header_1">
                      <button class="accordion-button fs-4 fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#kt_accordion_1_body_1" aria-expanded="false" aria-controls="kt_accordion_1_body_1">Petty Cash & Banks</button>
                    </h2>
                    <div id="kt_accordion_1_body_1" class="accordion-collapse collapse" aria-labelledby="kt_accordion_1_header_1" data-bs-parent="#kt_accordion_1" style="">
                      <div class="accordion-body">
                        <div class="card">
                          <!--begin::Card body-->
                          <div class="card-body p-0">
                            <!--begin::Table-->
                            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_customers_table">
                              <!--begin::Table head-->
                              <thead>
                                <!--begin::Table row-->
                                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                                  <th class="min-w-125px">Code</th>
                                  <th class="min-w-125px">Account Name</th>
                                  <th class="min-w-125px">Opening Balance</th>
                                  <th class="min-w-125px">Total Debit</th>
                                  <th class="min-w-125px">Total Credit</th>
                                  <th class="text-end min-w-70px">Current Balance</th>
                                </tr>
                                <!--end::Table row-->
                              </thead>
                              <!--end::Table head-->
                              <!--begin::Table body-->
                              <tbody class="fw-bold text-gray-600">
                                <tr>
                                  <!--begin::Name=-->
                                  <td>
                                    <a href="view.html" class="text-gray-800 text-hover-primary mb-1">14</a>
                                  </td>
                                  <!--end::Name=-->
                                  <!--begin::Email=-->
                                  <td>
                                    <a href="#" class="text-gray-600 text-hover-primary mb-1">Voucher</a>
                                  </td>
                                  <!--end::Email=-->
                                  <!--begin::Payment method=-->
                                  <td>28000</td>
                                  <!--end::Payment method=-->
                                  <!--begin::Date=-->
                                  <td>12345</td>
                                  <!--end::Date=-->
                                  <!--begin::Action=-->
                                  <td>123456</td>
                                  <!--end::Action=-->
                                  <td class="text-end">25000</td>
                                </tr>
                                <tr>
                                  <!--begin::Name=-->
                                  <td>
                                    <a href="view.html" class="text-gray-800 text-hover-primary mb-1">14</a>
                                  </td>
                                  <!--end::Name=-->
                                  <!--begin::Email=-->
                                  <td>
                                    <a href="#" class="text-gray-600 text-hover-primary mb-1">Voucher</a>
                                  </td>
                                  <!--end::Email=-->
                                  <!--begin::Payment method=-->
                                  <td>28000</td>
                                  <!--end::Payment method=-->
                                  <!--begin::Date=-->
                                  <td>12345</td>
                                  <!--end::Date=-->
                                  <!--begin::Action=-->
                                  <td>123456</td>
                                  <!--end::Action=-->
                                  <td class="text-end">25000</td>
                                </tr>
                                <tr>
                                  <!--begin::Name=-->
                                  <td>
                                    <a href="view.html" class="text-gray-800 text-hover-primary mb-1">14</a>
                                  </td>
                                  <!--end::Name=-->
                                  <!--begin::Email=-->
                                  <td>
                                    <a href="#" class="text-gray-600 text-hover-primary mb-1">Voucher</a>
                                  </td>
                                  <!--end::Email=-->
                                  <!--begin::Payment method=-->
                                  <td>28000</td>
                                  <!--end::Payment method=-->
                                  <!--begin::Date=-->
                                  <td>12345</td>
                                  <!--end::Date=-->
                                  <!--begin::Action=-->
                                  <td>123456</td>
                                  <!--end::Action=-->
                                  <td class="text-end">25000</td>
                                </tr>
                              </tbody>
                              <!--end::Table body-->
                            </table>
                            <!--end::Table-->
                          </div>
                          <!--end::Card body-->
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="kt_accordion_1_header_2">
                      <button class="accordion-button fs-4 fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#kt_accordion_1_body_2" aria-expanded="false" aria-controls="kt_accordion_1_body_2">Customer/Receivables</button>
                    </h2>
                    <div id="kt_accordion_1_body_2" class="accordion-collapse collapse" aria-labelledby="kt_accordion_1_header_2" data-bs-parent="#kt_accordion_1">
                      <div class="accordion-body">
                       <div class="card">
                          <!--begin::Card body-->
                          <div class="card-body p-0">
                            <!--begin::Table-->
                            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_customers_table">
                              <!--begin::Table head-->
                              <thead>
                                <!--begin::Table row-->
                                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                                  <th class="min-w-125px">Code</th>
                                  <th class="min-w-125px">Account Name</th>
                                  <th class="min-w-125px">Opening Balance</th>
                                  <th class="min-w-125px">Total Debit</th>
                                  <th class="min-w-125px">Total Credit</th>
                                  <th class="text-end min-w-70px">Current Balance</th>
                                </tr>
                                <!--end::Table row-->
                              </thead>
                              <!--end::Table head-->
                              <!--begin::Table body-->
                              <tbody class="fw-bold text-gray-600">
                                <tr>
                                  <!--begin::Name=-->
                                  <td>
                                    <a href="view.html" class="text-gray-800 text-hover-primary mb-1">14</a>
                                  </td>
                                  <!--end::Name=-->
                                  <!--begin::Email=-->
                                  <td>
                                    <a href="#" class="text-gray-600 text-hover-primary mb-1">Voucher</a>
                                  </td>
                                  <!--end::Email=-->
                                  <!--begin::Payment method=-->
                                  <td>28000</td>
                                  <!--end::Payment method=-->
                                  <!--begin::Date=-->
                                  <td>12345</td>
                                  <!--end::Date=-->
                                  <!--begin::Action=-->
                                  <td>123456</td>
                                  <!--end::Action=-->
                                  <td class="text-end">25000</td>
                                </tr>
                                <tr>
                                  <!--begin::Name=-->
                                  <td>
                                    <a href="view.html" class="text-gray-800 text-hover-primary mb-1">14</a>
                                  </td>
                                  <!--end::Name=-->
                                  <!--begin::Email=-->
                                  <td>
                                    <a href="#" class="text-gray-600 text-hover-primary mb-1">Voucher</a>
                                  </td>
                                  <!--end::Email=-->
                                  <!--begin::Payment method=-->
                                  <td>28000</td>
                                  <!--end::Payment method=-->
                                  <!--begin::Date=-->
                                  <td>12345</td>
                                  <!--end::Date=-->
                                  <!--begin::Action=-->
                                  <td>123456</td>
                                  <!--end::Action=-->
                                  <td class="text-end">25000</td>
                                </tr>
                                <tr>
                                  <!--begin::Name=-->
                                  <td>
                                    <a href="view.html" class="text-gray-800 text-hover-primary mb-1">14</a>
                                  </td>
                                  <!--end::Name=-->
                                  <!--begin::Email=-->
                                  <td>
                                    <a href="#" class="text-gray-600 text-hover-primary mb-1">Voucher</a>
                                  </td>
                                  <!--end::Email=-->
                                  <!--begin::Payment method=-->
                                  <td>28000</td>
                                  <!--end::Payment method=-->
                                  <!--begin::Date=-->
                                  <td>12345</td>
                                  <!--end::Date=-->
                                  <!--begin::Action=-->
                                  <td>123456</td>
                                  <!--end::Action=-->
                                  <td class="text-end">25000</td>
                                </tr>
                              </tbody>
                              <!--end::Table body-->
                            </table>
                            <!--end::Table-->
                          </div>
                          <!--end::Card body-->
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="kt_accordion_1_header_3">
                      <button class="accordion-button fs-4 fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#kt_accordion_1_body_3" aria-expanded="false" aria-controls="kt_accordion_1_body_3">Security & Deposits</button>
                    </h2>
                    <div id="kt_accordion_1_body_3" class="accordion-collapse collapse" aria-labelledby="kt_accordion_1_header_3" data-bs-parent="#kt_accordion_1">
                      <div class="accordion-body">
                        <div class="card">
                          <!--begin::Card body-->
                          <div class="card-body p-0">
                            <!--begin::Table-->
                            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_customers_table">
                              <!--begin::Table head-->
                              <thead>
                                <!--begin::Table row-->
                                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                                  <th class="min-w-125px">Code</th>
                                  <th class="min-w-125px">Account Name</th>
                                  <th class="min-w-125px">Opening Balance</th>
                                  <th class="min-w-125px">Total Debit</th>
                                  <th class="min-w-125px">Total Credit</th>
                                  <th class="text-end min-w-70px">Current Balance</th>
                                </tr>
                                <!--end::Table row-->
                              </thead>
                              <!--end::Table head-->
                              <!--begin::Table body-->
                              <tbody class="fw-bold text-gray-600">
                                <tr>
                                  <!--begin::Name=-->
                                  <td>
                                    <a href="view.html" class="text-gray-800 text-hover-primary mb-1">14</a>
                                  </td>
                                  <!--end::Name=-->
                                  <!--begin::Email=-->
                                  <td>
                                    <a href="#" class="text-gray-600 text-hover-primary mb-1">Voucher</a>
                                  </td>
                                  <!--end::Email=-->
                                  <!--begin::Payment method=-->
                                  <td>28000</td>
                                  <!--end::Payment method=-->
                                  <!--begin::Date=-->
                                  <td>12345</td>
                                  <!--end::Date=-->
                                  <!--begin::Action=-->
                                  <td>123456</td>
                                  <!--end::Action=-->
                                  <td class="text-end">25000</td>
                                </tr>
                                <tr>
                                  <!--begin::Name=-->
                                  <td>
                                    <a href="view.html" class="text-gray-800 text-hover-primary mb-1">14</a>
                                  </td>
                                  <!--end::Name=-->
                                  <!--begin::Email=-->
                                  <td>
                                    <a href="#" class="text-gray-600 text-hover-primary mb-1">Voucher</a>
                                  </td>
                                  <!--end::Email=-->
                                  <!--begin::Payment method=-->
                                  <td>28000</td>
                                  <!--end::Payment method=-->
                                  <!--begin::Date=-->
                                  <td>12345</td>
                                  <!--end::Date=-->
                                  <!--begin::Action=-->
                                  <td>123456</td>
                                  <!--end::Action=-->
                                  <td class="text-end">25000</td>
                                </tr>
                                <tr>
                                  <!--begin::Name=-->
                                  <td>
                                    <a href="view.html" class="text-gray-800 text-hover-primary mb-1">14</a>
                                  </td>
                                  <!--end::Name=-->
                                  <!--begin::Email=-->
                                  <td>
                                    <a href="#" class="text-gray-600 text-hover-primary mb-1">Voucher</a>
                                  </td>
                                  <!--end::Email=-->
                                  <!--begin::Payment method=-->
                                  <td>28000</td>
                                  <!--end::Payment method=-->
                                  <!--begin::Date=-->
                                  <td>12345</td>
                                  <!--end::Date=-->
                                  <!--begin::Action=-->
                                  <td>123456</td>
                                  <!--end::Action=-->
                                  <td class="text-end">25000</td>
                                </tr>
                              </tbody>
                              <!--end::Table body-->
                            </table>
                            <!--end::Table-->
                          </div>
                          <!--end::Card body-->
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!--end::Accordion-->
              </div>
            </div>
          </div>
          <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel"><div class="card">
	              <!--begin::Card body-->
	              <div class="card-body pt-0">
	                <!--begin::Table-->
	                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_customers_table">
	                  <!--begin::Table head-->
	                  <thead>
	                    <!--begin::Table row-->
	                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
	                      <th class="min-w-125px">Account Type</th>
	                      <th class="min-w-125px">Opening Balance</th>
	                      <th class="min-w-125px">Total Debit</th>
	                      <th class="min-w-125px">Total Credit</th>
	                      <th class="text-end min-w-70px">Current Balance</th>
	                    </tr>
	                    <!--end::Table row-->
	                  </thead>
	                  <!--end::Table head-->
	                  <!--begin::Table body-->
	                  <tbody class="fw-bold text-gray-600">
	                    <tr>
	                      <!--begin::Name=-->
	                      <td>
	                        <a href="view.html" class="text-gray-800 text-hover-primary mb-1">14</a>
	                      </td>
	                      <!--end::Name=-->
	                     
	                      <!--begin::Payment method=-->
	                      <td>28000</td>
	                      <!--end::Payment method=-->
	                      <!--begin::Date=-->
	                      <td>12345</td>
	                      <!--end::Date=-->
	                      <!--begin::Action=-->
	                      <td>123456</td>
	                      <!--end::Action=-->
	                      <td class="text-end">25000</td>
	                    </tr>
	                    <tr>
	                      <!--begin::Name=-->
	                      <td>
	                        <a href="view.html" class="text-gray-800 text-hover-primary mb-1">14</a>
	                      </td>
	                      <!--end::Name=-->
	                      
	                      <!--begin::Payment method=-->
	                      <td>28000</td>
	                      <!--end::Payment method=-->
	                      <!--begin::Date=-->
	                      <td>12345</td>
	                      <!--end::Date=-->
	                      <!--begin::Action=-->
	                      <td>123456</td>
	                      <!--end::Action=-->
	                      <td class="text-end">25000</td>
	                    </tr>
	                    <tr>
	                      <!--begin::Name=-->
	                      <td>
	                        <a href="view.html" class="text-gray-800 text-hover-primary mb-1">14</a>
	                      </td>
	                      <!--end::Name=-->
	                      
	                      <!--begin::Payment method=-->
	                      <td>28000</td>
	                      <!--end::Payment method=-->
	                      <!--begin::Date=-->
	                      <td>12345</td>
	                      <!--end::Date=-->
	                      <!--begin::Action=-->
	                      <td>123456</td>
	                      <!--end::Action=-->
	                      <td class="text-end">25000</td>
	                    </tr>
	                  </tbody>
	                  <!--end::Table body-->
	                </table>
	                <!--end::Table-->
	              </div>
	              <!--end::Card body-->
	            </div>
	        </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--end::Post--> @include('projects.modal') @endsection