<?php

use Clockwork\Support\Vanilla\Clockwork;

if (! function_exists('clock')) {
	/**
	 * Log a message to Clockwork, returns Clockwork instance when called with no arguments, first argument otherwise
	 *
	 * @template T
	 * @param T ...$arguments
	 * @return ($arguments is empty ? Clockwork : T)
	 * @psalm-return (func_num_args() is 0 ? Clockwork : T)
	 */
	function clock(...$arguments)
	{
		if (empty($arguments)) {
			return Clockwork::instance();
		}

		foreach ($arguments as $argument) {
			Clockwork::debug($argument);
		}

		return reset($arguments);
	}
}
