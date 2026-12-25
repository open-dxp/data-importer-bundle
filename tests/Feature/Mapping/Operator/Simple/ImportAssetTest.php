<?php

declare(strict_types=1);

namespace OpenDxp\Bundle\DataImporterBundle\Tests\Feature\Mapping\Operator\Simple;

use OpenDxp\Bundle\DataImporterBundle\Mapping\Operator\Simple\ImportAsset;
use OpenDxp\Model\Asset;
use OpenDxp\Test\Factory\AssetTextFactory;
use OpenDxp\TestFoundation\Container;
use Symfony\Component\Process\Process;

function importAsset(string $source): ?Asset
{
    $operator = Container::get(ImportAsset::class);
    $operator->setSettings(['parentFolder' => '/import']);

    return $operator->process($source);
}

it('imports an asset from a URL', function () {
    $server = new Process([PHP_BINARY, '-S', '127.0.0.1:0', '-t', dirname(AssetTextFactory::fixture())]);
    $server->start();
    $server->waitUntil(static fn (string $type, string $output): bool => str_contains($output, 'started'));
    preg_match('#http://[\d.:]+#', $server->getErrorOutput(), $address);

    $asset = importAsset($address[0] . '/text.csv');

    expect($asset)
        ->getRealFullPath()->toBe('/import/text.csv')
        ->getData()->toBe(file_get_contents(AssetTextFactory::fixture()));
});

it('imports no local file', function (string $source) {
    $asset = importAsset($source);

    expect($asset)->toBeNull();
})->with([
    'a path' => [AssetTextFactory::fixture()],
    'a file URL' => ['file://' . AssetTextFactory::fixture()],
    'a PHP stream' => ['php://filter/resource=' . AssetTextFactory::fixture()],
]);
