<?php
    /**
     * @version EC=CUBE4.3
     * @copyright 株式会社 翔 kakeru.co.jp
     * @author
     * 2024年011月18日作成
     *
     * app\Customize\EventListener\WantDisplayEventListener.php
     *
     * 
     *
     *
     *
     *                             C= C= C= ┌(;･_･)┘ﾄｺﾄｺ
     ******************************************************/
    namespace Customize\EventListener;

 
    use Eccube\Request\Context;
    use Symfony\Component\EventDispatcher\EventSubscriberInterface;
    use Symfony\Component\HttpKernel\KernelEvents;
    use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
    use Symfony\Component\HttpKernel\Event\RequestEvent;



    class WantDisplayEventListener implements EventSubscriberInterface
    {
       
        
        /**
         * @var Context
         */
        protected $RequestContext;

        /**
         * @var UrlGeneratorInterface
         */
        private  $router;

        public function __construct(
               Context $requestContext
               ,UrlGeneratorInterface $router
            
        )
        {
            $this->RequestContext = $requestContext;
            $this->router = $router;

        }
    
       
        public function onKernelRequest(RequestEvent $event)
        {
    
            if($this->RequestContext->IsAdmin()){
                return;
            };

            $Host = $event->getRequest()->getHost();
            if (preg_match('/sakura\.tv/',$Host)){

                header('Location:https://kendopark.jp/', true, 301);
                exit;
            }
  
          
        }

        /**
         * Return the events to subscribe to.
         *
         * @return array
         */
        public static function getSubscribedEvents()
        {
            return [
                KernelEvents::REQUEST => 'onKernelRequest',
            ];
        }
    }






