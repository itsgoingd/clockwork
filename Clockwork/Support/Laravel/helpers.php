<?php

if (! function_exists('clock')) {
	/**
	 * Log a message to Clockwork, returns Clockwork instance when called with no arguments, first argument otherwise
	 *
	 * @template T
	 * @param T ...$arguments
	 * @return ($arguments is empty ? \Clockwork\Clockwork : T)
	 * @psalm-return (func_num_args() is 0 ? \Clockwork\Clockwork : T)
	 */
	function clock(...$arguments)
	{
		if (empty($arguments)) {
			return app('clockwork');
		}

		foreach ($arguments as $argument) {
			app('clockwork')->debug($argument);
		}

		return reset($arguments);
	}
}
