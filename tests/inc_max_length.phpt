--TEST--
Incremental decompression with max length
--FILE--
<?php
include(dirname(__FILE__) . '/data.inc');

$compressed = zstd_compress_add(zstd_compress_init(), $data, false);
$length = strlen($data);

var_dump(zstd_uncompress_add(zstd_uncompress_init(), $compressed, $length) === $data);
var_dump(zstd_uncompress_add(zstd_uncompress_init(), $compressed, $length - 1));
var_dump(zstd_uncompress_add(zstd_uncompress_init(), $compressed, -1));
?>
===Done===
--EXPECTF--
bool(true)

Warning: zstd_uncompress_add(): uncompressed data exceeds max length (%d) in %s on line %d
bool(false)

Warning: zstd_uncompress_add(): max length (-1) must be greater than or equal to 0 in %s on line %d
bool(false)
===Done===
