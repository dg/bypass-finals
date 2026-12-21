<?php declare(strict_types=1);

// test that opcache is switched off when it would not validate timestamps

/**
 * @phpIni opcache.enable=1
 * @phpIni opcache.enable_cli=1
 * @phpIni opcache.validate_timestamps=0
 */

use Tester\Assert;

require __DIR__ . '/../bootstrap.php';

if (!function_exists('opcache_get_status') || !opcache_get_status()) {
	Tester\Environment::skip('OPcache is not available.');
}


DG\BypassFinals::enable();

Assert::same('0', ini_get('opcache.enable'));
