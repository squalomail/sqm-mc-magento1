<?php

abstract class Ebizmarts_SqualoMail_Adminhtml_AclController extends Ebizmarts_SqualoMail_Adminhtml_Acl_Controller
{
    protected function _isAllowed(): bool
    {
        return (bool) $this->_squalomailIsAllowed();
    }
}
