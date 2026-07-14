<?php
class LandingController extends Controller {
    public function index() {
        $data['judul'] = 'Selamat Datang di InvenTrack Pro';
        $this->view('landing', $data);
    }
}