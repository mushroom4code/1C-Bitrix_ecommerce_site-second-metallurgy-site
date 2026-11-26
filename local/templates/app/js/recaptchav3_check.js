$(function () {
    $('form.form').submit(function (event) {
        console.log('recaptchaa check');
        event.preventDefault();
        grecaptcha.ready(function () {
            grecaptcha.execute('<?= RECAPTCHA_KEY ?>', {action: 'submit'}).then(function (token) {
                BX.showWait();
                $.ajax({
                    url: '/local/ajax/recaptcha_check.php',
                    type: 'POST',
                    data: {token: token, action: 'submit'},
                    success: function (response) {
                        if (response === 'success') {
                            $(event.target).unbind('submit').submit();
                        } else {
                            console.log('Проверка капчи не пройдена');
                            BX.closeWait();
                        }
                    },
                    error: function () {
                        console.log("Ошибка при проверке капчи");
                        BX.closeWait();
                    }
                });
            });
        });
    });
});