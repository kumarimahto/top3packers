<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Autopage extends MX_Controller {

    /**
     * Route a slug to a matching module view automatically.
     * Examples:
     *  /warehouse -> modules/services/views/warehouse.php
     *  /bike-transportation-service -> modules/services/views/bike_transportation.php
     */
    public function route($slug = '')
    {
        $slug = trim($slug);
        if (empty($slug)) {
            show_404();
            return;
        }

        // normalize slug to view filename: remove trailing '-service', replace hyphens with underscores
        $norm = preg_replace('/-service$/', '', $slug);
        $view_name = str_replace('-', '_', $norm);

        // Search all modules for a matching view file
        $modules_dir = APPPATH . 'modules/';
        $modules = array_filter(scandir($modules_dir), function($d) use ($modules_dir) {
            return $d !== '.' && $d !== '..' && is_dir($modules_dir . $d);
        });

        foreach ($modules as $module) {
            $candidate = $modules_dir . $module . '/views/' . $view_name . '.php';
            if (file_exists($candidate)) {
                $data = [];
                $data['title'] = '';
                $data['description'] = '';
                $data['module'] = $module;
                $data['view_file'] = $view_name;
                echo Modules::run('template/layout2', $data);
                return;
            }
        }

        // If not found, try Services controller methods (common pattern)
        $svc_file = APPPATH . 'modules/services/controllers/Services.php';
        if (file_exists($svc_file)) {
            // try normalized view name as method (snake_case -> camelCase fallback)
            $method = $view_name;
            $camel = str_replace(' ', '', ucwords(str_replace('_', ' ', $view_name)));
            $camel = lcfirst($camel);

            // attempt to invoke via Modules::run (silence errors if method missing)
            $try1 = @Modules::run('services/' . $method);
            if (!empty($try1)) { echo $try1; return; }
            $try2 = @Modules::run('services/' . $camel);
            if (!empty($try2)) { echo $try2; return; }
        }

        // Not found anywhere -> 404
        show_404();
    }

}
