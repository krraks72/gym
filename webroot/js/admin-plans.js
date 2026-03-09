$(document).ready(function() {
    const csrfToken = PageInfo.getCsrfToken();
    const currentUri = PageInfo.getCurrentUri();
    const planTable = $('#plans-table');
    if (planTable.length) {

        const table = planTable.DataTable({pageLength: 10});
        table.order([0, 'asc']).draw();

        const tableBody= $('#plans-table tbody');
        tableBody.on('click', '#delete-row', function () {
            const planId = $(this).parents('tr').attr('data-id');
            const self = $(this);

            const params = {
                element: planTable,
                tableElement: table,
                csrfToken: csrfToken,
                currentUri: currentUri.withOutParams(),
                userId: planId,
                context: self,
            };

            Modals.delModal(params);
        })

        const btnPlanLock = $('#plan-lock');
        if (btnPlanLock.length) {
            tableBody.on('click', '#plan-lock', function () {
                const cell = $(this).parents('tr');
                const id = $(this).parents('tr').attr('data-id');
                const status = $(this).parents('tr').attr('data-hidden');
                let message;
                let data = {};
                Swal.fire({
                    icon: 'warning',
                    title: (status === 'true') ? $(this).attr('data-unlock-pre-title') : $(this).attr('data-lock-pre-title'),
                    html: (status === 'true') ? $(this).attr('data-unlock-pre-html') : $(this).attr('data-lock-pre-html'),
                    showCancelButton: true,
                    confirmButtonText: (status === 'true') ? $(this).attr('data-unlock-pre-confirm-button-text') : $(this).attr('data-lock-pre-confirm-button-text'),
                    cancelButtonText: $(this).attr('data-lock-pre-cancel-button-text'),
                    showLoaderOnConfirm: true,
                    preConfirm: () => {

                        const plan = {
                            hidden: (status !== 'true'),
                        };

                        const config = {
                            headers: {
                                'X-CSRF-Token': csrfToken,
                            }
                        };
                        return axios.put(`${currentUri.withOutParams()}/edit/${id}/status`, plan, config)
                            .then(response => {
                                /*if (!response.ok) {
                                    throw new Error(response.statusText)
                                }*/
                                return response.data;
                            })
                            .then(response => {
                                //console.log(response);
                                message = response.message;
                                if(response.success) {
                                    data.icon = 'success';
                                    data.title = 'Updated';
                                    const statusFlag = (response.status === true) ?
                                        `<span class="badge badge-sm me-1 mb-1 mt-1 text-white" style="background-color: #c7c7c7">` +
                                            `${$(this).attr('data-lock-status')}` +
                                        `</span>`
                                        :
                                        `<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">${$(this).attr('data-unlock-status')}</span>`;

                                    const row = table.row($(this).parents('tr'));
                                    const cellStatus = table.cell(row, 3);
                                    cellStatus.data(statusFlag);
                                    console.log(response.status);
                                    cell.attr('data-hidden', response.status);
                                    row.invalidate();
                                    table.draw();

                                } else {
                                    console.log(response);
                                    data.title = 'Oops! an error';
                                    data.icon = 'error';
                                    let errors = '';
                                    if (response.errors) {
                                        for (let field in response.errors) {
                                            errors += `<li>${response.errors[field].regex}</li>`;
                                        }
                                        errors = `<br><br>` + `<ul>${errors}</ul>`;
                                    }
                                    message = response.message + errors;
                                }
                            })
                            .catch(error => {
                                if (error.response.status === 401) {
                                    Swal.showValidationMessage(`${error.response.data.message}`);
                                    return;
                                }
                                Swal.showValidationMessage(`Request failed: ${error}`);
                            })
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            icon: data.icon,
                            title: data.title,
                            html: message,
                        })
                    }
                });
            });
        }
    }


    /**
     * Show modal when the form is submitted correctly
     */
    const planForm = $('#plan-form');
    if (planForm.length) {
        planForm.on('submit', function(e) {
            e.preventDefault();
            if (planForm[0].checkValidity()) {

                /**
                 * Button tax 'create' to send data into backend server
                 * @type {*|jQuery|HTMLElement}
                 */
                const planCreateBtn = $('#plan-create');
                if (planCreateBtn.length) {
                    const params = {
                        element: planCreateBtn,
                        formElement: planForm,
                        preIcon: 'warning',
                        confirmIcon: 'info',
                        timeout: 1500,
                    };
                    Modals.addModal(params);
                }

                /**
                 * Button tax 'edit' to send data via ajax to backend server
                 * @type {*|jQuery|HTMLElement}
                 */
                const planEditBtn = $('#plan-edit');
                if (planEditBtn.length) {
                    Swal.fire({
                        icon: 'warning',
                        title: planEditBtn.attr('data-pre-title'),
                        html: planEditBtn.attr('data-pre-html'),
                        showCancelButton: true,
                        confirmButtonText: planEditBtn.attr('data-pre-confirm-button-text'),
                        cancelButtonText: planEditBtn.attr('data-pre-cancel-button-text'),
                    })
                        .then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    icon: 'info',
                                    title: planEditBtn.attr('data-confirm-title'),
                                    html: planEditBtn.attr('data-confirm-html'),
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                })

                                let message;
                                let data = {};

                                let planBillingCycles = [];
                                $('.billing-cycle-checkbox').each(function () {
                                    if ($(this).prop('checked')) {
                                        const billingCycle = {
                                            id: $(this).closest('tr').attr('data-pbc-id'),
                                            billing_cycle_id: $(this).val(),
                                            price: $(this).closest('tr').find("input[type=number]").val(),
                                        };

                                        if (!billingCycle.id) {
                                            delete billingCycle.id;
                                        }

                                        planBillingCycles.push(billingCycle);
                                    }
                                });

                                const planData = {
                                    name: $('#name').val(),
                                    qty: $('#qty').val(),
                                    hidden: $('#hidden').is(':checked'),
                                    short_description: $('#short-description').val(),
                                    description: $('#description').val(),
                                    plan_billing_cycles: planBillingCycles,
                                    tax_id: $('#tax-id').val(),
                                };

                                const config = {
                                    headers: {
                                        'X-CSRF-Token': csrfToken,
                                    }
                                };

                                setTimeout(function () {
                                    return axios.put(`${currentUri.default()}`, planData, config)
                                        .then(response => response.data)
                                        .then(response => {
                                            console.log(response);
                                            message = response.message;
                                            if (response.success) {
                                                data.icon = 'success';
                                                data.title = 'Saved';
                                            } else {
                                                data.title = 'Oops! an error';
                                                data.icon = 'error';
                                                let errors = '';
                                                if (response.errors) {
                                                    for (let field in response.errors) {
                                                        errors += `<li>${response.errors[field].regex}</li>`;
                                                    }
                                                    errors = `<br><br>` + `<ul>${errors}</ul>`;
                                                }
                                                message = response.message + errors;
                                            }
                                            return response.success;
                                        })
                                        .then((response) => {
                                            if (response === true) {
                                                location.reload();
                                            } else {
                                                Swal.fire({
                                                    icon: data.icon,
                                                    title: data.title,
                                                    html: message,
                                                });
                                            }
                                        })
                                        .catch(error => {
                                            if (error.response.status === 401) {
                                                Swal.showValidationMessage(`${error.response.data.message}`);
                                                return;
                                            }
                                            Swal.showValidationMessage(`Request failed: ${error}`);
                                        })
                                }, 1500);
                            }
                        });
                }
            }
        });
    }


    /**
     * Activate or deactivate plan billing cycles
     */
    const planBillingCyclesTable = $('#plan-billing-cycles-table');
    if (planBillingCyclesTable.length) {
        const billingCycleCheckboxes = $('.billing-cycle-checkbox');
        billingCycleCheckboxes.map(function (index, billingCycleCheckbox) {

            // if ($(billingCycleCheckbox).is(':checked')) {
            //     const trParent = $(this).closest('tr');
            //     trParent.removeClass('billing-cycle-disabled-bg');
            // }

            $(billingCycleCheckbox).on('change', function (e) {
                const trParent = $(this).closest('tr');
                const billingCyclePriceInput = trParent.find("input[type=number]");
                billingCyclePriceInput.removeAttr('disabled');

                if (this.checked) {
                    trParent.removeClass('billing-cycle-disabled-bg');
                } else {
                    trParent.addClass('billing-cycle-disabled-bg');
                    billingCyclePriceInput.prop('disabled', true);
                    billingCyclePriceInput.val('');
                }
            })
        })
    }


    /**
     * Add/Remove courses into plan
     */
    const planCoursesTable = $('#plan-billing-cycles-add-courses-table');
    if (planCoursesTable.length) {
        const planCoursesSelect = $('.plan-courses-multiple');
        planCoursesSelect.select2();


        const planCoursesForm = $('#plan-courses-form');
        if (planCoursesForm.length) {
            planCoursesForm.on('submit', function(e) {
                e.preventDefault();
                if (planCoursesForm[0].checkValidity()) {

                    /**
                     * Button plan 'update courses' to plan and to send data into backend server
                     * @type {*|jQuery|HTMLElement}
                     */
                    const planEditCourseBtn = $('#plan-courses-edit');
                    if (planEditCourseBtn.length) {
                        Swal.fire({
                            icon: 'warning',
                            title: planEditCourseBtn.attr('data-pre-title'),
                            html: planEditCourseBtn.attr('data-pre-html'),
                            showCancelButton: true,
                            confirmButtonText: planEditCourseBtn.attr('data-pre-confirm-button-text'),
                            cancelButtonText: planEditCourseBtn.attr('data-pre-cancel-button-text'),
                        })
                            .then((result) => {
                                if (result.isConfirmed) {
                                    Swal.fire({
                                        icon: 'info',
                                        title: planEditCourseBtn.attr('data-confirm-title'),
                                        html: planEditCourseBtn.attr('data-confirm-html'),
                                        allowOutsideClick: false,
                                        allowEscapeKey: false,
                                        didOpen: () => {
                                            Swal.showLoading();
                                        },
                                    })
                                    setTimeout(function () {
                                        planCoursesForm[0].submit();
                                    }, 1500);
                                }
                            });
                    }
                }
            });
        }
    }
});
