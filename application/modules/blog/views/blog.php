<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('includes/breadcrumb-simple', ['page_title' => 'Blog', 'bg_url' => '']); ?>

<style>
    :root {
        --primary-red: #dc3545;
        --deep-dark: #1a1a1a;
    }

    .blog-container {
        background-color: #ffffff;
        min-height: 60vh;
        display: flex;
        align-items: center;
        font-family: 'Inter', sans-serif;
    }

    .main-heading {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--deep-dark);
        letter-spacing: -0.5px;
        margin-bottom: 1rem;
    }

    .sub-text {
        color: #6c757d;
        font-size: 1.1rem;
        max-width: 500px;
        margin: 0 auto 2rem;
    }

    .coming-soon-box {
        padding: 40px;
        border-radius: 20px;
        border: 1px solid #f0f0f0;
        background: #fafafa;
    }

    .btn-home {
        background-color: var(--primary-red);
        color: white;
        border-radius: 8px;
        padding: 12px 30px;
        font-weight: 600;
        transition: 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-home:hover {
        background: var(--primary-red);
        color: white;
    }

    .pulse-icon {
        color: var(--primary-red);
        font-size: 2rem;
        margin-bottom: 1rem;
        animation: pulse 2s infinite;
        display: inline-block;
    }

    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.2); opacity: 0.7; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>

<div class="container-fluid blog-container py-5">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                
                <div class="coming-soon-box">
                    <h1 class="main-heading">No Posts Available</h1>
                    <p class="sub-text">
                        We are currently crafting high-quality blogs and relocation guides for you. 
                        <strong>Coming soon!</strong>
                    </p>
                    
                    <div class="mt-2">
                        <a href="<?= site_url() ?>" class=" btn-home">
                            Back to Home
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>