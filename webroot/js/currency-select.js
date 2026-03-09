$(document).ready(function() {
    const csrfToken = PageInfo.getCsrfToken();
    const webOrigin = PageInfo.getWebOrigin();

    const currencySelect = $('#currency-select');
    if (!currencySelect.length) {
        alert(`The #currency-select selector dont exists, review web.php in line 167!`);
        return;
    }

    currencySelect.on('change', function (e) {
        const currencyId = $(this).val();
        const data = JSON.stringify({'currencyId': currencyId});
        const uri = `${webOrigin}/currencies/set-session-default-currency/${currencyId}`;

        $.ajax({
            url: uri,
            method: 'POST',
            data: data,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken,
            },
            success: function (response) {
                if (response.success) {
                    location.reload();
                }
            },
            error: function (response) {
                alert(response);
                location.reload();
            }
        });
    })
});
