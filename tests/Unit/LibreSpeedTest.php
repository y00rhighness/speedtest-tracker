<?php

use App\Helpers\LibreSpeed;

test('LibreSpeed reports use the same bandwidth units as historical results', function () {
    $report = [[
        'server' => ['name' => 'Test server', 'url' => 'https://test.example/'],
        'client' => ['ip' => '192.0.2.1', 'org' => 'Example ISP'],
        'ping' => 8.25,
        'jitter' => 0.4,
        'download' => 100.25,
        'upload' => 0,
        'bytes_received' => 123456,
        'bytes_sent' => 0,
    ]];

    $data = LibreSpeed::parseReport(json_encode($report), 0);

    expect($data['download'])->toBe(['bandwidth' => 12531250, 'bytes' => 123456])
        ->and($data['upload'])->toBe(['bandwidth' => 0, 'bytes' => 0])
        ->and($data['ping'])->toBe(['latency' => 8.25, 'jitter' => 0.4])
        ->and($data['server'])->toBe(['id' => 0, 'name' => 'Test server', 'host' => 'test.example'])
        ->and($data['interface']['externalIp'])->toBe('192.0.2.1')
        ->and($data['isp'])->toBe('Example ISP');
});

test('incomplete LibreSpeed results fail validation', function (string $json) {
    LibreSpeed::parseReport($json, null);
})->with(['[]', '[{"server":{"name":"Test server"},"ping":1}]'])->throws(UnexpectedValueException::class);
