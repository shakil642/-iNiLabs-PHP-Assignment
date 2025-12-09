<?php

class ParenthesisValidator
{
    /**
     * validate the parentheses string.
     *
     * @param string $s
     * @return bool
     */
    public function isValid(string $s): bool
    {
        $stack = [];
        $map = [
            ')' => '(',
            '}' => '{',
            ']' => '['
        ];

        for ($i = 0; $i < strlen($s); $i++) {
            $char = $s[$i];

            if (isset($map[$char])) {
                // If it's a closing bracket
                $topElement = empty($stack) ? '#' : array_pop($stack);

                if ($topElement !== $map[$char]) {
                    return false;
                }
            } else {

                array_push($stack, $char);
            }
        }

        return empty($stack);
    }
}

// Example Usage
$validator = new ParenthesisValidator();

$input1 = "()[]{}";
$output1 = $validator->isValid($input1);
echo "Input: \"$input1\"\nOutput: " . ($output1 ? 'true' : 'false') . "\n";

$input2 = "([)]";
$output2 = $validator->isValid($input2);
echo "Input: \"$input2\"\nOutput: " . ($output2 ? 'true' : 'false') . "\n";

$input3 = "{[]}";
$output3 = $validator->isValid($input3);
echo "Input: \"$input3\"\nOutput: " . ($output3 ? 'true' : 'false') . "\n";
