$(document).ready(function() {
    // const csrfToken = PageInfo.getCsrfToken();
    // const currentUri = PageInfo.getCurrentUri();
    // const webOrigin = PageInfo.getWebOrigin();

    // const currencySelect = $('#currently-currency');
    // if (currencySelect.length) {
    //
    //     const payload = localStorage.getItem('payload');
    //
    //     if (payload) {
    //         // todo - update all prices
    //         // todo - select the currency depending the payload value
    //         console.log('ajax when payload is null is running!!!');
    //
    //
    //         const parsePayload = JSON.parse(payload);
    //         const currency = parsePayload.currency;
    //         const plans = parsePayload.plans;
    //
    //         currencySelect.val(currency.id);
    //
    //         plans.forEach(function (plan, index) {
    //             const pbcs = plan.planBillingCycles;
    //             pbcs.forEach(function (pbc, index) {
    //                 const options = $(`select option[value="${pbc.id}"]`);
    //                 options.each(function (index, option) {
    //                     $(option).attr('data-currency-code', currency.code);
    //                     $(option).attr('data-currency-symbol', currency.symbol);
    //                     $(option).attr('data-pbc-price', pbc.price);
    //                     $(option).html(`${currency.symbol} ${pbc.price} ${currency.code} @ ${pbc.billingCycle.name}`);
    //                 });
    //             })
    //         })
    //     }
    //
    //     currencySelect.on('change', function (e) {
    //         const currencyId = $(this).val();
    //         const data = JSON.stringify({'currencyId': currencyId});
    //         const uri = `${webOrigin}/resources/services/prices/${currencyId}`;
    //
    //         $.ajax({
    //             url: uri,
    //             method: 'POST',
    //             data: data,
    //             headers: {
    //                 'Content-Type': 'application/json',
    //                 'X-CSRF-Token': csrfToken,
    //             },
    //             success: function (response) {
    //                 console.log(response);
    //                 if (response.success) {
    //                     const $payload = JSON.stringify(response.payload);
    //                     localStorage.setItem('payload', $payload);
    //                     location.reload();
    //                 }
    //             },
    //             error: function (response) {
    //                 console.log(response);
    //             }
    //         });
    //
    //         // todo - ajax to get data from all products depending the currency value
    //         // todo - update localstorage
    //         // location.reload();
    //     })
    // }


    const planSelects = $('select[name="billing_cycles"]');
    if (planSelects.length) {
        planSelects.each(function (index, planSelect) {
            $(planSelect).on('change', function (e) {
                const dcc = $(this).find('option:selected').attr('data-currency-code');
                const dcs = $(this).find('option:selected').attr('data-currency-symbol');
                const dpp = $(this).find('option:selected').attr('data-pbc-price');
                const pbcName = $(this).find('option:selected').attr('data-pbc-name');

                const pcs = $(planSelect).parents('.membership-item').find('.plan-currency-symbol');
                const pcc = $(planSelect).parents('.membership-item').find('.plan-currency-code');
                const pcp = $(planSelect).parents('.membership-item').find('.plan-current-price');
                const cardPlanBillingCycleNameSpan = $('#card-plan-billing-cycle-name');

                pcc.text(dcc);
                pcs.text(dcs);
                pcp.text(dpp);
                cardPlanBillingCycleNameSpan.text(pbcName);

                $(planSelect).parents('.membership-item')
                    .find('a')
                    .attr(
                        'href',
                        `/cart/pre-confirm/${
                            $(planSelect)
                            .parents('.membership-item')
                            .find('a')
                            .attr('data-item-identifier')}/${$(planSelect)
                            .find('option:selected')
                            .val()
                        }?lang=${PageInfo.getLang()}`
                    );
            })
        })
    }


    // const confirmOrderSummaryBtn = $('#pre-confirm-order-summary');
    // if (confirmOrderSummaryBtn.length) {
    //     const currencyId = currencySelect.val();
    //     const data = JSON.stringify({'currencyId': currencyId});
    //     const uri = `${currentUri}`;
    //
    //     $.ajax({
    //         url: uri,
    //         method: 'POST',
    //         data: data,
    //         headers: {
    //             'Content-Type': 'application/json',
    //             'X-CSRF-Token': csrfToken,
    //         },
    //         success: function (response) {
    //             if (response.success) {
    //                 const service = response.message;
    //                 console.log(service);
    //
    //                 const currencySymbols = $('.currency__symbol');
    //                 currencySymbols.each(function (index, elem) {
    //                     $(elem).text(service.currency.symbol);
    //                 });
    //
    //                 const currencyCodes = $('.currency__code');
    //                 currencyCodes.each(function (index, elem) {
    //                     $(elem).text(service.currency.code);
    //                 });
    //
    //                 const servicePrices = $('.service__total');
    //                 servicePrices.each(function (index, elem) {
    //                     $(elem).text(service.total);
    //                 })
    //
    //                 $('.service__subtotal').text(service.subtotal);
    //                 $('.service__tax').text(service.tax);
    //                 $('#hidden-currency-identifier').val(service.currency.id);
    //
    //                 if (service.pbcs) {
    //                     service.pbcs.forEach(function (pbc) {
    //                         $(`#pbc_${pbc.id}`).text(pbc.total);
    //                     })
    //                 }
    //             }
    //         },
    //         error: function (response) {
    //             console.log(response);
    //         }
    //     });
    // }

    // const orderSummaryBtn = $('#confirm-order-summary');
    // if (orderSummaryBtn.length) {
    //     const currencyId = currencySelect.val();
    //     const data = JSON.stringify({'currencyId': currencyId});
    //     const uri = `${currentUri}?a=currency`;
    //
    //     $.ajax({
    //         url: uri,
    //         method: 'POST',
    //         data: data,
    //         headers: {
    //             'Content-Type': 'application/json',
    //             'X-CSRF-Token': csrfToken,
    //         },
    //         success: function (response) {
    //             if (response.success) {
    //                 const currency = response.message;
    //
    //                 const currencySymbols = $('.currency__symbol');
    //                 currencySymbols.each(function (index, elem) {
    //                     $(elem).text(currency.symbol);
    //                 });
    //
    //                 const currencyCodes = $('.currency__code');
    //                 currencyCodes.each(function (index, elem) {
    //                     $(elem).text(currency.code);
    //                 });
    //             }
    //         },
    //         error: function (response) {
    //             console.log(response);
    //         }
    //     });
    // }

    const pbcDiv = $('#pbc-container');
    if (pbcDiv.length) {
        const pbcs = $('.pbc-radio');
        pbcs.each(function (index, pbc) {
            $(pbc).on('change', function (e) {
                location.href = $(this).attr('data-uri');
            })
        })
    }

    /**
     * The table with 'profile-services-table' ID is defined independently in case rendering of the table needs
     * modification or additional functionality needs to be added.
     */
    const servicesTable = $('#profile-services-table');
    if (servicesTable.length) {
        const table = servicesTable.DataTable({pageLength: 10});
    }

    /**
     * The table with 'profile-invoices-table' ID is defined independently in case rendering of the table needs
     * modification or additional functionality needs to be added.
     */
    const invoicesTable = $('#profile-invoices-table');
    if (invoicesTable.length) {
        const table = invoicesTable.DataTable({pageLength: 10});
    }
});
