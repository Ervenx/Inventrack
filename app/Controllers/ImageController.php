<?php
// Menampilkan foto barang yang tersimpan di database: /image/{nama file}
class ImageController extends Controller {
    public function index($name = '') {
        $image = $this->model('Image_model')->find($name);
        if (!$image) {
            http_response_code(404);
            return;
        }

        header('Content-Type: ' . $image['mime']);
        header('Cache-Control: public, max-age=31536000, immutable');
        echo $image['data'];
    }
}
