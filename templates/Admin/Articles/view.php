<?php
$fields = ['id', 'language_id', 'category_id', 'user_id', 'article_title', 'article_body', 'article_photo', 'article_tags', 'seo_keywords', 'seo_desc', 'stat_created', 'stat_views', 'stat_shares', 'rec_state'];
$ctrl = $this->request->getParam('controller');
?>

<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3><?= __('view_' . $ctrl . '_rec') ?></h3>
            </div>
        </div>

        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12  ">

                <div class="row">

                    <div class="col-md-12 col-sm-12">
                        <div class="x_panel">

                            <div class="view_page">
                                <table class="table table-striped table-hover">
                                    <?php foreach ($fields as $field) : ?>
                                        <tr>
                                            <th><?= __($field) ?></th>
                                            <td><?= $this->Do->DtSetter($rec->$field, $field) ?></td>
                                        </tr>
                                    <?php endforeach ?>
                                </table>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
            <div class="col-md-12 col-sm-12 text-cetner">
                <?php 
                    foreach($this->Do->get('langs') as $k=>$lng){
                        if($rec->language_id != $k){
                            echo $this->Form->postLink(' '.__('duplicate').' '.__($lng), 
                                ["action"=>"duplicate", $rec->id, "l"=>$lng], 
                                ["class"=>"btn btn-danger bi bi-file-earmark-texts-o", "confirm"=>__("duplicate?")]);
                        }
                    }
                ?>
            </div>
        </div>
    </div>
</div>