<?php

abstract class Ebizmarts_SqualoMail_Adminhtml_AclController extends Ebizmarts_SqualoMail_Adminhtml_Acl_Controller
{
    /**
     * @return bool
     */
    protected function _isAllowed()
    {
        return (bool) $this->_squalomailIsAllowed();
    }
}
