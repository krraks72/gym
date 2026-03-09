$(document).ready(function() {

    const csrfToken = PageInfo.getCsrfToken();
    const currentUri = PageInfo.getCurrentUri();
    const documentTypeTable = $('#document-types-table');
    if (documentTypeTable.length) {

        const table = documentTypeTable.DataTable({pageLength: 10});
        table.order([0, 'desc']).draw();

        const tableBody= $('#document-types-table tbody');
        tableBody.on('click', '#delete-row', function () {

            const documentTypeId = $(this).parents('tr').attr('data-id');
            const tr = $(this).parents('table');
            const self = $(this);

            const params = {
                element: documentTypeTable,
                tableElement: table,
                csrfToken: csrfToken,
                currentUri: currentUri.withOutParams(),
                userId: documentTypeId,
                context: self,
            };

            Modals.delModal(params);
        })
    }


    /**
     * Show modal when the form is submitted correctly
     */
    const documentTypeForm = $('#document-type-form');
    if (documentTypeForm.length) {
        documentTypeForm.on('submit', function (e) {
            e.preventDefault();
            if (documentTypeForm[0].checkValidity()) {

                /**
                 * Button document type 'create' to send data into backend server
                 */
                const documentTypeCreateBtn = $('#document-type-create');
                if (documentTypeCreateBtn.length) {
                    const params = {
                        element: documentTypeCreateBtn,
                        formElement: documentTypeForm,
                        preIcon: 'warning',
                        confirmIcon: 'info',
                        timeout: 1500,
                    };

                    Modals.addModal(params);
                }

                /**
                 * Button document type 'edit' to send data via ajax to backend server
                 */
                const documentTypeEditBtn = $('#document-type-edit');
                if (documentTypeEditBtn.length) {
                    Swal.fire({
                        icon: 'warning',
                        title: documentTypeEditBtn.attr('data-pre-title'),
                        html: documentTypeEditBtn.attr('data-pre-html'),
                        showCancelButton: true,
                        confirmButtonText: documentTypeEditBtn.attr('data-pre-confirm-button-text'),
                        cancelButtonText: documentTypeEditBtn.attr('data-pre-cancel-button-text'),
                    })
                        .then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    icon: 'info',
                                    title: documentTypeEditBtn.attr('data-confirm-title'),
                                    html: documentTypeEditBtn.attr('data-confirm-html'),
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                })

                                let message;
                                let data = {};
                                const documentTypeData = {
                                    name: $('#name').val(),
                                    initials: $('#initials').val(),
                                };

                                const config = {
                                    headers: {
                                        'X-CSRF-Token': csrfToken,
                                    }
                                };

                                setTimeout(function () {
                                    return axios.put(`${currentUri.default()}`, documentTypeData, config)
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
