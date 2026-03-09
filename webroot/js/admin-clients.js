$(document).ready(function() {

    const csrfToken = PageInfo.getCsrfToken();
    const currentUri = PageInfo.getCurrentUri();
    const clientTable = $('#clients-table');
    if (clientTable.length) {
        const table = clientTable.DataTable({pageLength: 10});
        table.order([0, 'desc']).draw();

        const tableBody= $('#clients-table tbody');
        tableBody.on('click', '#delete-row', function () {
            const clientId = $(this).parents('tr').attr('data-id');
            const tr = $(this).parents('table');
            const self = $(this);

            const params = {
                element: clientTable,
                tableElement: table,
                csrfToken: csrfToken,
                currentUri: currentUri.withOutParams(),
                userId: clientId,
                context: self,
            };

            Modals.delModal(params);
        })
    }


    /**
     * Show modal when the form is submitted correctly
     */
    const clientForm = $('#client-form');
    if (clientForm.length) {
        clientForm.on('submit', function(e) {
            e.preventDefault();
            if (clientForm[0].checkValidity()) {

                /**
                 * Button client 'create' to send data into backend server
                 */
                const clientCreateBtn = $('#client-create');
                if (clientCreateBtn.length) {
                    const params = {
                        element: clientCreateBtn,
                        formElement: clientForm,
                        preIcon: 'warning',
                        confirmIcon: 'info',
                        timeout: 1500,
                    };
                    Modals.addModal(params);
                }

                /**
                 * Button client 'edit' to send data via ajax to backend server
                 * @type {*|jQuery|HTMLElement}
                 */
                const clientEditBtn = $('#client-edit');
                if (clientEditBtn.length) {

                    Swal.fire({
                        icon: 'warning',
                        title: clientEditBtn.attr('data-pre-title'),
                        html: clientEditBtn.attr('data-pre-html'),
                        showCancelButton: true,
                        confirmButtonText: clientEditBtn.attr('data-pre-confirm-button-text'),
                        cancelButtonText: clientEditBtn.attr('data-pre-cancel-button-text'),
                    })
                        .then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    icon: 'info',
                                    title: clientEditBtn.attr('data-confirm-title'),
                                    html: clientEditBtn.attr('data-confirm-html'),
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                })

                                let message;
                                let data = {};
                                const clientData = {
                                    firstname: $('#firstname').val(),
                                    lastname: $('#lastname').val(),
                                    email: $('#email').val(),
                                    phonenumber: $('#phonenumber').val(),
                                    document_type_id: $('#document-type-id').val(),
                                    document: $('#document').val(),
                                    country: $('#country').val(),
                                    state: $('#state').val(),
                                    city: $('#city').val(),
                                    address1: $('#address1').val(),
                                    address2: $('#address2').val(),
                                    birthday: $('#birthday').val(),
                                    email_verified: $('#email-verified').is(':checked'),
                                };

                                console.log(clientData);
                                // throw new Error('error pape');

                                const config = {
                                    headers: {
                                        'X-CSRF-Token': csrfToken,
                                    }
                                };

                                setTimeout(function () {
                                    return axios.put(`${currentUri.default()}`, clientData, config)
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


    /**
     * datepicker for birthday input
     */
    const birthdayInput = $('#birthday');
    if (birthdayInput.length) {
        birthdayInput.datetimepicker({
            format: 'YYYY-MM-DD',
        });
    }

    /**
     * Button to update the current password
     * @type {*|jQuery|HTMLElement}
     */
    const btnSaveNewPassword = $('#btn-save-new-password');
    if (btnSaveNewPassword.length)
    {
        const password1 = $('#new-password');
        const password2 = $('#repeat-new-password');
        btnSaveNewPassword.on('click', function (e) {
            e.preventDefault();
            const params = {
                btnElement: btnSaveNewPassword,
                password1: password1,
                password2: password2,
                csrfToken: csrfToken,
                currentUri: currentUri.default(),
            };
            Modals.updatePasswordModal(params);
        });
    }
});
