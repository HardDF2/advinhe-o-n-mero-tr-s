<?php

$min = (int) readline("Minimum: ");
$max = (int) readline("Maximum: ");
$limit = (int) readline("Max. attempts: ");

$secret_number = rand($min, $max);
$attempts = 0;
$guess = -1;

while ($guess != $secret_number && $attempts < $limit) {
    $guess = (int) readline("Guess: ");
    $attempts++;

    if ($guess < $secret_number) {
        print("It is greater!\n");
    } elseif ($guess > $secret_number) {
        print("It is smaller!\n");
    }
}

if ($guess == $secret_number) {
    print("You won!\n");
} else {
    print("You lost! The secret number was $secret_number\n");
}

print("Attempts: $attempts\n");

?>
