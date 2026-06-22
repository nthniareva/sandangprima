<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Session_context_hook
{
    public function apply()
    {
        $allowed = ['admin', 'produksi', 'pelanggan'];
        $context = 'pelanggan';

        $requestUri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';
        $path = (string) parse_url($requestUri, PHP_URL_PATH);
        $segments = array_values(array_filter(explode('/', trim($path, '/')), static function ($v) {
            return $v !== '';
        }));

        foreach ($segments as $segment) {
            if (in_array($segment, $allowed, TRUE)) {
                $context = $segment;
                break;
            }
        }

        if (in_array('login', $segments, TRUE)) {
            $ctx = isset($_GET['ctx']) ? strtolower((string) $_GET['ctx']) : '';
            if ($ctx === '' && isset($_POST['ctx'])) {
                $ctx = strtolower((string) $_POST['ctx']);
            }
            if (in_array($ctx, $allowed, TRUE)) {
                $context = $ctx;
            } else {
                $redirect = isset($_GET['redirect']) ? (string) $_GET['redirect'] : '';
                if ($redirect !== '') {
                    $redirectPath = (string) parse_url($redirect, PHP_URL_PATH);
                    $redirectSegments = array_values(array_filter(explode('/', trim($redirectPath, '/')), static function ($v) {
                        return $v !== '';
                    }));
                    if (!empty($redirectSegments) && in_array($redirectSegments[0], $allowed, TRUE)) {
                        $context = $redirectSegments[0];
                    }
                }
            }
        }

        $config =& get_config();
        $config['auth_context'] = $context;
        $config['sess_cookie_name'] = 'sp_session_' . $context;
    }
}
