<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$successMessage = $_SESSION['success_msg'] ?? '';
$errorMessage = $_SESSION['error_msg'] ?? '';

unset($_SESSION['success_msg']);
unset($_SESSION['error_msg']);

?>

<?php if (!empty($successMessage)): ?>

    <div class="alert alert-success alert-dismissible fade show" role="alert">

        <i class="fa-solid fa-circle-check me-2"></i>

        <?= htmlspecialchars($successMessage) ?>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

<?php endif; ?>


<?php if (!empty($errorMessage)): ?>

    <div class="alert alert-danger alert-dismissible fade show" role="alert">

        <i class="fa-solid fa-circle-exclamation me-2"></i>

        <?= htmlspecialchars($errorMessage) ?>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

<?php endif; ?>