<?php declare(strict_types=1);

// test PHPUnitExtension path rules

use DG\BypassFinals;
use PHPUnit\Runner\Extension\{Facade, ParameterCollection};
use PHPUnit\TextUI\Configuration\Configuration;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';
require __DIR__ . '/fixtures/phpunit-stubs.php';


(new BypassFinals\PHPUnitExtension)->bootstrap(new Configuration, new Facade, new ParameterCollection([
	'allowPaths' => '*/app/*; */lib/*',
	'denyPaths' => '*/generated/*; */legacy/*',
]));

Assert::true(BypassFinals::isPathAllowed('/app/src/Foo.php'));
Assert::true(BypassFinals::isPathAllowed('/lib/Foo.php'));
Assert::false(BypassFinals::isPathAllowed('/other/src/Foo.php'));
Assert::false(BypassFinals::isPathAllowed('/app/generated/Foo.php'));
Assert::false(BypassFinals::isPathAllowed('/app/legacy/Foo.php'));

// PHPUnit itself is always denied
Assert::false(BypassFinals::isPathAllowed('/app/vendor/phpunit/phpunit/src/Framework/TestCase.php'));
