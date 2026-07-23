<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

function themeConfig($form) {
    $commentsSwitch = new Typecho_Widget_Helper_Form_Element_Radio(
        'commentsSwitch',
        array('on' => _t('开启'), 'off' => _t('关闭')),
        'on',
        _t('评论功能'),
        _t('全局评论开关。关闭后所有文章和页面均不显示评论区。')
    );
    $form->addInput($commentsSwitch);

    $signature = new Typecho_Widget_Helper_Form_Element_Text(
        'signature', NULL, NULL,
        _t('自定义签名'),
        _t('显示在页面底部的一行签名。留空则不显示。')
    );
    $form->addInput($signature);

    $icp = new Typecho_Widget_Helper_Form_Element_Text(
        'icp', NULL, NULL,
        _t('ICP 备案号'),
        _t('显示在页面底部，链接到工信部备案查询网站。例如：京ICP备12345678号-1。留空则不显示。')
    );
    $form->addInput($icp);

    $policeIcp = new Typecho_Widget_Helper_Form_Element_Text(
        'policeIcp', NULL, NULL,
        _t('公安备案号'),
        _t('显示在页面底部，链接到公安部备案查询网站。例如：京公网安备 11010802012345号。留空则不显示。')
    );
    $form->addInput($policeIcp);
}

/**
 * 自定义评论列表渲染（Typecho 在 listComments 时回调此函数）
 */
function threadedComments($comments, $options) {
    $isAuthor = $comments->authorId && $comments->authorId == $comments->ownerId;
    ?>
    <li id="li-<?php $comments->theId(); ?>" class="comment<?php if ($comments->levels > 0) echo ' comment-child'; ?>">
        <div class="comment-body<?php if ($isAuthor) echo ' comment-by-author'; ?>" id="<?php $comments->theId(); ?>">
            <div class="comment-avatar"><?php $comments->gravatar('48', ''); ?></div>
            <div class="comment-main">
                <div class="comment-head">
                    <cite class="comment-name"><?php $comments->author(); ?></cite>
                    <?php if ($isAuthor): ?><span class="comment-badge"><?php _e('作者'); ?></span><?php endif; ?>
                    <time class="comment-date"><?php $comments->date(); ?></time>
                </div>
                <div class="comment-text"><?php $comments->content(); ?></div>
                <div class="comment-actions"><?php $comments->reply(_t('回复')); ?></div>
            </div>
        </div>
        <?php if ($comments->children): ?>
        <ol class="comment-children">
            <?php $comments->threadedComments($options); ?>
        </ol>
        <?php endif; ?>
    </li>
    <?php
}
