<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>

<div class="archive-heading">
    <h1><?php $this->archiveTitle(array(
            'category'  =>  _t('分类 %s 下的文章'),
            'search'    =>  _t('包含关键字 %s 的文章'),
            'tag'       =>  _t('标签 %s 下的文章'),
            'author'    =>  _t('%s 发布的文章')
        ), '', ''); ?></h1>
</div>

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
