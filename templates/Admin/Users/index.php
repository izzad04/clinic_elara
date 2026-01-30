<?php

use Cake\Routing\Router;

echo $this->Html->css('appointment_admin'); // sidebar/top header style
echo $this->Html->css('jquery.datetimepicker.min.css');
echo $this->Html->script('jquery.datetimepicker.full.js');
echo $this->Html->script('https://cdn.jsdelivr.net/npm/apexcharts');
echo $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js');
echo $this->Html->script('bootstrapModal', ['block' => 'scriptBottom']);

$c_name = $this->request->getParam('controller');

$isSearch = !empty($_isSearch);

?>

<!-- FONT AWESOME CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
      integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
      crossorigin="anonymous" referrerpolicy="no-referrer" />

<style>
/* Make right search card nicer */
.search-card .card-title{
    font-weight: 800;
    margin-bottom: 0;
}
.search-card .form-control,
.search-card .form-select{
    border-radius: 10px;
}
.search-card .btn{
    border-radius: 10px;
    font-weight: 700;
}
</style>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar" id="sidebar">
        <div class="text-center py-4 border-bottom">
            <div class="sidebar-logo mx-auto mb-3" style="width: 120px; height: 120px;">
                <?= $this->Html->image('logo.png', [
                    'alt' => 'Elara Clinic Logo',
                    'class' => 'logo-img'
                ]) ?>
            </div>
            <h5 class="fw-bold text-primary m-0 mb-1">Elara Clinic</h5>
            <small class="text-muted">Admin Panel</small>

            <button class="btn btn-sm btn-outline-secondary d-md-none mt-3" id="closeSidebar" type="button">
                <i class="bi bi-x-lg"></i> Close
            </button>
        </div>

        <ul class="nav flex-column gap-2 mt-3">
            <li><?= $this->Html->link('<i class="bi bi-speedometer2"></i> Dashboard',
                ['prefix'=>'Admin','controller'=>'Dashboards','action'=>'index'],
                ['escape'=>false,'class'=>'nav-link']) ?></li>

            <li><?= $this->Html->link('<i class="bi bi-calendar-check"></i> Appointments',
                ['prefix'=>'Admin','controller'=>'Appointments','action'=>'index'],
                ['escape'=>false,'class'=>'nav-link']) ?></li>

            <li><?= $this->Html->link('<i class="bi bi-person-badge"></i> Doctors',
                ['prefix'=>'Admin','controller'=>'Doctors','action'=>'index'],
                ['escape'=>false,'class'=>'nav-link']) ?></li>

            <li><?= $this->Html->link('<i class="bi bi-people"></i> Patients',
                ['prefix'=>'Admin','controller'=>'Patients','action'=>'index'],
                ['escape'=>false,'class'=>'nav-link']) ?></li>

            <li><?= $this->Html->link('<i class="bi bi-clipboard-pulse"></i> Treatments',
                ['prefix'=>'Admin','controller'=>'Treatments','action'=>'index'],
                ['escape'=>false,'class'=>'nav-link']) ?></li>

            <li><?= $this->Html->link('<i class="bi bi-person-lines-fill"></i> Users',
                ['prefix'=>'Admin','controller'=>'Users','action'=>'index'],
                ['escape'=>false,'class'=>'nav-link active']) ?></li>

            <hr class="my-3">

            <li><?= $this->Html->link('<i class="bi bi-box-arrow-right"></i> Logout',
                ['controller'=>'Users','action'=>'logout'],
                ['escape'=>false,'class'=>'nav-link text-danger fw-bold']) ?></li>
        </ul>

        <div class="sidebar-footer mt-auto pt-4">
            <small class="text-muted d-block text-center">© <?= date('Y') ?> Elara Clinic</small>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main-content">

        <!-- HEADER -->
        <header class="top-header">
            <div class="d-flex align-items-center gap-3">
                <span class="toggle-btn" id="toggleSidebar" title="Toggle Sidebar">
                    <i class="bi bi-list fs-4"></i>
                </span>
                <div>
                    <h5 class="m-0 d-none d-md-block">Users Management</h5>
                    <h5 class="m-0 d-md-none">Users</h5>
                </div>
            </div>

            <div class="d-flex gap-2">
                <?= $this->Html->link(
                    '<i class="bi bi-person-plus-fill me-2"></i> Register User',
                    ['action' => 'registration'],
                    ['class' => 'btn btn-outline-light btn-sm', 'escape' => false, 'escapeTitle' => false]
                ) ?>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="content-area">

            <div class="row g-3">
                <!-- LEFT (tabs + table/report/export) -->
                <div class="col-md-9">

                    <div class="nav-align-top mb-4">
                        <ul class="nav nav-tabs nav-fill border-bottom mb-4" role="tablist">
                            <li class="nav-item">
                                <button type="button" class="nav-link active" role="tab"
                                        data-bs-toggle="tab" data-bs-target="#navs-top-list"
                                        aria-controls="navs-top-list" aria-selected="true">
                                    <i class="fa-solid fa-bars-staggered me-2"></i> List
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link" role="tab"
                                        data-bs-toggle="tab" data-bs-target="#navs-top-report"
                                        aria-controls="navs-top-report" aria-selected="false">
                                    <i class="fa-solid fa-chart-line me-2"></i> Report
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link" role="tab"
                                        data-bs-toggle="tab" data-bs-target="#navs-top-export"
                                        aria-controls="navs-top-export" aria-selected="false">
                                    <i class="fa-solid fa-download me-2"></i> Export
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content px-0">

                        <!-- LIST -->
                        <div class="tab-pane fade active show" id="navs-top-list" role="tabpanel">
                            <div class="card bg-body-tertiary border-0 shadow mb-4">
                                <div class="card-body">

                                    <div class="table-responsive">
                                        <table class="table table-sm table-border mb-0 table_transparent table-hover">
                                            <tr>
                                                <td>#</td>
                                                <td></td>
                                                <td><?= $this->Paginator->sort('user_group_id', 'Group') ?></td>
                                                <td><?= $this->Paginator->sort('fullname') ?></td>
                                                <td><?= $this->Paginator->sort('email') ?></td>
                                                <td class="text-center"><?= $this->Paginator->sort('status') ?></td>
                                                <td class="text-center"><?= __('Actions') ?></td>
                                            </tr>

                                            <?php
                                            $page = (int)$this->Paginator->counter('{{page}}');
                                            $limit = 10;
                                            $counter = ($page * $limit) - $limit + 1;
                                            ?>

                                            <?php foreach ($users as $user) : ?>
                                                <tr>
                                                    <td><?= $counter++ ?></td>

                                                    <td>
                                                        <?php
                                                        if ($user->avatar != NULL) {
                                                            echo $this->Html->image('../files/Users/avatar/' . $user->slug . '/' . $user->avatar, [
                                                                'class' => 'd-block rounded-circle shadow',
                                                                'width' => '40px',
                                                                'height' => '40px'
                                                            ]);
                                                        } else {
                                                            echo $this->Html->image('blank_profile.png', [
                                                                'class' => 'd-block rounded-circle shadow',
                                                                'width' => '40px',
                                                                'height' => '40px'
                                                            ]);
                                                        }
                                                        ?>
                                                    </td>

                                                    <td><?= $user->has('user_group')
                                                            ? $this->Html->link($user->user_group->name, ['controller' => 'UserGroups', 'action' => 'view', $user->user_group->id])
                                                            : '' ?></td>

                                                    <td><?= h($user->fullname) ?></td>
                                                    <td><?= h($user->email) ?></td>

                                                    <td class="text-center">
                                                        <?php
                                                        if ($user->status == 1) echo '<span class="badge bg-success">Active</span>';
                                                        elseif ($user->status == 0) echo '<span class="badge bg-danger">Disabled</span>';
                                                        else echo '<span class="badge bg-secondary">Archived</span>';
                                                        ?>
                                                    </td>

                                                    <td class="actions text-center">
                                                        <div class="btn-group shadow" role="group" aria-label="Actions">
                                                            <?= $this->Html->link(__('<i class="far fa-folder-open"></i>'),
                                                                ['action' => 'profile', $user->slug],
                                                                ['class' => 'btn btn-outline-success btn-xs', 'escapeTitle' => false]
                                                            ) ?>

                                                            <?php $this->Form->setTemplates([
                                                                'confirmJs' => 'addToModal("{{formName}}"); return false;'
                                                            ]); ?>

                                                            <?= $this->Form->postLink(
                                                                __('<i class="fa-regular fa-trash-can"></i>'),
                                                                ['action' => 'delete', $user->id],
                                                                [
                                                                    'confirm' => __('Are you sure you want to delete user: "{0}"?', $user->fullname),
                                                                    'title' => __('Delete'),
                                                                    'class' => 'btn btn-outline-danger btn-xs',
                                                                    'escapeTitle' => false,
                                                                    'data-bs-toggle' => "modal",
                                                                    'data-bs-target' => "#bootstrapModal"
                                                                ]
                                                            ) ?>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </table>
                                    </div>

                                    <div aria-label="Page navigation" class="mt-3 px-2">
                                        <ul class="pagination justify-content-end flex-wrap">
                                            <?= $this->Paginator->first('<< ' . __('First')) ?>
                                            <?= $this->Paginator->prev('< ' . __('Previous')) ?>
                                            <?= $this->Paginator->numbers(['before' => '', 'after' => '']) ?>
                                            <?= $this->Paginator->next(__('Next') . ' >') ?>
                                            <?= $this->Paginator->last(__('Last') . ' >>') ?>
                                        </ul>
                                        <div class="text-end">
                                            <?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} article(s) out of {{count}} total')) ?>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- REPORT -->
                        <div class="tab-pane fade" id="navs-top-report" role="tabpanel">
                            <div class="row pb-3">
                                <div class="col-md-4">
                                    <div class="stat_card card-1 bg-body-tertiary border-0 shadow">
                                        <h3><?= $total_users; ?></h3>
                                        <p>Total Users</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="stat_card card-2 bg-body-tertiary border-0 shadow">
                                        <h3><?= $total_users_active; ?></h3>
                                        <p>Active Users</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="stat_card card-3 bg-body-tertiary border-0 shadow">
                                        <h3><?= $total_users_archived; ?></h3>
                                        <p>Archived Users</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card bg-body-tertiary border-0 shadow mb-4">
                                        <div class="card-body">
                                            <div class="card-title mb-0">User (Monthly)</div>
                                            <div class="tricolor_line mb-3"></div>
                                            <div class="chart-container" style="position: relative;">
                                                <canvas id="monthly_registered"></canvas>
                                            </div>
                                            <script>
                                                const ctx = document.getElementById('monthly_registered');
                                                new Chart(ctx, {
                                                    type: 'bar',
                                                    data: {
                                                        labels: <?= json_encode($monthArray); ?>,
                                                        datasets: [{
                                                            label: '# of User(s)',
                                                            data: <?= json_encode($countArray); ?>,
                                                            backgroundColor: 'rgba(165, 56, 96, 0.2)',
                                                            borderColor: 'rgba(165, 56, 96, 1)',
                                                            borderWidth: 1
                                                        }]
                                                    },
                                                    options: {
                                                        scales: { y: { beginAtZero: true } },
                                                        plugins: { legend: { display: false } }
                                                    }
                                                });
                                            </script>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="card bg-body-tertiary border-0 shadow mb-4">
                                        <div class="card-body">
                                            <div class="card-title mb-0">User by Status</div>
                                            <div class="tricolor_line mb-3"></div>
                                            <div class="chart-container" style="position: relative;">
                                                <canvas id="status"></canvas>
                                            </div>
                                            <script>
                                                const ctx_2 = document.getElementById('status');
                                                new Chart(ctx_2, {
                                                    type: 'bar',
                                                    data: {
                                                        labels: ['Active', 'Disabled', 'Archived'],
                                                        datasets: [{
                                                            label: '# of User(s)',
                                                            data: [<?= json_encode($total_users_active); ?>, <?= json_encode($total_users_disabled); ?>, <?= json_encode($total_users_archived); ?>],
                                                            backgroundColor: [
                                                                'rgba(25, 135, 84, 0.25)',
                                                                'rgba(220, 53, 69, 0.25)',
                                                                'rgba(108, 117, 125, 0.25)'
                                                            ],
                                                            borderColor: [
                                                                'rgba(25, 135, 84, 1)',
                                                                'rgba(220, 53, 69, 1)',
                                                                'rgba(108, 117, 125, 1)'
                                                            ],
                                                            borderWidth: 1
                                                        }]
                                                    },
                                                    options: {
                                                        scales: { y: { beginAtZero: true } },
                                                        plugins: { legend: { display: false } }
                                                    }
                                                });
                                            </script>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- EXPORT -->
                        <div class="tab-pane fade" id="navs-top-export" role="tabpanel">
                            <?php
                                $domain  = Router::url("/", true);
                                $sub     = 'admin/users';
                                $combine = $domain . $sub;
                            ?>
                            <div class="row pb-3">
                                <div class="col-md-3 mb-2">
                                    <a href="<?= $combine; ?>/csv" class="kosong">
                                        <div class="card bg-body-tertiary border-0 shadow">
                                            <div class="card-body">
                                                <div class="row mx-0">
                                                    <div class="col-5 text-center mt-3 mb-3">
                                                        <i class="fa-solid fa-file-csv fa-2x text-primary"></i>
                                                    </div>
                                                    <div class="col-7 text-end m-auto">
                                                        <div class="fs-4 fw-bold">CSV</div>
                                                        <div class="small-text">Download</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-md-3 mb-2">
                                    <a href="<?= $combine; ?>/json" class="kosong" target="_blank">
                                        <div class="card bg-body-tertiary border-0 shadow">
                                            <div class="card-body">
                                                <div class="row mx-0">
                                                    <div class="col-5 text-center mt-3 mb-3">
                                                        <i class="fa-solid fa-braille fa-2x text-warning"></i>
                                                    </div>
                                                    <div class="col-7 text-end m-auto">
                                                        <div class="fs-4 fw-bold">JSON</div>
                                                        <div class="small-text">Download</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-md-3 mb-2">
                                    <a href="<?= $combine; ?>/pdfList" class="kosong">
                                        <div class="card bg-body-tertiary border-0 shadow">
                                            <div class="card-body">
                                                <div class="row mx-0">
                                                    <div class="col-5 text-center mt-3 mb-3">
                                                        <i class="fa-regular fa-file-pdf fa-2x text-danger"></i>
                                                    </div>
                                                    <div class="col-7 text-end m-auto">
                                                        <div class="fs-4 fw-bold">PDF</div>
                                                        <div class="small-text">Download</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div><!-- /.tab-content -->
                </div><!-- /.col-md-9 -->

                <!-- RIGHT (SEARCH CARD - layout asal) -->
                <div class="col-md-3">
                    <div class="card bg-body-tertiary border-0 shadow mb-4 search-card">
                        <div class="card-body text-body-secondary">
                            <div class="card-title">Search</div>
                            <div class="tricolor_line mb-3"></div>

                            <?= $this->Form->create(null, [
                                'valueSources' => 'query',
                                'url' => ['prefix'=>'Admin','controller' => 'Users', 'action' => 'index'],
                                'type' => 'get'
                            ]); ?>

                            <fieldset>
                                <?= $this->Form->control('fullname', [
                                    'required' => false,
                                    'label' => 'Full Name',
                                    'class' => 'form-control border-0',
                                    'placeholder' => 'Enter full name'
                                ]); ?>

                                <?= $this->Form->control('email', [
                                    'required' => false,
                                    'label' => 'Email',
                                    'class' => 'form-control border-0',
                                    'placeholder' => 'Enter email address'
                                ]); ?>

                                <div class="mb-3">
                                    <?= $this->Form->label('User Group/Role'); ?><br>
                                    <?php
                                    $options = ['1' => 'Admin', '2' => 'Mod', '3' => 'User'];
                                    echo $this->Form->select('user_group_id', $options, [
                                        'multiple' => 'checkbox',
                                        'class' => 'form-check-input'
                                    ]);
                                    ?>
                                </div>

                                <div class="mb-2">
                                    <?= $this->Form->label('Status'); ?><br>
                                    <?php
                                    $options = ['1' => 'Active', '0' => 'Disabled', '2' => 'Archived'];
                                    echo $this->Form->select('status', $options, [
                                        'multiple' => 'checkbox',
                                        'class' => 'form-check-input'
                                    ]);
                                    ?>
                                </div>

                                <div class="row">
                                    <div class="col-6">
                                        <?= $this->Form->control('register_from', [
                                            'class' => 'form-control form-control-sm datepicker-here border-0',
                                            'label' => 'Register From',
                                            'id' => 'register_from',
                                            'type' => 'text',
                                            'data-language' => 'en',
                                            'data-date-format' => 'Y-m-d',
                                            'required' => false,
                                            'autocomplete' => 'off',
                                            'placeholder' => 'YYYY-MM-DD'
                                        ]); ?>
                                    </div>
                                    <div class="col-6">
                                        <?= $this->Form->control('register_to', [
                                            'class' => 'form-control form-control-sm datepicker-here border-0',
                                            'label' => 'Register To',
                                            'id' => 'register_to',
                                            'type' => 'text',
                                            'data-language' => 'en',
                                            'data-date-format' => 'Y-m-d',
                                            'required' => false,
                                            'autocomplete' => 'off',
                                            'placeholder' => 'YYYY-MM-DD'
                                        ]); ?>
                                    </div>
                                </div>

                                <?= $this->Form->control('is_email_verified', [
                                    'options' => ['1' => 'Verified', '0' => 'Not Verified'],
                                    'label' => 'Email Verified',
                                    'empty' => '(Select status)',
                                    'class' => 'form-select border-0'
                                ]); ?>
                            </fieldset>

                            <div class="text-end mt-3">
                                <?php
                                if (!empty($_isSearch)) {
                                    echo $this->Html->link(
                                        __('Reset'),
                                        ['action' => 'index', '?' => array_intersect_key($this->request->getQuery(), array_flip(['sort', 'direction']))],
                                        ['class' => 'btn btn-outline-warning btn-sm']
                                    );
                                    echo '&nbsp;&nbsp;';
                                }
                                echo $this->Form->button(__('Search'), ['class' => 'btn btn-outline-primary btn-sm']);
                                ?>
                            </div>

                            <?= $this->Form->end(); ?>
                        </div>
                    </div>
                </div><!-- /.col-md-3 -->
            </div><!-- /.row -->

        </main>
    </div>
</div>

<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function () {

    // datetimepicker
    if (window.jQuery && $('#register_from').length) {
        $('#register_from').datetimepicker({
            lang: 'en',
            timepicker: false,
            format: 'Y-m-d',
            formatDate: 'Y/m/d'
        });
    }

    if (window.jQuery && $('#register_to').length) {
        $('#register_to').datetimepicker({
            lang: 'en',
            timepicker: false,
            format: 'Y-m-d',
            formatDate: 'Y/m/d'
        });
    }

    // sidebar toggle
    const toggleBtn = document.getElementById('toggleSidebar');
    const closeBtn  = document.getElementById('closeSidebar');
    const sidebar   = document.getElementById('sidebar');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('hide');
        });
    }

    if (closeBtn && sidebar) {
        closeBtn.addEventListener('click', function () {
            sidebar.classList.add('hide');
        });
    }
});
</script>

<!-- Modal -->
<div class="modal" id="bootstrapModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fa-regular fa-circle-xmark fa-6x text-danger mb-3"></i>
                <p id="confirmMessage"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="ok">OK</button>
            </div>
        </div>
    </div>
</div>
