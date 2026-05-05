<?php

require_once ROOT_PATH . 'vendor/autoload.php';

class ChatbotController {
    private $conn;
    private $apiKey;
    private $model = 'llama-3.1-8b-instant';
    
    private $systemPrompt = "Tu es un assistant virtuel pour AS Assurance (Gestion des Constatations d'Assurance). 
Tu aides les utilisateurs à:
- Déclarer un sinistre ou accident
- Suivre le statut de leur dossier
- Obtenir des informations sur les procédures
- Contacter le service client

Réponds toujours de manière professionnelle, concise et en français.
Si tu ne sais pas, demande à l'utilisateur de contacter le service client.";
    
    public function __construct($db) {
        $this->conn = $db;
        $this->apiKey = getenv('GROQ_API_KEY') ?: $_ENV['GROQ_API_KEY'] ?? '';
        
        if (empty($this->apiKey)) {
            error_log("GROQ_API_KEY not set in environment");
        }
    }
    
    public function chat() {
        header('Content-Type: application/json');
        
        $message = $_POST['message'] ?? '';
        $conversationId = $_POST['conversation_id'] ?? null;
        
        if (empty($message)) {
            echo json_encode([
                'success' => false,
                'error' => 'Message vide'
            ]);
            return;
        }
        

        $history = $this->getConversationHistory($conversationId);
        

        $messages = [
            [
                'role' => 'system',
                'content' => $this->systemPrompt
            ]
        ];
        
        if (!empty($history)) {
            foreach (array_slice($history, -10) as $msg) {
                $messages[] = [
                    'role' => $msg['role'],
                    'content' => $msg['content']
                ];
            }
        }
        $messages[] = [
            'role' => 'user',
            'content' => $message
        ];
        
        // If API key not configured, use a simple local responder
        if (empty($this->apiKey)) {
            $simple = $this->simpleResponder($message);
            $this->saveMessage($conversationId, 'user', $message);
            $this->saveMessage($conversationId, 'assistant', $simple);
            echo json_encode([
                'success' => true,
                'response' => $simple,
                'conversation_id' => $conversationId
            ]);
            return;
        }

        // Call GROQ API
        $response = $this->callGroqApi($messages);

        if ($response['success']) {
            // Save conversation
            $this->saveMessage($conversationId, 'user', $message);
            $this->saveMessage($conversationId, 'assistant', $response['response']);

            echo json_encode([
                'success' => true,
                'response' => $response['response'],
                'conversation_id' => $conversationId
            ]);
        } else {
            // Try a simple local responder as fallback (so chatbot still answers without external AI)
            $simple = $this->simpleResponder($message);
            if ($simple) {
                $this->saveMessage($conversationId, 'user', $message);
                $this->saveMessage($conversationId, 'assistant', $simple);
                echo json_encode([
                    'success' => true,
                    'response' => $simple,
                    'conversation_id' => $conversationId
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'error' => $response['error'],
                    'fallback' => "Désolé, je rencontre une difficulté. Veuillez contacter le service client au +216 93 932 621"
                ]);
            }
        }
    }

    /**
     * Very small rule-based responder to allow the chatbot to work without external AI.
     */
    private function simpleResponder($message) {
        $m = mb_strtolower($message);

        if (strpos($m, 'déclar') !== false || strpos($m, 'déclaration') !== false || strpos($m, 'sinistr') !== false) {
            return "Pour déclarer un sinistre, cliquez sur le bouton 'Déclaration' ou rendez-vous sur: " . (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '') . "/index.php?action=declaration. Je peux aussi vous guider étape par étape si vous le souhaitez.";
        }
        if (strpos($m, 'histor') !== false || strpos($m, 'suiv') !== false) {
            return "Pour consulter l'historique de vos dossiers, accédez à: " . (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '') . "/index.php?action=historique. Indiquez-moi le numéro de dossier si vous voulez des détails.";
        }
        if (strpos($m, 'contact') !== false || strpos($m, 'téléphone') !== false || strpos($m, 'mail') !== false) {
            return "Vous pouvez contacter notre service client au +216 93 932 621 ou par email à hammamioumaima@gmail.com.";
        }
        // generic fallback
        return "Désolé, je ne peux pas accéder à mon assistant externe en ce moment. Pour une aide rapide, contactez le service client au +216 93 932 621 ou posez une question simple comme 'comment déclarer un sinistre ?'";
    }
    
    /**
     * Call GROQ API with chat completion
     */
    private function callGroqApi($messages) {
        if (empty($this->apiKey)) {
            return [
                'success' => false,
                'error' => 'API key non configurée'
            ];
        }
        
        $ch = curl_init();
        
        $payload = json_encode([
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => 0.7,
            'max_tokens' => 1024,
            'top_p' => 0.9
        ], JSON_INVALID_UTF8_SUBSTITUTE);

        if (!$payload) {
            return [
                'success' => false,
                'error' => 'Erreur d\'encodage du message'
            ];
        }
        
        curl_setopt($ch, CURLOPT_URL, 'https://api.groq.com/openai/v1/chat/completions');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json'
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($httpCode === 200) {
            $data = json_decode($response, true);
            return [
                'success' => true,
                'response' => $data['choices'][0]['message']['content'] ?? 'Réponse non disponible'
            ];
        } else {
            error_log("GROQ API Error: " . $response . " | cURL Error: " . $curlError);
            $errorData = json_decode($response, true);
            $errorMsg = isset($errorData['error']['message']) ? $errorData['error']['message'] : 'Erreur API: ' . $httpCode;
            return [
                'success' => false,
                'error' => $errorMsg
            ];
        }
    }
    
    /**
     * Get conversation history from session
     */
    private function getConversationHistory($conversationId) {
        if ($conversationId && isset($_SESSION['conversations'][$conversationId])) {
            return $_SESSION['conversations'][$conversationId];
        }
        return [];
    }
    
    /**
     * Save message to session
     */
    private function saveMessage(&$conversationId, $role, $content) {
        if (!$conversationId) {
            $conversationId = uniqid('chat_');
        }
        
        if (!isset($_SESSION['conversations'])) {
            $_SESSION['conversations'] = [];
        }
        
        if (!isset($_SESSION['conversations'][$conversationId])) {
            $_SESSION['conversations'][$conversationId] = [];
        }
        
        $_SESSION['conversations'][$conversationId][] = [
            'role' => $role,
            'content' => $content,
            'timestamp' => time()
        ];
        
        // Keep only last 20 messages per conversation
        if (count($_SESSION['conversations'][$conversationId]) > 20) {
            $_SESSION['conversations'][$conversationId] = array_slice(
                $_SESSION['conversations'][$conversationId],
                -20
            );
        }
    }
    
    /**
     * Display chat interface
     */
    public function index() {
        include ROOT_PATH . 'View/chatbot/index.php';
    }
    
    /**
     * Clear conversation
     */
    public function clear() {
        $conversationId = $_POST['conversation_id'] ?? null;
        if ($conversationId && isset($_SESSION['conversations'][$conversationId])) {
            unset($_SESSION['conversations'][$conversationId]);
        }
        echo json_encode(['success' => true]);
    }
}