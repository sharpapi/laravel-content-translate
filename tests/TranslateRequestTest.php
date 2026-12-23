<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use SharpAPI\ContentTranslate\ContentTranslateService;
use SharpAPI\Core\Client\SharpApiClient;

beforeEach(function () {
    config()->set('sharpapi-content-translate.api_key', 'test-key');
});

/**
 * Runs translate() against a mocked HTTP layer and returns the decoded JSON body it sent.
 *
 * @return array<string, mixed>
 */
function sentTranslateBody(callable $call): array
{
    $history = [];
    $stack = HandlerStack::create(new MockHandler([
        new Response(202, [], json_encode(['status_url' => 'https://sharpapi.com/api/v1/job/status/abc'])),
    ]));
    $stack->push(Middleware::history($history));

    $service = new ContentTranslateService;
    $property = (new ReflectionClass(SharpApiClient::class))->getProperty('client');
    $property->setValue($service, new Client(['handler' => $stack]));

    expect($call($service))->toBe('https://sharpapi.com/api/v1/job/status/abc');

    return json_decode((string) $history[0]['request']->getBody(), true);
}

it('sends the same request as before when no glossary is given', function () {
    $body = sentTranslateBody(fn (ContentTranslateService $service) => $service->translate('Hello', 'German', 'formal', 'greeting'));

    expect($body)->toBe([
        'content' => 'Hello',
        'language' => 'German',
        'voice_tone' => 'formal',
        'context' => 'greeting',
    ]);
});

it('sends glossary pairs and do_not_translate terms', function () {
    $body = sentTranslateBody(fn (ContentTranslateService $service) => $service->translate(
        'Send the invoice from Acme',
        'German',
        glossary: [['source' => 'invoice', 'target' => 'Rechnung']],
        doNotTranslate: ['Acme'],
    ));

    expect($body['glossary'])->toBe([['source' => 'invoice', 'target' => 'Rechnung']])
        ->and($body['do_not_translate'])->toBe(['Acme']);
});

it('turns a source => target glossary map into pairs', function () {
    $body = sentTranslateBody(fn (ContentTranslateService $service) => $service->translate(
        'Send the invoice',
        'German',
        glossary: ['invoice' => 'Rechnung', 'order' => 'Bestellung'],
    ));

    expect($body['glossary'])->toBe([
        ['source' => 'invoice', 'target' => 'Rechnung'],
        ['source' => 'order', 'target' => 'Bestellung'],
    ])->and($body)->not->toHaveKey('do_not_translate');
});
