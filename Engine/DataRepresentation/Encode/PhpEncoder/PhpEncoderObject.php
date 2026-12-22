<?php

/**
 * Handling PHP Encode
 * php version 8.3
 *
 * @category  DataEncode_PHP
 * @package   OpenSwoole-Microservices
 * @author    Ramesh N. Jangid (Sharma) <polygon.co.in@gmail.com>
 * @copyright © 2026 Ramesh N. Jangid (Sharma)
 * @license   MIT https://opensource.org/license/mit
 * @link      https://github.com/shames11/OpenSwoole-Microservices
 * @since     Class available since Release 1.0.0
 */

namespace Microservices\Engine\DataRepresentation\Encode\PhpEncoder;

/**
 * PHP Encoder Object
 *
 * This class is built to help maintain state of simple/associative array
 * php version 8.3
 *
 * @category  Php_Encoder_Object
 * @package   OpenSwoole-Microservices
 * @author    Ramesh N. Jangid (Sharma) <polygon.co.in@gmail.com>
 * @copyright © 2026 Ramesh N. Jangid (Sharma)
 * @license   MIT https://opensource.org/license/mit
 * @link      https://github.com/shames11/OpenSwoole-Microservices
 * @since     Class available since Release 1.0.0
 */
class PhpEncoderObject
{
	public $mode = '';
	public $objectKey = '';
	public $returnArray = [];

	/**
	 * Constructor
	 * 
	 * @param string      $mode      Values can be one among Array/object
	 * @param null|string $objectKey Tag
	 */
	public function __construct(
		$mode,
		$objectKey = ''
	) {
		$this->mode = $mode;
		$this->objectKey = $objectKey;
	}
}
