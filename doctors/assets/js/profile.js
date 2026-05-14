document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editprofilefrm');

    form.addEventListener('submit', function(event) {
    let isValid = true;

    clearErrors();

    const nameInput = document.getElementById('doctor_name');
    if (!nameInput.value.trim() || !/^[a-zA-Z\s]{3,}$/.test(nameInput.value)) {
        showError(nameInput, 'Please enter a valid name (min 3 letters)');
        isValid = false;
    }

    const genderSelected = document.querySelector('input[name="gender"]:checked');
    if (!genderSelected) {
        showError(document.querySelector('#gender1').closest('.col-sm-10'), 'Please select a gender');
        isValid = false;
    }

    const phoneInput = document.getElementById('doctor_phone');
    if (!phoneInput.value.trim() || !/^[\d\s\-+]{10,15}$/.test(phoneInput.value)) {
        showError(phoneInput, 'Please enter a valid phone number (10-15 digits)');
        isValid = false;
    }

    const emailInput = document.getElementById('doctor_email');
    if (!emailInput.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value)) {
        showError(emailInput, 'Please enter a valid email address');
        isValid = false;
    }

    if (!isValid) {
        event.preventDefault();
    }
});

function showError(input, message) {
    const formControl = input.closest('.form-control') ? input : input.closest('.col-sm-10');
    formControl.classList.add('is-invalid');

    let errorElement = formControl.nextElementSibling;
    if (!errorElement || !errorElement.classList.contains('invalid-feedback')) {
        errorElement = document.createElement('div');
        errorElement.className = 'invalid-feedback';
        formControl.parentNode.insertBefore(errorElement, formControl.nextSibling);
    }

    errorElement.textContent = message;
}

function clearErrors() {
    document.querySelectorAll('.is-invalid').forEach(el => {
        el.classList.remove('is-invalid');
    });

    document.querySelectorAll('.invalid-feedback').forEach(el => {
        el.textContent = '';
    });
}

document.getElementById('doctor_name').addEventListener('input', validateName);
document.getElementById('doctor_phone').addEventListener('input', validatePhone);
document.getElementById('doctor_email').addEventListener('input', validateEmail);

function validateName() {
    const input = document.getElementById('doctor_name');
        if (!input.value.trim() || !/^[a-zA-Z\s]{3,}$/.test(input.value)) {
            input.classList.add('is-invalid');
        } else {
            input.classList.remove('is-invalid');
        }
    }

    function validatePhone() {
        const input = document.getElementById('doctor_phone');
        if (!input.value.trim() || !/^[\d\s\-+]{10,15}$/.test(input.value)) {
            input.classList.add('is-invalid');
        } else {
            input.classList.remove('is-invalid');
        }
    }

    function validateEmail() {
        const input = document.getElementById('doctor_email');
        if (!input.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value)) {
            input.classList.add('is-invalid');
        } else {
            input.classList.remove('is-invalid');
        }
    }
});