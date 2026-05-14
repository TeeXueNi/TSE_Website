function updateDateTime() {
    const now = new Date();
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    document.getElementById('currentDateTime').textContent = now.toLocaleDateString('en-US', options);
}
updateDateTime();
setInterval(updateDateTime, 1000); 

// Selected medicines array
let medicines = [];
let selectedMedicines = [];

fetch('../doctors/getmedicine.php')
.then(response => response.json())
.then(data => {
    if (data.success) {
        medicines = data.data;
        filterMedicines();
    } else {
        console.error('Failed to load medicines:', data.message || 'Unknown error');
    }
}).catch (error=>{
    console.error('Error fetching medicines:', error);
});


const medicineSearch = document.getElementById('medicineSearch');
const medicineTableContainer = document.getElementById('medicineTableContainer');
const medicineTableBody = document.getElementById('medicineTableBody');
const selectedPreview = document.getElementById('selectedPreview');
const selectedCount = document.getElementById('selectedCount');
const showSelectedBtn = document.getElementById('showSelectedBtn');
const medicineLoading = document.getElementById('medicineLoading');

function initMedicineSelection() {
    medicineSearch.addEventListener('focus', () => {
      medicineTableContainer.style.display = 'block';
      filterMedicines();
    });
    
    document.addEventListener('click', (e) => {
      if (!e.target.closest('#medicineTableContainer') && 
          e.target !== medicineSearch &&
          e.target !== document.getElementById('searchMedicineBtn')) {
        medicineTableContainer.style.display = 'none';
      }
    });
    
    medicineSearch.addEventListener('input', filterMedicines);
    
    showSelectedBtn.addEventListener('click', () => {
      medicineTableContainer.style.display = 'block';
      filterMedicines(true);
    });
}

// Filter and display medicines
function filterMedicines(showSelectedOnly = false) {
    const searchTerm = medicineSearch.value.toLowerCase();
    
    medicineLoading.style.display = 'block';
    medicineTableBody.innerHTML = '';
    
    let filtered = medicines;
    
    if (showSelectedOnly) {
        filtered = filtered.filter(med => 
            selectedMedicines.some(m => m.id === med.Medicine_ID)
        );
    } else {
        if (searchTerm) {
            filtered = filtered.filter(med => 
                med.name.toLowerCase().includes(searchTerm)
            );
        }
    }
    
    medicineTableBody.innerHTML = filtered.map(med => `
        <tr>
            <td>
                <input type="checkbox" class="form-check-input" 
                    id="med_${med.Medicine_ID}" 
                    ${selectedMedicines.some(m => m.id === med.Medicine_ID) ? 'checked' : ''}
                    onchange="toggleMedicine(${med.Medicine_ID}, '${med.name.replace(/'/g, "\\'")}')">
            </td>
            <td><label for="med_${med.Medicine_ID}">${med.name}</label></td>
            <td>$${med.price}</td>
        </tr>
    `).join('');
    
    medicineLoading.style.display = 'none';
}

window.toggleMedicine = function(id, name) {
    const index = selectedMedicines.findIndex(m => m.id === id);
    
    if (index === -1) {
        const medicine = medicines.find(m => m.Medicine_ID === id);
        selectedMedicines.push({ 
            id: medicine.Medicine_ID, 
            name: medicine.name,
            price: medicine.price
        });
    } else {
        selectedMedicines.splice(index, 1);
    }
    
    updateSelectionDisplay();
}

function calculateTotalPrice() {
    const CONSULTATION_FEE = 35;
    let medicinesTotal = 0;
    
    // Calculate medicines total
    const medicationInputs = document.querySelectorAll('#selectedMedications > div');
    medicationInputs.forEach((medDiv, index) => {
        const quantityInput = medDiv.querySelector('input[name*="[quantity]"]');
        const medicine = selectedMedicines[index];
        const quantity = parseInt(quantityInput.value) || 0;
        medicinesTotal += (medicine.price * quantity);
        
        const subtotalElement = medDiv.querySelector('.medicine-subtotal');
        if (subtotalElement) {
            subtotalElement.textContent = `$${(medicine.price * quantity).toFixed(2)}`;
        }
    });
    
    const grandTotal = medicinesTotal + CONSULTATION_FEE;
    
    if (document.getElementById('medicinesTotal')) {
        document.getElementById('medicinesTotal').textContent = medicinesTotal.toFixed(2);
    }
    if (document.getElementById('consultationFee')) {
        document.getElementById('consultationFee').textContent = CONSULTATION_FEE.toFixed(2);
    }
    if (document.getElementById('totalPrice')) {
        document.getElementById('totalPrice').textContent = grandTotal.toFixed(2);
    }
    
    document.getElementById('treatmentTotal').value = grandTotal.toFixed(2);
}

function updateSelectionDisplay() {
    if (selectedMedicines.length > 0) {
        selectedPreview.style.display = 'block';
        selectedCount.textContent = selectedMedicines.length;
    } else {
        selectedPreview.style.display = 'none';
    }
    
    const container = document.getElementById('medicationDetailsContainer');
    container.style.display = 'none';
    const selectedContainer = document.getElementById('selectedMedications');
    
    selectedContainer.innerHTML = '';
    
    if (selectedMedicines.length > 0) {
        container.style.display = 'block';
        
        selectedMedicines.forEach((med, index) => {
            const medDiv = document.createElement('div');
            medDiv.className = 'mb-3 p-3 border rounded';
            medDiv.innerHTML = `
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="mb-1">${med.name}</h6>
                        <small class="text-muted">Price: RM${med.price} (each)</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeMedicine(${med.id})">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-md-3">
                        <label class="form-label">Frequency*</label>
                        <select class="form-select" name="medications[${index}][frequency]">
                            <option value="">Select</option>
                            <option value="OD">Once daily (OD)</option>
                            <option value="BD">Twice daily (BD)</option>
                            <option value="TDS">Three times daily (TDS)</option>
                            <option value="QID">Four times daily (QID)</option>
                            <option value="PRN">As needed (PRN)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Quantity*</label>
                        <input type="number" class="form-control quantity-input" 
                            name="medications[${index}][quantity]" min="1" max="100" 
                            value="1" required onchange="calculateTotalPrice()">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Subtotal</label>
                        <div class="form-control-plaintext">$${(med.price * 1).toFixed(2)}</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Special Instructions</label>
                        <input type="text" class="form-control" name="medications[${index}][instructions]">
                    </div>
                </div>
            `;
            selectedContainer.appendChild(medDiv);
        });
        calculateTotalPrice();
    }
}

window.removeMedicine = function(id) {
    selectedMedicines = selectedMedicines.filter(m => m.id !== id);
    updateSelectionDisplay();
    filterMedicines();
}

document.addEventListener('DOMContentLoaded', () => {
    initMedicineSelection();
    updateDateTime();
    setInterval(updateDateTime, 60000);
});

// check submit form
document.getElementById('treatmentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    selectedMedicines.forEach((med, index) => {
        const medDiv = document.querySelector(`#selectedMedications > div:nth-child(${index + 1})`);
        if (medDiv) {
            formData.append(`medications[${index}][medicine_id]`, med.id);
            formData.append(`medications[${index}][frequency]`, medDiv.querySelector('[name*="[frequency]"]').value);
            formData.append(`medications[${index}][quantity]`, medDiv.querySelector('[name*="[quantity]"]').value);
            formData.append(`medications[${index}][instructions]`, medDiv.querySelector('[name*="[instructions]"]').value);
        }
    });

    const saveBtn = document.getElementById('savePrescriptionBtn');
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...';

    const xhr = new XMLHttpRequest();
    xhr.open('POST', '../doctors/savetreatment.php', true);
    
    xhr.onload = function() {
        saveBtn.disabled = false;
        saveBtn.textContent = 'Save Treatment';
        
        if (xhr.status === 200) {
            const response = xhr.responseText;
            if (response.includes('success')) {
                alert('Treatment saved successfully!');
                window.location.href = 'treatment.php';
            } else {
                alert('Error: ' + response);
            }
        } else {
            alert('Request failed. Status: ' + xhr.status);
        }
    };
    
    xhr.onerror = function() {
        saveBtn.disabled = false;
        saveBtn.textContent = 'Save Treatment';
        alert('Request failed. Please check your connection.');
    };
    
    xhr.send(formData);
});

document.addEventListener('DOMContentLoaded', function() {
    const viewpatientbtn = document.getElementById('viewpatient');
    viewpatientbtn.addEventListener('click', function(){
        let patId = this.getAttribute('data-user-id');
        window.location.href = `patientdetails.php?patient_id=${patId}`;
    });
});