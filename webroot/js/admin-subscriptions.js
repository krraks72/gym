$(document).ready(function() {

    const csrfToken = PageInfo.getCsrfToken();
    const currentUri = PageInfo.getCurrentUri();
    const subscriptionTable = $('#subscriptions-table');
    if (subscriptionTable.length) {

        const table = subscriptionTable.DataTable({pageLength: 10});
        table.order([0, 'desc']).draw();

        const tableBody= $('#subscriptions-table tbody');
        tableBody.on('click', '#delete-row', function () {
            const subscriptionId = $(this).parents('tr').attr('data-id');
            const self = $(this);
            const params = {
                element: subscriptionTable,
                tableElement: table,
                csrfToken: csrfToken,
                currentUri: currentUri.withOutParams(),
                userId: subscriptionId,
                context: self,
            };
            Modals.delModal(params);
        })

    }


    /**
     * Show modal when the form is submitted correctly
     */
    // const trainerForm = $('#trainer-form');
    // if (trainerForm.length) {
    //     trainerForm.on('submit', function(e) {
    //         e.preventDefault();
    //         if (trainerForm[0].checkValidity()) {
    //
    //             /**
    //              * Button trainer 'create' to send data into backend server
    //              * @type {*|jQuery|HTMLElement}
    //              */
    //             const trainerCreateBtn = $('#trainer-create');
    //             if (trainerCreateBtn.length) {
    //                 Swal.fire({
    //                     icon: 'warning',
    //                     title: trainerCreateBtn.attr('data-pre-title'),
    //                     html: trainerCreateBtn.attr('data-pre-html'),
    //                     showCancelButton: true,
    //                     confirmButtonText: trainerCreateBtn.attr('data-pre-confirm-button-text'),
    //                     cancelButtonText: trainerCreateBtn.attr('data-pre-cancel-button-text'),
    //                 })
    //                     .then((result) => {
    //                         if (result.isConfirmed) {
    //                             Swal.fire({
    //                                 icon: 'info',
    //                                 title: trainerCreateBtn.attr('data-confirm-title'),
    //                                 html: trainerCreateBtn.attr('data-confirm-html'),
    //                                 allowOutsideClick: false,
    //                                 allowEscapeKey: false,
    //                                 didOpen: () => {
    //                                     Swal.showLoading();
    //                                 },
    //                             })
    //                             setTimeout(function () {
    //                                 trainerForm[0].submit();
    //                             }, 1500);
    //                         }
    //                     });
    //             }
    //
    //             /**
    //              * Button trainer 'edit' to send data via ajax to backend server
    //              * @type {*|jQuery|HTMLElement}
    //              */
    //             const trainerEditBtn = $('#trainer-edit');
    //             if (trainerEditBtn.length) {
    //                 Swal.fire({
    //                     icon: 'warning',
    //                     title: trainerEditBtn.attr('data-pre-title'),
    //                     html: trainerEditBtn.attr('data-pre-html'),
    //                     showCancelButton: true,
    //                     confirmButtonText: trainerEditBtn.attr('data-pre-confirm-button-text'),
    //                     cancelButtonText: trainerEditBtn.attr('data-pre-cancel-button-text'),
    //                 })
    //                     .then((result) => {
    //                         if (result.isConfirmed) {
    //                             Swal.fire({
    //                                 icon: 'info',
    //                                 title: trainerEditBtn.attr('data-confirm-title'),
    //                                 html: trainerEditBtn.attr('data-confirm-html'),
    //                                 allowOutsideClick: false,
    //                                 allowEscapeKey: false,
    //                                 didOpen: () => {
    //                                     Swal.showLoading();
    //                                 },
    //                             })
    //
    //                             let message;
    //                             let data = {};
    //                             const trainerData = {
    //                                 firstname: $('#firstname').val(),
    //                                 lastname: $('#lastname').val(),
    //                                 email: $('#email').val(),
    //                                 phonenumber: $('#phonenumber').val(),
    //                                 document_type_id: $('#document-type-id').val(),
    //                                 document: $('#document').val(),
    //                                 country: $('#country').val(),
    //                                 state: $('#state').val(),
    //                                 city: $('#city').val(),
    //                                 address1: $('#address1').val(),
    //                                 address2: $('#address2').val(),
    //                                 birthday: $('#birthday').val(),
    //                                 hidden: $('#hidden').is(':checked'),
    //                             };
    //
    //                             const config = {
    //                                 headers: {
    //                                     'X-CSRF-Token': csrfToken,
    //                                 }
    //                             };
    //
    //                             setTimeout(function () {
    //                                 return axios.put(`${currentUri}`, trainerData, config)
    //                                     .then(response => response.data)
    //                                     .then(response => {
    //                                         console.log(response);
    //                                         message = response.message;
    //                                         if (response.success) {
    //                                             data.icon = 'success';
    //                                             data.title = 'Saved';
    //                                         } else {
    //                                             data.title = 'Oops! an error';
    //                                             data.icon = 'error';
    //                                             let errors = '';
    //                                             if (response.errors) {
    //                                                 for (let field in response.errors) {
    //                                                     errors += `<li>${response.errors[field].regex}</li>`;
    //                                                 }
    //                                                 errors = `<br><br>` + `<ul>${errors}</ul>`;
    //                                             }
    //                                             message = response.message + errors;
    //                                         }
    //                                         return response.success;
    //                                     })
    //                                     .then((response) => {
    //                                         if (response === true) {
    //                                             location.reload();
    //                                         } else {
    //                                             Swal.fire({
    //                                                 icon: data.icon,
    //                                                 title: data.title,
    //                                                 html: message,
    //                                             });
    //                                         }
    //                                     })
    //                                     .catch(error => {
    //                                         Swal.showValidationMessage(`Request failed: ${error}`);
    //                                     });
    //                             }, 1500);
    //                         }
    //                     });
    //             }
    //         }
    //     });
    // }
});
