$(document).ready(function() {

    const csrfToken = PageInfo.getCsrfToken();
    const currentUri = PageInfo.getCurrentUri();
    const roleTable = $('#roles-table');
    if (roleTable.length) {

        const table = roleTable.DataTable({pageLength: 10});
        table.order([0, 'asc']).draw();

        const tableBody= $('#roles-table tbody');
        tableBody.on('click', '#delete-row', function () {

            const roleId = $(this).parents('tr').attr('data-id');
            const tr = $(this).parents('table');
            const self = $(this);

            const params = {
                element: roleTable,
                tableElement: table,
                csrfToken: csrfToken,
                currentUri: currentUri.withOutParams(),
                userId: roleId,
                context: self,
            };

            Modals.delModal(params);
        })
    }


    /**
     * Show modal when the form is submitted correctly
     */
    const roleForm = $('#role-form');
    if (roleForm.length) {
        roleForm.on('submit', function (e) {
            e.preventDefault();
            if (roleForm[0].checkValidity()) {

                /**
                 * Button role 'create' to send data into backend server
                 */
                const roleCreateBtn = $('#role-create');
                if (roleCreateBtn.length) {
                    const params = {
                        element: roleCreateBtn,
                        formElement: roleForm,
                        preIcon: 'warning',
                        confirmIcon: 'info',
                        timeout: 1500,
                    };
                    Modals.addModal(params);
                }

                /**
                 * Button role 'edit' to send data via ajax to backend server
                 */
                const roleEditBtn = $('#role-edit');
                if (roleEditBtn.length) {
                    Swal.fire({
                        icon: 'warning',
                        title: roleEditBtn.attr('data-pre-title'),
                        html: roleEditBtn.attr('data-pre-html'),
                        showCancelButton: true,
                        confirmButtonText: roleEditBtn.attr('data-pre-confirm-button-text'),
                        cancelButtonText: roleEditBtn.attr('data-pre-cancel-button-text'),
                    })
                        .then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    icon: 'info',
                                    title: roleEditBtn.attr('data-confirm-title'),
                                    html: roleEditBtn.attr('data-confirm-html'),
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                })

                                let message;
                                let data = {};

                                let permissionsRawData = [];

                                $('.role-checkbox').each(function () {
                                    if ($(this).prop('checked')) {
                                        const p = {
                                            permission_id: parseInt($(this).val()),
                                            id: `${Math.floor(Math.random() * 1000) + 1}`,
                                        }
                                        permissionsRawData.push(p);
                                    }
                                });

                                const roleData = {
                                    name: $('#name').val(),
                                    description: $('#description').val(),
                                    role_permissions: permissionsRawData,
                                };

                                const config = {
                                    headers: {
                                        'X-CSRF-Token': csrfToken,
                                    }
                                };

                                setTimeout(function () {
                                    return axios.put(`${currentUri.default()}`, roleData, config)
                                        .then(response => {
                                            /*if (!response.ok) {
                                                throw new Error(response.statusText)
                                            }*/
                                            return response.data;
                                        })
                                        .then(response => {
                                            console.log(response);
                                            message = response.message;
                                            if (response.success) {
                                                data.icon = 'success';
                                                data.title = 'Saved';
                                            } else {
                                                // data.title = 'Oops! an error';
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
                                            return response;
                                        })
                                        .then(response => {
                                            if (response.success === true) {
                                                location.reload();
                                            } else {
                                                Swal.fire({
                                                    icon: data.icon,
                                                    title: response.title,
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
});


$(document).ready(function () {

    const uri = window.location.href || $("meta[name='webpage']").attr('content');
    const csrfToken = $('meta[name="csrfToken"]').attr('content');

    // Obtener todos los checkboxes de "Read"
    const readCheckboxes = document.querySelectorAll('.custom-controls-stacked input[data-type="read"]');

    // Agregar event listener a cada checkbox de "Read"
    readCheckboxes.forEach(function(checkbox) {

        if (checkbox.checked) {
            const groupContainer = checkbox.closest('.custom-controls-stacked');
            const otherCheckboxes = groupContainer.querySelectorAll('input[type="checkbox"]:not([data-type="read"])');
            otherCheckboxes.forEach(function(otherCheckbox) {
                otherCheckbox.disabled = false;
            });
        }

        checkbox.addEventListener('change', function() {

            // Obtener el contenedor del grupo de checkboxes
            const groupContainer = this.closest('.custom-controls-stacked');

            // Obtener todos los checkboxes restantes dentro del mismo grupo
            const otherCheckboxes = groupContainer.querySelectorAll('input[type="checkbox"]:not([data-type="read"])');

            // Deshabilitar y desmarcar los checkboxes si read está marcado
            if (!this.checked) {
                otherCheckboxes.forEach(function(otherCheckbox) {
                    otherCheckbox.disabled = false;
                    otherCheckbox.checked = false;
                }, this);
            }

            // Habilitar o deshabilitar los checkboxes restantes según el estado de "Read"
            otherCheckboxes.forEach(function(otherCheckbox) {
                otherCheckbox.disabled = !this.checked;
            }, this);

        });
    });
});
