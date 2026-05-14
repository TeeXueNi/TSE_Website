const overlay1 = document.getElementById('overlay-pro');
const openPopupBtn = document.getElementById('editprofile');
const closePopupBtn = document.getElementById('closePopupBtn');
const cancelBtn = document.getElementById('cancelBtn');
const profileForm = document.getElementById('profileForm');

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && overlay1.classList.contains('active')) {
        closePopup();
    }
});

function openPopup() {
    overlay1.classList.add('active');
    document.body.style.overflow = 'hidden'; // Prevent scrolling
}

function closePopup() {
    overlay1.classList.remove('active');
    document.body.style.overflow = ''; // Re-enable scrolling
}

openPopupBtn.addEventListener('click', openPopup, );
closePopupBtn.addEventListener('click', closePopup);
cancelBtn.addEventListener('click', closePopup);

const overlay2 = document.getElementById('overlay-pass');
const editPasswordBtn = document.getElementById('editpassword');
const passwordEditForm = document.getElementById('passwordEditForm');
const closePasswordForm = document.getElementById('closePasswordForm');
const cancelPasswordChange = document.getElementById('cancelPasswordChange');
const passwordUpdateForm = document.getElementById('passwordUpdateForm');

// Toggle password visibility
document.querySelectorAll('.toggle-password').forEach(icon => {
    icon.addEventListener('click', function() {
        const target = document.getElementById(this.dataset.target);
        if (target.type === 'password') {
            target.type = 'text';
            this.classList.replace('fa-eye-slash', 'fa-eye');
        } else {
            target.type = 'password';
            this.classList.replace('fa-eye', 'fa-eye-slash');
        }
    });
});

function openPopup2() {
    overlay2.classList.add('active');
    document.body.style.overflow = 'hidden'; // Prevent scrolling

}

function closePopup2() {
    overlay2.classList.remove('active');
    document.body.style.overflow = ''; // Re-enable scrolling
}

editPasswordBtn.addEventListener('click', openPopup2);
closePasswordForm.addEventListener('click', closePopup2);
cancelPasswordChange.addEventListener('click', closePopup2);


// upload image
document.getElementById('upload-input').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        if (!file.type.match('image.*')) {
            alert('Please select an image file (JPEG, PNG, etc.)');
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Image must be less than 2MB');
            return;
        }

        const reader = new FileReader();
        const preview = document.getElementById('profile-image');
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            
            const uploadLabel = document.querySelector('.btn-upload span');
            uploadLabel.textContent = 'Uploaded!';
            
            setTimeout(() => {
                uploadLabel.textContent = 'Change Image';
            }, 2000);
        }
        
        reader.onerror = function() {
            alert('Error reading file. Please try another image.');
        };
        
        reader.readAsDataURL(file);
    }
});