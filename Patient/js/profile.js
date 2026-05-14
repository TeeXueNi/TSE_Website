const form = document.querySelector("#profileForm");
const submitBtn = form ? form.querySelector(".save-btn") : null;

// postcode validation
let stateData = null;
let isStateDataLoaded = false;

// Load state data for postcode validation
fetch('js/all.json')
  .then(response => response.json())
  .then(data => {
    stateData = data;
    isStateDataLoaded = true;
    console.log('State data loaded successfully');
  })
  .catch(error => {
    console.error('Error loading JSON:', error);
    isStateDataLoaded = false;
  });

// Validation functions
function validateName(name, fieldName) {
    if (name.trim() === '') {
        return `${fieldName} is required`;
    }
    if (name.trim().length < 2) {
        return `${fieldName} must be at least 2 characters`;
    }
    return '';
}

function validateAge(age) {
    if (age === '' || age === null) {
        return 'Age is required';
    }
    const ageNum = parseInt(age);
    if (isNaN(ageNum) || ageNum < 1 || ageNum > 150) {
        return 'Please enter a valid age between 1 and 150';
    }
    return '';
}

function validateAddress(address) {
    if (address.trim() === '') {
        return 'Address is required';
    }
    if (!/\d/.test(address)) {
        return 'Address should include a number';
    }
    return '';
}

function validatePostalCode(postalCode) {
    if (postalCode === '') {
        return 'Postcode is required';
    }
    
    const selectedState = document.getElementById('state').value;
    if (!selectedState) {
        return 'Please select a state first';
    }

    // validation for postcode
    if (!/^\d{5}$/.test(postalCode)) {
        return 'Postcode must be 5 digits';
    }

    // Check if stateData is loaded and validate against state data
    if (isStateDataLoaded && stateData && stateData.state) {
        // Find the selected state in the data
        const state = stateData.state.find(state => state.name === selectedState);
        if (!state || !state.city) {
            return 'Invalid state selected';
        }

        // Check if the postal code exists in any city within the selected state
        let isValidPostcode = false;
        for (const city of state.city) {
            if (city.postcode && city.postcode.includes(postalCode)) {
                isValidPostcode = true;
                break;
            }
        }

        if (!isValidPostcode) {
            return 'Invalid postcode for selected state';
        }
    }

    return '';
}

function validateState(state) {
    if (!state || state.trim() === '') {
        return 'Please select a state';
    }
    
    // Check if stateData is loaded and validate against state data
    if (isStateDataLoaded && stateData && stateData.state) {
        // Check if the selected state exists in the data
        const stateExists = stateData.state.some(stateItem => stateItem.name === state);
        if (!stateExists) {
            return 'Invalid state selected';
        }
    }
    
    return '';
}

function validateRequired(value, fieldName) {
    if (!value || value.trim() === '') {
        return `${fieldName} is required`;
    }
    return '';
}

function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorElement = document.getElementById(fieldId + '-error');
    const inputField = field.closest('.input-field');
    
    if (message) {
        errorElement.textContent = message;
        inputField.classList.add('error');
        inputField.classList.remove('success');
        return false;
    } else {
        errorElement.textContent = '';
        inputField.classList.remove('error');
        inputField.classList.add('success');
        return true;
    }
}

function validateField(fieldId) {
    const field = document.getElementById(fieldId);
    if (!field) {
        console.error(`Field with id '${fieldId}' not found`);
        return false;
    }
    
    const value = field.value;
    let errorMessage = '';

    switch (fieldId) {
        case 'firstname':
            errorMessage = validateName(value, 'First name');
            break;
        case 'lastname':
            errorMessage = validateName(value, 'Last name');
            break;
        case 'age':
            errorMessage = validateAge(value);
            break;
        case 'gender':
            errorMessage = validateRequired(value, 'Gender');
            break;
        case 'ethnicity':
            errorMessage = validateRequired(value, 'Ethnicity');
            break;
        case 'address1':
            errorMessage = validateAddress(value);
            break;
        case 'postcode':
            errorMessage = validatePostalCode(value);
            break;
        case 'state':
            errorMessage = validateState(value);
            break;
        default:
            console.warn(`No validation rule for field: ${fieldId}`);
            break;
    }

    return showError(fieldId, errorMessage);
}

// Validate all editable fields
function validateAllFields() {
    const editableFields = [
        'firstname', 'lastname', 'age', 'gender', 'ethnicity',
        'address1', 'postcode', 'state'
    ];
    let isValid = true;

    editableFields.forEach(fieldId => {
        if (!validateField(fieldId)) {
            isValid = false;
        }
    });

    return isValid;
}

// Function to scroll to first error
function scrollToFirstError() {
    const firstError = document.querySelector('.input-field.error');
    if (firstError) {
        firstError.scrollIntoView({ 
            behavior: 'smooth', 
            block: 'center' 
        });
        // Focus on the input field
        const input = firstError.querySelector('input, select');
        if (input) {
            setTimeout(() => input.focus(), 300);
        }
    }
}

// Add change detection for form
let originalFormData = {};
let hasUnsavedChanges = false;

function captureOriginalData() {
    const editableFields = document.querySelectorAll('input:not([readonly]), select:not([readonly])');
    editableFields.forEach(field => {
        originalFormData[field.name || field.id] = field.value;
    });
}

function detectChanges() {
    const editableFields = document.querySelectorAll('input:not([readonly]), select:not([readonly])');
    hasUnsavedChanges = false;
    
    editableFields.forEach(field => {
        const fieldKey = field.name || field.id;
        if (originalFormData[fieldKey] !== field.value) {
            hasUnsavedChanges = true;
        }
    });
    
}

// Event listeners for real-time validation
document.querySelectorAll('input, select').forEach(field => {
    // Skip readonly fields
    if (field.readOnly) return;
    
    field.addEventListener('blur', function() {
        if (this.id) {
            validateField(this.id);
        }
    });

    field.addEventListener('input', function() {
        if (this.id) {
            const inputField = this.closest('.input-field');
            if (inputField && inputField.classList.contains('error')) {
                validateField(this.id);
            }
        }
        detectChanges();
    });
    
    field.addEventListener('change', function() {
        if (this.id) {
            validateField(this.id);
        }
        detectChanges();
    });
});

// Form submission
if (form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!submitBtn) return;
        
        // Show loading state on submit button
        const originalText = submitBtn.querySelector('.btnText').textContent;
        submitBtn.querySelector('.btnText').textContent = 'Validating...';
        submitBtn.disabled = true;
        
        // Small delay to show loading state
        setTimeout(() => {
            if (validateAllFields()) {
                // If all validations pass, submit the form
                submitBtn.querySelector('.btnText').textContent = 'Updating...';
                this.submit();
            } else {
                // Reset button state
                submitBtn.querySelector('.btnText').textContent = originalText;
                submitBtn.disabled = false;
                
                // Show error message and scroll to first error
                alert('Please fix the errors before submitting.');
                scrollToFirstError();
            }
        }, 1000);
    });
}

// Enhanced form functionality on page load
document.addEventListener('DOMContentLoaded', function() {
    // Capture original form data for change detection
    captureOriginalData();
    
    // Add subtle animations to form sections
    const formSections = document.querySelectorAll('.form-section');
    formSections.forEach((section, index) => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(0px)';
        
        setTimeout(() => {
            section.style.transition = 'all 0.6s ease';
            section.style.opacity = '1';
            section.style.transform = 'translateY(0)';
        }, index * 200);
    });
    
    // Add focus enhancement
    document.querySelectorAll('input:not([readonly]), select:not([readonly])').forEach(field => {
        
        field.addEventListener('blur', function() {
            this.closest('.input-field').style.transform = 'scale(1)';
        });
    });
});

// Add keyboard navigation enhancement
document.addEventListener('keydown', function(e) {
    // Submit form with Ctrl+Enter
    if (e.ctrlKey && e.key === 'Enter' && form) {
        e.preventDefault();
        form.dispatchEvent(new Event('submit'));
    }
});


