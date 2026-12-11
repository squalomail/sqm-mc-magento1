<?php

class Ebizmarts_SqualoMail_Model_Adminhtml_Resetresend_Comment
{
    /**
     * @var Ebizmarts_SqualoMail_Helper_Data
     */
    protected $_sqmHelper;

    public function __construct()
    {
        $this->setSqmHelper();
    }

    /**
     * @return Ebizmarts_SqualoMail_Helper_Data
     */
    public function getSqmHelper()
    {
        return $this->_sqmHelper;
    }

    public function setSqmHelper()
    {
        $this->_sqmHelper = Mage::helper('squalomail');
    }

    /**
     * @return string
     */
    public function getCommentText()
    {
        $helper = $this->getSqmHelper();
        $scopeArray = $helper->getCurrentScope();
        $scope = $scopeArray['scope'];

        if ($scope == "default") {
            $comment = $helper->__(
                "This clears the ecommerce resend flags for all Websites and Store Views. "
                . "Synced data stays in place, and the next cron will not send is_syncing."
            );
        } elseif ($scope == "websites") {
            $comment = $helper->__(
                "This clears the ecommerce resend flags for this Website and its Store Views. "
                . "Synced data stays in place, and the next cron will not send is_syncing."
            );
        } else {
            $comment = $helper->__(
                "This clears the ecommerce resend flags for this Store View and its Website. "
                . "Synced data stays in place, and the next cron will not send is_syncing."
            );
        }

        return $comment;
    }
}
