<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>

<article class="post">
    <header class="post-header">
        <h1 class="post-title"><?php $this->title(); ?></h1>
        <div class="post-meta">
            <time datetime="<?php $this->date('Y-m-d'); ?>"><?php $this->date(); ?></time>
            <span class="sep">·</span>
            <?php $this->category(' '); ?>
            <span class="sep">·</span>
            <?php $this->tags(' ', true, 'none'); ?>
        </div>
    </header>

    <details class="toc" id="post-toc" open>
        <summary class="toc-title"><?php _e('目录'); ?></summary>
        <ol class="toc-list"></ol>
    </details>

    <div class="post-content">
        <?php $this->content(); ?>
    </div>
</article>

<?php $this->need('comments.php'); ?>
<?php $this->need('footer.php'); ?>
