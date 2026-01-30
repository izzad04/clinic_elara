<?php
echo $this->Html->css('https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css');
echo $this->Html->css('login');
$this->layout = 'login';
?>

<div class="login-page">

    <div class="card rounded-4 p-4 p-md-5 login-card">

        <!-- Logo / Clinic Name -->
        <div class="text-center mb-4">
            <?= $this->Html->image('logo.png', [
                'alt' => 'Elara Clinic Logo',
                'class' => 'img-fluid mb-2',
                'style' => 'max-height:80px;'
            ]) ?>

            <h2 class="fw-bold text-pink mb-1">Elara Clinic</h2>
            <p class="text-muted" style="font-size:0.95rem;">
                Welcome back! Please login to continue
            </p>
        </div>

        <!-- Login Form -->
        <?= $this->Form->create() ?>

        <div class="mb-3">
            <?= $this->Form->control('email', [
                'label' => false,
                'required' => true,
                'class' => 'form-control form-control-lg rounded-pill',
                'placeholder' => 'Email Address',
                'autocomplete' => 'off'
            ]) ?>
        </div>

        <div class="mb-3">
            <?= $this->Form->control('password', [
                'label' => false,
                'required' => true,
                'class' => 'form-control form-control-lg rounded-pill',
                'placeholder' => 'Password'
            ]) ?>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <?= $this->Form->button('Reset', [
                'type' => 'reset',
                'class' => 'btn btn-outline-danger btn-sm rounded-pill'
            ]) ?>

            <?= $this->Form->button('Login', [
                'type' => 'submit',
                'class' => 'btn btn-pink btn-sm rounded-pill text-white'
            ]) ?>
        </div>

        <?= $this->Form->end() ?>

        <!-- Links -->
        <div class="text-center mb-3" style="font-size:0.85rem;">
            <?= $this->Html->link('Register', ['action' => 'registration']) ?> |
            <?= $this->Html->link('Forgot Password', ['action' => 'forgotPassword']) ?>
        </div>

        <hr class="my-1">

        <p class="text-center small text-muted mt-3">
            &copy; <?= date('Y') ?> Elara Clinic. All rights reserved.
        </p>
    </div>
</div>

    <!-- Background Overlay -->
    <div class="login-bg-overlay"></div>
</div>