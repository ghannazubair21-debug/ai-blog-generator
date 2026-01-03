<?php
require_once __DIR__ . 'include/db.php';
    if (!defined('OPENAI_API_KEY')) {
        echo json_encode(["error" => "OPENAI_API_KEY not defined"]);
        exit;
    }

session_start();
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "User not logged in"]);
    exit;
}

$topic    = trim($_POST['topic'] ?? '');
$keywords = trim($_POST['keywords'] ?? '');
$tone     = $_POST['tone'] ?? 'Professional';
$length   = $_POST['length'] ?? 'Medium';
$user_id  = $_SESSION['user_id'];

if ($topic === '') {
    echo json_encode(["error" => "Topic is required"]);
    exit;
}

$prompt = "
Write a $length blog post in a $tone tone.

Topic:
$topic

Keywords:
$keywords

Requirements:
- Plain text only
- No HTML
- Clear headings
- Natural paragraphs
- Approximate length based on $length
";



$payload = [
    "model" => "gpt-4o-mini",
    "input" => [
        [
            "role" => "system",
            "content" => "You are a professional blog writer."
        ],
        [
            "role" => "user",
            "content" => $prompt
        ]
    ],
    "temperature" => 0.7
];


$ch = curl_init("https://api.openai.com/v1/responses");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer " . OPENAI_API_KEY
    ],
    CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);
if ($response === false) {
    echo json_encode([
        "error" => "cURL error: " . curl_error($ch)
    ]);
    exit;
}

curl_close($ch);

$data = json_decode($response, true);

if (!isset($data["output_text"])) {
    echo json_encode([
        "error" => "Invalid OpenAI response",
        "raw" => $data
    ]);
    exit;
}

$blogText = trim($data['output_text']);


// Save plain text ONLY
$sql = "INSERT INTO blogs (user_id, topic, keywords, tone, length, content)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isssss", $user_id, $topic, $keywords, $tone, $length, $blogText);

$stmt->execute();

echo json_encode([
    "success" => true,
    "blog" => $blogText
]);
exit;