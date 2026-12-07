<?php
/**
 * B2B Customer Module
 *
 * @category    QaisarSatti
 * @package     QaisarSatti_B2BCustomer
 * @author      Muhammad Qaisar Satti
 * @Email       qaisarssatti@gmail.com
 *
 */
namespace QaisarSatti\B2BCustomer\Helper;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    const B2BCUSTOMER_MODULE_ENABLED = 'qaisarsatti_b2bcustomer/general/enabled';
    const B2BCUSTOMER_REG_ENABLED     = 'qaisarsatti_b2bcustomer/general/reg_enabled';


    public function __construct(
        \Magento\Framework\App\Helper\Context $context
    ) {
        parent::__construct($context);
    }
    public function getEnabled()
    {
        return $this->scopeConfig->getValue(
            self::B2BCUSTOMER_MODULE_ENABLED,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
    public function getRegEnabled()
    {
        return$this->scopeConfig->getValue(
            self::B2BCUSTOMER_REG_ENABLED,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }


    
}
