<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
if ($this->options->commentsSwitch == 'off') return;
?>
<section id="comments" class="comments">
    <?php $this->comments()->to($comments); ?>

    <?php if ($comments->have()): ?>
    <h2 class="comments-title"><?php $this->commentsNum(_t('暂无评论'), _t('1 条评论'), _t('%d 条评论')); ?></h2>

    <ol class="comment-list">
        <?php $comments->listComments(); ?>
    </ol>

    <nav class="comment-pager">
        <?php $comments->pageNav('&larr; 上一页', '下一页 &rarr;'); ?>
    </nav>
    <?php endif; ?>

    <?php if ($this->allow('comment')): ?>
    <div id="<?php $this->respondId(); ?>" class="respond">
        <h2 class="respond-title"><?php _e('发表评论'); ?></h2>
        <div class="cancel-reply"><?php $comments->cancelReply('取消回复'); ?></div>

        <form method="post" action="<?php $this->commentUrl(); ?>" id="comment-form" role="form">
            <?php if ($this->user->hasLogin()): ?>
            <p class="respond-logged">
                <?php _e('已登录：'); ?><a href="<?php $this->options->profileUrl(); ?>"><?php $this->user->screenName(); ?></a>
                <a href="<?php $this->options->logoutUrl(); ?>" class="respond-logout"><?php _e('退出'); ?> &raquo;</a>
            </p>
            <?php else: ?>
            <div class="respond-fields">
                <p class="respond-field">
                    <label for="author"><?php _e('称呼'); ?> <em>*</em></label>
                    <input type="text" name="author" id="author" class="text" value="<?php $this->remember('author'); ?>" required>
                </p>
                <p class="respond-field">
                    <label for="mail"><?php _e('邮箱'); ?><?php if ($this->options->commentsRequireMail): ?> <em>*</em><?php endif; ?></label>
                    <input type="email" name="mail" id="mail" class="text" value="<?php $this->remember('mail'); ?>"<?php if ($this->options->commentsRequireMail): ?> required<?php endif; ?>>
                </p>
                <p class="respond-field">
                    <label for="url"><?php _e('网站'); ?><?php if ($this->options->commentsRequireURL): ?> <em>*</em><?php endif; ?></label>
                    <input type="url" name="url" id="url" class="text" placeholder="https://" value="<?php $this->remember('url'); ?>"<?php if ($this->options->commentsRequireURL): ?> required<?php endif; ?>>
                </p>
            </div>
            <?php endif; ?>

            <p class="respond-textarea">
                <label for="textarea"><?php _e('评论内容'); ?> <em>*</em></label>
                <textarea rows="6" cols="50" name="text" id="textarea" class="textarea" required><?php $this->remember('text'); ?></textarea>
            </p>

            <p class="respond-submit">
                <button type="submit" class="submit"><?php _e('提交评论'); ?></button>
            </p>
        </form>
    </div>
    <?php else: ?>
    <p class="comments-closed"><?php _e('评论已关闭'); ?></p>
    <?php endif; ?>
</section>
