<?php
$env = file_get_contents(__DIR__.'/../.env');
if (strpos($env, "DEBUGBAR_ENABLED=") === false) {
    $env .= "\nDEBUGBAR_ENABLED=true\n";
    file_put_contents(__DIR__.'/../.env', $env);
    echo ".env updated\n";
} else {
    echo "DEBUGBAR_ENABLED already set\n";
}
