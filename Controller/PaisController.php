<?php
App::uses('AppController', 'Controller');
/**
 * Pais Controller
 *
 * @property Pai $Pai
 * @property PaginatorComponent $Paginator
*/
class PaisController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator');

/**
 * index method
 *
 * @return void
*/
	public function index() {
		$this->Pai->recursive = 0;
		$this->set('pais', $this->Paginator->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
*/
	public function view($id = null) {
		if (!$this->Pai->exists($id)) {
			throw new NotFoundException(__('Invalid pai'));
		}
		$options = array('conditions' => array('Pai.' . $this->Pai->primaryKey => $id));
		$this->set('pai', $this->Pai->find('first', $options));
	}

/**
 * add method
 *
 * @return void
*/
	public function add() {
		if ($this->request->is('post')) {
			$this->Pai->create();
			if ($this->Pai->save($this->request->data)) {
				$this->Flash->success(__('The pai has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The pai could not be saved. Please, try again.'));
			}
		}
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
*/
	public function edit($id = null) {
		if (!$this->Pai->exists($id)) {
			throw new NotFoundException(__('Invalid pai'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Pai->save($this->request->data)) {
				$this->Flash->success(__('The pai has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The pai could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('Pai.' . $this->Pai->primaryKey => $id));
			$this->request->data = $this->Pai->find('first', $options);
		}
	}

/**
 * delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
*/
	public function delete($id = null) {
		if (!$this->Pai->exists($id)) {
			throw new NotFoundException(__('Invalid pai'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Pai->delete($id)) {
			$this->Flash->success(__('The pai has been deleted.'));
		} else {
			$this->Flash->error(__('The pai could not be deleted. Please, try again.'));
		}
		return $this->redirect(array('action' => 'index'));
	}
}
