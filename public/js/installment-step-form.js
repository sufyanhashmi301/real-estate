"use strict";
var KTCreateApp = function() {
    var e, t, o, r, i, a, n = [];
    return {
        init: function() {
            (t = document.querySelector("#modal_on_installment")) && (e = new bootstrap.Modal(t), o = document.querySelector("#modal_on_installment_stepper"), r = document.querySelector("#form"), i = document.querySelector('[data-kt-stepper-action="submit"]'), (a = new KTStepper(o)).on("kt.stepper.next", (function(e) {
                console.log("stepper.next");
                var t = n[e.getCurrentStepIndex() - 1];
                t ? t.validate().then((function(t) {
                    console.log("validated!"), "Valid" == t ? (e.goNext(), KTUtil.scrollTop()) : Swal.fire({
                        text: "Sorry, looks like there are some errors detected, please try again.",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: "Ok, got it!",
                        customClass: {
                            confirmButton: "btn btn-light"
                        }
                    }).then((function() {
                        KTUtil.scrollTop()
                    }))
                })) : (e.goNext(), KTUtil.scrollTop())
            })), a.on("kt.stepper.previous", (function(e) {
                console.log("stepper.previous"), e.goPrevious(), KTUtil.scrollTop()
            })), i.addEventListener("click", (function(t) {
                t.preventDefault(), i.disabled = !0, i.setAttribute("data-kt-indicator", "on"), setTimeout((function() {
                    i.removeAttribute("data-kt-indicator"), i.disabled = !1, Swal.fire({
                        text: "Form has been successfully submitted!",
                        icon: "success",
                        buttonsStyling: !1,
                        confirmButtonText: "Ok, got it!",
                        customClass: {
                            confirmButton: "btn btn-primary"
                        }
                    }).then((function(t) {
                        t.isConfirmed && e.hide()
                    }))
                }), 2e3)
            })), n.push(FormValidation.formValidation(r, {
                fields: {
                    customer_id: {
                        validators: {
                            notEmpty: {
                                message: "Customer name is required"
                            }
                        }
                    }
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger,
                    bootstrap: new FormValidation.plugins.Bootstrap5({
                        rowSelector: ".fv-row",
                        eleInvalidClass: "",
                        eleValidClass: ""
                    })
                }
            })), n.push(FormValidation.formValidation(r, {
                fields: {
                    property_id: {
                        validators: {
                            notEmpty: {
                                message: "Property is required"
                            }
                        }
                    },
                    fileno_id: {
                        validators: {
                            notEmpty: {
                                message: "File No is required"
                            }
                        }
                    },
                    plotno_id: {
                        validators: {
                            notEmpty: {
                                message: "Plot No is required"
                            }
                        }
                    }
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger,
                    bootstrap: new FormValidation.plugins.Bootstrap5({
                        rowSelector: ".fv-row",
                        eleInvalidClass: "",
                        eleValidClass: ""
                    })
                }
            })), n.push(FormValidation.formValidation(r, {
                fields: {
                    installment_plan_id: {
                        validators: {
                            notEmpty: {
                                message: "Installment plan is required"
                            }
                        }
                    }
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger,
                    bootstrap: new FormValidation.plugins.Bootstrap5({
                        rowSelector: ".fv-row",
                        eleInvalidClass: "",
                        eleValidClass: ""
                    })
                }
            })))
        }
    }
}();
KTUtil.onDOMContentLoaded((function() {
    KTCreateApp.init()
}));
