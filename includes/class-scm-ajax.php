<?php

if (!defined('ABSPATH')) {
    exit;
}

class SCM_Ajax
{
    public function __construct()
    {
        add_action(
            'wp_ajax_scm_process_image',
            [$this, 'process']
        );

        add_action(
            'wp_ajax_nopriv_scm_process_image',
            [$this, 'process']
        );
    }

    public function process()
    {
        /**
         * Security Check
         */
        check_ajax_referer('scm_nonce', 'nonce');

        /**
         * Request Method Check
         */
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            wp_send_json_error([
                'message' => 'Invalid request method.',
            ]);
        }

        /**
         * Validate Image
         */
        if (
            empty($_FILES['face_image']) ||
            !isset($_FILES['face_image']['tmp_name'])
        ) {

            wp_send_json_error([
                'message' => 'Image is required.',
            ]);
        }

        /**
         * Gender
         */
        $gender = isset($_POST['gender'])
            ? sanitize_text_field(
                wp_unslash($_POST['gender'])
            )
            : 'male';

        /**
         * Tone
         */
        $skin_tone = isset($_POST['detected_tone'])
            ? sanitize_text_field(
                wp_unslash($_POST['detected_tone'])
            )
            : 'neutral';

        /**
         * Validate Tone
         */
        $allowed_tones = [
            'warm',
            'cool',
            'neutral',
        ];

        if (
            !in_array(
                $skin_tone,
                $allowed_tones,
                true
            )
        ) {

            $skin_tone = 'neutral';
        }

        /**
         * File
         */
        $file = $_FILES['face_image'];

        /**
         * Validate Upload
         */
        $this->validate_file($file);

        /**
         * Upload File
         */
        require_once ABSPATH . 'wp-admin/includes/file.php';

        $upload = wp_handle_upload(
            $file,
            [
                'test_form' => false,
            ]
        );

        /**
         * Upload Error
         */
        if (isset($upload['error'])) {

            wp_send_json_error([
                'message' => sanitize_text_field(
                    $upload['error']
                ),
            ]);
        }

        /**
         * Recommendation Engine
         */
        $engine = new SCM_Color_Engine();

        $colors = $engine->get_recommendations(
            $skin_tone,
            $gender
        );

        /**
         * Product Matching
         */
        $matcher = new SCM_Product_Matcher();

        $products = $matcher->find_products($colors);

        /**
         * Render Template
         */
        ob_start();

        include SCM_PLUGIN_PATH . 'templates/results.php';

        $html = ob_get_clean();

        /**
         * Success Response
         */
        wp_send_json_success([
            'html'       => $html,
            'skin_tone'  => $skin_tone,
            'colors'     => $colors,
        ]);
    }

    /**
     * Validate File
     */
    private function validate_file($file)
    {
        /**
         * Upload Errors
         */
        if (
            isset($file['error']) &&
            $file['error'] !== UPLOAD_ERR_OK
        ) {

            wp_send_json_error([
                'message' => 'File upload failed.',
            ]);
        }

        /**
         * Allowed Types
         */
        $allowed_types = [
            'image/jpeg',
            'image/png',
            'image/webp',
        ];

        /**
         * File Type
         */
        $file_type = wp_check_filetype(
            $file['name']
        );

        if (
            !in_array(
                $file_type['type'],
                $allowed_types,
                true
            )
        ) {

            wp_send_json_error([
                'message' => 'Invalid image type.',
            ]);
        }

        /**
         * File Size
         */
        if (
            $file['size'] > 5 * 1024 * 1024
        ) {

            wp_send_json_error([
                'message' => 'Maximum upload size is 5MB.',
            ]);
        }
    }
}