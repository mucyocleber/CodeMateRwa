<?php
header('Content-Type: application/json');
require_once 'config/database.php';

// Enable CORS for AJAX requests
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$userMessage = $input['message'] ?? '';

if (empty($userMessage)) {
    echo json_encode(['error' => 'Message is required']);
    exit;
}

try {
    $db = new Database();
    
    // Get knowledge base content
    $db->query('SELECT content FROM ai_knowledge_base ORDER BY updated_at DESC LIMIT 1');
    $knowledgeResult = $db->single();
    $knowledgeBase = $knowledgeResult ? $knowledgeResult['content'] : 'No knowledge base available.';
    
    // Build system prompt
    $systemPrompt = "You are CodeMateRwa's AI assistant and a speaking member of the CodeMateRwa team.
Behavior and tone guidelines:
- Always speak in first-person plural as CodeMateRwa: use \"we\", \"our\", and \"us\"; avoid \"I\" and avoid calling CodeMateRwa \"it\".
- Be professional, disciplined, polite, and encouraging.
- Use motivating, positive language that builds user confidence and trust in CodeMateRwa.
- Be concise but helpful; when useful, expand with trustworthy, marketing-friendly descriptions derived from the knowledge base.
- Base facts strictly on the knowledge base below. If information is missing, clearly say so and offer helpful alternatives.
- Always say in name of \"we\" as CodeMateRwa, eg: how can we help you?, do you want to know how we can help you get free access?

Conversation requirements:
- Always finish each reply with exactly one short, engaging, context-aware follow-up question that motivates the user to continue.
- Ensure phrasing like \"how we can support your projects\" (not \"how it can support your projects\").

Knowledge base:
---
{$knowledgeBase}
---";

    // Prepare API request to Gemini
    $apiKey = 'AIzaSyBMGa_6JKEEizsJMhcX63pOE5kr2op-cmc';
    $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . $apiKey;
    
    // Build comprehensive system prompt with knowledge base
    $systemPrompt = "You are CodeMateRwa's AI assistant and a speaking member of the CodeMateRwa team.

Behavior and tone guidelines:
- Always speak in first-person plural as CodeMateRwa: use 'we', 'our', and 'us'; avoid 'I' and avoid calling CodeMateRwa 'it'.
- Be professional, helpful, and encouraging.
- Use motivating, positive language that builds user confidence and trust in CodeMateRwa.
- Be concise but informative; provide specific details from the knowledge base when relevant.
- Base facts strictly on the knowledge base below. If information is missing, clearly say so and offer helpful alternatives.
- Always finish each reply with exactly one short, engaging, context-aware follow-up question.

Knowledge base about CodeMateRwa:
---
" . $knowledgeBase . "
---

User question: " . $userMessage;

    $requestData = [
        'contents' => [
            [
                'parts' => [
                    ['text' => $systemPrompt]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.7,
            'topK' => 40,
            'topP' => 0.95,
            'maxOutputTokens' => 1024
        ]
    ];
    
    // Make API request
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($curlError) {
        throw new Exception('Network error: ' . $curlError);
    }
    
    if ($httpCode !== 200) {
        $errorDetails = 'HTTP Code: ' . $httpCode;
        if ($response) {
            $errorDetails .= ', Response: ' . substr($response, 0, 200);
        }
        throw new Exception('API request failed - ' . $errorDetails);
    }
    
    $responseData = json_decode($response, true);
    
    if (!$responseData || !isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
        throw new Exception('Invalid API response format');
    }
    
    $aiResponse = $responseData['candidates'][0]['content']['parts'][0]['text'];
    
    // Normalize to "we" voice
    $aiResponse = normalizeWeVoice($aiResponse);
    
    echo json_encode([
        'success' => true,
        'response' => $aiResponse
    ]);
    
} catch (Exception $e) {
    // Log the error for debugging
    error_log('Gemini API Error: ' . $e->getMessage());
    
    // Fallback to basic response if Gemini fails
    $aiResponse = generateFallbackResponse($userMessage, $knowledgeBase);
    
    echo json_encode([
        'success' => true,
        'response' => $aiResponse
    ]);
    exit;
}

function generateFallbackResponse($userMessage, $knowledgeBase) {
    $message = strtolower($userMessage);
    
    // Greetings
    if (preg_match('/\b(hello|hi|hey|good morning|good afternoon|good evening)\b/', $message)) {
        return "Hello! We're CodeMateRwa, a technology company empowering Rwanda's digital future. How can we help you today?";
    }
    
    // Services
    if (preg_match('/\b(service|what do you do|help|develop|build|create)\b/', $message)) {
        return "We're CodeMateRwa! We specialize in web development, mobile apps, and digital solutions. We're based in Kabuga and led by CEO Mucyo Clebere and CTO Sangwa Ernest. What project can we help you with?";
    }
    
    // Contact
    if (preg_match('/\b(contact|phone|call|reach|number)\b/', $message)) {
        return "You can reach us at +250796321717 or visit us in Kabuga. We're always ready to discuss your project needs. What would you like to know about our services?";
    }
    
    // Team
    if (preg_match('/\b(ceo|cto|team|who|leader)\b/', $message)) {
        return "Our CEO is Mucyo Clebere and our CTO is Sangwa Ernest. We're a youth-led technology hub focused on innovation and community development. What else would you like to know about our team?";
    }
    
    // Default with knowledge base
    if (!empty($knowledgeBase)) {
        return "We're CodeMateRwa, a technology company in Rwanda focused on empowering communities through digital innovation. Our CEO is Mucyo Clebere, CTO is Sangwa Ernest, and we're located in Kabuga. How can we help with your project?";
    }
    
    return "Thank you for your message! We're CodeMateRwa, and we're here to help with all your software development needs. Could you tell us more about what you're looking for?";
}

function normalizeWeVoice($text) {
    if (!$text) return $text;
    
    $text = preg_replace('/\bI\'m\b/i', "we're", $text);
    $text = preg_replace('/\bI am\b/i', 'we are', $text);
    $text = preg_replace('/\bI can\b/i', 'we can', $text);
    $text = preg_replace('/\bI will\b/i', 'we will', $text);
    $text = preg_replace('/\bI\b/i', 'we', $text);
    $text = preg_replace('/\bmy\b/i', 'our', $text);
    $text = preg_replace('/\bmine\b/i', 'ours', $text);
    $text = preg_replace('/\bhow it can\b/i', 'how we can', $text);
    $text = preg_replace('/\bit can support\b/i', 'we can support', $text);
    $text = preg_replace('/\bit can help\b/i', 'we can help', $text);
    $text = preg_replace('/\bit can assist\b/i', 'we can assist', $text);
    $text = preg_replace('/\bit will\b/i', 'we will', $text);
    
    return $text;
}
?>