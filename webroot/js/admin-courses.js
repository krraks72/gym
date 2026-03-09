$(document).ready(function() {
    const csrfToken = PageInfo.getCsrfToken();
    const currentUri = PageInfo.getCurrentUri();
    const courseTable = $('#courses-table');
    if (courseTable.length) {

        const table = courseTable.DataTable({pageLength: 10});
        table.order([0, 'desc']).draw();

        const tableBody= $('#courses-table tbody');
        tableBody.on('click', '#delete-row', function () {
            const courseId = $(this).parents('tr').attr('data-id');
            const self = $(this);

            const params = {
                element: courseTable,
                tableElement: table,
                csrfToken: csrfToken,
                currentUri: currentUri.withOutParams(),
                userId: courseId,
                context: self,
            };

            Modals.delModal(params);
        })
    }


    /**
     * Show modal when the form is submitted correctly
     */
    const courseForm = $('#course-form');
    if (courseForm.length) {
        courseForm.on('submit', function(e) {
            e.preventDefault();
            if (courseForm[0].checkValidity()) {

                /**
                 * Button tax 'create' to send data into backend server
                 * @type {*|jQuery|HTMLElement}
                 */
                const courseCreateBtn = $('#course-create');
                if (courseCreateBtn.length) {
                    const params = {
                        element: courseCreateBtn,
                        formElement: courseForm,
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
                const courseEditBtn = $('#course-edit');
                if (courseEditBtn.length) {
                    Swal.fire({
                        icon: 'warning',
                        title: courseEditBtn.attr('data-pre-title'),
                        html: courseEditBtn.attr('data-pre-html'),
                        showCancelButton: true,
                        confirmButtonText: courseEditBtn.attr('data-pre-confirm-button-text'),
                        cancelButtonText: courseEditBtn.attr('data-pre-cancel-button-text'),
                    })
                        .then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    icon: 'info',
                                    title: courseEditBtn.attr('data-confirm-title'),
                                    html: courseEditBtn.attr('data-confirm-html'),
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                })

                                let message;
                                let data = {};
                                let days = [];

                                $('.day-checkbox').each(function() {
                                    if ($(this).prop('checked')) {
                                        const day = $(this).val();
                                        days.push(day);
                                    }
                                });

                                const imageInput = $('#avatar')[0].files[0];
                                const formData = new FormData();
                                if (imageInput) formData.append('avatar', imageInput);
                                formData.append('name', $('#name').val());
                                formData.append('qty', $('#qty').val());
                                formData.append('trainer_id', $('#trainer-id').val());
                                formData.append('total', $('#total').val());
                                formData.append('start_date', $('#start-date').val());
                                formData.append('end_date', $('#end-date').val());
                                formData.append('pre_start_time', $('#start-time').val());
                                formData.append('duration_minutes', $('#duration-minutes').val());
                                formData.append('hidden', $('#hidden').is(':checked'));
                                formData.append('short_description', $('#short-description').val());
                                formData.append('description', $('#description').val());
                                formData.append('tax_id', $('#tax-id').val());
                                formData.append('days', JSON.stringify(days));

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
                                            // console.log(response);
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
     * datepicker for start date input
     */
    const startDateInput = $('#start-date');
    if (startDateInput.length) {
        startDateInput.datetimepicker({
            format: 'YYYY-MM-DD',
        });
    }


    /**
     * datepicker for end date input
     */
    const endDateInput = $('#end-date');
    if (endDateInput.length) {
        endDateInput.datetimepicker({
            format: 'YYYY-MM-DD',
        });
    }


    /**
     * datepicker for start time input
     */
    const startTimeInput = $('#start-time');
    if (startTimeInput.length) {
        startTimeInput.datetimepicker({
            format: 'hh:mm A',
        });

        const minutesInput = $('#duration-minutes');
        const endTimeInput = $('#end-time');

        function calcularTiempoFinal() {
            const startTime = startTimeInput.val();
            const minutes = parseInt(minutesInput.val());
            if (!isNaN(minutes) && startTime) {
                const endTime = moment(startTime, 'hh:mm A').add(minutes, 'minutes').format('hh:mm A');
                endTimeInput.val(endTime);
            } else {
                endTimeInput.val('');
            }
        }

        startTimeInput.on('dp.change', calcularTiempoFinal);
        minutesInput.on('change', calcularTiempoFinal);
        calcularTiempoFinal();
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
