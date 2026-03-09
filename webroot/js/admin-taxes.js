$(document).ready(function() {
    const csrfToken = PageInfo.getCsrfToken();
    const currentUri = PageInfo.getCurrentUri();
    const taxTable = $('#taxes-table');
    if (taxTable.length) {

        const table = taxTable.DataTable({pageLength: 10});
        table.order([0, 'asc']).draw();

        const tableBody= $('#taxes-table tbody');
        tableBody.on('click', '#delete-row', function () {
            const taxId = $(this).parents('tr').attr('data-id');
            const self = $(this);

            const params = {
                element: taxTable,
                tableElement: table,
                csrfToken: csrfToken,
                currentUri: currentUri.withOutParams(),
                userId: taxId,
                context: self,
            };

            Modals.delModal(params);
        })
    }


    /**
     * Show modal when the form is submitted correctly
     */
    const taxForm = $('#tax-form');
    if (taxForm.length) {
        taxForm.on('submit', function(e) {
            e.preventDefault();
            if (taxForm[0].checkValidity()) {

                /**
                 * Button tax 'create' to send data into backend server
                 * @type {*|jQuery|HTMLElement}
                 */
                const taxCreateBtn = $('#tax-create');
                if (taxCreateBtn.length) {
                    const params = {
                        element: taxCreateBtn,
                        formElement: taxForm,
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
                const taxEditBtn = $('#tax-edit');
                if (taxEditBtn.length) {
                    Swal.fire({
                        icon: 'warning',
                        title: taxEditBtn.attr('data-pre-title'),
                        html: taxEditBtn.attr('data-pre-html'),
                        showCancelButton: true,
                        confirmButtonText: taxEditBtn.attr('data-pre-confirm-button-text'),
                        cancelButtonText: taxEditBtn.attr('data-pre-cancel-button-text'),
                    })
                        .then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    icon: 'info',
                                    title: taxEditBtn.attr('data-confirm-title'),
                                    html: taxEditBtn.attr('data-confirm-html'),
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                })

                                let message;
                                let data = {};
                                const taxData = {
                                    name: $('#name').val(),
                                    rate: $('#rate').val(),
                                    country: $('#country').val(),
                                    status: $('#status').is(':checked'),
                                };

                                const config = {
                                    headers: {
                                        'X-CSRF-Token': csrfToken,
                                    }
                                };

                                setTimeout(function () {
                                    return axios.put(`${currentUri.withOutParams()}`, taxData, config)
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
                                        });
                                }, 1500);
                            }
                        });
                }
            }
        });
    }
});
