$(document).ready(function() {

    const csrfToken = PageInfo.getCsrfToken();
    const currentUri = PageInfo.getCurrentUri();
    const userTable = $('#users-table');
    if (userTable.length) {

        const table = userTable.DataTable({pageLength: 10});
        table.order([0, 'desc']).draw();

        const tableBody= $('#users-table tbody');
        tableBody.on('click', '#delete-row', function () {

            const userId = $(this).parents('tr').attr('data-id');
            const tr = $(this).parents('table');
            const self = $(this);
            console.log(tr);

            const params = {
                element: userTable,
                tableElement: table,
                csrfToken: csrfToken,
                currentUri: currentUri.withOutParams(),
                userId: userId,
                context: self,
            };

            Modals.delModal(params);
        })

        const btnUserLock = $('#user-lock');
        if (btnUserLock.length) {
            tableBody.on('click', '#user-lock', function () {
                const cell = $(this).parents('tr');
                const id = $(this).parents('tr').attr('data-id');
                const status = $(this).parents('tr').attr('data-active');
                let message;
                let data = {};
                Swal.fire({
                    icon: 'warning',
                    title: (status === 'true') ? userTable.attr('data-lock-pre-title') : userTable.attr('data-unlock-pre-title'),
                    html: (status === 'true') ? userTable.attr('data-lock-pre-html') : userTable.attr('data-unlock-pre-html'),
                    showCancelButton: true,
                    confirmButtonText: (status === 'true') ? userTable.attr('data-lock-pre-confirm-button-text') : userTable.attr('data-unlock-pre-confirm-button-text'),
                    cancelButtonText: userTable.attr('data-lock-pre-cancel-button-text'),
                    showLoaderOnConfirm: true,
                    preConfirm: () => {

                        const user = {
                            active: status,
                        };
                        const config = {
                            headers: {
                                'X-CSRF-Token': csrfToken,
                            }
                        };
                        return axios.put(`${currentUri.withOutParams()}/edit/${id}`, user, config)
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
                                        `<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">${userTable.attr('data-unlock-status')}</span>`
                                        :
                                        `<span class="badge bg-danger badge-sm me-1 mb-1 mt-1 text-white">${userTable.attr('data-lock-status')}</span>`;

                                    const row = table.row($(this).parents('tr'));
                                    const cellStatus = table.cell(row, 4);
                                    cellStatus.data(statusFlag);
                                    cell.attr('data-active', response.status);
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
    const userForm = $('#user-form');
    if (userForm.length) {
        userForm.on('submit', function(e) {
            e.preventDefault();
            if (userForm[0].checkValidity()) {

                /**
                 * Button user 'create' to send data into backend server
                 * @type {*|jQuery|HTMLElement}
                 */
                const userCreateBtn = $('#user-create');
                if (userCreateBtn.length) {

                    const params = {
                        element: userCreateBtn,
                        formElement: userForm,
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
                const userEditBtn = $('#user-edit');
                if (userEditBtn.length) {

                    Swal.fire({
                        icon: 'warning',
                        title: userEditBtn.attr('data-pre-title'),
                        html: `${userEditBtn.attr('data-pre-html')}`,
                        showCancelButton: true,
                        confirmButtonText: userEditBtn.attr('data-pre-confirm-button-text'),
                        cancelButtonText: userEditBtn.attr('data-pre-cancel-button-text'),
                    })
                        .then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    icon: 'info',
                                    title: userEditBtn.attr('data-confirm-title'),
                                    html: userEditBtn.attr('data-confirm-html'),
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                })

                                let message;
                                let data = {};
                                const userData = {
                                    firstname: $('#firstname').val(),
                                    lastname: $('#lastname').val(),
                                    email: $('#email').val(),
                                    role_id: $('#role-id').val(),
                                    active: $('#active').length
                                        ? $('#active').is(':checked')
                                        : $('#active').val(),
                                };

                                const config = {
                                    headers: {
                                        'X-CSRF-Token': csrfToken,
                                    }
                                };

                                setTimeout(function () {
                                    return axios.put(`${currentUri.default()}`, userData, config)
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
     * Button to update the current password
     * @type {*|jQuery|HTMLElement}
     */
    const btnSaveNewPassword = $('#btn-save-new-password');
    if (btnSaveNewPassword.length)
    {
        const password1 = $('#new-password');
        const password2 = $('#repeat-new-password');
        btnSaveNewPassword.on('click', function () {
            if (password1.val() === password2.val() && (password1.val().length >= 6 || password2.val().length >= 6)) {
                let message;
                let data = {};
                Swal.fire({
                    icon: 'warning',
                    title: btnSaveNewPassword.attr('data-pre-title'),
                    html: btnSaveNewPassword.attr('data-pre-html'),
                    showCancelButton: true,
                    confirmButtonText: btnSaveNewPassword.attr('data-pre-confirm-button-text'),
                    cancelButtonText: btnSaveNewPassword.attr('data-pre-cancel-button-text'),
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        const passwordData = {
                            password1: password1.val(),
                            password2: password2.val(),
                        };
                        const config = {
                            headers: {
                                'X-CSRF-Token': csrfToken,
                            }
                        };
                        return axios.put(`${currentUri.default()}`, passwordData, config)
                            .then(response => {
                                /*if (!response.ok) {
                                    throw new Error(response.statusText)
                                }*/
                                return response.data;
                            })
                            .then(response => {
                                message = response.message;
                                if(response.success) {
                                    data.icon = 'success';
                                    data.title = 'Updated';
                                } else {
                                    data.title = 'Oops! an error';
                                    data.icon = 'error';
                                    let errors = '';
                                    if (response.data !== undefined) {
                                        for (let field in response.data.errors) {
                                            errors += `<li>${response.data.errors[field].regex}</li>`;
                                        }
                                        message = response.message + `<br><br>` + `<ul>${errors}</ul>`;
                                    } else {
                                        message = response.message;
                                    }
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
                        });
                        password1.val('');
                        password2.val('');
                    }
                });
            } else if (password1.val().length < 6 || password2.val().length < 6) {
                Swal.fire({
                    icon: 'warning',
                    title: btnSaveNewPassword.attr('data-cond1-title'),
                    text: btnSaveNewPassword.attr('data-cond1-html'),
                    confirmButtonText: 'Ok!',
                });
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: btnSaveNewPassword.attr('data-cond2-title'),
                    text: btnSaveNewPassword.attr('data-cond2-html'),
                    confirmButtonText: 'Ok!',
                });
            }
        });
    }


    /**
     * Represents a collection of profile input elements.
     *
     * @type {JQuery}
     */
    const profileInputs = $('.profile-input');
    if (profileInputs.length) {
        const resetBtn = $('#profile-reset');
        resetBtn.on('click', function (e) {
            e.preventDefault();
            profileInputs.each(function (index, elem) {
                elem.value = $(elem).attr('data-profile');
            });
        })
    }
});
