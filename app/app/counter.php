<?php

function countVisit(): ?int
{
    $file = __DIR__ . '/../var/visits.txt';

    $fp = fopen($file, 'c+');

    if ($fp === false) {
        return null;
    }

    try {
        if (!flock($fp, LOCK_EX)) {
            return null;
        }

        $count = (int) stream_get_contents($fp);
        $count++;

        rewind($fp);
        ftruncate($fp, 0);
        fwrite($fp, (string) $count);
        fflush($fp);

        flock($fp, LOCK_UN);

        return $count;
    } finally {
        fclose($fp);
    }
}