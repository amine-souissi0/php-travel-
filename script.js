// Modal Management
const modals = {
    declare: document.getElementById('modalDeclare'),
    track: document.getElementById('modalTrack')
};

const buttons = {
    declare: document.getElementById('btnDeclare'),
    track: document.getElementById('btnTrackDossier'),
    learnMore: document.getElementById('btnLearnMore')
};

const forms = {
    declare: document.getElementById('formDeclare'),
    track: document.getElementById('formTrack')
};

// Open Modal Functions
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Button Event Listeners
buttons.declare.addEventListener('click', () => openModal('modalDeclare'));
buttons.track.addEventListener('click', () => openModal('modalTrack'));
buttons.learnMore.addEventListener('click', () => {
    document.getElementById('services').scrollIntoView({ behavior: 'smooth' });
});

// Close Modal on X Click
document.querySelectorAll('.close').forEach(closeBtn => {
    closeBtn.addEventListener('click', function() {
        const modalId = this.getAttribute('data-modal');
        closeModal(modalId);
    });
});

// Close Modal on Overlay Click
window.addEventListener('click', (event) => {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
});

// Form Validation Functions
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePlateNumber(plate) {
    // French plate format: AB-123-CD or AA-123-AA
    const re = /^[A-Z]{2}-\d{3}-[A-Z]{2}$/i;
    return re.test(plate);
}

function validateDossierNumber(dossier) {
    // Format: GS-2025-XXXXXX
    const re = /^GS-\d{4}-\d{6}$/;
    return re.test(dossier);
}

function showAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 2rem;
        background: ${type === 'success' ? '#5ca556' : '#dc3545'};
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 3000;
        animation: slideIn 0.3s ease;
        max-width: 400px;
    `;
    alertDiv.textContent = message;
    document.body.appendChild(alertDiv);

    setTimeout(() => {
        alertDiv.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => alertDiv.remove(), 300);
    }, 4000);
}

// Handle Declaration Form Submission
forms.declare.addEventListener('submit', async (e) => {
    e.preventDefault();

    const vehiclePlate = document.getElementById('vehiclePlate').value.trim();
    const vehicleModel = document.getElementById('vehicleModel').value.trim();
    const email = document.getElementById('email').value.trim();
    const description = document.getElementById('description').value.trim();
    const photoInput = document.getElementById('photo');

    // Validation
    if (!validatePlateNumber(vehiclePlate)) {
        showAlert('Format d\'immatriculation invalide. Utilisez le format: AB-123-CD', 'error');
        return;
    }

    if (!validateEmail(email)) {
        showAlert('Adresse email invalide', 'error');
        return;
    }

    if (description.length < 20) {
        showAlert('La description doit contenir au moins 20 caractères', 'error');
        return;
    }

    // Validate file if uploaded
    if (photoInput.files.length > 0) {
        const file = photoInput.files[0];
        const maxSize = 5 * 1024 * 1024; // 5MB
        const allowedTypes = ['image/jpeg', 'image/png'];

        if (!allowedTypes.includes(file.type)) {
            showAlert('Format de fichier non supporté. Utilisez JPG ou PNG', 'error');
            return;
        }

        if (file.size > maxSize) {
            showAlert('La taille du fichier ne doit pas dépasser 5MB', 'error');
            return;
        }
    }

    // Prepare FormData
    const formData = new FormData();
    formData.append('action', 'declare');
    formData.append('vehiclePlate', vehiclePlate);
    formData.append('vehicleModel', vehicleModel);
    formData.append('email', email);
    formData.append('description', description);
    
    if (photoInput.files.length > 0) {
        formData.append('photo', photoInput.files[0]);
    }

    // Submit to backend
    try {
        const response = await fetch('process.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            showAlert(`Déclaration enregistrée avec succès! Numéro de dossier: ${result.dossierNumber}`, 'success');
            forms.declare.reset();
            closeModal('modalDeclare');
        } else {
            showAlert(result.message || 'Erreur lors de l\'enregistrement', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('Erreur de connexion au serveur', 'error');
    }
});

// Handle Track Dossier Form Submission
forms.track.addEventListener('submit', async (e) => {
    e.preventDefault();

    const dossierNumber = document.getElementById('dossierNumber').value.trim();
    const trackEmail = document.getElementById('trackEmail').value.trim();

    // Validation
    if (!validateDossierNumber(dossierNumber)) {
        showAlert('Format de numéro de dossier invalide. Utilisez le format: GS-2025-XXXXXX', 'error');
        return;
    }

    if (!validateEmail(trackEmail)) {
        showAlert('Adresse email invalide', 'error');
        return;
    }

    // Prepare FormData
    const formData = new FormData();
    formData.append('action', 'followup');
    formData.append('dossierNumber', dossierNumber);
    formData.append('email', trackEmail);

    // Submit to backend
    try {
        const response = await fetch('process.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            showAlert(`Dossier trouvé! Statut: ${result.status}`, 'success');
            forms.track.reset();
            closeModal('modalTrack');
            
            // Display dossier details
            setTimeout(() => {
                alert(`Détails du dossier:\n\nNuméro: ${result.dossierNumber}\nVéhicule: ${result.vehicleModel}\nStatut: ${result.status}\nDate: ${result.date}`);
            }, 500);
        } else {
            showAlert(result.message || 'Dossier non trouvé', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('Erreur de connexion au serveur', 'error');
    }
});

// Smooth Scroll for Navigation Links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Add CSS animations dynamically
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);