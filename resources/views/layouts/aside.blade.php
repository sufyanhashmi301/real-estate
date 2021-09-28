@php $projects=['projects', 'project-types']; $property=['properties', 'property-types', 'blocks', 'plot-sizes', 'plot-no' ,'file-no', 'payment-plan']; @endphp
<!--begin::Aside-->
<div
    id="kt_aside" class="aside aside-dark aside-hoverable" data-kt-drawer="true" data-kt-drawer-name="aside" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_aside_mobile_toggle">
    <!--begin::Brand-->
    <div class="aside-logo flex-column-auto" id="kt_aside_logo">
        <!--begin::Logo-->
        <a href="?page=index">
            <img alt="Logo" src="{{ asset('assets/media/logos/logo-default.png')}}" class="h-15px logo" />
        </a>
        <!--end::Logo-->
        <!--begin::Aside toggler-->
        <div id="kt_aside_toggle" class="btn btn-icon w-auto px-0 btn-active-color-primary aside-toggle" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="aside-minimize">
            <!--begin::Svg Icon | path: icons/duotone/Navigation/Angle-double-left.svg-->
            <span class="svg-icon svg-icon-1 rotate-180">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <polygon points="0 0 24 0 24 24 0 24" />
                        <path
                            d="M5.29288961,6.70710318 C4.90236532,6.31657888 4.90236532,5.68341391 5.29288961,5.29288961 C5.68341391,4.90236532 6.31657888,4.90236532 6.70710318,5.29288961 L12.7071032,11.2928896 C13.0856821,11.6714686 13.0989277,12.281055 12.7371505,12.675721 L7.23715054,18.675721 C6.86395813,19.08284 6.23139076,19.1103429 5.82427177,18.7371505 C5.41715278,18.3639581 5.38964985,17.7313908 5.76284226,17.3242718 L10.6158586,12.0300721 L5.29288961,6.70710318 Z"
                            fill="#000000"
                            fill-rule="nonzero"
                            transform="translate(8.999997, 11.999999) scale(-1, 1) translate(-8.999997, -11.999999)"
                        />
                        <path
                            d="M10.7071009,15.7071068 C10.3165766,16.0976311 9.68341162,16.0976311 9.29288733,15.7071068 C8.90236304,15.3165825 8.90236304,14.6834175 9.29288733,14.2928932 L15.2928873,8.29289322 C15.6714663,7.91431428 16.2810527,7.90106866 16.6757187,8.26284586 L22.6757187,13.7628459 C23.0828377,14.1360383 23.1103407,14.7686056 22.7371482,15.1757246 C22.3639558,15.5828436 21.7313885,15.6103465 21.3242695,15.2371541 L16.0300699,10.3841378 L10.7071009,15.7071068 Z"
                            fill="#000000"
                            fill-rule="nonzero"
                            opacity="0.5"
                            transform="translate(15.999997, 11.999999) scale(-1, 1) rotate(-270.000000) translate(-15.999997, -11.999999)"
                        />
                    </g>
                </svg>
            </span>
            <!--end::Svg Icon-->
        </div>
        <!--end::Aside toggler-->
    </div>
    <!--end::Brand-->
    <!--begin::Aside menu-->
    <div class="aside-menu flex-column-fluid">
        <!--begin::Aside Menu-->
        <div class="hover-scroll-overlay-y my-2 py-5 py-lg-8" id="kt_aside_menu_wrapper" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer" data-kt-scroll-wrappers="#kt_aside_menu" data-kt-scroll-offset="0">
            <!--begin::Menu-->
            <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500" id="#kt_aside_menu" data-kt-menu="true">
                <div class="menu-item">
                    <div class="menu-content pb-2">
                        <span class="menu-section text-muted text-uppercase fs-8 ls-1">Navigation</span>
                    </div>
                </div>
                <div class="menu-item">
                    <a class="menu-link  {{ (request()->is('home')) ? 'active': '' }}" href="{{ url('home') }}">
                        <span class="menu-icon">
                            <i class="bi bi-house fs-3"></i>
                        </span>
                        <span class="menu-title">Home</span>
                    </a>
                </div>
                <div data-kt-menu-trigger="click" class="menu-item menu-accordion @if(in_array(Request::segment(1), $projects)) hover show @endif">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="bi bi-clipboard-check fs-3"></i>
                        </span>
                        <span class="menu-title">Project Management</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                        <div class="menu-item">
                            <a class="menu-link {{ (request()->is('projects')) ? 'active': '' }}" href="{{ url('projects') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Projects</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link {{ (request()->is('project-types')) ? 'active': '' }}" href="{{ url('project-types') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Project Types</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div data-kt-menu-trigger="click" class="menu-item menu-accordion @if(in_array(Request::segment(1), $property)) hover show @endif">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="bi bi-shop fs-3"></i>
                        </span>
                        <span class="menu-title">Property Management</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion @if(in_array(Request::segment(1), $property)) hover show @endif">
                            <span class="menu-link">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Properties</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion menu-active-bg">
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('properties')) ? 'active': '' }}" href="{{ url('properties') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Property Listing</span>
                                    </a>
                                </div>
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('property-types')) ? 'active': '' }}" href="{{ url('property-types') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Property Type</span>
                                    </a>
                                </div>
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('blocks')) ? 'active': '' }}" href="{{ url('blocks') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Blocks</span>
                                    </a>
                                </div>
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('plot-sizes')) ? 'active': '' }}" href="{{ url('plot-sizes') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Plot Size</span>
                                    </a>
                                </div>
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('plot-no')) ? 'active': '' }}" href="{{ url('plot-no') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Plot No</span>
                                    </a>
                                </div>

                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('file-no')) ? 'active': '' }}" href="{{ url('file-no') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">File No</span>
                                    </a>
                                </div>

                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('payment-plan')) ? 'active': '' }}" href="{{ url('payment-plan') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Payment Plan</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link {{ (request()->is('on-cash')) ? 'active': '' }}" href="{{ url('on-cash') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">On Cash</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link {{ (request()->is('on-installment')) ? 'active': '' }}" href="{{ url('on-installment') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">On Installment</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link {{ (request()->is('merge')) ? 'active': '' }}" href="{{ url('merge') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Merge</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link {{ (request()->is('transfer')) ? 'active': '' }}" href="{{ url('transfer') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Transfer</span>
                            </a>
                        </div>
                    </div>
                </div>
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('payment-plan')) ? 'active': '' }}" href="{{ url('payment-plan') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">Payment Plan</span>
									</a>
								</div>

							</div>
						</div>
						<div class="menu-item">
							<a class="menu-link {{ (request()->is('on-cash')) ? 'active': '' }}" href="{{ url('on-cash') }}">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
								<span class="menu-title">On Cash</span>
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link {{ (request()->is('on-installment')) ? 'active': '' }}" href="{{ url('on-installment') }}">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
								<span class="menu-title">On Installment</span>
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link {{ (request()->is('merge')) ? 'active': '' }}" href="{{ url('merge') }}">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
								<span class="menu-title">Merge</span>
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link {{ (request()->is('transfer')) ? 'active': '' }}" href="{{ url('transfer') }}">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
								<span class="menu-title">Transfer</span>
							</a>
						</div>
					</div>
				</div>

<<<<<<< HEAD
                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="bi bi-archive fs-3"></i>
                        </span>
                        <span class="menu-title">Accounts & Finance</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion menu-active-bg" kt-hidden-height="350">
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Setup</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion menu-active-bg" kt-hidden-height="262">
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('root-account')) ? 'active': '' }}" href="{{ url('root-account') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Root Account</span>
                                    </a>
                                </div>
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('head-account')) ? 'active': '' }}" href="{{ url('head-account') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Head Account</span>
                                    </a>
                                </div>
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('sub-head-account')) ? 'active': '' }}" href="{{ url('sub-head-account') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Sub Head Account</span>
                                    </a>
                                </div>
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('transaction-account')) ? 'active': '' }}" href="{{ url('transaction-account') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Transaction Account</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Accounts Report</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion menu-active-bg">
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('general-ledger')) ? 'active': '' }}" href="{{ url('general-ledger') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">General ledger</span>
                                    </a>
                                </div>
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('trial-balance')) ? 'active': '' }}" href="{{ url('trial-balance') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Trial Balance</span>
                                    </a>
                                </div>
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('expense-summary')) ? 'active': '' }}" href="{{ url('expense-summary') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Expense Summary</span>
                                    </a>
                                </div>
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('chart-of-account')) ? 'active': '' }}" href="{{ url('chart-of-account') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Chart of Account</span>
                                    </a>
                                </div>
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('profit-loss')) ? 'active': '' }}" href="{{ url('profit-loss') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Profit & Loss</span>
                                    </a>
                                </div>
                                <div class="menu-item">
                                    <a class="menu-link {{ (request()->is('balance-sheet')) ? 'active': '' }}" href="{{ url('balance-sheet') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Balance Sheet</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="bi bi-clipboard-check fs-3"></i>
                        </span>
                        <span class="menu-title">Vouchers</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                        <div class="menu-item">
                            <a class="menu-link {{ (request()->is('receipt-vouchers')) ? 'active': '' }}" href="{{ url('receipt-vouchers') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Receipt Vouchers</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link {{ (request()->is('payment-vouchers')) ? 'active': '' }}" href="{{ url('payment-vouchers') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Payment Vouchers</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link {{ (request()->is('journal-vouchers')) ? 'active': '' }}" href="{{ url('journal-vouchers') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Journal Vouchers</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Menu-->
        </div>
    </div>
    <!--end::Aside menu-->
=======
				<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
									<span class="menu-link">
										<span class="menu-icon">
											<i class="bi bi-clipboard-check fs-3"></i>
										</span>
										<span class="menu-title">Customers</span>
										<span class="menu-arrow"></span>
									</span>
					<div class="menu-sub menu-sub-accordion menu-active-bg">
						<div class="menu-item">
							<a class="menu-link {{ (request()->is('customer')) ? 'active': '' }}" href="{{ url('customer') }}">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
								<span class="menu-title">Customer List</span>
							</a>
						</div>
					</div>
				</div>
				<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
					<a class="menu-link" href="">
										<span class="menu-icon">
											<i class="bi bi-person-square fs-3"></i>
										</span>
						<span class="menu-title">Administrator</span>
						<span class="menu-arrow"></span>
					</a>
					<div class="menu-sub menu-sub-accordion menu-active-bg" kt-hidden-height="350">
						<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
							<a class="menu-link" href="">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
								<span class="menu-title">User Management</span>
								<span class="menu-arrow"></span>
							</a>
							<div class="menu-sub menu-sub-accordion menu-active-bg" kt-hidden-height="262">
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('users')) ? 'active': '' }}" href="{{ url('users') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">Users</span>
									</a>
								</div>
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('roles')) ? 'active': '' }}" href="{{ url('roles') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">Roles</span>
									</a>
								</div>
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('permissions')) ? 'active': '' }}" href="{{ url('permissions') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">Permissions</span>
									</a>
								</div>
							</div>
						</div>
						<div class="menu-item">
							<a class="menu-link {{ (request()->is('staff-list')) ? 'active': '' }}" href="{{ url('staff-list') }}">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
								<span class="menu-title">Staff List</span>
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link {{ (request()->is('agents')) ? 'active': '' }}" href="{{ url('agents') }}">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
								<span class="menu-title">Agents</span>
							</a>
						</div>
					</div>
				</div>

				<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
									<span class="menu-link">
										<span class="menu-icon">
											<i class="bi bi-archive fs-3"></i>
										</span>
										<span class="menu-title">Accounts & Finance</span>
										<span class="menu-arrow"></span>
									</span>
					<div class="menu-sub menu-sub-accordion menu-active-bg" kt-hidden-height="350">
						<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
											<span class="menu-link">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
												<span class="menu-title">Setup</span>
												<span class="menu-arrow"></span>
											</span>
							<div class="menu-sub menu-sub-accordion menu-active-bg" kt-hidden-height="262">
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('root-account')) ? 'active': '' }}" href="{{ url('root-account') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">Root Account</span>
									</a>
								</div>
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('head-account')) ? 'active': '' }}" href="{{ url('head-account') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">Head Account</span>
									</a>
								</div>
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('sub-head-account')) ? 'active': '' }}" href="{{ url('sub-head-account') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">Sub Head Account</span>
									</a>
								</div>
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('transaction-account')) ? 'active': '' }}" href="{{ url('transaction-account') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">Transaction Account</span>
									</a>
								</div>
							</div>
						</div>
						<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
											<span class="menu-link">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
												<span class="menu-title">Accounts Report</span>
												<span class="menu-arrow"></span>
											</span>
							<div class="menu-sub menu-sub-accordion menu-active-bg">
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('general-ledger')) ? 'active': '' }}" href="{{ url('general-ledger') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">General ledger</span>
									</a>
								</div>
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('trial-balance')) ? 'active': '' }}" href="{{ url('trial-balance') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">Trial Balance</span>
									</a>
								</div>
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('expense-summary')) ? 'active': '' }}" href="{{ url('expense-summary') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">Expense Summary</span>
									</a>
								</div>
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('chart-of-account')) ? 'active': '' }}" href="{{ url('chart-of-account') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">Chart of Account</span>
									</a>
								</div>
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('profit-loss')) ? 'active': '' }}" href="{{ url('profit-loss') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">Profit & Loss</span>
									</a>
								</div>
								<div class="menu-item">
									<a class="menu-link {{ (request()->is('balance-sheet')) ? 'active': '' }}" href="{{ url('balance-sheet') }}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
										<span class="menu-title">Balance Sheet</span>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
									<span class="menu-link">
										<span class="menu-icon">
											<i class="bi bi-clipboard-check fs-3"></i>
										</span>
										<span class="menu-title">Vouchers</span>
										<span class="menu-arrow"></span>
									</span>
									<div class="menu-sub menu-sub-accordion menu-active-bg">
										<div class="menu-item">
											<a class="menu-link {{ (request()->is('receipt-vouchers')) ? 'active': '' }}" href="{{ url('receipt-vouchers') }}">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
												<span class="menu-title">Receipt Vouchers</span>
											</a>
										</div>
										<div class="menu-item">
											<a class="menu-link {{ (request()->is('payment-vouchers')) ? 'active': '' }}" href="{{ url('payment-vouchers') }}">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
												<span class="menu-title">Payment Vouchers</span>
											</a>
										</div>
										<div class="menu-item">
											<a class="menu-link {{ (request()->is('journal-vouchers')) ? 'active': '' }}" href="{{ url('journal-vouchers') }}">
												<span class="menu-bullet">
													<span class="bullet bullet-dot"></span>
												</span>
												<span class="menu-title">Journal Vouchers</span>
											</a>
										</div>
									</div>
								</div>
			</div>
			<!--end::Menu-->
		</div>

	</div>
	<!--end::Aside menu-->
>>>>>>> devAdeel
</div>
<!--end::Aside-->
