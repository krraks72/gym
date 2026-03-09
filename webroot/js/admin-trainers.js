$(document).ready(function() {

    const csrfToken = PageInfo.getCsrfToken();
    const currentUri = PageInfo.getCurrentUri();
    const trainerTable = $('#trainers-table');
    if (trainerTable.length) {

        const table = trainerTable.DataTable({pageLength: 10});
        table.order([0, 'desc']).draw();

        const tableBody= $('#trainers-table tbody');
        tableBody.on('click', '#delete-row', function () {

            const userId = $(this).parents('tr').attr('data-id');
            const self = $(this);

            const params = {
                element: trainerTable,
                tableElement: table,
                csrfToken: csrfToken,
                currentUri: currentUri.withOutParams(),
                userId: userId,
                context: self,
            };

            Modals.delModal(params);
        })

        const btnTrainerHidden = $('#trainer-hidden');
        if (btnTrainerHidden.length) {
            tableBody.on('click', '#trainer-hidden', function () {
                const cell = $(this).parents('tr');
                const id = $(this).parents('tr').attr('data-id');
                const status = $(this).parents('tr').attr('data-active');
                let message;
                let data = {};
                Swal.fire({
                    icon: 'warning',
                    title: (status === 'true') ? trainerTable.attr('data-lock-pre-title') : trainerTable.attr('data-unlock-pre-title'),
                    html: (status === 'true') ? trainerTable.attr('data-lock-pre-html') : trainerTable.attr('data-unlock-pre-html'),
                    showCancelButton: true,
                    confirmButtonText: (status === 'true') ? trainerTable.attr('data-lock-pre-confirm-button-text') : trainerTable.attr('data-unlock-pre-confirm-button-text'),
                    cancelButtonText: trainerTable.attr('data-lock-pre-cancel-button-text'),
                    showLoaderOnConfirm: true,
                    preConfirm: () => {

                        const trainer = {
                            hidden: status,
                        };
                        const config = {
                            headers: {
                                'X-CSRF-Token': csrfToken,
                            }
                        };
                        return axios.put(`${currentUri.withOutParams()}/edit/${id}`, trainer, config)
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
                                        `<span class="badge bg-danger badge-sm me-1 mb-1 mt-1 text-white">${trainerTable.attr('data-lock-status')}</span>`
                                        :
                                        `<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">${trainerTable.attr('data-unlock-status')}</span>`;

                                    const row = table.row($(this).parents('tr'));
                                    const cellStatus = table.cell(row, 5);
                                    cellStatus.data(statusFlag);
                                    cell.attr('data-active', !response.status);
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
    const trainerForm = $('#trainer-form');
    if (trainerForm.length) {
        trainerForm.on('submit', function(e) {
            e.preventDefault();
            if (trainerForm[0].checkValidity()) {

                /**
                 * Button trainer 'create' to send data into backend server
                 * @type {*|jQuery|HTMLElement}
                 */
                const trainerCreateBtn = $('#trainer-create');
                if (trainerCreateBtn.length) {

                    const params = {
                        element: trainerCreateBtn,
                        formElement: trainerForm,
                        preIcon: 'warning',
                        confirmIcon: 'info',
                        timeout: 1500,
                    };

                    Modals.addModal(params);
                }

                /**
                 * Button trainer 'edit' to send data via ajax to backend server
                 * @type {*|jQuery|HTMLElement}
                 */
                const trainerEditBtn = $('#trainer-edit');
                if (trainerEditBtn.length) {
                    Swal.fire({
                        icon: 'warning',
                        title: trainerEditBtn.attr('data-pre-title'),
                        html: trainerEditBtn.attr('data-pre-html'),
                        showCancelButton: true,
                        confirmButtonText: trainerEditBtn.attr('data-pre-confirm-button-text'),
                        cancelButtonText: trainerEditBtn.attr('data-pre-cancel-button-text'),
                    })
                        .then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    icon: 'info',
                                    title: trainerEditBtn.attr('data-confirm-title'),
                                    html: trainerEditBtn.attr('data-confirm-html'),
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                })

                                let message;
                                let data = {};
                                const trainerData = {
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
                                    hidden: $('#hidden').is(':checked'),
                                    social_networks: {
                                        facebook: $('input[name="social_networks[facebook]"]').val(),
                                        twitter: $('input[name="social_networks[twitter]"]').val(),
                                        instagram: $('input[name="social_networks[instagram]"]').val(),
                                        youtube: $('input[name="social_networks[youtube]"]').val(),
                                    },
                                };

                                const imageInput = $('#avatar')[0].files[0];
                                const formData = new FormData();
                                if (imageInput) formData.append('avatar', imageInput);
                                formData.append('firstname', $('#firstname').val());
                                formData.append('lastname', $('#lastname').val());
                                formData.append('email', $('#email').val());
                                formData.append('phonenumber', $('#phonenumber').val());
                                formData.append('document_type_id', $('#document-type-id').val());
                                formData.append('document', $('#document').val());
                                formData.append('country', $('#country').val());
                                formData.append('state', $('#state').val());
                                formData.append('city', $('#city').val());
                                formData.append('address1', $('#address1').val());
                                formData.append('address2', $('#address2').val());
                                formData.append('birthday', $('#birthday').val());
                                formData.append('hidden', $('#hidden').is(':checked'));
                                formData.append('social_networks', JSON.stringify({
                                    facebook: $('input[name="social_networks[facebook]"]').val(),
                                    twitter: $('input[name="social_networks[twitter]"]').val(),
                                    instagram: $('input[name="social_networks[instagram]"]').val(),
                                    youtube: $('input[name="social_networks[youtube]"]').val(),
                                }));

                                const config = {
                                    headers: {
                                        'X-CSRF-Token': csrfToken,
                                        'Content-Type': 'multipart/form-data'
                                    }
                                };

                                setTimeout(function () {
                                    return axios.post(`${currentUri.default()}`, formData, config)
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
     * image preview
     */
    // Capturar el evento de cambio del input de tipo file
    $('#avatar').change(function() {
        // Obtener el archivo seleccionado
        var file = this.files[0];

        // Restringir el tamaño de las imágenes
        if(file.size > 2097152){
            Swal.fire({
                icon: 'warning',
                title: 'Filesize',
                html: 'The file size is so big!',
                confirmButtonText: 'ok',
            })
            this.value = "";
            return false;
        }

        // Definir una variable para almacenar la url de la imagen
        var imageUrl;
        // Validar el contenido del file para su procesamiento
        if (file === undefined) {
            // Si file es undefined entonces se obtiene el contenido del atributo data-image
            imageUrl = $('#preview-avatar').attr('data-image');
        } else {
            // Almacenar el objeto URL para obtener una URL temporal de la imagen
            imageUrl = URL.createObjectURL(file);
        }
        // Mostrar la vista previa de la imagen en el elemento <span>
        $('#preview-avatar').css('background-image', 'url(' + imageUrl + ')');
    });

    // Capturar el evento click del input de tipo button (delete)
    $('#preview-rollback').click(function () {
        // definir una variable para almacenar el contenido del atributo data-image
        var imageUrl = $('#preview-avatar').attr('data-image');
        // Restablecer el valor del input tipo file
        $('#avatar').val('');
        // Mostrar la vista previa de la imagen en el elemento <span>
        $('#preview-avatar').css('background-image', 'url(' + imageUrl + ')');
    });
});
