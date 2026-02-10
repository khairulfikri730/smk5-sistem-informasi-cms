<?php
$migrations = scandir('database/migrations');
file_put_contents('migration_list.txt', implode("\n", $migrations));
?>
