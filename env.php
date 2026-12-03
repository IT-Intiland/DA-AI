<?php
/**
 * Minimal .env loader (no Composer dependency).
 *
 * Reads KEY=VALUE pairs from the .env file in the project root.
 *   - Lines starting with # are comments.
 *   - Values may be wrapped in "double" or 'single' quotes (quotes are stripped).
 *   - Inline comments after a value are NOT supported.
 *
 * Usage:  env('DB_PASS')   or   env('LDAP_PORT', 389)
 */
if (!function_exists('da_load_env')) {
    function da_load_env()
    {
        static $vars = null;
        if ($vars !== null) {
            return $vars;
        }
        $vars = array();
        $file = __DIR__ . DIRECTORY_SEPARATOR . '.env';
        if (!is_readable($file)) {
            return $vars;
        }
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim(preg_replace('/^\xEF\xBB\xBF/', '', $line));
            if ($line === '' || $line[0] === '#') {
                continue;
            }
            $pos = strpos($line, '=');
            if ($pos === false) {
                continue;
            }
            $key = trim(substr($line, 0, $pos));
            $val = trim(substr($line, $pos + 1));
            $len = strlen($val);
            if ($len >= 2 && ($val[0] === '"' || $val[0] === "'") && $val[$len - 1] === $val[0]) {
                $val = substr($val, 1, -1);
            }
            $vars[$key] = $val;
        }
        return $vars;
    }
}

if (!function_exists('env')) {
    function env($key, $default = null)
    {
        $vars = da_load_env();
        return array_key_exists($key, $vars) ? $vars[$key] : $default;
    }
}
