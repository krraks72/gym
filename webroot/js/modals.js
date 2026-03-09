
class Modals {
    static addModal(params) {

        Swal.fire({
            icon: params.preIcon,
            title: params.element.attr('data-pre-title'),
            html: params.element.attr('data-pre-html'),
            showCancelButton: true,
            confirmButtonText: params.element.attr('data-pre-confirm-button-text'),
            cancelButtonText: params.element.attr('data-pre-cancel-button-text'),
        })
            .then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: params.confirmIcon,
                        title: params.element.attr('data-confirm-title'),
                        html: params.element.attr('data-confirm-html'),
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        },
                    })
                    setTimeout(function () {
                        params.formElement[0].submit();
                    }, params.timeout);
                }
            });
    }

    static delModal(params) {
        let data = {};
        let message;
        Swal.fire({
            icon: 'warning',
            title: params.element.attr('data-delete-title'),
            html: params.element.attr('data-delete-html'),
            showCancelButton: true,
            confirmButtonText: params.element.attr('data-delete-confirm-button-text'),
            cancelButtonText: params.element.attr('data-delete-cancel-button-text'),
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return axios.delete(`${params.currentUri}/${params.userId}`, {
                    headers: {
                        'X-CSRF-Token': params.csrfToken,
                    }
                })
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
                            data.title = 'Deleted'
                            params.tableElement
                                .row( params.context.parents('tr') )
                                .remove()
                                .draw();
                        } else {
                            data.title = 'Oops! an error';
                            data.icon = 'error';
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
                    text: message,
                })
            }
        });
    }

    static updatePasswordModal(params) {
        if (params.password1.val() === params.password2.val() && (params.password1.val().length >= 6 || params.password2.val().length >= 6)) {
            let message;
            let data = {};
            Swal.fire({
                icon: 'warning',
                title: params.btnElement.attr('data-pre-title'),
                html: params.btnElement.attr('data-pre-html'),
                showCancelButton: true,
                confirmButtonText: params.btnElement.attr('data-pre-confirm-button-text'),
                cancelButtonText: params.btnElement.attr('data-pre-cancel-button-text'),
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    const passwordData = {
                        password1: params.password1.val(),
                        password2: params.password2.val(),
                    };
                    const config = {
                        headers: {
                            'X-CSRF-Token': params.csrfToken,
                        }
                    };
                    return axios.put(`${params.currentUri}`, passwordData, config)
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
                    params.password1.val('');
                    params.password2.val('');
                }
            });
        } else if (params.password1.val().length < 6 || params.password2.val().length < 6) {
            Swal.fire({
                icon: 'warning',
                title: params.btnElement.attr('data-cond1-title'),
                text: params.btnElement.attr('data-cond1-html'),
                confirmButtonText: 'Ok!',
            });
        } else {
            Swal.fire({
                icon: 'warning',
                title: params.btnElement.attr('data-cond2-title'),
                text: params.btnElement.attr('data-cond2-html'),
                confirmButtonText: 'Ok!',
            });
        }
    }

    static eventLoadingModal(params) {
        return Swal.fire({
            icon: 'info',
            title: params.title,
            html: params.html,
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            },
        });
    }
}
