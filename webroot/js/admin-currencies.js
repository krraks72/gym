$(document).ready(function() {

    const csrfToken = PageInfo.getCsrfToken();
    const currentUri = PageInfo.getCurrentUri();
    const currencyTable = $('#currencies-table');
    if (currencyTable.length) {

        const table = currencyTable.DataTable({pageLength: 10});
        table.order([0, 'asc']).draw();

        const tableBody= $('#currencies-table tbody');
        tableBody.on('click', '#delete-row', function () {

            const currencyId = $(this).parents('tr').attr('data-id');
            const self = $(this);

            const params = {
                element: currencyTable,
                tableElement: table,
                csrfToken: csrfToken,
                currentUri: currentUri.withOutParams(),
                userId: currencyId,
                context: self,
            };

            Modals.delModal(params);
        })
    }


    /**
     * Show modal when the form is submitted correctly
     */
    const currencyForm = $('#currency-form');
    if (currencyForm.length) {
        currencyForm.on('submit', function(e) {
            e.preventDefault();
            if (currencyForm[0].checkValidity()) {

                /**
                 * Button currency 'create' to send data into backend server
                 * @type {*|jQuery|HTMLElement}
                 */
                const currencyCreateBtn = $('#currency-create');
                if (currencyCreateBtn.length) {
                    const params = {
                        element: currencyCreateBtn,
                        formElement: currencyForm,
                        preIcon: 'warning',
                        confirmIcon: 'info',
                        timeout: 1500,
                    };
                    Modals.addModal(params);
                }

                /**
                 * Button user 'edit' to send data via ajax to backend server
                 * @type {*|jQuery|HTMLElement}
                 */
                const currencyEditBtn = $('#currency-edit');
                if (currencyEditBtn.length) {

                    Swal.fire({
                        icon: 'warning',
                        title: currencyEditBtn.attr('data-pre-title'),
                        html: currencyEditBtn.attr('data-pre-html'),
                        showCancelButton: true,
                        confirmButtonText: currencyEditBtn.attr('data-pre-confirm-button-text'),
                        cancelButtonText: currencyEditBtn.attr('data-pre-cancel-button-text'),
                    })
                        .then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    icon: 'info',
                                    title: currencyEditBtn.attr('data-confirm-title'),
                                    html: currencyEditBtn.attr('data-confirm-html'),
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                })

                                let message;
                                let data = {};
                                const currencyData = {
                                    name: $('#name').val(),
                                    code: $('#code').val(),
                                    symbol: $('#symbol').val(),
                                    decimal_places: $('#decimal-places').val(),
                                    exchange_rate: $('#exchange-rate').val(),
                                    hidden: $('#hidden').is(':checked'),
                                    status: $('#status ').is(':checked'),
                                };

                                if (currencyData.status && $('#exchange-rate').prop('required')) {
                                    delete currencyData.exchange_rate;
                                }

                                const config = {
                                    headers: {
                                        'X-CSRF-Token': csrfToken,
                                    }
                                };

                                setTimeout(function () {
                                    return axios.put(`${currentUri.withOutParams()}`, currencyData, config)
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
