<?php defined('BASEPATH') OR exit('No direct script access allowed');
$bg_url = !empty($bg_url) ? $bg_url : base_url('assets/images/blog/Top3incity.jpg');
?>
<style>
/* Minimal breadcrumb styling for packers-movers pages */
.breadcrumb-container-packers { background: rgba(255,255,255,0.92); padding:10px 20px; border-radius:50px; display:inline-block; }
.breadcrumb-packers { margin:0; list-style:none; display:flex; gap:12px; align-items:center; }
.breadcrumb-packers li { color:#6c757d; position:relative; padding:0 8px; }
.breadcrumb-packers li + li::before { content: ">"; color:#6c757d; position:absolute; left:0; transform:translateX(-100%); }
.breadcrumb-packers li a { color:#d11c04; text-decoration:none; font-weight:500; padding:0 8px; }
.breadcrumb-packers li.active { color:#d11c04; font-weight:600; }
.parallax-header { background-image: linear-gradient(rgba(73,70,70,0.5), rgba(65,60,60,0.5)), url('<?= html_escape($bg_url) ?>'); background-position:center; background-size:cover; background-attachment:fixed; height:250px; display:flex; align-items:center; justify-content:center; flex-direction:column; color:#fff; text-align:center; }
.page-title { font-size:2.5rem; font-weight:700; margin-bottom:10px; text-transform:uppercase; letter-spacing:1px; }
</style>

<div class="parallax-header">
    <h1 class="page-title"><?= isset($page_title) ? html_escape($page_title) : '' ?></h1>
    <div class="breadcrumb-container-packers">
        <ol class="breadcrumb-packers">
            <li><a href="<?= site_url() ?>">Home</a></li>
            <li><a href="<?= site_url('our-branches') ?>">packers-movers</a></li>
            <li class="active"><?= isset($state) ? html_escape($state) : '' ?></li>
        </ol>
    </div>
</div>
