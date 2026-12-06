<?php
/**
 * Application level Controller
 *
 * This file is application-wide controller file. You can put all
 * application-wide controller-related methods here.
 *
 * @link          https://cakephp.org CakePHP(tm) Project
 * @package       app.Controller
 * @since         CakePHP(tm) v 0.2.9
*/

App::uses('Controller', 'Controller');

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @package		app.Controller
 * @link		https://book.cakephp.org/2.0/en/controllers.html#the-app-controller
*/
class AppController extends Controller 
{
    public $helpers = [
        'Html' => ['className' => 'Bootstrap3.BootstrapHtml'],
        'Form' => ['className' => 'Bootstrap3.BootstrapForm'],
        'Paginator' => ['className' => 'Bootstrap3.BootstrapPaginator'],
    ];
        
    public function beforeFilter()
    {
        parent::beforeFilter();
        $this->layout = "admin";
    }

    public function homepage()
    {
        return $this->redirect(array('controller' => 'pages', 'action' => 'display', 'index'));
    }
}
