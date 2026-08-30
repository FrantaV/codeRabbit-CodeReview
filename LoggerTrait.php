<?php

trait LoggerTrait
{
    /**
     * Appends a timestamped message to the application log.
     *
     * @param string $msg The message to log.
     */
    public function log($msg)
    {
        file_put_contents(__DIR__ . '/../logs/app.log', date('Y-m-d H:i:s') . ' - ' . $msg . "\n", FILE_APPEND);
    }
}
