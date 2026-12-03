<?php require_once __DIR__ . '/env.php';
echo "PHP ", PHP_VERSION, " / ", php_sapi_name(), "<br>";
echo "ldap loaded: ", var_export(extension_loaded('ldap'), true), "<br>";
if (!extension_loaded('ldap')) { exit("ldap NOT loaded in Apache PHP"); }
$c = ldap_connect(env('LDAP_AD_HOST'));
ldap_set_option($c, LDAP_OPT_PROTOCOL_VERSION, 3);
ldap_set_option($c, LDAP_OPT_REFERRALS, 0);
ldap_set_option($c, LDAP_OPT_NETWORK_TIMEOUT, 5);
$ok = ldap_bind($c, "nosuchuser@intiland.com", "wrong");
echo "bind: ", var_export($ok, true), "<br>";
echo "error: ", ldap_errno($c), " ", ldap_error($c), "<br>";
ldap_get_option($c, LDAP_OPT_DIAGNOSTIC_MESSAGE, $d);
echo "diag: ", htmlspecialchars((string)$d);
