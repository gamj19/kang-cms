<?php defined('KANG') or die('Kang.');

header('HTTP/1.0 '.$url->httpCode().' '.$url->httpMessage());
header('X-Powered-By: Kang');
