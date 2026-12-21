[![bypass-finals](https://github.com/dg/bypass-finals/assets/194960/b299faba-77ee-41ac-8cb7-a482318dcacd)](https://phpfashion.com/en/how-to-mock-final-classes)

[![Downloads this Month](https://img.shields.io/packagist/dm/dg/bypass-finals.svg)](https://packagist.org/packages/dg/bypass-finals)
[![Tests](https://github.com/dg/bypass-finals/workflows/Tests/badge.svg?branch=master)](https://github.com/dg/bypass-finals/actions)
[![Latest Stable Version](https://poser.pugx.org/dg/bypass-finals/v/stable)](https://github.com/dg/bypass-finals/releases)
[![License](https://img.shields.io/badge/license-New%20BSD-blue.svg)](https://github.com/dg/bypass-finals/blob/master/license.md)

 <!---->

Introduction
------------

**BypassFinals** effortlessly strips away `final` and `readonly` keywords from your PHP code on-the-fly.
This handy tool makes it possible to mock final methods and classes, seamlessly integrating with popular
testing frameworks like PHPUnit, Mockery, or [Nette Tester](https://tester.nette.org).

 <!---->

Installation
------------

The easiest way to install BypassFinals is via Composer. Just run the following command in your project directory:

```
composer require dg/bypass-finals --dev
```

 <!---->

Usage
-----

To get BypassFinals up and running, just invoke:

```php
DG\BypassFinals::enable();
```

Make sure to call this method early, preferably immediately after your `vendor/autoload.php` is loaded,
to ensure all classes are processed before they are used.

The method also switches off OPcache for the current process. A script that OPcache has already cached
would otherwise be served without the file being read, so its keywords would stay in place, and the modified
code would get into the cache shared with other processes. On the command line, with `opcache.validate_timestamps`
on and `opcache.enable_file_override` off, OPcache stays on: the process keeps its own cache, the scripts it cached
before are compiled again through the wrapper, and OPcache neither reads the shared `opcache.file_cache` past the
wrapper nor writes the modified code to it.

The `final` keyword is removed from classes and methods as well as from properties
and property hooks introduced in PHP 8.4. Note that final internal PHP classes
like `Closure` are not mockable.

To avoid removing `readonly` keywords, you can disable this feature by passing a parameter:

```php
DG\BypassFinals::enable(bypassReadOnly: false);
```

To narrow down the application scope of BypassFinals, use a whitelist to specify directories or files:

```php
DG\BypassFinals::allowPaths([
	'*/Nette/*',
]);
```

Or, conversely, you can specify which paths not to search using `DG\BypassFinals::denyPaths()`.
This gives you finer control and can solve issues with certain frameworks and libraries.

A path matched by `denyPaths()` is never modified, even if it also matches `allowPaths()`. So to modify only a part
of a directory, do not deny the whole directory, just allow that part:

```php
DG\BypassFinals::allowPaths([
	'*/src/Mapper/*', // nothing else is modified
]);
```

Enhance performance by caching transformed files (the directory is created automatically):

```php
DG\BypassFinals::setCacheDirectory(__DIR__ . '/cache');
```

Since the cached files are executed as PHP code, always use a private, trusted directory
and never a shared world-writable location such as `/tmp` on multi-user machines,
where another local user could inject code into the cache.

For integration with PHPUnit 10 or newer, simply add BypassFinals as an extension in your PHPUnit XML configuration file:

```xml
<extensions>
	<bootstrap class="DG\BypassFinals\PHPUnitExtension"/>
</extensions>
```

Optionally you can configure BypassFinals in your `phpunit.xml` file:

```xml
<extensions>
	<bootstrap class="DG\BypassFinals\PHPUnitExtension">
		<parameter name="bypassFinal" value="true"/>
		<parameter name="bypassReadOnly" value="false"/>
		<parameter name="cacheDirectory" value="./cache"/>
		<parameter name="allowPaths" value="*/src/*;*/lib/*"/>
		<parameter name="denyPaths" value="*/generated/*"/>
	</bootstrap>
</extensions>
```

The `allowPaths` and `denyPaths` parameters accept multiple masks separated by semicolons.

 <!---->

Troubleshooting
---------------

**Class is still final after enabling BypassFinals**

BypassFinals can only strip the `final` keyword from files loaded *after* `enable()` is called. If a class is loaded before that — for example via a `files` entry in a package's `autoload` configuration, which Composer loads during `require 'vendor/autoload.php'` — the class will remain final.

To handle this, include `src/bootstrap.php` *before* `vendor/autoload.php` in your test bootstrap file:

```php
// tests/bootstrap.php
require __DIR__ . '/../vendor/dg/bypass-finals/src/bootstrap.php';
require __DIR__ . '/../vendor/autoload.php';
```

This activates the stream wrapper early enough to intercept every file loaded during autoloading.

**Architecture tests report that a final class is not final**

Once BypassFinals has removed the keyword, `ReflectionClass::isFinal()` returns `false`, and `isReadOnly()` likewise. Architecture tests need no mocks, so run them separately, without BypassFinals:

```
# BypassFinals enabled as an extension in phpunit.xml
vendor/bin/phpunit --testsuite architecture --no-extensions

# BypassFinals enabled in tests/bootstrap.php
vendor/bin/phpunit --testsuite architecture --bootstrap vendor/autoload.php
```

If you encounter other issues with BypassFinals not working as expected, you can use the `debugInfo()` method to gain insights into its internal state. Calling this method will output valuable information to help diagnose the problem:

```php
DG\BypassFinals::debugInfo();
```

This will display:

- Configuration: Whether BypassFinals is enabled for removing `final` and/or `readonly` keywords.
- BypassFinals startup call stack: The sequence of function calls that led to `DG\BypassFinals::enable()`, helping you verify when and where BypassFinals was started.
- Classes loaded before BypassFinals startup: A list of classes that were already loaded in PHP before BypassFinals was started. Keywords in these classes cannot be removed, as the classes are already defined. This can help identify potential conflicts or reasons why certain classes aren't being modified.
- Modified files: A list of the files that BypassFinals has successfully modified. If the file containing a class you expect to be modified isn't in this list, it suggests a problem with path matching or the timing of the BypassFinals startup.

By examining this output, you can better understand how BypassFinals is configured and whether it's operating on the intended files and classes. This can significantly speed up the process of identifying and resolving issues.

 <!---->

Do you like this project?
---------

Check out my other innovative open-source projects that might catch your interest:

<h3>

✅ [Latte](https://latte.nette.org): The only safe and intuitive templating system for PHP<br>
✅ [Tracy](https://tracy.nette.org): An addictive debugging tool to enhance your development workflow<br>
✅ [PhpGenerator](https://doc.nette.org/en/php-generator): A robust library for generating PHP code with modern features<br>
✅ [Nette Framework](https://nette.org): A thoughtfully engineered and popular web framework.<br>

</h3>

 <!---->

Support Project
---------------

[![Donate](https://files.nette.org/icons/donation-1.svg?)](https://nette.org/make-donation?to=bypass-finals)
