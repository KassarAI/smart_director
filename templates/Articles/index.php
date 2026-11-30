<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="m-0"><i class="bi bi-journal-text"></i> <?= __('Articles Management') ?></h2>
</div>

<!-- Search & Actions Section -->
<div class="card mb-4 stop-border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="flex-grow-1">
                <?= $this->element('admin_search', [
                    'module' => 'article',
                    'keyword' => ['col' => 'article_title', 'placeholder' => __('Search articles...')],
                    'filters' => [
                        [
                            'col' => 'language_id',
                            'model' => 'filterLang',
                            'options' => $langs,
                            'empty' => __('All Languages'),
                        ],
                        [
                            'col' => 'rec_state',
                            'model' => 'filterState',
                            'options' => $this->Do->get('rec_state'),
                            'empty' => __('All Status'),
                        ]
                    ]
                ]) ?>
            </div>

        </div>
    </div>
</div>

<!-- Data List -->
<div class="admin-card stop-border-0 shadow-sm">
    <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary"></div>
    </div>
    <div v-else class="data-list">
        <!-- Header -->
        <div class="myrow hideMob">
            <div class="row align-items-center">
                <div class="col-sm-1 sortable-col" @click="doSort('article', 'id')">
                    <small class="text-xs text-muted">#id</small>
                    <i :class="'bi bi-sort-' + (paging.articles.direction === 'asc' ? 'down' : 'up') + ' active-sort'" v-if="paging.articles.sort === 'id'"></i>
                    <i class="bi bi-arrow-down-up text-muted sort-icon" v-else></i>
                </div>
                <div class="col-sm-3 sortable-col" @click="doSort('article', 'article_title')">
                    <?= __('Title') ?>
                    <i :class="'bi bi-sort-' + (paging.articles.direction === 'asc' ? 'down' : 'up') + ' active-sort'" v-if="paging.articles.sort === 'article_title'"></i>
                    <i class="bi bi-arrow-down-up text-muted sort-icon" v-else></i>
                </div>
                <div class="col-sm-2">
                    <?= __('Company') ?>
                </div>
                <div class="col-sm-1">
                    <?= __('Photo') ?>
                </div>
                <div class="col-sm-2 sortable-col" @click="doSort('article', 'stat_created')">
                    <?= __('Created') ?>
                    <i :class="'bi bi-sort-' + (paging.articles.direction === 'asc' ? 'down' : 'up') + ' active-sort'" v-if="paging.articles.sort === 'stat_created'"></i>
                    <i class="bi bi-arrow-down-up text-muted sort-icon" v-else></i>
                </div>
                <div class="col-sm-1 sortable-col" @click="doSort('article', 'rec_state')">
                    <?= __('Status') ?>
                    <i :class="'bi bi-sort-' + (paging.articles.direction === 'asc' ? 'down' : 'up') + ' active-sort'" v-if="paging.articles.sort === 'rec_state'"></i>
                    <i class="bi bi-arrow-down-up text-muted sort-icon" v-else></i>
                </div>
                <div class="col-sm-2 text-lg-end"><?= __('Actions') ?></div>
            </div>
        </div>

        <!-- Rows -->
        <div v-for="item in list.articles" :key="item.id" class="myrow">
            <div class="row align-items-center">
                <div class="col-sm-1">
                    <small class="text-xs text-muted">#{{ item.id }}</small>
                </div>
                <div class="col-sm-3">
                    <div class="col-4 title hideWeb"><?= __('Title') ?></div>
                    <div class="col-8 col-lg-12">
                        <div class="fw-600 text-primary">{{ item.article_title }}</div>
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="col-4 title hideWeb"><?= __('Company') ?></div>
                    <div class="col-8 col-lg-12 text-sm text-muted">
                        {{ item.company ? item.company.company_name : '-' }}
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="col-4 title hideWeb"><?= __('Photo') ?></div>
                    <div class="col-8 col-lg-12">
                        <img v-if="item.article_photo && item.article_photo.startsWith('data:')" :src="item.article_photo" class="img-fluid rounded border">
                        <img v-else-if="item.article_photo" :src="'<?= $this->Url->build('/img/articles_photos/thumb/') ?>' + item.article_photo" class="img-fluid rounded border">
                        <img v-else src="<?= $this->Url->build('/img/no-image.png') ?>" class="img-fluid rounded border">
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="col-4 title hideWeb"><?= __('Created') ?></div>
                    <div class="col-8 col-lg-12 text-sm text-muted">
                        {{ item.stat_created }}
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="col-4 title hideWeb"><?= __('Status') ?></div>
                    <div class="col-8 col-lg-12">
                        <span :class="'badge ' + (item.rec_state == 1 ? 'badge-success' : 'badge-warning')">
                            <i :class="'bi ' + (item.rec_state == 1 ? 'bi-check-circle' : 'bi-x-circle')"></i>
                            {{ stateLabels[item.rec_state] || item.rec_state }}
                        </span>
                    </div>
                </div>
                <div class="col-sm-2 text-lg-end">
                    <div class="row-actions justify-content-start justify-content-lg-end">

                        <a :href="'<?= $this->Url->build('/article/') ?>' + item.id + '/' + slugify(item.article_title)" class="mx-1 btn btn-info btn-sm btn-icon text-white" target="_blank">
                            <i class="bi bi-eye"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="list.articles.length === 0" class="text-center py-5 text-muted italic">
            <?= __('No records found') ?>
        </div>
    </div>
    <div class="card-footer bg-white stop-border-0">
        <?= $this->element('admin_paginator', ['module' => 'Article']) ?>
    </div>
</div>


<?php $this->Html->scriptBlock("
    $(document).ready(function() {
        vm.doRequest('article', {list: 1});
    });
", ['block' => true]); ?>


