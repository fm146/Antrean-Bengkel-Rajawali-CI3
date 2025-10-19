<?php
defined('BASEPATH') or exit('No direct script access allowed');

// gunakan autoload dari composer
require_once FCPATH . 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class Pdf extends Dompdf
{
    public function __construct()
    {
        parent::__construct();

        $options = new Options();
        $options->set('isRemoteEnabled', true); // supaya gambar external bisa diload
        $this->setOptions($options);
    }

    public function createPDF($html, $filename = '', $stream = true, $paper = 'A4', $orientation = 'portrait')
    {
        $this->loadHtml($html);
        $this->setPaper($paper, $orientation);
        $this->render();

        if ($stream) {
            $this->stream($filename . ".pdf", array("Attachment" => 0));
        } else {
            return $this->output();
        }
    }
}
