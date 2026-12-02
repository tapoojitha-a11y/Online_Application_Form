$(function () {
    // Client-side validation using jQuery. PHP validates again on the server.
    $('#applicationForm').on('submit', function (event) {
        let valid = true;

        function showError(selector, message) {
            const $field = $(selector);
            $field.addClass('invalid');
            $field.closest('.field').find('.field-error').text(message);
            valid = false;
        }

        $('.field-error').text('');
        $('input, select, textarea').removeClass('invalid');

        const name = $('#full_name').val().trim();
        const email = $('#email').val().trim();
        const phone = $('#phone').val().trim();
        const course = $('#course').val();

        if (!name) showError('#full_name', 'Please enter your full name.');
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email))
            showError('#email', 'Please enter a valid email address.');
        if (!/^[0-9+\-\s()]{7,20}$/.test(phone))
            showError('#phone', 'Please enter a valid phone number.');
        if (!course) showError('#course', 'Please select a course.');

        if (!valid) {
            event.preventDefault();
            const $firstError = $('.invalid').first();
            $('html, body').animate({ scrollTop: $firstError.offset().top - 100 }, 250);
        }
    });

    $('input, select, textarea').on('input change', function () {
        $(this).removeClass('invalid');
        $(this).closest('.field').find('.field-error').text('');
    });
});
