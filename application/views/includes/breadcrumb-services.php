<?php defined('BASEPATH') OR exit('No direct script access allowed');

$bg_url = !empty($bg_url) ? $bg_url : base_url('assets/images/blog/Top3incity.jpg');
$bg_style = '';
if(!empty($bg_url)){
    $bg_style = "background-image: linear-gradient(rgba(73, 70, 70, 0.5), rgba(65, 60, 60, 0.5)), url('".html_escape($bg_url)."'); background-attachment: fixed; background-position: center; background-repeat: no-repeat; background-size: cover;";
} else {
    $bg_style = "background: linear-gradient(180deg, rgba(245,245,245,1), rgba(255,255,255,1));";
}
?>


<style>
body, html { margin-top:50px; padding:0; }
.parallax-header {
    <?= $bg_style ?>
    height: 250px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    color: white;
    text-align: center;
}
.page-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }

/* Breadcrumb services styling */
.breadcrumb-container { background: rgba(255,255,255,0.9); padding:10px 20px; border-radius:50px; backdrop-filter: blur(5px);} 
.breadcrumb { margin-bottom:0; }
.breadcrumb-item + .breadcrumb-item::before { content: ">"; color: #6c757d; }
.breadcrumb-item a { color: #d11c04; text-decoration:none; font-weight:500; transition:0.3s; }
.breadcrumb-item a:hover { color:#000; }
.breadcrumb-item.active { color:#495057; font-weight:600; }
.home-icon { margin-right:5px; margin-top:-3px; }

</style>

<div class="parallax-header">
    <h1 class="page-title"><?= isset($page_title) ? html_escape($page_title) : '' ?></h1>
    <nav aria-label="breadcrumb" class="breadcrumb-container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= site_url() ?>">
                    <svg class="home-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5Z"/>
                    </svg>
                    Home
                </a>
            </li>
            <li class="breadcrumb-item"><a href="<?= site_url('services') ?>">Services</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= isset($page_title) ? html_escape($page_title) : '' ?></li>
        </ol>
    </nav>
</div>
