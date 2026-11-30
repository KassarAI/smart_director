<nav v-if="paging && paging.pageCount > 1" class="admin-pagination" aria-label="<?= __('pagination') ?>">
    <button type="button" class="btn btn-light btn-sm" @click="goPage(paging.page - 1)" :disabled="paging.page <= 1">
        <i class="bi bi-chevron-left"></i>
    </button>
    <button
        type="button"
        class="btn btn-sm"
        v-for="page in pager(paging.pageCount, paging.page)"
        :key="'page-' + page"
        :class="page === paging.page ? 'btn-primary' : 'btn-light'"
        @click="goPage(page)">
        {{ page }}
    </button>
    <button type="button" class="btn btn-light btn-sm" @click="goPage(paging.page + 1)" :disabled="paging.page >= paging.pageCount">
        <i class="bi bi-chevron-right"></i>
    </button>
</nav>
