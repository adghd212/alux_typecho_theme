<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>

<section class="error-404">
    <div class="error-code">404</div>
    <p>页面不存在，或已被移除</p>
    <a class="btn" href="<?php $this->options->siteUrl(); ?>">返回首页</a>
</section>

<?php $this->need('footer.php'); ?>
