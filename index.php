<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>

<?php if ($this->is('index') && $this->options->description): ?>
<div class="home-intro">
    <h1><?php $this->options->title(); ?></h1>
    <p><?php $this->options->description(); ?></p>
</div>
<?php endif; ?>

<div class="post-list">
    <?php while ($this->next()): ?>
    <article class="post-item">
        <h2 class="post-item-title">
            <a href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a>
        </h2>
        <p class="post-item-excerpt"><?php $this->excerpt(80, '…'); ?></p>
        <div class="post-item-meta">
            <time datetime="<?php $this->date('Y-m-d'); ?>"><?php $this->date(); ?></time>
            <?php $this->category(' '); ?>
        </div>
    </article>
    <?php endwhile; ?>
</div>

<nav class="pagination" aria-label="分页导航">
    <span class="pagination-info">第 <?php echo $this->_currentPage > 1 ? $this->_currentPage : 1; ?> 页 / 共 <?php echo ceil($this->getTotal() / $this->parameter->pageSize); ?> 页</span>
    <span class="pagination-links">
        <?php $this->pageLink('上一页'); ?>
        <?php $this->pageLink('下一页', 'next'); ?>
    </span>
</nav>

<?php $this->need('footer.php'); ?>
