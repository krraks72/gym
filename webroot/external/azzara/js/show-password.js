// Show password

function showPassword(button) {
    var inputPassword = $(button).parent().find('input');
    (inputPassword.attr('type') === 'password')
        ? inputPassword.attr('type', 'text')
        : inputPassword.attr('type', 'password');
}

$('.show-password').on('click', function () {
    showPassword(this);
});
