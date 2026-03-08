<?php
// In config/system/additional.php

// 1. Feature-Flags korrekt setzen
$GLOBALS['TYPO3_CONF_VARS']['SYS']['features']['security.backend.enforceContentSecurityPolicy'] = false;
$GLOBALS['TYPO3_CONF_VARS']['SYS']['features']['security.backend.reportContentSecurityPolicy'] = true;

// 2. Den Modus explizit auf 'report' zwingen
//$GLOBALS['TYPO3_CONF_VARS']['BE']['contentSecurityPolicyReportingUrl'] = '';
