<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GS Assurance - Déclarez votre sinistre en toute tranquillité</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-content">
                <div class="logo">
                    <div class="logo-circle">GS</div>
                    <div class="logo-text">
                        <h2>GS Assurance</h2>
                        <p>CONFIANCE & STABILITÉ</p>
                    </div>
                </div>
                <ul class="nav-menu">
                    <li><a href="#accueil">Accueil</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <button class="btn-track" id="btnTrackDossier">Suivre un dossier</button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="accueil">
        <div class="container">
            <div class="hero-content">
                <div class="hero-left">
                    <div class="badge">
                        <span>✓ 100% digital & sans papier</span>
                    </div>
                    <h1>GS Assurance: Déclarez votre sinistre en toute tranquillité</h1>
                    <p>Simplifiez vos démarches d'assurance automobile avec notre plateforme digitale. Déclarez votre sinistre en quelques clics et suivez votre dossier en temps réel.</p>
                    <div class="hero-buttons">
                        <button class="btn btn-primary" id="btnDeclare">Déclarer un sinistre</button>
                        <button class="btn btn-secondary" id="btnLearnMore">En savoir plus</button>
                    </div>
                </div>
                <div class="hero-right">
                    <div class="car-placeholder">
                        <svg viewBox="0 0 400 300" xmlns="http://www.w3.org/2000/svg">
                            <rect x="50" y="120" width="300" height="100" rx="10" fill="#ffffff" stroke="#a67c52" stroke-width="3"/>
                            <ellipse cx="120" cy="220" rx="30" ry="30" fill="#333"/>
                            <ellipse cx="280" cy="220" rx="30" ry="30" fill="#333"/>
                            <path d="M 100 120 L 150 80 L 250 80 L 300 120" fill="#ffffff" stroke="#a67c52" stroke-width="3"/>
                            <rect x="160" y="90" width="80" height="30" fill="#5ca556" opacity="0.3"/>
                            <circle cx="200" cy="150" r="40" fill="#5ca556" opacity="0.2"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="services">
        <div class="container">
            <h2 class="section-title">Nos Services</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3>Déclaration en ligne</h3>
                    <p>Déclarez votre sinistre en quelques minutes depuis votre smartphone ou ordinateur.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3>Traitement rapide</h3>
                    <p>Nos experts traitent votre dossier dans les plus brefs délais pour une résolution efficace.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Sécurisé</h3>
                    <p>Vos données sont protégées et traitées en toute confidentialité selon les normes RGPD.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Suivi en temps réel</h3>
                    <p>Consultez l'avancement de votre dossier à tout moment avec votre numéro de suivi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <div class="footer-logo">
                        <div class="logo-circle-footer">GS</div>
                        <h3>GS Assurance</h3>
                    </div>
                    <p>Votre partenaire de confiance pour l'assurance automobile depuis 2020.</p>
                </div>
                <div class="footer-column">
                    <h4>Contact</h4>
                    <ul>
                        <li>📞 +33 1 23 45 67 89</li>
                        <li>✉️ contact@gs-assurance.fr</li>
                        <li>📍 123 Avenue des Champs-Élysées, Paris</li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Liens utiles</h4>
                    <ul>
                        <li><a href="#accueil">Accueil</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#">Mentions légales</a></li>
                        <li><a href="#">Politique de confidentialité</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 GS Assurance. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Modal: Declare Sinistre -->
    <div id="modalDeclare" class="modal">
        <div class="modal-content">
            <span class="close" data-modal="modalDeclare">&times;</span>
            <h2>Déclarer un sinistre</h2>
            <form id="formDeclare" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="vehiclePlate">Numéro d'immatriculation *</label>
                    <input type="text" id="vehiclePlate" name="vehiclePlate" placeholder="AB-123-CD" required>
                </div>
                <div class="form-group">
                    <label for="vehicleModel">Modèle du véhicule *</label>
                    <input type="text" id="vehicleModel" name="vehicleModel" placeholder="Renault Clio" required>
                </div>
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" placeholder="votre@email.fr" required>
                </div>
                <div class="form-group">
                    <label for="description">Description du sinistre *</label>
                    <textarea id="description" name="description" rows="4" placeholder="Décrivez les circonstances de l'accident..." required></textarea>
                </div>
                <div class="form-group">
                    <label for="photo">Photo du véhicule (JPG, PNG - Max 5MB)</label>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png">
                </div>
                <button type="submit" class="btn btn-primary btn-full">Soumettre la déclaration</button>
            </form>
        </div>
    </div>

    <!-- Modal: Track Dossier -->
    <div id="modalTrack" class="modal">
        <div class="modal-content">
            <span class="close" data-modal="modalTrack">&times;</span>
            <h2>Suivre un dossier</h2>
            <form id="formTrack">
                <div class="form-group">
                    <label for="dossierNumber">Numéro de dossier *</label>
                    <input type="text" id="dossierNumber" name="dossierNumber" placeholder="GS-2025-XXXXXX" required>
                </div>
                <div class="form-group">
                    <label for="trackEmail">Email *</label>
                    <input type="email" id="trackEmail" name="trackEmail" placeholder="votre@email.fr" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Consulter le dossier</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>