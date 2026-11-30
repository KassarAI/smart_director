<?php
$model = $ng ?? 'rec.tags';
$placeholder = $placeholder ?? __('Tags');
?>
<input
    type="text"
    class="form-control stop-border-0 shadow-none"
    v-model="<?= h($model) ?>"
    placeholder="<?= h($placeholder) ?>">
