<?php

require_once __DIR__ . '/Traits/LoggerTrait.php';
use Traits\LoggerTrait;

Class App 
{
    use LoggerTrait;

    public function run(): void
    {
        $this->log("Application has started.");
        echo "Hello, World!";
    }

    public function createUser(string $username): void
    {
        // Simulate user creation logic
        $this->log("User '$username' has been created.");
    }

    public function deleteUser(string $username): void
    {
        try {
            // Simulate an error during user deletion
            throw new Exception("Failed to delete user '$username'. User not found.");
        } catch (Exception $e) {
            $this->writeErrorLog($e->getMessage());
        }
    }

    public function stopApplication(): void
    {
        $this->log("Application is stopping.");
    }
}


$app = new App();
$app->run();
$app->createUser("Renan Mischiatti");
$app->deleteUser("Mister X");
$app->stopApplication();