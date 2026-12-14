<?php

namespace App\Logging;

use App\Support\DiscordNotifier;
use Monolog\Handler\AbstractProcessingHandler;
use Monolog\Level;
use Monolog\Logger;
use Monolog\LogRecord;

/**
 * Canal de log "discord" : envoie les erreurs Laravel sur le salon Discord.
 */
class DiscordLogger
{
    public function __invoke(array $config): Logger
    {
        $level = $config['level'] ?? 'error';
        $level = is_string($level) ? Logger::toMonologLevel($level) : Level::Error;

        $logger = new Logger('discord');
        $logger->pushHandler(new DiscordLogHandler($level));

        return $logger;
    }
}

class DiscordLogHandler extends AbstractProcessingHandler
{
    private static bool $sending = false;

    protected function write(LogRecord $record): void
    {
        // Évite une boucle si l'envoi lui-même écrit dans les logs
        if (self::$sending) {
            return;
        }

        self::$sending = true;

        try {
            $message = sprintf(
                "🚨 [%s] %s : %s",
                $record->datetime->format('Y-m-d H:i:s'),
                $record->level->getName(),
                $record->message
            );

            DiscordNotifier::send([
                'username' => DiscordNotifier::siteName() . ' Erreurs',
                'content' => mb_substr($message, 0, 1900),
            ]);
        } finally {
            self::$sending = false;
        }
    }
}
