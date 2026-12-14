<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Database\Seeders\LegalPagesSeeder;

class InstallLegalPages extends Command
{
    /**
     * Le nom et la signature de la commande.
     *
     * @var string
     */
    protected $signature = 'sodafill:install-legal-pages
                            {--force : Forcer l\'exécution sans confirmation}
                            {--seed-only : Exécuter seulement le seeder sans les migrations}';

    /**
     * La description de la commande.
     *
     * @var string
     */
    protected $description = 'Installation complète du système de gestion des pages légales pour Sodafill CI';

    /**
     * Exécuter la commande.
     */
    public function handle()
    {
        $this->newLine();
        $this->info('🚀 Installation du système de pages légales pour Sodafill Côte d\'Ivoire');
        $this->newLine();

        // Vérification de l'environnement
        if (!$this->option('force') && !$this->confirm('Voulez-vous installer les pages légales maintenant ?', true)) {
            $this->warn('❌ Installation annulée.');
            return Command::FAILURE;
        }

        try {
            // Étape 1: Migration des bases de données
            if (!$this->option('seed-only')) {
                $this->step('1/3', 'Migration des tables...');

                if ($this->runMigrations()) {
                    $this->info('✅ Tables créées avec succès');
                } else {
                    throw new \Exception('Échec des migrations');
                }
            }

            // Étape 2: Seed des données par défaut
            $this->step('2/3', 'Création des pages par défaut...');

            if ($this->runSeeders()) {
                $this->info('✅ Pages créées avec succès');
            } else {
                throw new \Exception('Échec du seed');
            }

            // Étape 3: Vérification et configuration
            $this->step('3/3', 'Configuration finale...');
            $this->finalConfiguration();

            // Succès
            $this->newLine();
            $this->info('✅✅✅ INSTALLATION RÉUSSIE ! ✅✅✅');
            $this->newLine();

            $this->table(
                ['Type', 'Titre', 'Version', 'Statut'],
                $this->getInstalledPages()
            );

            $this->newLine();
            $this->warn('📝 IMPORTANT : N\'oubliez pas de configurer votre clé API TinyMCE dans le fichier .env');
            $this->line('   TINYMCE_API_KEY=votre_clé_ici');
            $this->newLine();

            $this->info('🔗 Accès admin :');
            $this->line('   - Liste des pages : ' . url('admin/legal-pages'));
            $this->line('   - Politique de confidentialité : ' . url('admin/legal-pages/privacy_policy/edit'));
            $this->line('   - Conditions d\'utilisation : ' . url('admin/legal-pages/terms_of_use/edit'));
            $this->newLine();

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->newLine();
            $this->error('❌❌❌ ERREUR D\'INSTALLATION ❌❌❌');
            $this->error($e->getMessage());
            $this->newLine();

            return Command::FAILURE;
        }
    }

    /**
     * Exécuter les migrations
     */
    private function runMigrations(): bool
    {
        try {
            $exitCode = Artisan::call('migrate', [
                '--path' => 'database/migrations/*_create_legal_pages_table.php',
                '--force' => $this->option('force'),
            ]);

            if ($exitCode === 0) {
                Artisan::call('migrate', [
                    '--path' => 'database/migrations/*_create_legal_page_histories_table.php',
                    '--force' => $this->option('force'),
                ]);
            }

            return $exitCode === 0;

        } catch (\Exception $e) {
            $this->error('Erreur de migration : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Exécuter les seeders
     */
    private function runSeeders(): bool
    {
        try {
            $exitCode = Artisan::call('db:seed', [
                '--class' => LegalPagesSeeder::class,
                '--force' => $this->option('force'),
            ]);

            return $exitCode === 0;

        } catch (\Exception $e) {
            $this->error('Erreur de seed : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Configuration finale
     */
    private function finalConfiguration(): void
    {
        // Vérifier si TinyMCE est configuré
        $tinyMceKey = env('TINYMCE_API_KEY');
        if (empty($tinyMceKey)) {
            $this->warn('⚠️  TinyMCE non configuré');
            if ($this->confirm('Voulez-vous ajouter une clé API TinyMCE maintenant ?', false)) {
                $this->configureTinyMce();
            }
        }

        // Vider le cache
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
    }

    /**
     * Configurer TinyMCE
     */
    private function configureTinyMce(): void
    {
        $key = $this->ask('Entrez votre clé API TinyMCE');

        if (!empty($key)) {
            $envPath = base_path('.env');

            if (file_exists($envPath)) {
                $envContent = file_get_contents($envPath);

                if (strpos($envContent, 'TINYMCE_API_KEY=') !== false) {
                    $envContent = preg_replace(
                        '/TINYMCE_API_KEY=.*/',
                        'TINYMCE_API_KEY=' . $key,
                        $envContent
                    );
                } else {
                    $envContent .= "\nTINYMCE_API_KEY=" . $key . "\n";
                }

                file_put_contents($envPath, $envContent);
                $this->info('✅ Clé TinyMCE ajoutée avec succès');
            }
        }
    }

    /**
     * Obtenir la liste des pages installées
     */
    private function getInstalledPages(): array
    {
        try {
            $pages = [];

            if (class_exists('App\Models\LegalPage')) {
                $privacy = \App\Models\LegalPage::where('type', 'privacy_policy')->first();
                $terms = \App\Models\LegalPage::where('type', 'terms_of_use')->first();

                if ($privacy) {
                    $pages[] = [
                        'Politique',
                        $privacy->title,
                        'v' . $privacy->version,
                        $privacy->isPublished() ? '✅ Publié' : '📝 Brouillon'
                    ];
                }

                if ($terms) {
                    $pages[] = [
                        'Conditions',
                        $terms->title,
                        'v' . $terms->version,
                        $terms->isPublished() ? '✅ Publié' : '📝 Brouillon'
                    ];
                }
            }

            return $pages;

        } catch (\Exception $e) {
            return [['Erreur', 'Impossible de charger les pages', '', '❌']];
        }
    }

    /**
     * Afficher une étape
     */
    private function step($number, $message): void
    {
        $this->line("🔸 <fg=yellow>$number</> <fg=white>$message</>");
        $this->output->write('   ');
    }
}
