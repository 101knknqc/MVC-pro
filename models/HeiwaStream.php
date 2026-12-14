<?php
declare(strict_types=1);

/**
 * Génère uniquement l'URL du lecteur officiel HeiwaStream.
 * Aucun secret API n'est envoyé au navigateur : seul l'identifiant public du site est utilisé.
 */
final class HeiwaStream
{
    public static function movie(int $tmdbId): ?string
    {
        if ($tmdbId < 1 || !defined('HEIWA_SITE_ID') || HEIWA_SITE_ID === '') return null;
        return 'https://heiwastream.fr/embed/movie/' . $tmdbId . '?site=' . rawurlencode(HEIWA_SITE_ID);
    }

    public static function episode(int $tmdbId, int $season, int $episode): ?string
    {
        if ($tmdbId < 1 || $season < 1 || $episode < 1 || !defined('HEIWA_SITE_ID') || HEIWA_SITE_ID === '') return null;
        return 'https://heiwastream.fr/embed/tv/' . $tmdbId . '/' . sprintf('%02d', $season) . '/' . sprintf('%02d', $episode) . '?site=' . rawurlencode(HEIWA_SITE_ID);
    }
}
