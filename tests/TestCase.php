<?php
/**
 * Internal Flags Tests: Base Test Class
 *
 * @package internal-flags
 */

declare(strict_types=1);

namespace Internal_Flags\Tests;

use Mantle\Testing\Concerns\Prevent_Remote_Requests;
use Mantle\Testkit\Test_Case as TestkitTest_Case;

/**
 * Internal Flags Base Test Case
 */
abstract class TestCase extends TestkitTest_Case {
	use Prevent_Remote_Requests;
}
