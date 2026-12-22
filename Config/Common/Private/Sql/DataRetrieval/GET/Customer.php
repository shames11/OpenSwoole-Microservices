<?php
namespace Microservices\Config\Common\Private\Sql\DataRetrieval\GET;

/**
 * API Query config
 * php version 8.3
 *
 * @category  API_Query_Config
 * @package   OpenSwoole-Microservices
 * @author    Ramesh N. Jangid (Sharma) <polygon.co.in@gmail.com>
 * @copyright © 2026 Ramesh N. Jangid (Sharma)
 * @license   MIT https://opensource.org/license/mit
 * @link      https://github.com/shames11/OpenSwoole-Microservices
 * @since     Class available since Release 1.0.0
 */

use Microservices\Engine\Constant;
use Microservices\Engine\DatabaseServerDataType;
use Microservices\Engine\Env;
use Microservices\DatabaseTable;

return [
	'all' => [
		'__COUNT-SQL__' => "SELECT count(1) as `count` FROM `{$Env::$SYSTEM_CUSTOMER_TABLE}` WHERE __WHERE__",
		'__SQL__' => "SELECT * FROM `{$Env::$SYSTEM_CUSTOMER_TABLE}` WHERE __WHERE__ ORDER BY id ASC",
		'__WHERE__' => [
			[
				'column' => 'is_approved',
				'activeDataKey' => 'custom',
				'activeDataKeySubKey' => Constant::$YES
			],
			[
				'column' => 'is_disabled',
				'activeDataKey' => 'custom',
				'activeDataKeySubKey' => Constant::$NO
			],
			[
				'column' => 'is_deleted',
				'activeDataKey' => 'custom',
				'activeDataKeySubKey' => Constant::$NO
			]
		],
		'__MODE__' => 'multipleRecordFormat'
	],
	'single' => [
		'__SQL__' => "SELECT * FROM `{$Env::$SYSTEM_CUSTOMER_TABLE}` WHERE __WHERE__",
		'__WHERE__' => [
			[
				'column' => 'is_approved',
				'activeDataKey' => 'custom',
				'activeDataKeySubKey' => Constant::$YES
			],
			[
				'column' => 'is_disabled',
				'activeDataKey' => 'custom',
				'activeDataKeySubKey' => Constant::$NO
			],
			[
				'column' => 'is_deleted',
				'activeDataKey' => 'custom',
				'activeDataKeySubKey' => Constant::$NO
			],
			[
				'column' => DatabaseTable::$customerPrimaryKey,
				'activeDataKey' => 'routeParamArray',
				'activeDataKeySubKey' => 'id'
			]
		],
		'__MODE__' => 'singleRecordFormat'
	],
][isset($this->httpObject->httpReqData['active']['routeParamArray']['id'])?'single':'all'];
