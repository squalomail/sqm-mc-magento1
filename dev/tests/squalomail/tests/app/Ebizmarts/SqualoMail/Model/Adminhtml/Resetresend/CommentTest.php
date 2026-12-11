<?php

class Ebizmarts_SqualoMail_Model_Adminhtml_Resetresend_CommentTest extends PHPUnit_Framework_TestCase
{
    /**
     * @param array $data
     * @dataProvider commentTextProvider
     */
    public function testGetCommentText($data)
    {
        $helperMock = $this->getMockBuilder(Ebizmarts_SqualoMail_Helper_Data::class)
            ->disableOriginalConstructor()
            ->setMethods(array('getCurrentScope'))
            ->getMock();

        $commentMock = $this->getMockBuilder(Ebizmarts_SqualoMail_Model_Adminhtml_Resetresend_Comment::class)
            ->disableOriginalConstructor()
            ->setMethods(array('getSqmHelper'))
            ->getMock();

        $commentMock
            ->expects($this->once())
            ->method('getSqmHelper')
            ->willReturn($helperMock);

        $helperMock
            ->expects($this->once())
            ->method('getCurrentScope')
            ->willReturn($data['scopeArray']);

        $result = $commentMock->getCommentText();

        $this->assertEquals($data['text'], $result);
    }

    public function commentTextProvider()
    {
        return array(
            "testDefaultConfig" => array(
                array(
                    "scopeArray" => array("scope" => "default"),
                    "text" => "This clears the ecommerce resend flags for all Websites and Store Views. "
                        . "Synced data stays in place, and the next cron will not send is_syncing."
                )
            ),
            "testWebsiteScope" => array(
                array(
                    "scopeArray" => array("scope" => "websites"),
                    "text" => "This clears the ecommerce resend flags for this Website and its Store Views. "
                        . "Synced data stays in place, and the next cron will not send is_syncing."
                )
            ),
            "testStoreViewScope" => array(
                array(
                    "scopeArray" => array("scope" => "stores"),
                    "text" => "This clears the ecommerce resend flags for this Store View and its Website. "
                        . "Synced data stays in place, and the next cron will not send is_syncing."
                )
            )
        );
    }
}
