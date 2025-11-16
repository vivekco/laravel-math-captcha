<?php

namespace Vivekco\MathCaptcha\Helpers;

class MathCaptcha
{
    protected $operations = ['+', '-', '×'];

    protected function setAnswer($answer)
    {
        if (function_exists('session')) {
            session(['math_captcha_answer' => $answer]);
        } else {
            if (!isset($_SESSION)) session_start();
            $_SESSION['math_captcha_answer'] = $answer;
        }
    }

    protected function getAnswer()
    {
        if (function_exists('session')) {
            return session('math_captcha_answer');
        } else {
            if (!isset($_SESSION)) session_start();
            return $_SESSION['math_captcha_answer'] ?? null;
        }
    }

    public function generate(): string
    {
        $a = rand(1, 9);
        $b = rand(1, 9);
        $op = $this->operations[array_rand($this->operations)];

        // Calculate answer
        $answer = match($op) {
            '+' => $a + $b,
            '-' => $a - $b,
            '×' => $a * $b,
        };

        $this->setAnswer($answer);

        return "$a $op $b";
    }

    public function check($value): bool
    {
        return $this->getAnswer() == $value;
    }
}
