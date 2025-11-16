<?php

require __DIR__ . '/vendor/autoload.php';

use Vivekco\MathCaptcha\Helpers\MathCaptcha;

// Start PHP session
if (!isset($_SESSION)) session_start();

$captcha = new MathCaptcha();

// Generate a question
$question = $captcha->generate();
echo "Question: $question\n";

// Display the stored answer
$answer = $_SESSION['math_captcha_answer'];
echo "Correct answer (stored in session): $answer\n";

// Simulate user input
$userInput = $answer; // try correct
echo "Testing with correct input ($userInput): " . ($captcha->check($userInput) ? 'Yes' : 'No') . "\n";

$userInput = $answer + 1; // try incorrect
echo "Testing with incorrect input ($userInput): " . ($captcha->check($userInput) ? 'Yes' : 'No') . "\n";
