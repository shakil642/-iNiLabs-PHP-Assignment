<?php

interface LoggerInterface
{
    public function log(string $message): void;
}

class FileLogger implements LoggerInterface
{
    private string $filePath;

    public function __construct(string $filePath = 'app.log')
    {
        $this->filePath = $filePath;
    }

    public function log(string $message): void
    {
        $formattedMessage = "[" . date('Y-m-d H:i:s') . "] FILE: " . $message . PHP_EOL;
        echo "Writing to file: " . trim($formattedMessage) . "\n";
    }
}

class DatabaseLogger implements LoggerInterface
{
    public function log(string $message): void
    {
        $formattedMessage = "[" . date('Y-m-d H:i:s') . "] DB: " . $message;
        echo "Inserting into DB: " . $formattedMessage . "\n";
    }
}

// Example Usage
function performAction(LoggerInterface $logger)
{
    echo "Performing an action...\n";
    $logger->log("Action performed successfully.");
}

$fileLogger = new FileLogger();
$dbLogger = new DatabaseLogger();

echo "--- Using FileLogger ---\n";
performAction($fileLogger);

echo "\n--- Using DatabaseLogger ---\n";
performAction($dbLogger);
