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
namespace QaisarSatti\B2BCustomer\Observer;

use Magento\Framework\Event\ObserverInterface;

class B2BCustomer implements ObserverInterface
{

    /**
     * @var \Magento\Framework\App\ActionFlag
     */
    protected $_actionFlag;


    /**
     * @var \Magento\Framework\App\Response\RedirectInterface
     */
    protected $redirect;

    /** @var \Magento\Framework\App\Request\Http */
    protected $request;

    /** @var \Magento\Customer\Model\Session */
    protected $_customerSession;

    /** @var \QaisarSatti\B2BCustomer\Helper\Data */
    protected $helper;

    /** @var \Magento\Store\Model\StoreManagerInterface */
    protected $storeManager;

    public function __construct(
        \Magento\Framework\App\ActionFlag $actionFlag,
        \Magento\Framework\App\Response\RedirectInterface $redirect,
        \Magento\Framework\App\Request\Http $request,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \QaisarSatti\B2BCustomer\Helper\Data $helperData,
        \Magento\Customer\Model\Session $customerSession

    ) {
        $this->_actionFlag = $actionFlag;
        $this->redirect = $redirect;
        $this->request = $request;
        $this->_customerSession = $customerSession;
        $this->helper = $helperData;
        $this->storeManager = $storeManager;




    }


    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $controller = $this->request->getControllerName();
        $action = $this->request->getActionName();
        $route = $this->request->getRouteName();
        $action = strtolower((string) $action);
        // Login, password reset and account confirmation stay open so guests can get into their account.
        $loginAction = array('login', 'loginpost', 'forgotpassword', 'forgotpasswordpost', 'createpassword', 'resetpasswordpost', 'confirm', 'confirmation');
        $regAction = array('create', 'createpost');
        if ($this->_customerSession->isLoggedIn()){
            return $this;
        }
        if(!$this->helper->getEnabled()) {

            return $this;
        }
        // customer/section/load returns only the visitor's own session data; the login page needs it.
        if($route=='customer' and (in_array($action,$loginAction) or strtolower((string) $controller)=='section'))
        {
            return $this;

        }else if($route=='customer' and in_array($action,$regAction) and $this->helper->getRegEnabled())
        {
            return $this;
        }else {
            $controller = $observer->getControllerAction();

            $this->_actionFlag->set('', \Magento\Framework\App\Action\Action::FLAG_NO_DISPATCH, true);
            $this->redirect->redirect($controller->getResponse(), 'customer/account/login');
            return $this;
        }


        return $this;
    }
}
