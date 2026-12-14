<?php

namespace App\Support;

class Media
{
    /**
     * Retrouve l'URL publique d'une image enregistrée en base, quel que soit son format :
     *   "images/products/x.png" (dossier public/), "products/x.png" (ancien storage lié),
     *   "http://localhost/..." (URL locale enregistrée par erreur) ou URL distante.
     * Retombe sur $placeholder si le fichier est introuvable.
     *
     * @param  string[]  $fallbackDirs  dossiers de public/ où chercher le nom de fichier seul
     */
    public static function url(?string $path, array $fallbackDirs = [], string $placeholder = 'images/default-product.svg'): string
    {
        if (! $path) {
            return asset($placeholder);
        }

        if (preg_match('#^https?://#i', $path)) {
            $host = parse_url($path, PHP_URL_HOST);

            if (! in_array($host, ['localhost', '127.0.0.1'], true)) {
                return $path;
            }

            $path = (string) parse_url($path, PHP_URL_PATH);
        }

        $path = ltrim($path, '/');

        foreach ([$path, 'storage/' . $path] as $candidate) {
            if (is_file(public_path($candidate))) {
                return asset($candidate);
            }
        }

        $basename = basename($path);
        foreach ($fallbackDirs as $dir) {
            if (is_file(public_path($dir . $basename))) {
                return asset($dir . $basename);
            }
        }

        return asset($placeholder);
    }
}
