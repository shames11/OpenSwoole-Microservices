<?php

/**
 * Test Case
 * php version 8.3
 *
 * @category  Test Case
 * @package   OpenSwoole-Microservices
 * @author    Ramesh N. Jangid (Sharma) <polygon.co.in@gmail.com>
 * @copyright © 2026 Ramesh N. Jangid (Sharma)
 * @license   MIT https://opensource.org/license/mit
 * @link      https://github.com/shames11/OpenSwoole-Microservices
 * @since     Class available since Release 1.0.0
 */

namespace Microservices\TestCase\Private\GET;

use Microservices\Engine\Constant;
use Microservices\Engine\Env;
use Microservices\Engine\Web;

if ($proceed) {
	return Web::trigger(
		homeURL: $homeURL,
		httpRequestMethod: Constant::$GET,
		route: '/category.json&orderBy={"id":"DESC"}',
		header: $privateHeaderArray,
		payload: ''
	);
}
