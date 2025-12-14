<?php
$path = WRITEPATH . 'session/testfile.txt';
$result = @file_put_contents($path, "ok ".date('c'));
if ($result === false) {
    echo "WRITE FAILED to $path";
    echo "<pre>";
    print_r(error_get_last());
    echo "</pre>";
} else {
    echo "WRITE OK -> $path";
}
