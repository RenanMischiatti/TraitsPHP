<?php 


namespace Traits;

trait LoggerTrait
{
    public function log(string $message): void
    {
        $this->createFolder()
             ->createFile()
             ->writeLog($message);   
    }

    private function createFolder(): self
    {
        if (!is_dir(__DIR__ . '/../logs')) {
            mkdir(__DIR__ . '/../logs', 0777, true);
        }
        return $this;
    }

    private function createFile(): self
    {
        $logFile = __DIR__ . '/../logs/app.log';
        if (!file_exists($logFile)) {
            file_put_contents($logFile, '');
        }
        return $this;
    }

    protected function writeLog(string $message): void
    {
        $logFile = __DIR__ . '/../logs/app.log';
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents($logFile, "[$timestamp][INFO] $message" . PHP_EOL, FILE_APPEND);
    }

    protected function writeErrorLog(string $message): void
    {
        $logFile = __DIR__ . '/../logs/app.log';
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents($logFile, "[$timestamp][ERROR] $message" . PHP_EOL, FILE_APPEND);
    }
}
