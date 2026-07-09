<?php

declare(strict_types=1);

session_start();
header("Content-Type: application/json");

require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";

/*
|--------------------------------------------------------------------------
| Error Function
|--------------------------------------------------------------------------
*/

function fail(string $message, int $status = 400): void
{
    http_response_code($status);

    echo json_encode([
        "success" => false,
        "error" => $message
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| Validation
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['user_id'])) {
    fail("User not logged in.",401);
}

if (!defined('GEMINI_API_KEY') || GEMINI_API_KEY === '') {
    fail("Gemini API key not found.",500);
}

if (!isset($conn) || !($conn instanceof mysqli)) {
    fail("Database connection failed.",500);
}

/*
|--------------------------------------------------------------------------
| Input
|--------------------------------------------------------------------------
*/

$topic = trim($_POST['topic'] ?? '');
$keywords = trim($_POST['keywords'] ?? '');
$customPrompt = trim($_POST['custom_prompt'] ?? '');
$tone = trim($_POST['tone'] ?? 'Professional');
$length = trim($_POST['length'] ?? 'Medium');

$user_id = (int)$_SESSION['user_id'];

if ($topic === '') {
    fail("Topic is required.",422);
}

/*
|--------------------------------------------------------------------------
| Prompt
|--------------------------------------------------------------------------
*/

$prompt = "

Write a {$length} SEO friendly blog.

Topic:
{$topic}

Keywords:
{$keywords}

Tone:
{$tone}

Additional Instructions:
{$customPrompt}

Requirements:

- Plain text only
- Do NOT use HTML
- Use headings
- Use subheadings
- Write naturally
- SEO optimized
- Engaging introduction
- Conclusion
";

/*
|--------------------------------------------------------------------------
| Gemini Request
|--------------------------------------------------------------------------
*/

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . GEMINI_API_KEY;

$payload = [

    "contents" => [

        [

            "parts" => [

                [

                    "text" => $prompt

                ]

            ]

        ]

    ]

];

$ch = curl_init($url);

curl_setopt_array($ch,[

CURLOPT_RETURNTRANSFER=>true,

CURLOPT_POST=>true,

CURLOPT_HTTPHEADER=>[

"Content-Type: application/json"

],

CURLOPT_POSTFIELDS=>json_encode($payload),

CURLOPT_TIMEOUT=>60

]);

$response = curl_exec($ch);

$error = curl_error($ch);

$status = curl_getinfo($ch,CURLINFO_HTTP_CODE);

curl_close($ch);

if($response===false){

fail($error,500);

}

$data=json_decode($response,true);

if($status!=200){

$message=$data["error"]["message"] ?? "Gemini API Error";

fail($message,500);

}

/*
|--------------------------------------------------------------------------
| Parse Gemini Response
|--------------------------------------------------------------------------
*/

$blog = $data["candidates"][0]["content"]["parts"][0]["text"] ?? "";

$blog=trim($blog);

if($blog==""){

fail("Gemini returned empty response.",500);

}

/*
|--------------------------------------------------------------------------
| Save Blog
|--------------------------------------------------------------------------
*/

$sql="INSERT INTO blogs
(
user_id,
topic,
keywords,
tone,
length,
content
)
VALUES
(
?,
?,
?,
?,
?,
?
)";

$stmt=$conn->prepare($sql);

if(!$stmt){

fail($conn->error,500);

}

$stmt->bind_param(

"isssss",

$user_id,

$topic,

$keywords,

$tone,

$length,

$blog

);

if(!$stmt->execute()){

fail($stmt->error,500);

}

$blogId=$stmt->insert_id;

$stmt->close();

/*
|--------------------------------------------------------------------------
| Response
|--------------------------------------------------------------------------
*/

echo json_encode([

"success"=>true,

"id"=>$blogId,

"topic"=>$topic,

"blog"=>$blog

]);

exit;

?>