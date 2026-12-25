<?php
use MediaWiki\SpecialPage\Hook\SpecialPageAfterExecuteHook;
use MediaWiki\Api\Hook\APIAfterExecuteHook;
use MediaWiki\Hook\ParserAfterTidyHook;

class ResourceLoggerHooks implements SpecialPageAfterExecuteHook, APIAfterExecuteHook, ParserAfterTidyHook {
	function onSpecialPageAfterExecute($special, $subpage): void {
		self::logResourceUsage();
	}

	function onAPIAfterExecute($module): void {
		self::logResourceUsage();
	}

	function onParserAfterTidy($parser, &$text): void {
		self::logResourceUsage();
	}

	private static function peakMemoryUsageInMB(): int {
		return (int)(memory_get_peak_usage() / 1000000);
	}

	private static function logResourceUsage() {
		$memUsage = self::peakMemoryUsageInMB();
		$time = $_SERVER['REQUEST_TIME'] ?? time();
		$date = date('Y-m-d H:i:s', $time);
		$host = $_SERVER['HTTP_HOST'] ?? '(command line?)';
		$uri = $_SERVER['REQUEST_URI'] ?? '/';
		$uptime = time() - $time;

		if ($memUsage >= 50 || $uptime > 5) {
			file_put_contents('/tmp/resource-log-en.txt', "$date\t$host\t$uri\tMemory: {$memUsage}MB\tUptime: $uptime sec\n", FILE_APPEND | LOCK_EX);
		}
	}
}
