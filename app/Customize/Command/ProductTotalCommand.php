<?php
    /**
	 * @version EC=CUBE4.3
	 * @copyright 株式会社 翔 kakeru.co.jp
	 * @author
	 * 2026\11月12日作成
	 *
	 * app\Customize\Command\ProductTotalCommand.php
     * 　　　　　　　　　　　　　　　　　　　　　　
     *
     * 1 商品売上
     * 
	 *  cd /home/kendopark/www/eccube/www ; /usr/local/bin/php bin/console eccube:kendopark.ProductTotal 
	 *
	 * 							   C= C= C= ┌(;･_･)┘ﾄｺﾄｺ
	 ******************************************************/
namespace Customize\Command;

use Symfony\Component\Console\Command\Command;
#use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
#use Symfony\Component\Console\Style\SymfonyStyle;
use Customize\Service\ProductServics;


class ProductTotalCommand extends Command {

    /* cronで実行したい名前を指定します */
    protected static $defaultName = 'eccube:kendoparc.ProdactTotal';

    /**
     * @var ProductServics;
     */
    protected $ProductServics;


    public function __construct(
        ProductServics  $ProductServics
     ) {
        parent::__construct();
        $this->ProductServics = $ProductServics;
       

    }

    protected function configure() {
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->ProductServics->getProductTotal();
   
    }
}