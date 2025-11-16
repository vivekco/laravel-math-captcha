<?php

use PHPUnit\Framework\TestCase;
use Vivekco\MathCaptcha\Helpers\MathCaptcha;

class CaptchaTest extends TestCase
{
    public function setUp(): void
    {
        // Ensure session is started for PHP tests
        if (!isset($_SESSION)) {
            session_start();
        }
    }

    public function testGenerateSetsAnswer()
    {
        $captcha = new MathCaptcha();
        $question = $captcha->generate();

        // Question format check: "1 + 2", "2 × 3", etc
        $this->assertMatchesRegularExpression('/[1-9] [\+\-\x{00D7}] [1-9]/u', $question);

        // Answer is stored in session
        $this->assertNotNull($_SESSION['math_captcha_answer']);
    }


    public function testCheckReturnsCorrectly()
    {
        // Set a known answer
        $_SESSION['math_captcha_answer'] = 5;

        $captcha = new MathCaptcha();

        // check() returns true for correct answer, false for wrong
        $this->assertTrue($captcha->check(5));
        $this->assertFalse($captcha->check(6));
    }
}
