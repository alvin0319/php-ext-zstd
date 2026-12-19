--TEST--
Incremental decompression with window log max
--FILE--
<?php
include(dirname(__FILE__) . '/data.inc');

$compressed = zstd_compress_add(zstd_compress_init(19), $data, false);

var_dump(zstd_uncompress_add(zstd_uncompress_init(window_log_max: 27), $compressed) === $data);
var_dump(zstd_uncompress_add(zstd_uncompress_init(window_log_max: 10), $compressed));

var_dump(zstd_uncompress_init(window_log_max: 9));
var_dump(zstd_uncompress_init(window_log_max: 100));
?>
===Done===
--EXPECTF--
bool(true)

Warning: zstd_uncompress_add(): Frame requires too much memory for decoding in %s on line %d
bool(false)

Warning: zstd_uncompress_init(): window log max (9) must be within 10..%d or 0 in %s on line %d
bool(false)

Warning: zstd_uncompress_init(): window log max (100) must be within 10..%d or 0 in %s on line %d
bool(false)
===Done===
