<?php 
$listKey = $listKey ?? $module . 's';
?>
<div v-if="paging['<?= $listKey ?>']" class="text-center px-3 py-2 border-top">
    <div class="pagination">
        <button @click="goPage('<?= $module ?>', paging['<?= $listKey ?>'].page-1)" :disabled="paging['<?= $listKey ?>'].page<=1">
            <i class="bi bi-chevron-left"></i>
        </button>
        <button v-for="p in paging['<?= $listKey ?>'].pageCount" :key="p" @click="goPage('<?= $module ?>', p)" :class="{active:p===paging['<?= $listKey ?>'].page}">
            {{ p }}
        </button>
        <button @click="goPage('<?= $module ?>', paging['<?= $listKey ?>'].page+1)" :disabled="paging['<?= $listKey ?>'].page>=paging['<?= $listKey ?>'].pageCount">
            <i class="bi bi-chevron-right"></i>
        </button>
    </div>
    <div class="text-sm text-muted">
        {{ paging['<?= $listKey ?>'].count }} <?= __('records') ?> &nbsp; <?= __('Page') ?> {{ paging['<?= $listKey ?>'].page }} / {{ paging['<?= $listKey ?>'].pageCount }}
    </div>
</div>