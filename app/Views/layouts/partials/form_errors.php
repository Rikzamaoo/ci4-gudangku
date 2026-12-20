<?php $errors = session()->getFlashdata('errors'); ?>
<?php if (! empty($errors) && is_array($errors)): ?>
<div class="alert gk-alert gk-alert-danger gk-shake mb-4" role="alert">
    <div class="d-flex align-items-start gap-2">
        <i class="bi bi-exclamation-octagon-fill flex-shrink-0 mt-1" aria-hidden="true"></i>
        <div>
            <div class="fw-semibold mb-1">Periksa kembali data yang dimasukkan:</div>
            <ul class="mb-0 ps-3 small">
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php endif; ?>
