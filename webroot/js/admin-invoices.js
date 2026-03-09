$(document).ready(function() {

    const csrfToken = PageInfo.getCsrfToken();
    const currentUri = PageInfo.getCurrentUri();
    const invoiceTable = $('#invoices-table');
    if (invoiceTable.length) {

        const table = invoiceTable.DataTable({pageLength: 10});
        table.order([0, 'desc']).draw();

        const tableBody= $('#invoices-table tbody');
        tableBody.on('click', '#delete-row', function () {
            const inscriptionId = $(this).parents('tr').attr('data-id');
            const self = $(this);
            const params = {
                element: invoiceTable,
                tableElement: table,
                csrfToken: csrfToken,
                currentUri: currentUri.withOutParams(),
                userId: inscriptionId,
                context: self,
            };
            Modals.delModal(params);
        });

        /**
         * Button to update invoice status to Paid
         */
        const btnInvoiceToPaid = $('#invoice-to-paid');
        if (btnInvoiceToPaid.length) {
            tableBody.on('click', '#invoice-to-paid', function (e) {
                e.preventDefault();
                const cell = $(this).parents('tr');
                const id = $(this).parents('tr').attr('data-id');
                // const status = $(this).parents('tr').attr('data-active');
                let message;
                let data = {};
                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure to mark Paid the invoice status?',
                    html: 'This action permanently will update the invoice status to paid.',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, update!',
                    cancelButtonText: 'Cancel',
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        const config = {
                            headers: {
                                'X-CSRF-Token': csrfToken,
                            }
                        };
                        return axios.put(`${currentUri.withOutParams()}/${id}/update-to-paid`, null, config)
                            .then(response => {
                                return response.data;
                            })
                            .then(response => {
                                //console.log(response);
                                message = response.message;
                                if(response.success) {
                                    data.icon = 'success';
                                    data.title = 'Updated';
                                    const statusFlag = `<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">Paid</span>`;
                                    const row = table.row($(this).parents('tr'));
                                    const cellStatus = table.cell(row, 7);
                                    cellStatus.data(statusFlag);
                                    //cell.attr('data-active', !response.status);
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
     * buttons Update Invoice Status
     */
    const buttonsUIS = $('.btn-invoice-status');
    if (buttonsUIS.length) {
        buttonsUIS.each(function (index, button) {
            $(button).on('click', function (e) {
                e.preventDefault();
                const status = $(this).attr('data-status');
                const buttonDiv = $(this).parents('div').first();
                const parseMsg = JSON.parse(buttonDiv.attr('data-message'));

                Swal.fire({
                    icon: 'warning',
                    title: parseMsg[status].title,
                    html: parseMsg[status].html,
                    showCancelButton: true,
                    confirmButtonText: parseMsg[status].confirmButtonText,
                    cancelButtonText: parseMsg[status].cancelButtonText,
                })
                    .then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                icon: 'info',
                                title: parseMsg[status].confirm.title,
                                html: parseMsg[status].confirm.html,
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                },
                            })

                            let message;
                            let data = {};

                            const invoice = {
                                status: status,
                            };

                            const config = {
                                headers: {
                                    'X-CSRF-Token': csrfToken,
                                }
                            };

                            setTimeout(function () {
                                return axios.put(`${currentUri}/update-status`, invoice, config)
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
                                        Swal.showValidationMessage(`Request failed: ${error}`);
                                    });
                            }, 1250);
                        }
                    });
            })
        })
    }

    /**
     * add item rows
     */
    const addItemButton = $('#add-new-item');
    if (addItemButton.length) {
        addItemButton.on('click', function (e) {
            e.preventDefault();
            const itemRowsLength = $('.addItemRow').length;
            const cloneItemRow = $('#cloneItemRow').clone();
            const textarea = cloneItemRow.find('textarea');
            const input = cloneItemRow.find('input');

            cloneItemRow.removeAttr('id');
            cloneItemRow.find('button').remove();
            cloneItemRow.insertBefore($('#addCloneBefore'));
            textarea.prop('name', `addDescriptions[${itemRowsLength + 1}]`);
            input.prop('name', `addAmounts[${itemRowsLength + 1}]`);
        })
    }

    /**
     * Show modal when the form is submitted correctly
     */
    const invoiceForm = $('#invoice-form');
    if (invoiceForm.length) {
        invoiceForm.on('submit', function(e) {
            e.preventDefault();
            if (invoiceForm[0].checkValidity()) {

                /**
                 * Button trainer 'create' to send data into backend server
                 * @type {*|jQuery|HTMLElement}
                 */
                // const trainerCreateBtn = $('#trainer-create');
                // if (trainerCreateBtn.length) {
                //     Swal.fire({
                //         icon: 'warning',
                //         title: trainerCreateBtn.attr('data-pre-title'),
                //         html: trainerCreateBtn.attr('data-pre-html'),
                //         showCancelButton: true,
                //         confirmButtonText: trainerCreateBtn.attr('data-pre-confirm-button-text'),
                //         cancelButtonText: trainerCreateBtn.attr('data-pre-cancel-button-text'),
                //     })
                //         .then((result) => {
                //             if (result.isConfirmed) {
                //                 Swal.fire({
                //                     icon: 'info',
                //                     title: trainerCreateBtn.attr('data-confirm-title'),
                //                     html: trainerCreateBtn.attr('data-confirm-html'),
                //                     allowOutsideClick: false,
                //                     allowEscapeKey: false,
                //                     didOpen: () => {
                //                         Swal.showLoading();
                //                     },
                //                 })
                //                 setTimeout(function () {
                //                     trainerForm[0].submit();
                //                 }, 1500);
                //             }
                //         });
                // }

                /**
                 * Button invoice 'edit' to send data via ajax to backend server
                 * @type {*|jQuery|HTMLElement}
                 */
                const invoiceEditBtn = $('#invoice-edit');
                if (invoiceEditBtn.length) {
                    // parse json from data-modal attribute from invoice edit button
                    const modal = JSON.parse(invoiceEditBtn.attr('data-modal'));

                    //
                    Swal.fire({
                        icon: 'warning',
                        title: modal.title,
                        html: modal.html,
                        showCancelButton: true,
                        confirmButtonText: modal.confirmButtonText,
                        cancelButtonText: modal.cancelButtonText,
                    })
                        .then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    icon: 'info',
                                    title: modal.confirm.title,
                                    html: modal.confirm.html,
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                })

                                let message;
                                let data = {};

                                const invoiceData = {
                                    'descriptions': {},
                                    'totals': {},
                                    'addDescriptions': {},
                                    'addAmounts': {},
                                };

                                const itemRows = $('.invoice-item');
                                itemRows.each(function (index, itemRow) {
                                    const id = $(itemRow).attr('data-id');
                                    invoiceData.descriptions[id] = $(itemRow).find('textarea').val();
                                    invoiceData.totals[id] = $(itemRow).find('input').val();
                                })

                                const addItemRows = $('.addItemRow');
                                addItemRows.each(function (index, addItemRow) {
                                    invoiceData.addDescriptions[index + 1] = $(addItemRow).find('textarea').val();
                                    invoiceData.addAmounts[index + 1] = $(addItemRow).find('input').val();
                                });

                                const config = {
                                    headers: {
                                        'X-CSRF-Token': csrfToken,
                                    }
                                };

                                setTimeout(function () {
                                    return axios.put(`${currentUri}`, invoiceData, config)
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
                                            Swal.showValidationMessage(`Request failed: ${error}`);
                                        });
                                }, 1500);
                            }
                        });
                }
            }
        });

        invoiceForm.on('click', '#delete-item', function (e) {
            e.preventDefault();
            const tbody = $(this).parents('tbody');
            const invoiceItemId = $(this).parents('tr').attr('data-id');

            // parse json from data-modal attribute from invoice edit button
            const modal = JSON.parse(tbody.attr('data-modal'));

            //
            Swal.fire({
                icon: 'warning',
                title: modal.title,
                html: modal.html,
                showCancelButton: true,
                confirmButtonText: modal.confirmButtonText,
                cancelButtonText: modal.cancelButtonText,
            })
                .then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            icon: 'info',
                            title: modal.confirm.title,
                            html: modal.confirm.html,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            },
                        })

                        let message;
                        let data = {};

                        const config = {
                            headers: {
                                'X-CSRF-Token': csrfToken,
                            }
                        };

                        setTimeout(function () {
                            return axios.delete(`${currentUri}/invoice-items/${invoiceItemId}`, config)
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
                                    Swal.showValidationMessage(`Request failed: ${error}`);
                                });
                        }, 1500);
                    }
                });
        })
    }
});
