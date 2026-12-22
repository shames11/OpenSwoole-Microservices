<?php

/**
 * HTTP Class
 * php version 8.3
 *
 * @category  Http
 * @package   OpenSwoole-Microservices
 * @author    Ramesh N. Jangid (Sharma) <polygon.co.in@gmail.com>
 * @copyright © 2026 Ramesh N. Jangid (Sharma)
 * @license   MIT https://opensource.org/license/mit
 * @link      https://github.com/shames11/OpenSwoole-Microservices
 * @since     Class available since Release 1.0.0
 */

namespace Microservices\Engine;

use Microservices\Engine\Constant;
use Microservices\Engine\Environment;
use Microservices\Engine\HttpRequest;
use Microservices\Engine\HttpResponse;
use Microservices\Engine\RateLimiter;
use Microservices\Engine\Server\CacheServer;
use Microservices\Engine\Server\DatabaseServer;
use Microservices\Engine\Server\QueryCacheServer;
use Microservices\Engine\SessionHandler\Session;

/**
 * HTTP Class
 * php version 8.3
 *
 * @category  Http
 * @package   OpenSwoole-Microservices
 * @author    Ramesh N. Jangid (Sharma) <polygon.co.in@gmail.com>
 * @copyright © 2026 Ramesh N. Jangid (Sharma)
 * @license   MIT https://opensource.org/license/mit
 * @link      https://github.com/shames11/OpenSwoole-Microservices
 * @since     Class available since Release 1.0.0
 */
class Http
{
	/**
	 * HTTP request data
	 * 
	 * @var null|array
	 */
	public $httpReqData = null;

	/**
	 * Environment data
	 * 
	 * @var null|Environment
	 */
	public $Env = null;

	/**
	 * Microservices HTTP request
	 * 
	 * @var null|HttpRequest
	 */
	public $request = null;

	/**
	 * Microservices HTTP response
	 * 
	 * @var null|HttpResponse
	 */
	public $response = null;

	/**
	 * Session object
	 * 
	 * @var null|Session
	 */
	public $webSession = null;

	/**
	 * Customer Cache Object
	 * 
	 * @var null|CacheServer
	 */
	public $cache = null;

	/**
	 * Customer Database Object
	 * 
	 * @var null|DatabaseServer
	 */
	public $db = null;

	/**
	 * Customer Query Cache Object
	 * 
	 * @var null|QueryCacheServer
	 */
	public $queryCache = null;

	/**
	 * Rate Limiter
	 * 
	 * @var null|RateLimiter
	 */
	public $rateLimiter = null;

	/**
	 * Constructor
	 * 
	 * @param array $httpReqData HTTP request data
	 */
	public function __construct(
		&$httpReqData
	) {
		$this->httpReqData = &$httpReqData;
	}

	/**
	 * Initialize
	 * 
	 * @return bool
	 */
	public function init(): bool
	{
		$this->request = new HttpRequest(
			httpObject: $this
		);
		$this->response = new HttpResponse(
			httpObject: $this
		);

		return Constant::$TRUE;
	}

	/**
	 * Initialize request
	 * 
	 * @return void
	 */
	public function initRequest(): void
	{
		$this->request->init();
	}

	/**
	 * Initialize response
	 * 
	 * @return void
	 */
	public function initResponse(): void
	{
		$this->response->init();
	}
}
