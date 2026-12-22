<?php

/**
 * Route - Available routeArray
 * php version 8.3
 *
 * @category  Route
 * @package   OpenSwoole-Microservices
 * @author    Ramesh N. Jangid (Sharma) <polygon.co.in@gmail.com>
 * @copyright © 2026 Ramesh N. Jangid (Sharma)
 * @license   MIT https://opensource.org/license/mit
 * @link      https://github.com/shames11/OpenSwoole-Microservices
 * @since     Class available since Release 1.0.0
 */

namespace Microservices\Engine;

use Microservices\Engine\CommonFunction;
use Microservices\Engine\Constant;
use Microservices\Engine\Env;
use Microservices\Engine\Http;
use Microservices\Engine\HttpStatus;

/**
 * Route - Available routeArray
 * php version 8.3
 *
 * @category  Route
 * @package   OpenSwoole-Microservices
 * @author    Ramesh N. Jangid (Sharma) <polygon.co.in@gmail.com>
 * @copyright © 2026 Ramesh N. Jangid (Sharma)
 * @license   MIT https://opensource.org/license/mit
 * @link      https://github.com/shames11/OpenSwoole-Microservices
 * @since     Class available since Release 1.0.0
 */
class Route
{
	/**
	 * Supported HTTP methods of routeArray
	 * 
	 * @var array
	 */
	private $httpMethodArray = null;

	/**
	 * Route folder
	 * 
	 * @var string
	 */
	private $routesFolder = DIRECTORY_SEPARATOR . 'Config'
		. DIRECTORY_SEPARATOR . 'Route';

	/**
	 * Route config ignore key's
	 * 
	 * @var array
	 */
	private $reservedKeyArray = ['dataType'];

	/**
	 * HTTP object
	 * 
	 * @var null|Http
	 */
	private $httpObject = null;

	/**
	 * Constructor
	 * 
	 * @param Http $httpObject
	 */
	public function __construct(
		Http &$httpObject
	) {
		$this->httpObject = &$httpObject;
		$this->httpMethodArray = [
			Constant::$GET,
			Constant::$QUERY,
			Constant::$POST,
			Constant::$PUT,
			Constant::$PATCH,
			Constant::$DELETE
		];
	}

	/**
	 * Initialize
	 * 
	 * @return bool
	 */
	public function init(): bool
	{
		return Constant::$TRUE;
	}

	/**
	 * Make allowed routeArray list of a logged-in user
	 * 
	 * @return mixed
	 */
	public function process(): mixed
	{
		$httpRouteArray = [];
		
		foreach ($this->httpMethodArray as $httpRequestMethod) {
			$configDir = Constant::$CONFIG_DIRECTORY
				. DIRECTORY_SEPARATOR . $this->httpObject->Env->CUSTOMER_CONFIG_DIRECTORY;
			$commonConfigDir = Constant::$CONFIG_DIRECTORY
				. DIRECTORY_SEPARATOR . 'Common';

			if (
				$this->httpObject->request->isPrivateWebRequest
				|| $this->httpObject->request->isPrivateApiRequest
			) {
				$modeFolder = 'Private';
			} else {
				$modeFolder = 'Public';
			}

			$configDir .= DIRECTORY_SEPARATOR . $modeFolder;
			$commonConfigDir .= DIRECTORY_SEPARATOR . $modeFolder;

			switch ($modeFolder) {
				case 'Private':
					$groupFolder = DIRECTORY_SEPARATOR . "GroupId.{$this->httpObject->httpReqData['active']['customerUserGroupId']}";
					break;
				default:
					$groupFolder = '';
					break;
			}

			$customerIdFolder = DIRECTORY_SEPARATOR . $this->httpObject->httpReqData['active']['customerId'];
			$dropboxFolder = DIRECTORY_SEPARATOR . 'Dropbox';
			$routeFolder = DIRECTORY_SEPARATOR . 'Route';
			$servingFolder = DIRECTORY_SEPARATOR . 'Serving';
			$sqlConfigFileFolder = DIRECTORY_SEPARATOR . 'Sql';
			$httpMethodFolder = DIRECTORY_SEPARATOR . $this->httpObject->httpReqData['server']['httpRequestMethod'];

			$dataModeFolder = DIRECTORY_SEPARATOR . $this->httpObject->request->getDataMode(
				httpRequestMethod: $this->httpObject->httpReqData['server']['httpRequestMethod']
			);

			$dropboxDir = $configDir . $dropboxFolder . $customerIdFolder;
			$commonDropboxDir = $commonConfigDir . $dropboxFolder . $customerIdFolder;

			$routeDir = $configDir . $routeFolder . $groupFolder . $dataModeFolder;
			$commonRouteDir = $commonConfigDir . $routeFolder . $dataModeFolder;

			$servingDir = $configDir . $servingFolder;
			$commonServingDir = $commonConfigDir . $servingFolder;

			$sqlDir = $configDir . $sqlConfigFileFolder . $groupFolder . $dataModeFolder . $httpMethodFolder;
			$commonSqlDir = $commonConfigDir . $sqlConfigFileFolder . $dataModeFolder . $httpMethodFolder;

			$this->httpObject->httpReqData['active']['configDir'] = $configDir;
			$this->httpObject->httpReqData['active']['dropboxDir'] = $dropboxDir;
			$this->httpObject->httpReqData['active']['routeDir'] = $routeDir;
			$this->httpObject->httpReqData['active']['servingDir'] = $servingDir;
			$this->httpObject->httpReqData['active']['sqlDir'] = $sqlDir;

			$this->httpObject->httpReqData['active']['commonConfigDir'] = $configDir;
			$this->httpObject->httpReqData['active']['commonDropboxDir'] = $commonDropboxDir;
			$this->httpObject->httpReqData['active']['commonRouteDir'] = $commonRouteDir;
			$this->httpObject->httpReqData['active']['commonServingDir'] = $commonServingDir;
			$this->httpObject->httpReqData['active']['commonSqlDir'] = $commonSqlDir;

			$httpRouteArray[$httpRequestMethod] = [];
			if (!is_dir($this->httpObject->httpReqData['active']['routeDir'])) {
				continue;
			}
			$routeFileLocation = $this->httpObject->httpReqData['active']['routeDir']
				. DIRECTORY_SEPARATOR . $httpRequestMethod . 'routes.php';
			if (
				!file_exists(
					filename: $routeFileLocation
				)
			) {
				continue;
			}
			$Constant = __NAMESPACE__ . '\Constant';
			$Env = __NAMESPACE__ . '\Env';

			$routeArray = include $routeFileLocation;
			$route = '';
			$this->getRoutes(
				routeArray: $routeArray,
				route: $route,
				httpRouteArray: $httpRouteArray[$httpRequestMethod]
			);
		}
		$this->httpObject->response->encodeObject->addKeyData(
			objectKey: 'Results',
			data: $httpRouteArray
		);

		return Constant::$TRUE;
	}

	/**
	 * Create Route list
	 * 
	 * @param array  $routeArray     Route
	 * @param string $route          Current Route
	 * @param array  $httpRouteArray All HTTP Route
	 * 
	 * @return void
	 */
	private function getRoutes(
		&$routeArray,
		$route,
		&$httpRouteArray
	): void {
		foreach ($routeArray as $routeElement => &$_routeArray) {
			if (
				in_array(
					needle: $routeElement,
					haystack: $this->reservedKeyArray,
					strict: Constant::$TRUE
				)
			) {
				continue;
			}
			if ($routeElement === '__FILE__') {
				$httpRouteArray[] = $route;
			}
			if (
				is_array(
					value: $_routeArray
				)
			) {
				$_route = $route . '/' . $routeElement;
				$this->getRoutes(
					routeArray: $_routeArray,
					route: $_route,
					httpRouteArray: $httpRouteArray
				);
			}
		}
	}
}
