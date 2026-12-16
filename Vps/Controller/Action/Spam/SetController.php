<?php
class Vps_Controller_Action_Spam_SetController extends Vps_Controller_Action
{
    public function indexAction()
    {
        // wenn zuvor als Spam (-verdacht) markiert und dann als ham reinkommt,
        // ham setzen und email doch schicken
        $value = $this->_getParam('value');
        if ($value == 0) {
            if (self::sendSpammedMail($this->_getParam('id'), $this->_getParam('key'))) {
                die('1');
            } else {
                die('0');
            }
        }
        die('0');
    }

    /**
     * Public only for testing!!!
     */
    public static function sendSpammedMail($id, $key)
    {
        // Vps_Model_Abstract::getRow() turns an array (id[]=...) into raw SQL where conditions
        if (!is_string($id) && !is_int($id)) return false;
        $row = Vps_Model_Abstract::getInstance('Vps_Model_Mail')->getRow($id);
        if (!$row) return false;

        if (Vps_Model_Mail_Row::getSpamKey($row) != $key) {
            return false;
        }

        if (!$row->mail_sent) {
            $row->is_spam = 0;
            $row->sendMail();
            $row->mail_sent = 1;
            $row->save();
            return true;
        }
        return false;
    }
}
