// Standalone version - uses localStorage instead of PHP backend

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

// Generate unique dossier number
function generateDossierNumber() {
    const year = new Date().getFullYear();
    const random = String(Math.floor(Math.random() * 1000000)).padStart(6, '0');
    return `GS-${year}-${random}`;
}

// LocalStorage functions
function saveDossier(dossier) {
    const dossiers = JSON.parse(localStorage.getItem('gs_dossiers') || '[]');
    dossiers.push(dossier);
    localStorage.setItem('gs_dossiers', JSON.stringify(dossiers));
}

function findDossier(dossierNumber, email) {
    const dossiers = JSON.parse(localStorage.getItem('gs_dossiers') || '[]');
    return dossiers.find(d => d.dossierNumber === dossierNumber && d.email === email);
}

// Handle Declaration Form Submission
forms.declare.addEventListener('submit', async (e) => {
    e.preventDefault();

    const nom = document.getElementById('nom').value.trim();
    const prenom = document.getElementById('prenom').value.trim();
    const email = document.getElementById('email').value.trim();
    const telephone = document.getElementById('telephone').value.trim();
    const lieuAccident = document.getElementById('lieuAccident').value.trim();
    const dateAccident = document.getElementById('dateAccident').value;
    const description = document.getElementById('description').value.trim();
    const typeReponse = document.querySelector('input[name="typeReponse"]:checked').value;
    const messageComplementaire = document.getElementById('messageComplementaire').value.trim();

    // Validation
    if (!validateEmail(email)) {
        showAlert('Adresse email invalide', 'error');
        return;
    }

    if (description.length < 20) {
        showAlert('La description doit contenir au moins 20 caractères', 'error');
        return;
    }

    // Generate dossier number
    const dossierNumber = generateDossierNumber();

    // Create dossier object
    const dossier = {
        dossierNumber,
        nom,
        prenom,
        email,
        telephone,
        lieuAccident,
        dateAccident,
        description,
        typeReponse,
        messageComplementaire,
        status: 'En cours de traitement',
        date: new Date().toLocaleString('fr-FR'),
        createdAt: Date.now()
    };

    // Save to localStorage
    saveDossier(dossier);

    showAlert(`Déclaration enregistrée avec succès! Numéro de dossier: ${dossierNumber}`, 'success');
    forms.declare.reset();
    closeModal('modalDeclare');

    // Show dossier number in a more prominent way
    setTimeout(() => {
        alert(`✅ Votre déclaration a été enregistrée!\n\n📋 Numéro de dossier: ${dossierNumber}\n\nNom: ${nom} ${prenom}\nLieu: ${lieuAccident}\nDate: ${dateAccident}\n\n⚠️ Conservez ce numéro pour suivre votre dossier.`);
    }, 500);
});

// Handle Track Dossier Form Submission
forms.track.addEventListener('submit', async (e) => {
    e.preventDefault();

    const dossierNumber = document.getElementById('dossierNumber').value.trim();
    const trackEmail = document.getElementById('trackEmail').value.trim();

    // Validation
    if (!validateDossierNumber(dossierNumber)) {
        showAlert('Format de numéro de dossier invalide. Utilisez le format: GS-2026-XXXXXX', 'error');
        return;
    }

    if (!validateEmail(trackEmail)) {
        showAlert('Adresse email invalide', 'error');
        return;
    }

    // Find specific dossier
    const dossier = findDossier(dossierNumber, trackEmail);

    if (dossier) {
        showAlert(`Dossier trouvé! Statut: ${dossier.status}`, 'success');
        forms.track.reset();
        closeModal('modalTrack');
        
        // Display dossier details
        setTimeout(() => {
            alert(`📋 Détails du dossier:\n\nNuméro: ${dossier.dossierNumber}\nNom: ${dossier.nom} ${dossier.prenom}\nLieu: ${dossier.lieuAccident}\nDate accident: ${dossier.dateAccident}\nStatut: ${dossier.status}\nDate déclaration: ${dossier.date}\n\nDescription:\n${dossier.description}`);
        }, 500);
    } else {
        showAlert('Dossier non trouvé ou email incorrect', 'error');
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

// Display welcome message on first visit
if (!localStorage.getItem('gs_visited')) {
    setTimeout(() => {
        showAlert('Bienvenue sur GS Assurance! Version démo - les données sont stockées localement.', 'success');
        localStorage.setItem('gs_visited', 'true');
    }, 1000);
}
