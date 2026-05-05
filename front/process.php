<?php
/**
 * GS Assurance - Backend Processing
 * Handles declaration and dossier tracking
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// Configuration
define('DATA_DIR', __DIR__ . '/data');
define('UPLOADS_DIR', DATA_DIR . '/uploads');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png']);

// Initialize directories
if (!file_exists(DATA_DIR)) {
    mkdir(DATA_DIR, 0755, true);
}
if (!file_exists(UPLOADS_DIR)) {
    mkdir(UPLOADS_DIR, 0755, true);
}

// Sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate plate number (French format)
function validatePlateNumber($plate) {
    return preg_match('/^[A-Z]{2}-\d{3}-[A-Z]{2}$/i', $plate);
}

// Generate unique dossier number
function generateDossierNumber() {
    $year = date('Y');
    $random = str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
    return "GS-{$year}-{$random}";
}

// Handle file upload
function handleFileUpload($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Erreur lors du téléchargement du fichier'];
    }

    // Validate file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'Le fichier est trop volumineux (max 5MB)'];
    }

    // Validate file extension
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExtension, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'message' => 'Format de fichier non autorisé (JPG, PNG uniquement)'];
    }

    // Validate MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    $allowedMimes = ['image/jpeg', 'image/png'];
    if (!in_array($mimeType, $allowedMimes)) {
        return ['success' => false, 'message' => 'Type de fichier non valide'];
    }

    // Generate unique filename
    $newFilename = uniqid('photo_', true) . '.' . $fileExtension;
    $destination = UPLOADS_DIR . '/' . $newFilename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $newFilename];
    }

    return ['success' => false, 'message' => 'Erreur lors de la sauvegarde du fichier'];
}

// Handle declaration
function handleDeclaration() {
    // Validate required fields
    if (empty($_POST['vehiclePlate']) || empty($_POST['vehicleModel']) || 
        empty($_POST['email']) || empty($_POST['description'])) {
        return ['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis'];
    }

    // Sanitize inputs
    $vehiclePlate = strtoupper(sanitizeInput($_POST['vehiclePlate']));
    $vehicleModel = sanitizeInput($_POST['vehicleModel']);
    $email = sanitizeInput($_POST['email']);
    $description = sanitizeInput($_POST['description']);

    // Validate plate number
    if (!validatePlateNumber($vehiclePlate)) {
        return ['success' => false, 'message' => 'Format d\'immatriculation invalide'];
    }

    // Validate email
    if (!validateEmail($email)) {
        return ['success' => false, 'message' => 'Adresse email invalide'];
    }

    // Validate description length
    if (strlen($description) < 20) {
        return ['success' => false, 'message' => 'La description doit contenir au moins 20 caractères'];
    }

    // Handle photo upload if provided
    $photoFilename = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadResult = handleFileUpload($_FILES['photo']);
        if (!$uploadResult['success']) {
            return $uploadResult;
        }
        $photoFilename = $uploadResult['filename'];
    }

    // Generate dossier number
    $dossierNumber = generateDossierNumber();

    // Prepare declaration data
    $declaration = [
        'dossierNumber' => $dossierNumber,
        'vehiclePlate' => $vehiclePlate,
        'vehicleModel' => $vehicleModel,
        'email' => $email,
        'description' => $description,
        'photo' => $photoFilename,
        'status' => 'En cours de traitement',
        'date' => date('Y-m-d H:i:s'),
        'createdAt' => time()
    ];

    // Save to JSON file
    $filename = DATA_DIR . '/' . $dossierNumber . '.json';
    if (file_put_contents($filename, json_encode($declaration, JSON_PRETTY_PRINT))) {
        return [
            'success' => true,
            'message' => 'Déclaration enregistrée avec succès',
            'dossierNumber' => $dossierNumber
        ];
    }

    return ['success' => false, 'message' => 'Erreur lors de l\'enregistrement'];
}

// Handle dossier followup
function handleFollowup() {
    // Validate required fields
    if (empty($_POST['dossierNumber']) || empty($_POST['email'])) {
        return ['success' => false, 'message' => 'Numéro de dossier et email requis'];
    }

    // Sanitize inputs
    $dossierNumber = sanitizeInput($_POST['dossierNumber']);
    $email = sanitizeInput($_POST['email']);

    // Validate email
    if (!validateEmail($email)) {
        return ['success' => false, 'message' => 'Adresse email invalide'];
    }

    // Validate dossier number format
    if (!preg_match('/^GS-\d{4}-\d{6}$/', $dossierNumber)) {
        return ['success' => false, 'message' => 'Format de numéro de dossier invalide'];
    }

    // Check if dossier exists
    $filename = DATA_DIR . '/' . $dossierNumber . '.json';
    if (!file_exists($filename)) {
        return ['success' => false, 'message' => 'Dossier non trouvé'];
    }

    // Read dossier data
    $declarationData = json_decode(file_get_contents($filename), true);

    // Verify email matches
    if ($declarationData['email'] !== $email) {
        return ['success' => false, 'message' => 'Email ne correspond pas au dossier'];
    }

    // Return dossier information
    return [
        'success' => true,
        'message' => 'Dossier trouvé',
        'dossierNumber' => $declarationData['dossierNumber'],
        'vehicleModel' => $declarationData['vehicleModel'],
        'status' => $declarationData['status'],
        'date' => $declarationData['date']
    ];
}

// Main request handler
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Méthode non autorisée');
    }

    if (!isset($_POST['action'])) {
        throw new Exception('Action non spécifiée');
    }

    $action = sanitizeInput($_POST['action']);

    switch ($action) {
        case 'declare':
            $response = handleDeclaration();
            break;
        
        case 'followup':
            $response = handleFollowup();
            break;
        
        default:
            $response = ['success' => false, 'message' => 'Action non reconnue'];
    }

    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur: ' . $e->getMessage()
    ]);
}
?>