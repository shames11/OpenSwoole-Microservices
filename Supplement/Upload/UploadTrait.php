<?php

/**
 * UploadAPI
 * php version 8.3
 *
 * @category  UploadAPI
 * @package   OpenSwoole-Microservices
 * @author    Ramesh N. Jangid (Sharma) <polygon.co.in@gmail.com>
 * @copyright © 2026 Ramesh N. Jangid (Sharma)
 * @license   MIT https://opensource.org/license/mit
 * @link      https://github.com/shames11/OpenSwoole-Microservices
 * @since     Class available since Release 1.0.0
 */

namespace Microservices\Supplement\Upload;

use Microservices\Engine\Constant;

/**
 * UploadAPI Trait
 * php version 8.3
 *
 * @category  UploadAPI_Trait
 * @package   OpenSwoole-Microservices
 * @author    Ramesh N. Jangid (Sharma) <polygon.co.in@gmail.com>
 * @copyright © 2026 Ramesh N. Jangid (Sharma)
 * @license   MIT https://opensource.org/license/mit
 * @link      https://github.com/shames11/OpenSwoole-Microservices
 * @since     Class available since Release 1.0.0
 */
trait UploadTrait
{
	/**
	 * Saves file as stream
	 * 
	 * @param string $absFilePath Absolute file path
	 * 
	 * @return bool
	 */
	private function saveFile(
		$absFilePath
	): bool {
		$src = fopen(
			filename: "php://input",
			mode: "rb"
		);
		$dest = fopen(
			filename: $absFilePath,
			mode: 'wb'
		);

		stream_copy_to_stream(
			from: $src,
			to: $dest
		);

		fclose(
			stream: $dest
		);
		fclose(
			stream: $src
		);

		return Constant::$TRUE;
	}
}
