<?php
$class = "BSIT 2A";

function showClass(string $class): void
{
    echo "Class: " . htmlspecialchars($class, ENT_QUOTES, "UTF-8");
}

showClass($class);