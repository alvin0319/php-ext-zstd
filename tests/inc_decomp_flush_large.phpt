--TEST--
Incremental decompression of flushed chunks larger than the output buffer
--FILE--
<?php
$compress = zstd_compress_init();
$uncompress = zstd_uncompress_init();

foreach ([100000, 131072, 300000, 1000000] as $size) {
  $data = random_bytes(intdiv($size, 2)) . str_repeat('a', intdiv($size, 2));
  $chunk = zstd_compress_add($compress, $data, false);
  var_dump(zstd_uncompress_add($uncompress, $chunk) === $data);
}
?>
===Done===
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
===Done===
