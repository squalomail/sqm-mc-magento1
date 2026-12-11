<?php

class Ebizmarts_SqualoMail_Block_Adminhtml_System_Config_ResetResend
    extends Mage_Adminhtml_Block_System_Config_Form_Field
{
    protected function _construct()
    {
        parent::_construct();
        $this->setTemplate('ebizmarts/squalomail/system/config/resetresend.phtml');
    }

    protected function _getElementHtml(Varien_Data_Form_Element_Abstract $element)
    {
        return $this->_toHtml();
    }

    public function getButtonHtml()
    {
        $helper = $this->makeHelper();
        $button = $this->getLayout()->createBlock('adminhtml/widget_button')
            ->setData(
                array(
                    'id' => 'resetresend_button',
                    'label' => $helper->__('Reset Ecommerce Resend'),
                    'onclick' => 'javascript:resetEcommerceResend(); return false;',
                    'title' => $helper->__('Clear ecommerce resend flags for the current scope')
                )
            );

        return $button->toHtml();
    }

    public function getAjaxCheckUrl()
    {
        $helper = $this->makeHelper();
        $scopeArray = $helper->getCurrentScope();

        return Mage::helper('adminhtml')->getUrl('adminhtml/ecommerce/resetResend', $scopeArray);
    }

    /**
     * @return Ebizmarts_SqualoMail_Helper_Data
     */
    protected function makeHelper()
    {
        return $this->helper('squalomail');
    }
}
