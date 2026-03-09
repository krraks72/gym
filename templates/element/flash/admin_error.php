<?php
/**
 * @var \App\View\AppView $this
 * @var array $params
 * @var string $message
 */
if (!isset($params['escape']) || $params['escape'] !== false) {
    $message = h($message);
}
?>

<div class="alert alert-danger alert-dismissible" style="box-shadow: none !important;">
    <button type="button" class="close p-0" data-dismiss="alert">&times;</button>
    <?= $message ?>
</div>
