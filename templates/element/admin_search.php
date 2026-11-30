<div class="search-bar">
    <?php if (!empty($keyword)): ?>
        <?= $this->Form->control('keyword', [
            'label' => false,
            'type' => 'text',
            'class' => 'form-control',
            'v-model' => 'search.' . $module . '.' . ($keyword['col'] ?? 'company_name'),
            'placeholder' => $keyword['placeholder'] ?? __('Search...'),
            '@keyup.enter' => "doSearch('$module')",
        ]) ?>
    <?php endif; ?>

    <?php if (!empty($filters)): ?>
        <?php foreach ($filters as $filter): ?>
            <?= $this->Form->control($filter['col'] ?? 'filter', [
                'label' => false,
                'options' => $filter['options'] ?? [],
                'type' => 'select',
                'class' => 'form-control',
                'v-model' => 'search.' . $module . '.' . ($filter['col'] ?? 'rec_state'),
                'empty' => $filter['empty'] ?? __('Select'),
                '@change' => "doSearch('$module')",
                'style' => $filter['style'] ?? 'max-width:160px',
            ]) ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <button class="btn btn-light" @click="doSearch('<?= $module ?>')">
        <i class="bi bi-search"></i> <?= __('Search') ?>
    </button>
</div>
