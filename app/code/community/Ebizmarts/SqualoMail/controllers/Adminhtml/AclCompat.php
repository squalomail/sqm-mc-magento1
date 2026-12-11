<?php
/**
 * Picks an _isAllowed() signature that matches the installed Magento/OpenMage core.
 * OpenMage declares _isAllowed(): bool. Magento 1 does not. The return-type file is
 * loaded only when the parent method actually has a return type, so PHP 5.6 never parses it.
 */
if (class_exists('Ebizmarts_SqualoMail_Adminhtml_AclController', false)) {
    return;
}

abstract class Ebizmarts_SqualoMail_Adminhtml_Acl_Controller extends Mage_Adminhtml_Controller_Action
{
    /**
     * @return bool
     */
    abstract protected function _squalomailIsAllowed();
}

$squalomailAclHasReturnType = false;
if (PHP_VERSION_ID >= 70000) {
    $squalomailAclMethod = new ReflectionMethod('Mage_Adminhtml_Controller_Action', '_isAllowed');
    $squalomailAclHasReturnType = $squalomailAclMethod->hasReturnType();
}

if ($squalomailAclHasReturnType) {
    require_once dirname(__FILE__) . '/AclCompatReturnType.php';
} else {
    require_once dirname(__FILE__) . '/AclCompatLegacy.php';
}
