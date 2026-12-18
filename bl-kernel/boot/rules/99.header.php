<?php defined('BLUDIT') or die('Kang CMS.');

header('HTTP/1.0 '.$url->httpCode().' '.$url->httpMessage());
header('X-Powered-By: Kang CMS');
