<?php

$compiledViewPath = getenv('VIEW_COMPILED_PATH') ?: '/tmp/views';

if (! is_dir($compiledViewPath)) {
    mkdir($compiledViewPath, 0755, true);
}

require __DIR__.'/../public/index.php';
