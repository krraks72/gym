$(document).ready(function() {
    const csrfToken = PageInfo.getCsrfToken();
    const currentUri = PageInfo.getCurrentUri();
    const orderTable = $('#orders-table');
    if (orderTable.length) {

        const table = orderTable.DataTable({pageLength: 10});
        table.order([0, 'desc']).draw();

        const tableBody= $('#orders-table tbody');
        tableBody.on('click', '#delete-row', function () {
            const orderId = $(this).parents('tr').attr('data-id');
            const self = $(this);

            const params = {
                element: orderTable,
                tableElement: table,
                csrfToken: csrfToken,
                currentUri: currentUri.withOutParams(),
                userId: orderId,
                context: self,
            };

            Modals.delModal(params);
        })
    }

    /**
     * Show modal when the form is submitted correctly
     */
    // const courseForm = $('#course-form');
    // if (courseForm.length) {
    //     courseForm.on('submit', function(e) {
    //         e.preventDefault();
    //         if (courseForm[0].checkValidity()) {
    //
    //             /**
    //              * Button tax 'create' to send data into backend server
    //              * @type {*|jQuery|HTMLElement}
    //              */
    //             const courseCreateBtn = $('#course-create');
    //             if (courseCreateBtn.length) {
    //                 Swal.fire({
    //                     icon: 'warning',
    //                     title: courseCreateBtn.attr('data-pre-title'),
    //                     html: courseCreateBtn.attr('data-pre-html'),
    //                     showCancelButton: true,
    //                     confirmButtonText: courseCreateBtn.attr('data-pre-confirm-button-text'),
    //                     cancelButtonText: courseCreateBtn.attr('data-pre-cancel-button-text'),
    //                 })
    //                     .then((result) => {
    //                         if (result.isConfirmed) {
    //                             Swal.fire({
    //                                 icon: 'info',
    //                                 title: courseCreateBtn.attr('data-confirm-title'),
    //                                 html: courseCreateBtn.attr('data-confirm-html'),
    //                                 allowOutsideClick: false,
    //                                 allowEscapeKey: false,
    //                                 didOpen: () => {
    //                                     Swal.showLoading();
    //                                 },
    //                             })
    //                             setTimeout(function () {
    //                                 courseForm[0].submit();
    //                             }, 1500);
    //                         }
    //                     });
    //             }
    //
    //             /**
    //              * Button tax 'edit' to send data via ajax to backend server
    //              * @type {*|jQuery|HTMLElement}
    //              */
    //             const courseEditBtn = $('#course-edit');
    //             if (courseEditBtn.length) {
    //                 Swal.fire({
    //                     icon: 'warning',
    //                     title: courseEditBtn.attr('data-pre-title'),
    //                     html: courseEditBtn.attr('data-pre-html'),
    //                     showCancelButton: true,
    //                     confirmButtonText: courseEditBtn.attr('data-pre-confirm-button-text'),
    //                     cancelButtonText: courseEditBtn.attr('data-pre-cancel-button-text'),
    //                 })
    //                     .then((result) => {
    //                         if (result.isConfirmed) {
    //                             Swal.fire({
    //                                 icon: 'info',
    //                                 title: courseEditBtn.attr('data-confirm-title'),
    //                                 html: courseEditBtn.attr('data-confirm-html'),
    //                                 allowOutsideClick: false,
    //                                 allowEscapeKey: false,
    //                                 didOpen: () => {
    //                                     Swal.showLoading();
    //                                 },
    //                             })
    //
    //                             let message;
    //                             let data = {};
    //                             let days = [];
    //
    //                             $('.day-checkbox').each(function() {
    //                                 if ($(this).prop('checked')) {
    //                                     const day = $(this).val();
    //                                     days.push(day);
    //                                 }
    //                             });
    //
    //                             const courseData = {
    //                                 name: $('#name').val(),
    //                                 qty: $('#qty').val(),
    //                                 trainer_id: $('#trainer-id').val(),
    //                                 total: $('#total').val(),
    //                                 start_date: $('#start-date').val(),
    //                                 end_date: $('#end-date').val(),
    //                                 start_time: $('#start-time').val(),
    //                                 duration_minutes: $('#duration-minutes').val(),
    //                                 hidden: $('#hidden').is(':checked'),
    //                                 shortDescription: $('#shortdescription').val(),
    //                                 description: $('#description').val(),
    //                                 days: days,
    //                             };
    //
    //                             const config = {
    //                                 headers: {
    //                                     'X-CSRF-Token': csrfToken,
    //                                 }
    //                             };
    //
    //                             setTimeout(function () {
    //                                 return axios.put(`${currentUri}`, courseData, config)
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
    //                                         if (error.response.status === 401) {
    //                                             Swal.showValidationMessage(`${error.response.data.message}`);
    //                                             return;
    //                                         }
    //                                         Swal.showValidationMessage(`Request failed: ${error}`);
    //                                     });
    //                             }, 1500);
    //                         }
    //                     });
    //             }
    //         }
    //     });
    // }

    /**
     * select dropdown to search clients
     */
    const clientInput = $('#input-search-client');
    if (clientInput.length) {
        const noResultMessage = clientInput.attr('data-no-result-message');
        const inputTooShortMessage = clientInput.attr('data-input-to-short-message');
        const language = {
            inputTooShort: function (args) {
                const remainingChars = args.minimum - args.input.length;
                return inputTooShortMessage.replace('{0}', remainingChars);
            },
            noResults: function () {
                return noResultMessage;
            }
        };

        clientInput.select2({
            language: language,
            ajax: {
                url: '../clients/search-clients/',
                transport: function(params, success, failure) {
                    let searchTerm = params.data.term || '';
                    let url = this.url + encodeURIComponent(searchTerm);
                    return $.ajax(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-Token': csrfToken,
                        },
                        success: success,
                        failure: failure
                    });
                },
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data.clients
                    };
                },
                cache: true
            },
            placeholder: 'Search Client',
            minimumInputLength: 2,
            templateResult: formatResult,
            templateSelection: formatSelection,
        });

        /**
         * Formats the result of a client object for display in a select2 dropdown.
         *
         * @param {Object} client - The client object.
         * @property {boolean} loading - Indicates whether the client is still loading.
         * @property {string} text - The client's name.
         * @property {string} firstname - The client's first name.
         * @property {string} lastname - The client's last name.
         * @property {string} id - The client's ID.
         * @property {string} email - The client's email address.
         *
         * @returns {jQuery} - The formatted result as a jQuery object.
         */
        function formatResult(client) {
            if (client.loading) {
                return client.text;
            }

            return $(
                '<div class="select2-result-item">' +
                '<div class="client-fullname">' + client.firstname + ' ' + client.lastname + ' - #' + client.id + '</div>' +
                '<div  class="client-email">' + client.email + '</div>' +
                '</div>'
            );
        }

        /**
         * Formats the selection of a client.
         *
         * @param {Object|Object[]} client - The client object or an array of client objects
         * @returns {string} - The formatted selection string
         */
        function formatSelection(client) {
            if ($.isArray(client)) {
                let names = $.map(client, function(client) {
                    return client.firstname + ' ' + client.lastname;
                });
                return names.join(', ');
            }

            if (client.firstname) {
                return `${client.firstname} ${client.lastname} - #${client.id}`;
            } else {
                return client.text;
            }
        }
    }

    /**
     * currency select to update currency symbol and code
     */
    const currencySelect = $('#currency-id');
    if (currencySelect.length) {
        const currencySpinner = $('.fa-spinner');
        currencySelect.on('change', function (e) {

            const loadingModal = Modals.eventLoadingModal({
                title: 'Updating Currency',
                html: 'This action, update prices and currency for this order. Waiting please.',
            });

            // get all currency codes
            const eachCurrencyCodes = $('.currency-code');
            eachCurrencyCodes.each(function (index, elem) {
                $(elem).addClass('fade-currency');
            });

            // get all currency symbols
            const eachCurrencySymbols = $('.currency-symbol');
            eachCurrencySymbols.each(function (index, elem) {
                $(elem).addClass('fade-currency');
            });

            // get all prices
            const prices = $('.order-item-price');
            prices.each(function (index, price) {
                $(price).addClass('fade-currency');
            })

            // disable currency select to prevent another change
            currencySelect.prop('disabled', 'true');

            // define class and property
            currencySpinner.css('display', 'block');
            currencySpinner.addClass('spinner-rotate');

            //
            const trItems = orderItemsTable.find('tbody tr');
            let itemsCollection = [];
            if (trItems.length) {
                const items = $('.tr__item__detail');
                itemsCollection = validateAndCollectItems(items);
            }

            const data = {
                products: itemsCollection,
                currency_id: currencySelect.val(),
            };

            setTimeout(function (e) {
                axios.post(`../item-types/process-product-data`, data, {
                    headers: {
                        'X-CSRF-Token': csrfToken,
                    }
                })
                    .then(response => {
                        return response.data;
                    })
                    .then(response => {
                        if (response.success) {

                            // update currency codes
                            eachCurrencyCodes.each(function (index, elem) {
                                $(elem).removeClass('fade-currency');
                                $(elem).text(response.currency.code);
                            });

                            // update currency symbols
                            eachCurrencySymbols.each(function (index, elem) {
                                $(elem).removeClass('fade-currency');
                                $(elem).text(response.currency.symbol);
                            });

                            // update prices
                            const currentExchangeRate = parseFloat(currencySelect.find('option:selected').attr('data-exchange-rate'));
                            prices.each(function (index, price) {
                                const exchangePrice = parseFloat($(price).text()) * currentExchangeRate;
                                $(price).removeClass('fade-currency');
                                $(price).text(exchangePrice.toFixed(2));

                                const subtotal = parseFloat($(price).attr('data-subtotal')) * currentExchangeRate;
                                const tax = parseFloat($(price).attr('data-tax')) * currentExchangeRate;
                                const total = parseFloat($(price).attr('data-total')) * currentExchangeRate;

                                $(price).attr('data-subtotal', subtotal.toFixed(2));
                                $(price).attr('data-tax', tax.toFixed(2));
                                $(price).attr('data-total', total.toFixed(2));
                            });

                            const exchangeRates = currencySelect.find('option');
                            exchangeRates.each(function (index, exchangeRate) {
                                const rate = parseFloat($(exchangeRate).attr('data-exchange-rate')) / currentExchangeRate;
                                $(exchangeRate).attr('data-exchange-rate', rate);
                            })

                            currencySpinner.fadeOut(500);
                        }
                        currencySelect.removeAttr('disabled');
                        return response;
                    })
                    .then(response => {
                        if (!response.products) return response;
                        updatePricesFromOrderItemsTable(response, '.tr__item__detail');
                        return response;
                    })
                    .then(response => {
                        $('#taxes-price').html(response.tax_total.toFixed(2));
                        $('#total-price').html(response.total.toFixed(2));
                        $('#subtotal-price').html(response.sub_total.toFixed(2));
                        loadingModal.close();
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }, 500)
        })
    }


    /**
     * order items table
     */
    const orderItemsTable = $('#order-items-table');
    if(orderItemsTable.length) {

        const orderItemsTableBody = orderItemsTable.find('tbody');

        /**
         * delete item button
         */
        orderItemsTable.on('click', '#delete-item', function (e) {

            const loadingModal = Modals.eventLoadingModal({
                title: 'Delete Item',
                html: 'This action, update prices for the order summary. Waiting please.',
            });

            // delete tr
            $(this).closest('tr').remove();

            // reorder list of items
            const trItems = orderItemsTable.find('tbody tr');
            trItems.each(function (index, trItem) {
                $(trItem).find('td:eq(0)').text(index + 1);
            });

            let itemsCollection = [];
            if (trItems.length) {
                const items = $('.tr__item__detail');
                itemsCollection = validateAndCollectItems(items);
                console.log(itemsCollection);
            }

            const data = {
                products: itemsCollection,
                currency_id: $('#currency-id').val(),
            };

            $.ajax({
                url: `../item-types/process-product-data`,
                method: 'POST',
                data: JSON.stringify(data),
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken,
                },
                success: function (response) {
                    if (response.success) {
                        $('#taxes-price').html(response.tax_total.toFixed(2));
                        $('#total-price').html(response.total.toFixed(2));
                        $('#subtotal-price').html(response.sub_total.toFixed(2));
                        loadingModal.close();
                    }

                    if (!response.products) return response;

                    //
                    updatePricesFromOrderItemsTable(response, '.tr__item__detail');
                },
                error: function (response) {
                    alert('Oops, an unexpected error!');
                    // location.reload();
                    console.log(response);
                }
            });
        });


        /**
         * add order item
         */
        const addOrderItemBtn = $('#add-order-item');
        addOrderItemBtn.on('click', function (e) {
            e.preventDefault();
            const categories = JSON.parse(orderItemsTable.attr('data-categories'));
            orderItemsTableBody.append(orderItemRow(categories));
        })


        /**
         * example
         */
        orderItemsTable
            .on('change', '#category', function (e) {

                const self = this;

                //
                const itemDetail = $(self).closest('tr').find('.order-item-detail');
                itemDetail.find('select').remove();

                //
                const itemQtyDetail = $(this).closest('tr').find('.order-item-qty');
                itemQtyDetail.find('select').remove();
                itemQtyDetail.find('span').remove();

                //
                const itemPriceDiv = $(this).closest('tr').find('.order-item-price-container');
                itemPriceDiv.html('');

                //
                const spinner = itemDetail.siblings().find('i');
                spinner.css('display', 'block');
                spinner.addClass('spinner-rotate');

                // option value
                const categoryId = $(this).val();

                // disable currency select to prevent another change
                $(this).prop('disabled', 'true');

                // simulate delay request
                setTimeout(function (e) {

                    axios.post(`../item-types/${categoryId}/products`, null, {
                        headers: {
                            'X-CSRF-Token': csrfToken,
                        }
                    })
                        .then(response => {
                            return response.data;
                        })
                        .then(response => {
                            if (response.success) {
                                let options = `<option selected disabled>choose one</option>`;
                                const items = response.items;
                                items.forEach(function (item) {
                                    options += `<option value="${item.id}">${item.name}</option>`;
                                });

                                // display none for the spinner
                                spinner.hide();

                                const selectOptions = `<select name="" id="order-item-detail" class="form-control">${options}</select>`;

                                // $(self).parents('tr').find('.order-item-detail').html(selectOptions);
                                itemDetail.html(selectOptions);

                                // remove disabled attribute
                                $(self).removeAttr('disabled');

                            }
                        })
                        .catch(error => {
                            console.log(error);
                        })
                }, 1000)

            })
            .on('change', '#order-item-detail', function (e) {

                const self = this;
                $(this).prop('disabled', 'true');

                //
                const orderCreateBtn = $('#order-create');
                orderCreateBtn.prop('disabled', true);

                //
                const categorySelect = $(this).closest('tr').find('#category');
                categorySelect.prop('disabled', 'true');

                //
                const itemDetail = $(this).closest('tr').find('.order-item-qty');
                itemDetail.find('select').remove();
                itemDetail.find('span').remove();

                //
                const itemPriceDiv = $(this).closest('tr').find('.order-item-price-container');
                itemPriceDiv.html('');

                //
                const spinner = itemDetail.siblings().find('i');
                spinner.css('display', 'block');
                spinner.addClass('spinner-rotate');

                //
                const categoryId = categorySelect.val();
                const serviceId = $(this).val();

                // simulate delay request
                setTimeout(function (e) {

                    const serviceData = {
                        currencyId: currencySelect.val(),
                    };

                    axios.post(`../item-types/${categoryId}/products/${serviceId}`, serviceData, {
                        headers: {
                            'X-CSRF-Token': csrfToken,
                        }
                    })
                        .then(response => {
                            return response.data;
                        })
                        .then(response => {
                            if (response.success) {

                                const item = response.item;
                                const itemQtyHTML = orderItemQty(item);

                                // display none for the spinner
                                spinner.hide();

                                //
                                itemDetail.html(itemQtyHTML);

                                // remove disabled attribute
                                $(self).removeAttr('disabled');
                                categorySelect.removeAttr('disabled')

                                return response;
                            }
                        })
                        .then(response => {

                            if (response.item.source === 'Courses') {

                                const loadingModal = Modals.eventLoadingModal({
                                    title: 'Searching Item',
                                    html: 'This action, search item from the product type. Waiting please.',
                                });

                                //
                                const categoryId = parseInt(categorySelect.val());
                                const serviceId = parseInt($(self).val());

                                //
                                const trItems = orderItemsTable.find('tbody tr');
                                let itemsCollection = [];
                                const items = $('.tr__item__detail');
                                itemsCollection = validateAndCollectItems(items);

                                const data = {
                                    products: itemsCollection,
                                    currency_id: currencySelect.val(),
                                };

                                setTimeout(function (e) {
                                    axios.post(`../item-types/process-product-data`, data, {
                                        headers: {
                                            'X-CSRF-Token': csrfToken,
                                        }
                                    })
                                        .then(response => {
                                            return response.data;
                                        })
                                        .then(response => {
                                            if (response.success) {
                                                $(categorySelect).find('option:selected').attr('data-id', serviceId);
                                                $(categorySelect).find('option:selected').attr('data-type', categoryId);

                                                let item = null;
                                                const products = response.products;
                                                products.forEach(function (product, index) {
                                                    if (categoryId === product.type && serviceId === product.id) {
                                                        item = product;
                                                    }
                                                });
                                                return response;
                                            }
                                        })
                                        .then(response => {
                                            if (!response.products) return response;
                                            updatePricesFromOrderItemsTable(response, '.tr__item__detail');
                                            return response;
                                        })
                                        .then(response => {
                                            $('#taxes-price').html(response.tax_total.toFixed(2));
                                            $('#total-price').html(response.total.toFixed(2));
                                            $('#subtotal-price').html(response.sub_total.toFixed(2));
                                            loadingModal.close();
                                        })
                                        .catch(error => {
                                            console.log(error);
                                        })
                                }, 1000)
                            }
                        })
                        .then(response => {
                            orderCreateBtn.removeAttr('disabled');
                        })
                        .catch(error => {
                            console.log(error);
                        })
                }, 500)
            })
            .on('change', '#order-item-qty', function (e) {
                const self = this;
                $(this).prop('disabled', 'true');

                //
                const orderCreateBtn = $('#order-create');
                orderCreateBtn.prop('disabled', true);

                //
                const categorySelect = $(this).closest('tr').find('#category');
                categorySelect.prop('disabled', 'true');

                //
                const itemItemDetail = $(this).closest('tr').find('#order-item-detail');
                itemItemDetail.prop('disabled', 'true');

                //
                const itemDetail = $(this).closest('tr').find('.order-item-qty');
                itemDetail.prop('disabled', 'true');

                //
                const itemPriceDiv = $(this).closest('tr').find('.order-item-price-container');
                itemPriceDiv.html('');

                //
                const spinner = itemPriceDiv.siblings().find('i');
                spinner.css('display', 'block');
                spinner.addClass('spinner-rotate');

                //
                const planBillingCycleId = $(this).val();

                // simulate delay request
                setTimeout(function (e) {

                    const serviceData = {
                        currencyId: currencySelect.val(),
                    };

                    axios.post(`../plan-billing-cycles/${planBillingCycleId}`, serviceData, {
                        headers: {
                            'X-CSRF-Token': csrfToken,
                        }
                    })
                        .then(response => {
                            return response.data;
                        })
                        .then(response => {
                            if (response.success) {

                                const item = response.item;

                                // display none for the spinner
                                spinner.hide();

                                // remove disabled attribute
                                $(self).removeAttr('disabled');
                                categorySelect.removeAttr('disabled');
                                itemItemDetail.removeAttr('disabled');

                                return response;
                            }
                        })
                        .then(response => {

                            const loadingModal = Modals.eventLoadingModal({
                                title: 'Searching Billing Cycle',
                                html: 'This action, search billing cycle from the subscription product. Waiting please.',
                            });

                            //
                            const categoryId = parseInt(categorySelect.val());
                            const serviceId = parseInt($(self).val());

                            //
                            // const trItems = orderItemsTable.find('tbody tr');
                            let itemsCollection = [];
                            const items = $('.tr__item__detail');
                            itemsCollection = validateAndCollectItems(items);

                            const data = {
                                products: itemsCollection,
                                currency_id: currencySelect.val(),
                            };

                            setTimeout(function (e) {
                                axios.post(`../item-types/process-product-data`, data, {
                                    headers: {
                                        'X-CSRF-Token': csrfToken,
                                    }
                                })
                                    .then(response => {
                                        return response.data;
                                    })
                                    .then(response => {
                                        if (response.success) {
                                            $(categorySelect).find('option:selected').attr('data-id', serviceId);
                                            $(categorySelect).find('option:selected').attr('data-type', categoryId);

                                            let item = null;
                                            const products = response.products;
                                            products.forEach(function (product, index) {
                                                if (categoryId === product.type && serviceId === product.id) {
                                                    item = product;
                                                }
                                            });
                                            return response;
                                        }
                                    })
                                    .then(response => {
                                        if (!response.products) return response;
                                        updatePricesFromOrderItemsTable(response, '.tr__item__detail');
                                        return response;
                                    })
                                    .then(response => {
                                        $('#taxes-price').html(response.tax_total.toFixed(2));
                                        $('#total-price').html(response.total.toFixed(2));
                                        $('#subtotal-price').html(response.sub_total.toFixed(2));
                                        loadingModal.close();
                                    })
                                    .catch(error => {
                                        console.log(error);
                                    })
                            }, 1000)

                        })
                        .then(response => {
                            orderCreateBtn.removeAttr('disabled');
                        })
                        .catch(error => {
                            console.log(error);
                        })
                }, 500)

            })


        function orderItemRow(categories) {

            let categoryOptions;
            categories.forEach(function (category) {
                categoryOptions += `<option value="${category.id}">${category.name}</option>`;
            });

            const trItems = orderItemsTable.find('tbody tr');

            return $(
                `<tr class="tr__item__detail">
                    <td>${trItems.length + 1}</td>
                    <td class="td__item__type">
                        <div class="">
                            <select name="" id="category" class="form-control">
                                <option selected disabled>choose one</option>
                                ${categoryOptions}
                            </select>
                        </div>
                    </td>
                    <td class="position-relative td__item__product">
                        <div class="order-item-detail">
                        </div>
                        <div class="td-spinner position-absolute">
                            <i class="fas fa-spinner"></i>
                        </div>
                    </td>
                    <td class="text-center position-relative td__item__qty">
                        <div class="order-item-qty">
                        </div>
                        <div class="td-spinner position-absolute">
                            <i class="fas fa-spinner"></i>
                        </div>
                    </td>
                    <td class="position-relative">
                        <div class="order-item-price-container"></div>
                        <div class="td-spinner position-absolute">
                            <i class="fas fa-spinner"></i>
                        </div>
                    </td>
                    <td>
                        <div class="text-center">
                            <button type="button" class="btn btn-link btn-danger btn-lg px-3" id="delete-item">
                                <i class="fa fa-trash-alt"></i>
                            </button>
                        </div>
                    </td>
                </tr>`
            );
        }

        function orderItemQty(item) {
            if (item.source === 'Courses') {
                return `<span>1</span>`;
            }

            if (item.source === 'Plans') {
                const planBillingCycles = item.plan_billing_cycles;
                let options = `<option selected disabled>choose one</option>`;
                planBillingCycles.forEach(function (planBillingCycle) {
                    options += `<option value="${planBillingCycle.id}">${planBillingCycle.billing_cycle.name}</option>`;
                })
                return `<select name="" id="order-item-qty" class="form-control">${options}</select>`;
            }
        }

        const orderForm = $('#order-form');
        if (orderForm.length) {
            orderForm.on('submit', function (e) {
                e.preventDefault();
                if (orderForm[0].checkValidity()) {

                    /**
                     * Button order 'create' to send data into backend server
                     * @type {*|jQuery|HTMLElement}
                     */
                    const orderCreateBtn = $('#order-create');
                    if (orderCreateBtn.length) {

                        Swal.fire({
                            icon: 'warning',
                            title: orderCreateBtn.attr('data-pre-title'),
                            html: orderCreateBtn.attr('data-pre-html'),
                            showCancelButton: true,
                            confirmButtonText: orderCreateBtn.attr('data-pre-confirm-button-text'),
                            cancelButtonText: orderCreateBtn.attr('data-pre-cancel-button-text'),
                        })
                            .then((result) => {
                                if (result.isConfirmed) {
                                    Swal.fire({
                                        icon: 'info',
                                        title: orderCreateBtn.attr('data-confirm-title'),
                                        html: orderCreateBtn.attr('data-confirm-html'),
                                        allowOutsideClick: false,
                                        allowEscapeKey: false,
                                        didOpen: () => {
                                            Swal.showLoading();
                                        },
                                    })

                                    let message;
                                    let data = {};

                                    let orderData = {
                                        client_id: $('#input-search-client').val(),
                                        payment_method_id: $('#payment-method-id').val(),
                                        currency_id: $('#currency-id').val(),
                                        status: $('#status').val(),
                                        items: [],
                                    };

                                    const items = $('.tr__item__detail');
                                    orderData.items = validateAndCollectItems(items);

                                    const config = {
                                        headers: {
                                            'X-CSRF-Token': csrfToken,
                                        }
                                    };

                                    setTimeout(function () {
                                        return axios.post(`${currentUri.withOutParams()}`, orderData, config)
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
                                                    location.href = `${currentUri}/..?lang=${PageInfo.getLang()}`;
                                                } else {
                                                    Swal.fire({
                                                        icon: data.icon,
                                                        title: data.title,
                                                        html: message,
                                                    });
                                                }
                                            })
                                            .catch(error => {
                                                Swal.showValidationMessage(`Request failed: ${error}`);
                                            });
                                    }, 1000);

                                }
                            });
                    }
                }
            })
        }
    }

    function validateAndCollectItems(items) {
        const itemsCollection = [];
        items.each(function (index, elem) {

            const tr = $(elem).closest('tr');
            let product = {};

            /**
             * This JavaScript (EcmaScript 6) code snippet is used for item type selection in an HTML table.
             *
             * const itemTypeSelect = tr.find('td.td__item__type select');
             * This line is used to find and assign the <select> element located within the <td> HTML tag
             * with a class of 'td__item__type'. The 'find' function is a popular method used with the
             * jQuery or similar JavaScript library for DOM manipulation and traversal.
             * This select is reference to the item types, course or plan
             *
             * if (!itemTypeSelect.length || (itemTypeSelect.length && !itemTypeSelect.val()))
             * The 'if' condition checks for two scenarios:
             *    1. If no select element was found within the <td> with class 'td__item__type'.
             *    2. If a select element is found, but it has no value or its value is unset.
             *
             * console.log('No item type selected or item type select element not found');
             * If either of the aforementioned conditions is met,
             * a 'No item type selected or item type select element not found' string is logged in the console.
             *
             * return;
             * Execution of the function immediately stops and control is passed back to the caller.
             * The return statement with no arguments implies that no value is returned to the function caller.
             *
             * Overall this code snippet can be found mainly in the context of validating form inputs,
             * for example, to ensure that an item's type is 'selected' from a dropdown menu before
             * proceeding with form submission or further code execution.
             */
            const itemTypeSelect = tr.find('td.td__item__type select');
            if (!itemTypeSelect.length || (itemTypeSelect.length && !itemTypeSelect.val())) {
                // console.log('No item type selected or item type select element not found');
                return;
            }

            /**
             * This JavaScript (EcmaScript 6) code snippet is for selecting a product in an HTML table.
             *
             * const itemProductSelect = tr.find('td.td__item__product select');
             * This line finds and assigns the <select> element located within the <td> HTML tag with class
             * 'td__item__product'.  The 'find' function is a jQuery or similar JavaScript library method
             * used for DOM manipulation and traversal.
             * This select is reference of the products depending on the type, for example:
             * Classes: Yoga, Pilates, etc.
             * Plans: Membership Bronze, Membership Silver, etc.
             *
             * if (!itemProductSelect.length || (itemProductSelect.length && !itemProductSelect.val()))
             * The 'if' condition checks two scenarios:
             *    1. If no select element was found within the <td> with class 'td__item__product'.
             *    2. If a select element is found, but it bears no value, or it's value is unset.
             *
             * console.log('Product not selected or product select element not found');
             * If either of the aforementioned conditions is met, then 'Product not selected or
             * product select element not found' string is logged in the console.
             *
             * return;
             * Execution of the function immediately halts and control is passed back to the caller.
             * A return statement in this context means that no value is returned to the function caller.
             *
             * This part of the code mostly finds application in form input validation, for instance, to ensure
             * that a product type is 'selected' from a dropdown before proceeding with form submission or
             * further code execution.
             */
            const itemProductSelect = tr.find('td.td__item__product select');
            if (!itemProductSelect.length || (itemProductSelect.length && !itemProductSelect.val())) {
                // console.log('Product not selected or product select element not found');
                return;
            }

            const itemQtySelect = tr.find('td.td__item__qty select');
            if (!itemQtySelect.length) {
                product.type = parseInt(itemTypeSelect.val());
                product.id = parseInt(itemProductSelect.val());
                itemsCollection.push(product);
                return;
            }

            if (!itemQtySelect.val()) {
                // console.log('Value dont exists');
                return
            }

            product.type = parseInt(itemTypeSelect.val());
            product.id = parseInt(itemQtySelect.val());
            itemsCollection.push(product);
        })
        return itemsCollection;
    }

    function updatePricesFromOrderItemsTable(response, trItemsClass) {
        response.products.forEach(function (product, index) {
            $(trItemsClass).each(function (index, item) {
                const id = parseInt($(item).find('select option:selected').attr('data-id'));
                const type = parseInt($(item).find('select option:selected').attr('data-type'));
                if (product.id === id && product.type === type) {
                    const divPrice = $(item).find('.order-item-price-container');
                    $(divPrice).html(`${response.currency.symbol} ${product.product.total} ${response.currency.code}`);
                }
            })
        })
    }
});
