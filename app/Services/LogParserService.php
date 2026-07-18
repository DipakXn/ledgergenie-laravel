<?php

namespace App\Services;

class LogParserService
{
    /**
     * Parse log file from the end.
     *
     * @param string $filePath
     * @param int $maxEntries
     * @return array
     */
    public function getLogs(string $filePath, int $maxEntries = 5000): array
    {
        if (!file_exists($filePath) || !is_readable($filePath)) {
            return [];
        }

        $fileSize = filesize($filePath);
        if ($fileSize === 0) {
            return [];
        }

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return [];
        }

        $logs = [];
        $accumulatedContextLines = [];
        
        $chunkSize = 8192;
        $offset = $fileSize;
        $leftover = '';

        while ($offset > 0 && count($logs) < $maxEntries) {
            $readSize = min($chunkSize, $offset);
            $offset -= $readSize;
            
            fseek($handle, $offset);
            $chunk = fread($handle, $readSize);
            if ($chunk === false) {
                break;
            }
            
            $chunk .= $leftover;
            $lines = explode("\n", $chunk);
            
            // The first line of the chunk might be incomplete (split across chunk boundaries)
            // unless we are at the very beginning of the file (offset 0)
            if ($offset > 0) {
                $leftover = array_shift($lines);
            } else {
                $leftover = '';
            }

            // Process lines in reverse order (bottom of file to top)
            for ($i = count($lines) - 1; $i >= 0; $i--) {
                $line = rtrim($lines[$i], "\r");
                if ($line === '') {
                    continue;
                }

                // Match regex for: [datetime] env.LEVEL: message or [datetime] LEVEL: message
                if (preg_match('/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\] (?:([a-zA-Z0-9_-]+)\.)?([a-zA-Z]+): (.*)/', $line, $matches)) {
                    $context = implode("\n", array_reverse($accumulatedContextLines));
                    
                    $entry = [
                        'datetime' => $matches[1],
                        'env'      => $matches[2] ?? '',
                        'level'    => strtoupper($matches[3]),
                        'message'  => $matches[4],
                        'context'  => $context,
                    ];
                    
                    $logs[] = $this->finalizeEntry($entry);
                    $accumulatedContextLines = [];
                    
                    if (count($logs) >= $maxEntries) {
                        break 2;
                    }
                } else {
                    $accumulatedContextLines[] = $line;
                }
            }
        }

        fclose($handle);

        return $logs;
    }

    /**
     * Finalize entry by separating inline JSON block from the main message.
     *
     * @param array $entry
     * @return array
     */
    private function finalizeEntry(array $entry): array
    {
        $message = $entry['message'];
        $context = trim($entry['context']);

        // Check if the message contains a JSON context block at the end (e.g. starting with {" or {})
        if (preg_match('/^(.*?)\s*(\{".*|\{\})$/s', $message, $m)) {
            $message = trim($m[1]);
            $jsonPart = trim($m[2]);
            if ($context !== '') {
                $context = $jsonPart . "\n" . $context;
            } else {
                $context = $jsonPart;
            }
        }

        $entry['message'] = $message;
        $entry['context'] = $context;
        return $entry;
    }
}
