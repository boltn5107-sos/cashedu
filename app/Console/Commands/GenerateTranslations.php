<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class GenerateTranslations extends Command
{
    protected $signature = 'translate:generate
                            {locale : Locale cible (ar, wo, en…)}
                            {--engine=mymemory : Moteur : mymemory | deepl}
                            {--key= : Clé API (DeepL) ou email (MyMemory pour 10k chars/jour)}
                            {--force : Retraduire même les clés déjà présentes}
                            {--from=fr : Langue source}';

    protected $description = 'Génère un fichier de traduction lang/{locale}.json via API gratuite';

    public function handle(): int
    {
        $locale  = $this->argument('locale');
        $engine  = $this->option('engine');
        $force   = $this->option('force');
        $from    = $this->option('from');

        $sourcePath = lang_path("{$from}.json");
        $targetPath = lang_path("{$locale}.json");

        if (!file_exists($sourcePath)) {
            $this->error("Fichier source introuvable : {$sourcePath}");
            return self::FAILURE;
        }

        $source   = json_decode(file_get_contents($sourcePath), true);
        $existing = file_exists($targetPath) ? json_decode(file_get_contents($targetPath), true) : [];
        $result   = $existing;
        $count    = 0;
        $skipped  = 0;
        $errors   = 0;

        $this->info("Traduction {$from} → {$locale} via {$engine}");
        $this->newLine();

        $bar = $this->output->createProgressBar(count($source));
        $bar->start();

        foreach ($source as $key => $value) {
            if (!$force && isset($result[$key])) {
                $skipped++;
                $bar->advance();
                continue;
            }

            $translated = match ($engine) {
                'deepl'    => $this->translateDeepL($value, $from, $locale),
                default    => $this->translateMyMemory($value, $from, $locale),
            };

            if ($translated && $translated !== $value) {
                $result[$key] = $translated;
                $count++;
            } else {
                $result[$key] = $value; // fallback: garde l'original
                $errors++;
            }

            $bar->advance();
            usleep(300000); // 300ms entre requêtes — respecte les limites
        }

        $bar->finish();
        $this->newLine(2);

        file_put_contents(
            $targetPath,
            json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );

        $this->info("✓ {$count} clés traduites, {$skipped} ignorées (déjà présentes), {$errors} erreurs (original conservé)");
        $this->info("Fichier écrit : {$targetPath}");

        if ($errors > 0) {
            $this->warn("Vérifiez les {$errors} clés non traduites dans le fichier et corrigez-les manuellement.");
        }

        return self::SUCCESS;
    }

    private function translateMyMemory(string $text, string $from, string $to): ?string
    {
        $params = [
            'q'        => $text,
            'langpair' => "{$from}|{$to}",
        ];

        // Email optionnel → 10 000 chars/jour au lieu de 5 000
        $email = $this->option('key') ?? config('services.mymemory.email');
        if ($email) $params['de'] = $email;

        try {
            $response = Http::timeout(10)->get('https://api.mymemory.translated.net/get', $params);

            if ($response->successful()) {
                $data = $response->json();
                // Vérifier que la réponse est valide (pas une erreur de quota)
                if (($data['responseStatus'] ?? 0) === 200) {
                    return $data['responseData']['translatedText'] ?? null;
                }
                if (($data['responseStatus'] ?? 0) === 429) {
                    $this->newLine();
                    $this->warn('Quota MyMemory atteint. Reprenez demain ou fournissez un email (--key=votre@email.com).');
                    return null;
                }
            }
        } catch (\Throwable) {
            // Silencieux — l'original sera conservé
        }

        return null;
    }

    private function translateDeepL(string $text, string $from, string $to): ?string
    {
        $apiKey = $this->option('key') ?? config('services.deepl.key');

        if (!$apiKey) {
            $this->error('Clé DeepL manquante. Utilisez --key=VOTRE_CLE ou définissez DEEPL_API_KEY dans .env');
            return null;
        }

        // DeepL utilise des codes légèrement différents
        $deepLTo = strtoupper(match ($to) {
            'ar'    => 'AR',
            'en'    => 'EN-GB',
            'fr'    => 'FR',
            'es'    => 'ES',
            default => strtoupper($to),
        });

        try {
            // DeepL Free : api-free.deepl.com — DeepL Pro : api.deepl.com
            $host = str_ends_with($apiKey, ':fx') ? 'api-free.deepl.com' : 'api.deepl.com';

            $response = Http::timeout(10)
                ->withToken($apiKey)
                ->post("https://{$host}/v2/translate", [
                    'text'        => [$text],
                    'source_lang' => strtoupper($from),
                    'target_lang' => $deepLTo,
                ]);

            if ($response->successful()) {
                return $response->json('translations.0.text');
            }
        } catch (\Throwable) {
            // Silencieux
        }

        return null;
    }
}
