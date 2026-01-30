<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;

use AuditStash\Meta\RequestMetadata;
use Cake\Event\EventManager;
use Cake\Routing\Router;

/**
 * Treatments Controller
 *
 * @property \App\Model\Table\TreatmentsTable $Treatments
 */
class TreatmentsController extends AppController
{
	public function initialize(): void
	{
		parent::initialize();

		$this->loadComponent('Search.Search', [
			'actions' => ['index'],
		]);
	}
	
	public function beforeFilter(\Cake\Event\EventInterface $event)
	{
		parent::beforeFilter($event);
	}

	/*public function viewClasses(): array
    {
        return [JsonView::class];
		return [JsonView::class, XmlView::class];
    }*/
	
	public function json()
    {
		$this->viewBuilder()->setLayout('json');
        $this->set('treatments', $this->paginate());
        $this->viewBuilder()->setOption('serialize', 'treatments');
    }
	
	public function csv()
	{
		$this->response = $this->response->withDownload('treatments.csv');
		$treatments = $this->Treatments->find();
		$_serialize = 'treatments';

		$this->viewBuilder()->setClassName('CsvView.Csv');
		$this->set(compact('treatments', '_serialize'));
	}
	
	public function pdfList()
	{
		$this->viewBuilder()->enableAutoLayout(false); 
        $this->paginate = [
            'contain' => ['Patients', 'Doctors'],
			'maxLimit' => 10,
        ];
		$treatments = $this->paginate($this->Treatments);
		$this->viewBuilder()->setClassName('CakePdf.Pdf');
		$this->viewBuilder()->setOption(
			'pdfConfig',
			[
				'orientation' => 'portrait',
				'download' => true, 
				'filename' => 'treatments_List.pdf' 
			]
		);
		$this->set(compact('treatments'));
	}
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
{
    $this->set('title', 'Treatments List');

    $this->paginate = [
        'maxLimit' => 10,
    ];

    // ✅ Search query (supports: ?id= &name=)
    $query = $this->Treatments
        ->find('search', search: $this->request->getQueryParams())
        ->select($this->Treatments)          // avoid ambiguous columns when joining
        ->contain(['Patients', 'Doctors'])
        ->leftJoinWith('Patients')           // needed so Patients.fullname in WHERE works
        ->leftJoinWith('Doctors')            // needed so Doctors.fullname in WHERE works
        ->distinct(['Treatments.id']);       // avoid duplicates

    $treatments = $this->paginate($query);

    // ==========================
    // COUNTS (your existing code)
    // ==========================
    $this->set('total_treatments', $this->Treatments->find()->count());
    $this->set('total_treatments_archived', $this->Treatments->find()->where(['status' => 2])->count());
    $this->set('total_treatments_active', $this->Treatments->find()->where(['status' => 1])->count());
    $this->set('total_treatments_disabled', $this->Treatments->find()->where(['status' => 0])->count());

    // Count By Month
    $this->set('january', $this->Treatments->find()->where(['MONTH(created)' => date('1'), 'YEAR(created)' => date('Y')])->count());
    $this->set('february', $this->Treatments->find()->where(['MONTH(created)' => date('2'), 'YEAR(created)' => date('Y')])->count());
    $this->set('march', $this->Treatments->find()->where(['MONTH(created)' => date('3'), 'YEAR(created)' => date('Y')])->count());
    $this->set('april', $this->Treatments->find()->where(['MONTH(created)' => date('4'), 'YEAR(created)' => date('Y')])->count());
    $this->set('may', $this->Treatments->find()->where(['MONTH(created)' => date('5'), 'YEAR(created)' => date('Y')])->count());
    $this->set('jun', $this->Treatments->find()->where(['MONTH(created)' => date('6'), 'YEAR(created)' => date('Y')])->count());
    $this->set('july', $this->Treatments->find()->where(['MONTH(created)' => date('7'), 'YEAR(created)' => date('Y')])->count());
    $this->set('august', $this->Treatments->find()->where(['MONTH(created)' => date('8'), 'YEAR(created)' => date('Y')])->count());
    $this->set('september', $this->Treatments->find()->where(['MONTH(created)' => date('9'), 'YEAR(created)' => date('Y')])->count());
    $this->set('october', $this->Treatments->find()->where(['MONTH(created)' => date('10'), 'YEAR(created)' => date('Y')])->count());
    $this->set('november', $this->Treatments->find()->where(['MONTH(created)' => date('11'), 'YEAR(created)' => date('Y')])->count());
    $this->set('december', $this->Treatments->find()->where(['MONTH(created)' => date('12'), 'YEAR(created)' => date('Y')])->count());

    // ==========================
    // REPORT CHART (your existing code)
    // ==========================
    $query2 = $this->Treatments->find();

    $expectedMonths = [];
    for ($i = 11; $i >= 0; $i--) {
        $expectedMonths[] = date('M-Y', strtotime("-$i months"));
    }

    $query2->select([
        'count' => $query2->func()->count('*'),
        'date' => $query2->func()->date_format(['created' => 'identifier', "%b-%Y"]),
        'month' => 'MONTH(created)',
        'year' => 'YEAR(created)'
    ])
        ->where([
            'created >=' => date('Y-m-01', strtotime('-11 months')),
            'created <=' => date('Y-m-t')
        ])
        ->groupBy(['year', 'month'])
        ->orderBy(['year' => 'ASC', 'month' => 'ASC']);

    $results = $query2->all()->toArray();

    $totalByMonth = [];
    foreach ($expectedMonths as $expectedMonth) {
        $count = 0;
        foreach ($results as $result) {
            if ($expectedMonth === $result->date) {
                $count = $result->count;
                break;
            }
        }

        $totalByMonth[] = [
            'month' => $expectedMonth,
            'count' => $count
        ];
    }

    $this->set([
        'results' => $totalByMonth,
        '_serialize' => ['results']
    ]);

    $totalByMonthJson = json_encode($totalByMonth);
    $dataArray = json_decode($totalByMonthJson, true);

    $monthArray = [];
    $countArray = [];
    foreach ($dataArray as $data) {
        $monthArray[] = $data['month'];
        $countArray[] = $data['count'];
    }

    $this->set(compact('treatments', 'monthArray', 'countArray'));
}

    /**
     * View method
     *
     * @param string|null $id Treatment id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
		$this->set('title', 'Treatments Details');
        $treatment = $this->Treatments->get($id, contain: ['Patients', 'Doctors']);
        $this->set(compact('treatment'));

        $this->set(compact('treatment'));
    }

    
public function pdf($id = null)
{

    $this->viewBuilder()->enableAutoLayout(false);
    $treatment = $this->Treatments->get($id, [
        'contain' => ['Patients', 'Doctors'] 
    ]);


    $this->viewBuilder()->setClassName('CakePdf.Pdf');

    $this->viewBuilder()->setOption('pdfConfig', [
        'orientation' => 'portrait',
        'download' => true,
        'filename' => 'MedicalCert_' . $id . '.pdf'
    ]);

    // Send data to template
    $this->set(compact('treatment'));
}


    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
		$this->set('title', 'New Treatments');
		EventManager::instance()->on('AuditStash.beforeLog', function ($event, array $logs) {
			foreach ($logs as $log) {
				$log->setMetaInfo($log->getMetaInfo() + ['a_name' => 'Add']);
				$log->setMetaInfo($log->getMetaInfo() + ['c_name' => 'Treatments']);
				$log->setMetaInfo($log->getMetaInfo() + ['ip' => $this->request->clientIp()]);
				$log->setMetaInfo($log->getMetaInfo() + ['url' => Router::url(null, true)]);
				$log->setMetaInfo($log->getMetaInfo() + ['slug' => $this->Authentication->getIdentity('slug')->getIdentifier('slug')]);
			}
		});
        $treatment = $this->Treatments->newEmptyEntity();
        if ($this->request->is('post')) {
            $treatment = $this->Treatments->patchEntity($treatment, $this->request->getData());
            if ($this->Treatments->save($treatment)) {
                $this->Flash->success(__('The treatment has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The treatment could not be saved. Please, try again.'));
        }
        $patients = $this->Treatments->Patients->find('list', ['limit' => 200])->all();
        $doctors = $this->Treatments->Doctors->find('list', ['limit' => 200])->all();
        $this->set(compact('treatment', 'patients', 'doctors'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Treatment id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
		$this->set('title', 'Treatments Edit');
		EventManager::instance()->on('AuditStash.beforeLog', function ($event, array $logs) {
			foreach ($logs as $log) {
				$log->setMetaInfo($log->getMetaInfo() + ['a_name' => 'Edit']);
				$log->setMetaInfo($log->getMetaInfo() + ['c_name' => 'Treatments']);
				$log->setMetaInfo($log->getMetaInfo() + ['ip' => $this->request->clientIp()]);
				$log->setMetaInfo($log->getMetaInfo() + ['url' => Router::url(null, true)]);
				$log->setMetaInfo($log->getMetaInfo() + ['slug' => $this->Authentication->getIdentity('slug')->getIdentifier('slug')]);
			}
		});
        $treatment = $this->Treatments->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $treatment = $this->Treatments->patchEntity($treatment, $this->request->getData());
            if ($this->Treatments->save($treatment)) {
                $this->Flash->success(__('The treatment has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The treatment could not be saved. Please, try again.'));
        }
		$patients = $this->Treatments->Patients->find('list', limit: 200)->all();
		$doctors = $this->Treatments->Doctors->find('list', limit: 200)->all();
        $this->set(compact('treatment', 'patients', 'doctors'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Treatment id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
		EventManager::instance()->on('AuditStash.beforeLog', function ($event, array $logs) {
			foreach ($logs as $log) {
				$log->setMetaInfo($log->getMetaInfo() + ['a_name' => 'Delete']);
				$log->setMetaInfo($log->getMetaInfo() + ['c_name' => 'Treatments']);
				$log->setMetaInfo($log->getMetaInfo() + ['ip' => $this->request->clientIp()]);
				$log->setMetaInfo($log->getMetaInfo() + ['url' => Router::url(null, true)]);
				$log->setMetaInfo($log->getMetaInfo() + ['slug' => $this->Authentication->getIdentity('slug')->getIdentifier('slug')]);
			}
		});
        $this->request->allowMethod(['post', 'delete']);
        $treatment = $this->Treatments->get($id);
        if ($this->Treatments->delete($treatment)) {
            $this->Flash->success(__('The treatment has been deleted.'));
        } else {
            $this->Flash->error(__('The treatment could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
	
	public function archived($id = null)
    {
		$this->set('title', 'Treatments Edit');
		EventManager::instance()->on('AuditStash.beforeLog', function ($event, array $logs) {
			foreach ($logs as $log) {
				$log->setMetaInfo($log->getMetaInfo() + ['a_name' => 'Archived']);
				$log->setMetaInfo($log->getMetaInfo() + ['c_name' => 'Treatments']);
				$log->setMetaInfo($log->getMetaInfo() + ['ip' => $this->request->clientIp()]);
				$log->setMetaInfo($log->getMetaInfo() + ['url' => Router::url(null, true)]);
				$log->setMetaInfo($log->getMetaInfo() + ['slug' => $this->Authentication->getIdentity('slug')->getIdentifier('slug')]);
			}
		});
        $treatment = $this->Treatments->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $treatment = $this->Treatments->patchEntity($treatment, $this->request->getData());
			$treatment->status = 2; //archived
            if ($this->Treatments->save($treatment)) {
                $this->Flash->success(__('The treatment has been archived.'));

				return $this->redirect($this->referer());
            }
            $this->Flash->error(__('The treatment could not be archived. Please, try again.'));
        }
        $this->set(compact('treatment'));
    }
}
