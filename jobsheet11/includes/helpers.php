<?php
/**
 * Escape output for safe HTML rendering (prevents XSS).
 *
 * @param mixed $value
 * @return string
 */
function e($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
