<?php

/**
 * Constant
 * php version 8.3
 *
 * @category  Constant
 * @package   OpenSwoole-Microservices
 * @author    Ramesh N. Jangid (Sharma) <polygon.co.in@gmail.com>
 * @copyright © 2026 Ramesh N. Jangid (Sharma)
 * @license   MIT https://opensource.org/license/mit
 * @link      https://github.com/shames11/OpenSwoole-Microservices
 * @since     Class available since Release 1.0.0
 */

namespace Microservices\Engine;

/**
 * Constant
 * php version 8.3
 *
 * @category  Constant
 * @package   OpenSwoole-Microservices
 * @author    Ramesh N. Jangid (Sharma) <polygon.co.in@gmail.com>
 * @copyright © 2026 Ramesh N. Jangid (Sharma)
 * @license   MIT https://opensource.org/license/mit
 * @link      https://github.com/shames11/OpenSwoole-Microservices
 * @since     Class available since Release 1.0.0
 */
class Constant
{
	// HTTP Request Method
	public static $GET       = 'GET';
	public static $QUERY     = 'QUERY';
	public static $POST      = 'POST';
	public static $PUT       = 'PUT';
	public static $PATCH     = 'PATCH';
	public static $DELETE    = 'DELETE';
	public static $OPTIONS   = 'OPTIONS';

	public static $PRODUCTION = 1;
	public static $DEVELOPMENT = 0;

	public static $NULL = null;

	public static $TRUE = true;
	public static $FALSE = false;

	public static $YES = 'Yes';
	public static $NO = 'No';

	public static $REQUIRED = true;

	public static $ROOT = null;

	public static $CONFIG_DIRECTORY = null;
	public static $LOG_DIRECTORY = null;
	public static $SUPPLEMENT_DIRECTORY = null;
	public static $WEB_COOKIES_DIRECTORY = null;

	public static $SUPPLEMENT_NS = null;

	private static $initialized = false;

	/**
	 * Initialize
	 * 
	 * @return void
	 */
	public static function init(): void
	{
		if (self::$initialized) {
			return;
		}

		self::$ROOT = dirname(
			path: __DIR__ . '..' . DIRECTORY_SEPARATOR
		);

		self::$CONFIG_DIRECTORY = self::$ROOT . DIRECTORY_SEPARATOR . 'Config';
		self::$LOG_DIRECTORY = self::$ROOT . DIRECTORY_SEPARATOR . 'Log';
		self::$SUPPLEMENT_DIRECTORY = self::$ROOT . DIRECTORY_SEPARATOR . 'Supplement';
		self::$WEB_COOKIES_DIRECTORY = self::$ROOT . DIRECTORY_SEPARATOR . 'WebCookie';

		self::$SUPPLEMENT_NS = 'Microservices\\\Supplement';
		
		if (
			!is_dir(
				filename: self::$WEB_COOKIES_DIRECTORY
			)
		) {
			mkdir(
				directory: self::$WEB_COOKIES_DIRECTORY,
				permissions: 0755,
				recursive: self::$TRUE
			);
		}

		if (
			!is_dir(
				filename: self::$LOG_DIRECTORY
			)
		) {
			mkdir(
				directory: self::$LOG_DIRECTORY,
				permissions: 0755,
				recursive: self::$TRUE
			);
		}

		self::$initialized = self::$TRUE;
	}
}
