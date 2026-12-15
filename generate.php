<?php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit();
}

if (GEMINI_API_KEY === 'YAHAN_APNI_API_KEY_PASTE_KAREIN' || empty(GEMINI_API_KEY)) {
    echo json_encode(['success' => false, 'error' => 'Pehle config.php file mein apni valid Gemini API Key daalein.']);
    exit();
}

$mode = $_POST['mode'] ?? 'create';

// Humanization & Anti-AI Detection System Rules
$humanRules = "CRITICAL WRITING GUIDELINES (MUST FOLLOW STRICTLY):\n"
    . "1. Write 100% like an experienced human blogger sharing real-world insights—never sound robotic, academic, or AI-generated.\n"
    . "2. STRICTLY BAN overused AI buzzwords and clichés such as: 'delve', 'tapestry', 'testament', 'in today's fast-paced world', 'in conclusion', 'moreover', 'furthermore', 'crucial', 'landscape', 'game-changer', 'unlock the power', 'elevate', 'embark', 'realm'.\n"
    . "3. Vary sentence lengths naturally: mix short, punchy sentences with medium conversational ones. Use contractions (don't, it's, you'll, we're) naturally.\n"
    . "4. Integrate target keywords smoothly into headings and paragraphs without keyword stuffing so it passes SEO checks and reads effortlessly.\n"
    . "5. Start directly with an engaging hook (no 'Here is your blog post' intro chatter). Use clean Markdown headings (# for H1 title, ## for H2, ### for H3) and concise bullet points where helpful.\n";

if ($mode === 'refine') {
    $existingBlog = trim($_POST['existing_blog'] ?? '');
    $instruction = htmlspecialchars(strip_tags(trim($_POST['instruction'] ?? '')));

    if (empty($existingBlog) || empty($instruction)) {
        echo json_encode(['success' => false, 'error' => 'Correction instruction aur blog content zaroori hai.']);
        exit();
    }

    $prompt = $humanRules . "\n"
        . "TASK: Revise and improve the existing blog post below strictly according to the user's correction instruction, while keeping the rest of the blog's natural human flow and SEO structure intact.\n\n"
        . "USER CORRECTION INSTRUCTION: " . $instruction . "\n\n"
        . "EXISTING BLOG POST:\n" . $existingBlog . "\n\n"
        . "Output ONLY the updated full blog post in clean Markdown (no extra commentary).";
} else {
    $idea = htmlspecialchars(strip_tags(trim($_POST['idea'] ?? '')));
    $keywords = htmlspecialchars(strip_tags(trim($_POST['keywords'] ?? '')));
    $sample = htmlspecialchars(strip_tags(trim($_POST['sample'] ?? '')));
    $tone = htmlspecialchars(strip_tags(trim($_POST['tone'] ?? 'Conversational & Natural')));

    if (empty($idea) || empty($keywords)) {
        echo json_encode(['success' => false, 'error' => 'Topic/Idea aur Keywords bharna zaroori hai.']);
        exit();
    }

    $prompt = $humanRules . "\n"
        . "TASK: Write a publish-ready, high-ranking SEO blog post.\n"
        . "Topic / Idea: " . $idea . "\n"
        . "Target SEO Keywords (weave naturally): " . $keywords . "\n"
        . "Desired Tone: " . $tone . "\n";

    if (!empty($sample)) {
        $prompt .= "STYLE REFERENCE: Analyze the voice, sentence rhythm, personality, and vocabulary of this sample and write in the exact same human style:\n\"" . $sample . "\"\n";
    }
}

$parts = [
    "https://generativelanguage.googleapis.com",
    "/v1beta/models/gemini-3.5-flash-lite:generateContent?key="
];
$apiUrl = implode("", $parts) . urlencode(GEMINI_API_KEY);

$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ],
    "generationConfig" => [
        "temperature" => 0.85
    ]
];

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);

if (curl_errno($ch)) {
    $err = curl_error($ch);
    curl_close($ch);
    echo json_encode(['success' => false, 'error' => 'cURL Error: ' . $err]);
    exit();
}
curl_close($ch);

$result = json_decode($response, true);

if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
    echo json_encode([
        'success' => true,
        'blog' => $result['candidates'][0]['content']['parts'][0]['text']
    ]);
} else {
    $errorMsg = $result['error']['message'] ?? 'API se response nahi mila. Apni API key check karein.';
    echo json_encode(['success' => false, 'error' => 'API Error: ' . $errorMsg]);
}
?>
