--TEST--
Incremental compression with window log
--FILE--
<?php
include(dirname(__FILE__) . '/data.inc');

function frame_window_log(string $frame): int {
  return 10 + (ord($frame[5]) >> 3);
}

$context = zstd_compress_init(level: 19, window_log: 15);
$compressed = zstd_compress_add($context, $data, false);
var_dump(frame_window_log($compressed));
var_dump(zstd_uncompress($compressed . zstd_compress_add($context, '', true)) === $data);

var_dump(frame_window_log(zstd_compress_add(zstd_compress_init(19), $data, false)) > 15);

var_dump(zstd_compress_init(window_log: 9));
var_dump(zstd_compress_init(window_log: 100));
?>
===Done===
--EXPECTF--
int(15)
bool(true)
bool(true)

Warning: zstd_compress_init(): window log (9) must be within 10..%d or 0 in %s on line %d
bool(false)

Warning: zstd_compress_init(): window log (100) must be within 10..%d or 0 in %s on line %d
bool(false)
===Done===
