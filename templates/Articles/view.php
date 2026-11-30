<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h2>
            <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary btn-sm me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <?= __('Article Preview') ?>
        </h2>
        <a href="<?= $this->Url->build(['action' => 'save', $article->id]) ?>" class="btn btn-primary">
            <i class="bi bi-pencil"></i> <?= __('Edit Article') ?>
        </a>
    </div>
</div>

<div class="card stop-border-0 shadow-sm">
    <!-- Main Photo -->
    <?php if (!empty($article->article_photo)): ?>
        <?php 
            if (strpos($article->article_photo, 'data:') === 0) {
                $imgSrc = $article->article_photo;
            } else {
                $imgSrc = $this->Url->build('/img/articles_photos/' . $article->article_photo);
            }
        ?>
        <div class="card-img-top article-cover-lg" style="background-image: url('<?= $imgSrc ?>');"></div>
    <?php else: ?>
        <div class="card-img-top article-cover-placeholder">
            <i class="bi bi-image text-muted article-cover-placeholder-icon"></i>
        </div>
    <?php endif; ?>

    <div class="card-body p-5">
        <!-- Title & Meta -->
        <h1 class="mb-3 text-primary"><?= h($article->article_title) ?></h1>
        
        <div class="d-flex gap-3 mb-4 text-muted small">
            <?php if ($article->has('company')): ?>
                <span><i class="bi bi-building"></i> <?= h($article->company->company_name) ?></span>
            <?php endif; ?>
            <span><i class="bi bi-calendar3"></i> <?= h($article->stat_created) ?></span>
            <span>
                <i class="bi bi-globe"></i> 
                <?= $article->language_id == 1 ? 'العربية' : ($article->language_id == 2 ? 'English' : 'Русский') ?>
            </span>
            <span class="badge <?= $article->rec_state == 1 ? 'bg-success' : 'bg-warning' ?>">
                <?= $article->rec_state == 1 ? __('Enabled') : __('Disabled') ?>
            </span>
        </div>

        <?php if (!empty($article->seo_desc)): ?>
            <div class="alert alert-info stop-border-0 mb-4 bg-light text-dark">
                <strong><i class="bi bi-info-circle"></i> <?= __('SEO Description') ?>:</strong><br>
                <?= h($article->seo_desc) ?>
            </div>
        <?php endif; ?>

        <!-- Content -->
        <div class="article-content bg-white p-4 rounded border mb-4 article-content-body">
            <?= $article->article_body ?>
        </div>

        <!-- Tags / SEO Keywords -->
        <?php if (!empty($article->seo_keywords)): ?>
            <div class="mt-4">
                <h5 class="text-muted mb-2"><i class="bi bi-tags"></i> <?= __('Tags / Keywords') ?></h5>
                <div class="d-flex flex-wrap gap-2">
                    <?php 
                        $tags = explode(',', $article->seo_keywords);
                        foreach ($tags as $tag): 
                            $tag = trim($tag);
                            if (empty($tag)) continue;
                    ?>
                        <span class="badge bg-secondary text-white p-2"><?= h($tag) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Source Link -->
        <?php if (!empty($article->article_src)): ?>
            <div class="mt-4 pt-3 border-top">
                <a href="<?= $article->article_src ?>" target="_blank" class="text-muted text-decoration-none">
                    <i class="bi bi-link-45deg"></i> <?= __('Original Source') ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.article-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1.5rem 0;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
</style>
