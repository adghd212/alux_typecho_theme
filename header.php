<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="<?php $this->options->charset(); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php $this->archiveTitle(array(
            'category'  =>  _t('分类 %s 下的文章'),
            'search'    =>  _t('包含关键字 %s 的文章'),
            'tag'       =>  _t('标签 %s 下的文章'),
            'author'    =>  _t('%s 发布的文章')
        ), '', ' - '); ?><?php $this->options->title(); ?></title>
    <?php $themeVersion = @filemtime(__DIR__ . '/style.css') ?: time(); ?>
    <link rel="stylesheet" href="<?php $this->options->themeUrl('style.css'); ?>?v=<?php echo $themeVersion; ?>">
    <?php $this->header(); ?>
</head>
<body>
<header class="site-header">
    <div class="container site-nav">
        <a class="site-brand" href="<?php $this->options->siteUrl(); ?>"><?php $this->options->title(); ?></a>
        <div class="nav-right">
            <nav class="nav-links" id="nav-menu" aria-label="主导航">
                <a href="<?php $this->options->siteUrl(); ?>">首页</a>
                <?php $this->widget('Widget_Contents_Page_List')->to($pages); ?>
                <?php while ($pages->next()): ?>
                <a href="<?php $pages->permalink(); ?>" title="<?php $pages->title(); ?>"><?php $pages->title(); ?></a>
                <?php endwhile; ?>
                <?php $this->widget('Widget_Metas_Category_List')->to($category); ?>
                <?php while ($category->next()): ?>
                <a href="<?php $category->permalink(); ?>" title="<?php $category->name(); ?>"><?php $category->name(); ?></a>
                <?php endwhile; ?>
            </nav>
            <button class="search-toggle" type="button" aria-label="搜索" aria-expanded="false" aria-controls="site-search">
                <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
            <button class="nav-toggle" type="button" aria-label="打开菜单" aria-expanded="false" aria-controls="nav-menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
    <div class="site-search" id="site-search">
        <form class="container search-form" method="get" action="<?php $this->options->siteUrl(); ?>" role="search">
            <input type="search" name="s" class="search-input" placeholder="输入关键词，回车搜索…" aria-label="搜索" required>
        </form>
    </div>
</header>
<main class="site-main">
    <div class="container">
