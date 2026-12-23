<?php

declare(strict_types=1);

namespace SharpAPI\ContentTranslate;

use GuzzleHttp\Exception\GuzzleException;
use InvalidArgumentException;
use SharpAPI\Core\Client\SharpApiClient;

/**
 * @api
 */
class ContentTranslateService extends SharpApiClient
{
    /**
     * Initializes a new instance of the class.
     *
     * @throws InvalidArgumentException if the API key is empty.
     */
    public function __construct()
    {
        parent::__construct(config('sharpapi-content-translate.api_key'));
        $this->setApiBaseUrl(
            config(
                'sharpapi-content-translate.base_url',
                'https://sharpapi.com/api/v1'
            )
        );
        $this->setApiJobStatusPollingInterval(
            (int) config(
                'sharpapi-content-translate.api_job_status_polling_interval',
                5)
        );
        $this->setApiJobStatusPollingWait(
            (int) config(
                'sharpapi-content-translate.api_job_status_polling_wait',
                180)
        );
        $this->setUseCustomInterval(
            (bool) config(
                'sharpapi-content-translate.api_job_status_use_polling_interval',
                false)
        );
        $this->setUserAgent('SharpAPILaravelContentTranslate/1.0.0');
    }

    /**
     * Translates text to the specified language.
     * You can set your preferred writing style by providing an optional voice_tone parameter.
     * Additional context can be provided to improve translation quality.
     * A glossary pins how terms are translated, given as a list of ['source' => ..., 'target' => ...]
     * pairs or as a source => target map; terms in $doNotTranslate are kept exactly as written.
     *
     * @param  string  $text  The text to translate
     * @param  string  $language  The target language for translation
     * @param  string|null  $voiceTone  The tone of voice for the translation (optional)
     * @param  string|null  $context  Additional context for better translation (optional)
     * @param  array<int, array{source: string, target: string}>|array<string, string>  $glossary  Up to 200 terms that must be translated this way, as pairs or a source => target map (optional)
     * @param  list<string>  $doNotTranslate  Up to 200 terms kept exactly as written, such as brand names (optional)
     * @return string The status URL of the job, for fetchResults()
     *
     * @throws GuzzleException
     *
     * @api
     */
    public function translate(
        string $text,
        string $language,
        ?string $voiceTone = null,
        ?string $context = null,
        array $glossary = [],
        array $doNotTranslate = []
    ): string {
        $data = [
            'content' => $text,
            'language' => $language,
            'voice_tone' => $voiceTone,
            'context' => $context,
        ];

        if ($glossary !== []) {
            $data['glossary'] = $this->glossaryPairs($glossary);
        }
        if ($doNotTranslate !== []) {
            $data['do_not_translate'] = array_values($doNotTranslate);
        }

        $response = $this->makeRequest('POST', '/content/translate', $data);

        return $this->parseStatusUrl($response);
    }

    /**
     * Turns a source => target map into the list of pairs the API documents; a list is kept as it is.
     *
     * @param  array<int, array{source: string, target: string}>|array<string, string>  $glossary
     * @return list<array{source: string, target: string}>
     */
    private function glossaryPairs(array $glossary): array
    {
        if (array_is_list($glossary)) {
            return $glossary;
        }

        $pairs = [];
        foreach ($glossary as $source => $target) {
            $pairs[] = ['source' => (string) $source, 'target' => $target];
        }

        return $pairs;
    }
}
