<?php defined('BASEPATH') OR exit('No direct script access allowed');
// Breadcrumb Simple withHeader: Home > Page Name

$bg_url = !empty($bg_url) ? $bg_url : base_url('assets/images/blog/Top3incity.jpg');
?>
<style>
body, html { margin-top:50px; padding:0; }
.parallax-header {
    background-image: linear-gradient(rgba(73, 70, 70, 0.5), rgba(65, 60, 60, 0.5)), url('<?= html_escape($bg_url) ?>');
    background-attachment: fixed;
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    height: 250px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    color: white;
    text-align: center;
}
.page-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }

/* Breadcrumb common styling  */
.breadcrumb-container { background: rgba(255, 255, 255, 0.9); padding: 10px 20px; border-radius: 50px; backdrop-filter: blur(5px); }
.breadcrumb { margin-bottom: 0; }
.breadcrumb-item + .breadcrumb-item::before { content: ">"; color: #6c757d; }
.breadcrumb-item a { color: #d11c04; text-decoration: none; font-weight: 500; transition: 0.3s; }
.breadcrumb-item a:hover { color: #000; }
.breadcrumb-item.active { color: #495057; font-weight: 600; }
.home-icon { margin-right: 5px; margin-top: -3px; }
/* Ensure state link/text appears red on parallax header pages */
.breadcrumb-container .breadcrumb-item a.state-link { color: #d11c04 !important; }
.breadcrumb-container .breadcrumb-item.state-active { color: #d11c04 !important; font-weight:600; }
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
            <?php if (isset($state) || isset($city) || isset($state_slug)): ?>
                <li class="breadcrumb-item"><a href="<?= site_url('our-branches') ?>">Our-branches</a></li>
                <?php if (isset($state) && !isset($city)): ?>
                    <li class="breadcrumb-item active state-active" aria-current="page"><?= html_escape($state) ?></li>
                <?php elseif (isset($state) && isset($city)): ?>
                    <?php if (isset($state_slug)): ?>
                        <li class="breadcrumb-item"><a class="state-link" href="<?= site_url('our-branches/' . $state_slug) ?>"><?= html_escape($state) ?></a></li>
                    <?php else: ?>
                        <li class="breadcrumb-item state-active"><?= html_escape($state) ?></li>
                    <?php endif; ?>
                    <li class="breadcrumb-item active" aria-current="page"><?= html_escape($city) ?></li>
                <?php else: ?>
                    <li class="breadcrumb-item active" aria-current="page"><?= isset($page_title) ? html_escape($page_title) : '' ?></li>
                <?php endif; ?>
            <?php else: ?>
                <li class="breadcrumb-item active" aria-current="page"><?= isset($page_title) ? html_escape($page_title) : '' ?></li>
            <?php endif; ?>
        </ol>
    </nav>
</div>
